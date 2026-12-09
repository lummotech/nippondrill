import crypto from 'node:crypto';
import fs from 'node:fs/promises';
import path from 'node:path';
import WebSocket from 'ws';

const TRUSTED_CLIENT_TOKEN = '6A5AA1D4EAFF4E9FB37E23D68491D6F4';
const CHROMIUM_FULL_VERSION = '143.0.3650.75';
const SEC_MS_GEC_VERSION = `1-${CHROMIUM_FULL_VERSION}`;
const VOICE = process.env.JP_TTS_VOICE || 'ja-JP-NanamiNeural';
const RATE = process.env.JP_TTS_RATE || '-4%';
const CONCURRENCY = Math.max(1, Math.min(8, Number(process.env.JP_TTS_CONCURRENCY || 5)));

function sleep(ms) {
  return new Promise((resolve) => setTimeout(resolve, ms));
}

function escapeXml(str) {
  return String(str)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&apos;');
}

function generateSecMsGec() {
  const WIN_EPOCH = 11644473600n;
  let ticks = BigInt(Math.floor(Date.now() / 1000)) + WIN_EPOCH;
  ticks -= ticks % 300n;
  ticks *= 10_000_000n;
  return crypto
    .createHash('sha256')
    .update(`${ticks}${TRUSTED_CLIENT_TOKEN}`, 'ascii')
    .digest('hex')
    .toUpperCase();
}

function synthesizeNeuralMp3(text, voice = VOICE, rate = RATE, timeoutMs = 20000) {
  return new Promise((resolve, reject) => {
    const connId = crypto.randomUUID().replaceAll('-', '');
    const muid = crypto.randomBytes(16).toString('hex').toUpperCase();
    const url =
      `wss://api.msedgeservices.com/tts/cognitiveservices/websocket/v1` +
      `?Ocp-Apim-Subscription-Key=${TRUSTED_CLIENT_TOKEN}` +
      `&Sec-MS-GEC=${generateSecMsGec()}` +
      `&Sec-MS-GEC-Version=${SEC_MS_GEC_VERSION}` +
      `&ConnectionId=${connId}`;

    const ws = new WebSocket(url, {
      headers: {
        Pragma: 'no-cache',
        'Cache-Control': 'no-cache',
        Origin: 'chrome-extension://jdiccldimpdaibmpdkjnbmckianbfold',
        'User-Agent':
          'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0',
        'Accept-Encoding': 'gzip, deflate, br, zstd',
        'Accept-Language': 'ja-JP,ja;q=0.9,en-US;q=0.8',
        Cookie: `muid=${muid};`,
      },
      handshakeTimeout: 10000,
    });

    const audioChunks = [];
    let settled = false;

    const timer = setTimeout(() => {
      if (settled) return;
      settled = true;
      try {
        ws.terminate();
      } catch {
        // ignore
      }
      reject(new Error('TTS WebSocket timeout'));
    }, timeoutMs);

    function finish(err, buf) {
      if (settled) return;
      settled = true;
      clearTimeout(timer);
      try {
        ws.close();
      } catch {
        // ignore
      }
      if (err) reject(err);
      else resolve(buf);
    }

    ws.on('unexpected-response', (_req, res) => {
      finish(new Error(`Unexpected HTTP ${res.statusCode} ${res.statusMessage || ''}`));
    });

    ws.on('error', (err) => {
      finish(err);
    });

    ws.on('open', () => {
      const timestamp = new Date().toUTCString();
      ws.send(
        `X-Timestamp:${timestamp}\r\n` +
          `Content-Type:application/json; charset=utf-8\r\n` +
          `Path:speech.config\r\n\r\n` +
          `{"context":{"synthesis":{"audio":{"metadataoptions":{"sentenceBoundaryEnabled":"false","wordBoundaryEnabled":"false"},"outputFormat":"audio-24khz-48kbitrate-mono-mp3"}}}}\r\n`
      );

      const ssml =
        `<speak version='1.0' xmlns='http://www.w3.org/2001/10/synthesis' xml:lang='ja-JP'>` +
        `<voice name='${escapeXml(voice)}'>` +
        `<prosody pitch='+0Hz' rate='${escapeXml(rate)}' volume='+0%'>${escapeXml(text)}</prosody>` +
        `</voice></speak>`;

      ws.send(
        `X-RequestId:${connId}\r\n` +
          `Content-Type:application/ssml+xml\r\n` +
          `X-Timestamp:${timestamp}Z\r\n` +
          `Path:ssml\r\n\r\n` +
          ssml
      );
    });

    ws.on('message', (data, isBinary) => {
      if (!isBinary) {
        const msg = data.toString('utf8');
        if (msg.includes('Path:turn.end')) {
          const buf = Buffer.concat(audioChunks);
          if (buf.length < 400) {
            finish(new Error(`Empty or too small audio (${buf.length} bytes)`));
          } else {
            finish(null, buf);
          }
        }
        return;
      }

      const buf = Buffer.isBuffer(data) ? data : Buffer.from(data);
      if (buf.length < 2) return;
      const headerLen = buf.readUInt16BE(0);
      if (2 + headerLen >= buf.length) return;
      const headerText = buf.subarray(2, 2 + headerLen).toString('utf8');
      if (headerText.includes('Path:audio')) {
        audioChunks.push(buf.subarray(2 + headerLen));
      }
    });

    ws.on('close', () => {
      if (!settled) {
        const buf = Buffer.concat(audioChunks);
        if (buf.length >= 400) {
          finish(null, buf);
        } else {
          finish(new Error('WebSocket closed before receiving audio'));
        }
      }
    });
  });
}

