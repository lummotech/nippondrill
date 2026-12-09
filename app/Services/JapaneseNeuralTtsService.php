<?php

namespace App\Services;

use RuntimeException;

/**
 * Pure-PHP TLS WebSocket client for Microsoft Edge Neural TTS (ja-JP-NanamiNeural).
 * Eliminates Node.js subprocess cold-start latency (~1500ms -> ~300ms) and works
 * on standard PHP runtimes without requiring Node on production servers.
 */
class JapaneseNeuralTtsService
{
    private const TRUSTED_CLIENT_TOKEN = '6A5AA1D4EAFF4E9FB37E23D68491D6F4';
    private const CHROMIUM_FULL_VERSION = '143.0.3650.75';
    private const SEC_MS_GEC_VERSION = '1-143.0.3650.75';
    private const HOST = 'api.msedgeservices.com';
    private const DEFAULT_VOICE = 'ja-JP-NanamiNeural';
    private const DEFAULT_RATE = '-4%';

    /**
     * Synthesize Japanese text into raw MP3 bytes (24kHz 48kbps mono).
     */
    public function synthesize(
        string $text,
        string $voice = self::DEFAULT_VOICE,
        string $rate = self::DEFAULT_RATE,
        float $timeoutSeconds = 8.0
    ): string {
        $cleanText = trim($text);
        if ($cleanText === '') {
            throw new RuntimeException('Empty TTS text.');
        }

        $connId = bin2hex(random_bytes(16));
        $muid = strtoupper(bin2hex(random_bytes(16)));
        $secMsGec = $this->generateSecMsGec();

        $path = '/tts/cognitiveservices/websocket/v1'
            . '?Ocp-Apim-Subscription-Key=' . self::TRUSTED_CLIENT_TOKEN
            . '&Sec-MS-GEC=' . $secMsGec
            . '&Sec-MS-GEC-Version=' . self::SEC_MS_GEC_VERSION
            . '&ConnectionId=' . $connId;

        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
                'SNI_enabled' => true,
                'peer_name' => self::HOST,
            ],
        ]);

        $errno = 0;
        $errstr = '';
        $socket = @stream_socket_client(
            'tls://' . self::HOST . ':443',
            $errno,
            $errstr,
            min(5.0, $timeoutSeconds),
            STREAM_CLIENT_CONNECT,
            $context
        );

        if ($socket === false) {
            throw new RuntimeException("TLS connect failed: {$errstr} ({$errno})");
        }

        try {
            stream_set_timeout($socket, (int) ceil($timeoutSeconds));

            // 1. RFC 6455 HTTP Upgrade Handshake
            $wsKey = base64_encode(random_bytes(16));
            $handshake = "GET {$path} HTTP/1.1\r\n"
                . 'Host: ' . self::HOST . "\r\n"
                . "Upgrade: websocket\r\n"
                . "Connection: Upgrade\r\n"
                . "Sec-WebSocket-Key: {$wsKey}\r\n"
                . "Sec-WebSocket-Version: 13\r\n"
                . "Pragma: no-cache\r\n"
                . "Cache-Control: no-cache\r\n"
                . "Origin: chrome-extension://jdiccldimpdaibmpdkjnbmckianbfold\r\n"
                . "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0\r\n"
                . "Accept-Language: ja-JP,ja;q=0.9,en-US;q=0.8\r\n"
                . "Cookie: muid={$muid};\r\n\r\n";

            $this->writeAll($socket, $handshake);

            $responseHeader = '';
            while (! str_contains($responseHeader, "\r\n\r\n")) {
                $line = fgets($socket, 4096);
                if ($line === false) {
                    throw new RuntimeException('WebSocket handshake failed: unexpected EOF.');
                }
                $responseHeader .= $line;
            }

            if (! preg_match('#^HTTP/1\.[01]\s+101\b#i', $responseHeader)) {
                $firstLine = strtok($responseHeader, "\r\n");
                throw new RuntimeException("WebSocket handshake rejected: {$firstLine}");
            }

            // 2. Send speech.config & SSML payloads
            $timestamp = gmdate('D, d M Y H:i:s') . ' GMT';
            $configMsg = "X-Timestamp:{$timestamp}\r\n"
                . "Content-Type:application/json; charset=utf-8\r\n"
                . "Path:speech.config\r\n\r\n"
                . '{"context":{"synthesis":{"audio":{"metadataoptions":{"sentenceBoundaryEnabled":"false","wordBoundaryEnabled":"false"},"outputFormat":"audio-24khz-48kbitrate-mono-mp3"}}}}' . "\r\n";
            $this->sendFrame($socket, $configMsg, 0x1);

            $escapedText = htmlspecialchars($cleanText, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $escapedVoice = htmlspecialchars($voice, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $escapedRate = htmlspecialchars($rate, ENT_XML1 | ENT_QUOTES, 'UTF-8');

            $ssml = "<speak version='1.0' xmlns='http://www.w3.org/2001/10/synthesis' xml:lang='ja-JP'>"
                . "<voice name='{$escapedVoice}'>"
                . "<prosody pitch='+0Hz' rate='{$escapedRate}' volume='+0%'>{$escapedText}</prosody>"
                . '</voice></speak>';

            $ssmlMsg = "X-RequestId:{$connId}\r\n"
                . "Content-Type:application/ssml+xml\r\n"
                . "X-Timestamp:{$timestamp}Z\r\n"
                . "Path:ssml\r\n\r\n"
                . $ssml;
            $this->sendFrame($socket, $ssmlMsg, 0x1);

            // 3. Receive audio chunks until turn.end
            $audioBuffer = '';
            $deadline = microtime(true) + $timeoutSeconds;

            while (microtime(true) < $deadline) {
                $frame = $this->readFrame($socket);
                if ($frame === null) {
                    break;
                }

                $opcode = $frame['opcode'];
                $payload = $frame['payload'];

                if ($opcode === 0x8) {
                    break; // Close frame
                }
                if ($opcode === 0x9) {
                    $this->sendFrame($socket, $payload, 0xA); // Pong
                    continue;
                }

                if ($opcode === 0x1) {
                    if (str_contains($payload, 'Path:turn.end')) {
                        break;
                    }
                } elseif ($opcode === 0x2) {
                    if (strlen($payload) < 2) {
                        continue;
                    }
                    $headerLen = unpack('n', substr($payload, 0, 2))[1];
                    if (2 + $headerLen >= strlen($payload)) {
                        continue;
                    }
                    $headerStr = substr($payload, 2, $headerLen);
                    if (str_contains($headerStr, 'Path:audio')) {
                        $audioBuffer .= substr($payload, 2 + $headerLen);
                    }
                }
            }

            if (strlen($audioBuffer) < 400) {
                throw new RuntimeException('Received empty audio buffer (' . strlen($audioBuffer) . ' bytes).');
            }

            return $audioBuffer;
        } finally {
            @fclose($socket);
        }
    }

    /**
     * Synthesize and atomically save MP3 to disk.
     */
    public function synthesizeToFile(string $text, string $outPath): bool
    {
        $dir = dirname($outPath);
        if (! is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $mp3Bytes = $this->synthesize($text);
        $tmpPath = $outPath . '.' . bin2hex(random_bytes(4)) . '.tmp';
        if (file_put_contents($tmpPath, $mp3Bytes) === false) {
            return false;
        }

        if (! @rename($tmpPath, $outPath)) {
            @unlink($tmpPath);
            return file_put_contents($outPath, $mp3Bytes) !== false;
        }

        return true;
    }

    private function generateSecMsGec(): string
    {
        $winEpoch = 11644473600;
        $ticks = time() + $winEpoch;
        $ticks -= ($ticks % 300);
        // Multiply by 10,000,000 cleanly as string (64-bit safe)
        $ticksStr = (string) $ticks . '0000000';

        return strtoupper(hash('sha256', $ticksStr . self::TRUSTED_CLIENT_TOKEN));
    }

    /**
     * @param  resource  $socket
     */
    private function sendFrame($socket, string $payload, int $opcode): void
    {
        $len = strlen($payload);
        $header = chr(0x80 | ($opcode & 0x0F));

        if ($len <= 125) {
            $header .= chr(0x80 | $len);
        } elseif ($len <= 65535) {
            $header .= chr(0x80 | 126) . pack('n', $len);
        } else {
            $header .= chr(0x80 | 127) . pack('J', $len);
        }

        $mask = random_bytes(4);
        $masked = $payload ^ str_repeat($mask, (int) ceil($len / 4));
        $this->writeAll($socket, $header . $mask . substr($masked, 0, $len));
    }

    /**
     * @param  resource  $socket
     * @return array{opcode: int, payload: string}|null
     */
    private function readFrame($socket): ?array
    {
        $hdr = $this->readExact($socket, 2);
        if ($hdr === null) {
            return null;
        }

        $b1 = ord($hdr[0]);
        $b2 = ord($hdr[1]);
        $opcode = $b1 & 0x0F;
        $masked = ($b2 & 0x80) !== 0;
        $len = $b2 & 0x7F;

        if ($len === 126) {
            $ext = $this->readExact($socket, 2);
            if ($ext === null) {
                return null;
            }
            $len = unpack('n', $ext)[1];
        } elseif ($len === 127) {
            $ext = $this->readExact($socket, 8);
            if ($ext === null) {
                return null;
            }
            $len = unpack('J', $ext)[1];
        }

        $mask = '';
        if ($masked) {
            $mask = $this->readExact($socket, 4) ?? '';
            if (strlen($mask) !== 4) {
                return null;
            }
        }

        $payload = $len > 0 ? ($this->readExact($socket, $len) ?? '') : '';
        if ($masked && $len > 0) {
            $payload = $payload ^ substr(str_repeat($mask, (int) ceil($len / 4)), 0, $len);
        }

        return ['opcode' => $opcode, 'payload' => $payload];
    }

    /**
     * @param  resource  $socket
     */
    private function writeAll($socket, string $data): void
    {
        $total = strlen($data);
        $written = 0;
        while ($written < $total) {
            $n = @fwrite($socket, substr($data, $written));
            if ($n === false || $n === 0) {
                throw new RuntimeException('WebSocket write failed.');
            }
            $written += $n;
        }
    }

    /**
     * @param  resource  $socket
     */
    private function readExact($socket, int $length): ?string
    {
        $buf = '';
        while (strlen($buf) < $length) {
            $chunk = @fread($socket, $length - strlen($buf));
            if ($chunk === false || $chunk === '') {
                $meta = stream_get_meta_data($socket);
                if ($meta['eof'] || $meta['timed_out']) {
                    return null;
                }
                usleep(2000);
                continue;
            }
            $buf .= $chunk;
        }

        return $buf;
    }
}