async function fileReady(filePath) {
  try {
    const st = await fs.stat(filePath);
    return st.isFile() && st.size > 400;
  } catch {
    return false;
  }
}

async function synthesizeWithRetry(text, outPath, maxAttempts = 3) {
  let lastError = null;
  for (let attempt = 1; attempt <= maxAttempts; attempt++) {
    try {
      const buffer = await synthesizeNeuralMp3(text);
      await fs.writeFile(outPath, buffer);
      return buffer.length;
    } catch (err) {
      lastError = err;
      if (attempt < maxAttempts) {
        await sleep(600 * attempt);
      }
    }
  }
  throw lastError;
}

async function main() {
  if (process.argv[2] === '--single') {
    const text = String(process.argv[3] || '').trim();
    const outPath = String(process.argv[4] || '').trim();
    if (!text || !outPath) {
      console.error('Usage: node scripts/generate-kotoba-audio.mjs --single <text> <outPath>');
      process.exit(1);
    }
    await fs.mkdir(path.dirname(outPath), { recursive: true });
    if (!(await fileReady(outPath))) {
      await synthesizeWithRetry(text, outPath, 2);
    }
    return;
  }

  const manifestPath = process.argv[2];
  const outDir = process.argv[3] || path.resolve(process.cwd(), 'public', 'audio', 'kotoba');
  const force = process.argv.includes('--force');

  if (!manifestPath) {
    console.error('Usage: node scripts/generate-kotoba-audio.mjs <manifest.json> [outDir] [--force]');
    process.exit(1);
  }

  const raw = await fs.readFile(manifestPath, 'utf8');
  const entries = JSON.parse(raw);
  if (!Array.isArray(entries)) {
    throw new Error('Manifest must be a JSON array of { hash, text }');
  }

  await fs.mkdir(outDir, { recursive: true });

  const todo = [];
  let skipped = 0;

  for (const item of entries) {
    const hash = String(item?.hash || '').trim();
    const text = String(item?.text || '').trim();
    if (!hash || !text) continue;
    const outPath = path.join(outDir, `${hash}.mp3`);
    if (!force && (await fileReady(outPath))) {
      skipped++;
      continue;
    }
    todo.push({ hash, text, outPath });
  }

  console.log(
    `[kotoba-tts] Voice=${VOICE} Rate=${RATE} Total=${entries.length} Existing=${skipped} ToGenerate=${todo.length}`
  );

  if (todo.length === 0) {
    console.log('[kotoba-tts] All audio files already exist.');
    return;
  }

  let cursor = 0;
  let generated = 0;
  let failed = 0;
  let totalBytes = 0;

  async function worker() {
    while (true) {
      const idx = cursor++;
      if (idx >= todo.length) break;
      const job = todo[idx];
      try {
        const bytes = await synthesizeWithRetry(job.text, job.outPath);
        generated++;
        totalBytes += bytes;
        if (generated % 30 === 0 || generated === todo.length) {
          console.log(`[kotoba-tts] Progress: ${generated}/${todo.length} generated (${failed} failed)`);
        }
      } catch (err) {
        failed++;
        console.error(`[kotoba-tts] Failed [${job.hash}] "${job.text}": ${err?.message || err}`);
      }
    }
  }

  await Promise.all(Array.from({ length: CONCURRENCY }, () => worker()));

  const mb = (totalBytes / (1024 * 1024)).toFixed(2);
  console.log(`[kotoba-tts] Done: generated=${generated}, skipped=${skipped}, failed=${failed}, size=${mb} MB`);

  if (failed > 0) {
    process.exitCode = 1;
  }
}

main().catch((err) => {
  console.error('[kotoba-tts] Fatal:', err?.message || err);
  process.exit(1);
});
