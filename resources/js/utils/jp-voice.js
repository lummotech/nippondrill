const SPEED_STORAGE_KEY = 'nippondrill_jp_voice_slow';
const MAX_BLOB_CACHE = 160;
const MAX_PREFETCH_CONCURRENCY = 2;
const FETCH_TIMEOUT_MS = 4500;

const ACTIVE_BTN_ADD = [
  'border-light-primary',
  'text-light-primary',
  'bg-light-surface-container',
  'scale-105',
];

const ACTIVE_BTN_REMOVE = [
  'border-light-outline-variant',
  'bg-light-surface-container-low',
  'bg-light-surface',
  'text-light-on-surface-variant',
];

let slowMode = false;
let audioPlayer = null;
let activeButton = null;
let activeButtonOriginalClasses = '';
let activeButtonOriginalIcon = 'volume_up';
let cachedBestVoice = null;
let voicesListenerBound = false;
let playSeq = 0;

/** @type {Map<string, string>} url -> blob ObjectURL */
const blobUrlCache = new Map();
/** @type {Map<string, Promise<string|null>>} url -> in-flight promise */
const inflightFetches = new Map();
/** @type {string[]} */
const prefetchQueue = [];
let activePrefetches = 0;

function loadSpeedPreference() {
  try {
    slowMode = window.localStorage.getItem(SPEED_STORAGE_KEY) === '1';
  } catch {
    slowMode = false;
  }
}

loadSpeedPreference();

export function isSlowVoice() {
  return slowMode;
}

export function getPlaybackRate() {
  return slowMode ? 0.78 : 1.0;
}

export function toggleVoiceSpeed() {
  slowMode = !slowMode;
  try {
    window.localStorage.setItem(SPEED_STORAGE_KEY, slowMode ? '1' : '0');
  } catch {
    // Ignore storage errors
  }
  if (audioPlayer && !audioPlayer.paused) {
    audioPlayer.playbackRate = getPlaybackRate();
  }
  return slowMode;
}

function storeBlobUrl(url, blobUrl) {
  if (blobUrlCache.has(url)) {
    return;
  }
  if (blobUrlCache.size >= MAX_BLOB_CACHE) {
    const oldestKey = blobUrlCache.keys().next().value;
    if (oldestKey) {
      const oldestBlob = blobUrlCache.get(oldestKey);
      blobUrlCache.delete(oldestKey);
      try {
        if (oldestBlob) URL.revokeObjectURL(oldestBlob);
      } catch {
        // Ignore
      }
    }
  }
  blobUrlCache.set(url, blobUrl);
}

/**
 * Fetch an MP3 URL into an in-memory Blob ObjectURL (deduplicated & timeout-guarded).
 */
function fetchAudioAsBlobUrl(url, { priority = 'auto' } = {}) {
  const cleanUrl = String(url || '').trim();
  if (!cleanUrl) return Promise.resolve(null);

  if (blobUrlCache.has(cleanUrl)) {
    return Promise.resolve(blobUrlCache.get(cleanUrl));
  }

  if (inflightFetches.has(cleanUrl)) {
    return inflightFetches.get(cleanUrl);
  }

  const controller = typeof AbortController !== 'undefined' ? new AbortController() : null;
  const timer = setTimeout(() => {
    try {
      controller?.abort();
    } catch {
      // Ignore
    }
  }, FETCH_TIMEOUT_MS);

  const fetchOpts = {
    cache: 'force-cache',
    credentials: 'same-origin',
  };
  if (controller) fetchOpts.signal = controller.signal;
  if (priority && priority !== 'auto') {
    fetchOpts.priority = priority;
  }

  const promise = fetch(cleanUrl, fetchOpts)
    .then(async (res) => {
      if (!res.ok || res.status === 204) return null;
      const contentType = (res.headers.get('content-type') || '').toLowerCase();
      if (contentType && !contentType.includes('audio') && !contentType.includes('octet-stream')) {
        return null;
      }
      const blob = await res.blob();
      if (!blob || blob.size < 400) return null;
      const objUrl = URL.createObjectURL(blob);
      storeBlobUrl(cleanUrl, objUrl);
      return objUrl;
    })
    .catch(() => null)
    .finally(() => {
      clearTimeout(timer);
      inflightFetches.delete(cleanUrl);
    });

  inflightFetches.set(cleanUrl, promise);
  return promise;
}

function drainPrefetchQueue() {
  while (activePrefetches < MAX_PREFETCH_CONCURRENCY && prefetchQueue.length > 0) {
    const nextUrl = prefetchQueue.shift();
    if (!nextUrl || blobUrlCache.has(nextUrl) || inflightFetches.has(nextUrl)) {
      continue;
    }
    activePrefetches += 1;
    fetchAudioAsBlobUrl(nextUrl, { priority: 'low' }).finally(() => {
      activePrefetches = Math.max(0, activePrefetches - 1);
      drainPrefetchQueue();
    });
  }
}

/**
 * Predictively warm an audio URL in RAM before the user clicks Play.
 * Uses bounded concurrency so it never floods single-threaded dev servers or mobile networks.
 */
export function prefetchJapaneseAudio(url) {
  const cleanUrl = String(url || '').trim();
  if (!cleanUrl || typeof window === 'undefined' || typeof fetch === 'undefined') return;
  if (blobUrlCache.has(cleanUrl) || inflightFetches.has(cleanUrl)) return;
  if (prefetchQueue.includes(cleanUrl)) return;

  // Keep queue fresh & small (latest hovered/upcoming items win)
  if (prefetchQueue.length >= 6) {
    prefetchQueue.shift();
  }
  prefetchQueue.push(cleanUrl);
  drainPrefetchQueue();
}

function scoreJapaneseVoice(voice) {
  const lang = String(voice.lang || '').toLowerCase();
  if (!lang.startsWith('ja')) return -1000;

  const name = String(voice.name || '');
  const lower = name.toLowerCase();
  let score = lang === 'ja-jp' || lang === 'ja_jp' ? 30 : 20;

  if (lower.includes('natural') || lower.includes('neural')) score += 120;
  if (lower.includes('online')) score += 45;
  if (lower.includes('google')) score += 95;
  if (lower.includes('enhanced') || lower.includes('premium') || lower.includes('siri')) score += 90;

  if (
    lower.includes('nanami') ||
    lower.includes('keita') ||
    lower.includes('aoi') ||
    lower.includes('daichi') ||
    lower.includes('mayu') ||
    lower.includes('shiori')
  ) {
    score += 65;
  }

  if (
    lower.includes('kyoko') ||
    lower.includes('o-ren') ||
    lower.includes('hattori') ||
    lower.includes('otoya')
  ) {
    score += 70;
  }

  if (voice.localService === false) score += 25;

  // Penalize legacy robotic SAPI5 / compact voices
  if (
    lower.includes('haruka') ||
    lower.includes('ichiro') ||
    lower.includes('ayumi') ||
    lower.includes('sayaka') ||
    lower.includes('espeak') ||
    lower.includes('compact')
  ) {
    score -= 55;
  }

  return score;
}

function resolveBestJapaneseVoice() {
  if (typeof window === 'undefined' || !('speechSynthesis' in window)) return null;

  if (!voicesListenerBound) {
    voicesListenerBound = true;
    try {
      window.speechSynthesis.addEventListener('voiceschanged', () => {
        cachedBestVoice = null;
      });
    } catch {
      window.speechSynthesis.onvoiceschanged = () => {
        cachedBestVoice = null;
      };
    }
  }

  if (cachedBestVoice) return cachedBestVoice;

  const voices = window.speechSynthesis.getVoices() || [];
  if (voices.length === 0) return null;

  let best = null;
  let bestScore = -999;
  for (const voice of voices) {
    const sc = scoreJapaneseVoice(voice);
    if (sc > bestScore) {
      bestScore = sc;
      best = voice;
    }
  }

  cachedBestVoice = best;
  return best;
}

export function canPlayJapaneseVoice(hasAudioUrl = false) {
  if (hasAudioUrl) return true;
  return typeof window !== 'undefined' && 'speechSynthesis' in window;
}

function clearActiveButton() {
  if (!activeButton) return;
  activeButton.className = activeButtonOriginalClasses;
  const iconEl = activeButton.querySelector('.material-symbols-outlined');
  if (iconEl) {
    iconEl.textContent = activeButtonOriginalIcon;
    iconEl.classList.remove('animate-spin');
  }
  activeButton.removeAttribute('data-speaking');
  activeButton = null;
  activeButtonOriginalClasses = '';
  activeButtonOriginalIcon = 'volume_up';
}

function setActiveButtonState(btnEl, state = 'playing') {
  if (!btnEl) return;
  if (activeButton !== btnEl) {
    clearActiveButton();
    activeButton = btnEl;
    activeButtonOriginalClasses = btnEl.className;
    const iconEl = btnEl.querySelector('.material-symbols-outlined');
    activeButtonOriginalIcon = iconEl ? iconEl.textContent.trim() || 'volume_up' : 'volume_up';
    btnEl.classList.remove(...ACTIVE_BTN_REMOVE);
    btnEl.classList.add(...ACTIVE_BTN_ADD);
    btnEl.setAttribute('data-speaking', 'true');
  }

  const iconEl = btnEl.querySelector('.material-symbols-outlined');
  if (!iconEl) return;
  if (state === 'loading') {
    iconEl.textContent = 'progress_activity';
    iconEl.classList.add('animate-spin');
  } else {
    iconEl.textContent = 'graphic_eq';
    iconEl.classList.remove('animate-spin');
  }
}

export function stopJapaneseVoice() {
  playSeq += 1;
  if (audioPlayer) {
    try {
      audioPlayer.pause();
      audioPlayer.currentTime = 0;
    } catch {
      // Ignore
    }
  }
  if (typeof window !== 'undefined' && 'speechSynthesis' in window) {
    try {
      window.speechSynthesis.cancel();
    } catch {
      // Ignore
    }
  }
  clearActiveButton();
}

function speakWithSmartBrowserVoice(text, seq, buttonEl) {
  if (!text || typeof window === 'undefined' || !('speechSynthesis' in window)) {
    if (seq === playSeq) clearActiveButton();
    return;
  }

  try {
    window.speechSynthesis.cancel();
    const utter = new SpeechSynthesisUtterance(text);
    utter.lang = 'ja-JP';
    utter.rate = slowMode ? 0.76 : 0.96;
    utter.pitch = 1.0;

    const bestVoice = resolveBestJapaneseVoice();
    if (bestVoice) utter.voice = bestVoice;

    utter.onstart = () => {
      if (seq === playSeq && buttonEl) setActiveButtonState(buttonEl, 'playing');
    };
    utter.onend = () => {
      if (seq === playSeq) clearActiveButton();
    };
    utter.onerror = () => {
      if (seq === playSeq) clearActiveButton();
    };

    if (buttonEl) setActiveButtonState(buttonEl, 'playing');
    window.speechSynthesis.speak(utter);
  } catch {
    if (seq === playSeq) clearActiveButton();
  }
}

function playBlobUrl(blobUrl, cleanText, seq, buttonEl) {
  if (seq !== playSeq) return;

  if (!audioPlayer) {
    audioPlayer = new Audio();
    audioPlayer.preload = 'auto';
  }

  audioPlayer.onplaying = () => {
    if (seq === playSeq && buttonEl) setActiveButtonState(buttonEl, 'playing');
  };
  audioPlayer.onended = () => {
    if (seq === playSeq) clearActiveButton();
  };
  audioPlayer.onerror = () => {
    if (seq !== playSeq) return;
    if (cleanText) {
      speakWithSmartBrowserVoice(cleanText, seq, buttonEl);
    } else {
      clearActiveButton();
    }
  };

  try {
    audioPlayer.src = blobUrl;
    audioPlayer.playbackRate = getPlaybackRate();
    if ('preservesPitch' in audioPlayer) audioPlayer.preservesPitch = true;
    if ('webkitPreservesPitch' in audioPlayer) audioPlayer.webkitPreservesPitch = true;
    if ('mozPreservesPitch' in audioPlayer) audioPlayer.mozPreservesPitch = true;

    const playPromise = audioPlayer.play();
    if (playPromise && typeof playPromise.catch === 'function') {
      playPromise.catch(() => {
        if (seq !== playSeq) return;
        if (cleanText) {
          speakWithSmartBrowserVoice(cleanText, seq, buttonEl);
        } else {
          clearActiveButton();
        }
      });
    }
  } catch {
    if (cleanText) {
      speakWithSmartBrowserVoice(cleanText, seq, buttonEl);
    } else {
      clearActiveButton();
    }
  }
}

/**
 * Play natural Japanese Neural MP3 instantaneously from in-memory Blob cache
 * (or fetch with crisp loading state + Smart Browser Voice fallback).
 *
 * @param {{ audioUrl?: string, text?: string, buttonEl?: HTMLElement|null }} opts
 */
export function speakJapanese({ audioUrl = '', text = '', buttonEl = null } = {}) {
  const cleanUrl = String(audioUrl || '').trim();
  const cleanText = String(text || '').trim();
  if (!cleanUrl && !cleanText) return;

  // Tapping the same currently speaking/loading button stops playback cleanly
  if (buttonEl && activeButton === buttonEl && buttonEl.getAttribute('data-speaking') === 'true') {
    stopJapaneseVoice();
    return;
  }

  stopJapaneseVoice();
  const seq = playSeq;

  if (cleanUrl && typeof Audio !== 'undefined') {
    // 1. Instant path (< 5ms): already cached in RAM as a Blob ObjectURL
    const cachedBlob = blobUrlCache.get(cleanUrl);
    if (cachedBlob) {
      if (buttonEl) setActiveButtonState(buttonEl, 'playing');
      playBlobUrl(cachedBlob, cleanText, seq, buttonEl);
      return;
    }

    // 2. Fetch path: unlock audio element synchronously in user gesture (iOS Safari),
    // show subtle spinner while downloading/synthesizing, then play immediately
    if (!audioPlayer) {
      audioPlayer = new Audio();
      audioPlayer.preload = 'auto';
    }
    if (buttonEl) setActiveButtonState(buttonEl, 'loading');
    fetchAudioAsBlobUrl(cleanUrl, { priority: 'high' }).then((blobUrl) => {
      if (seq !== playSeq) return;
      if (blobUrl) {
        playBlobUrl(blobUrl, cleanText, seq, buttonEl);
      } else if (cleanText) {
        speakWithSmartBrowserVoice(cleanText, seq, buttonEl);
      } else {
        clearActiveButton();
      }
    });
    return;
  }

  speakWithSmartBrowserVoice(cleanText, seq, buttonEl);
}

// Pre-warm browser voice list on load so fallback is always instant
if (typeof window !== 'undefined' && 'speechSynthesis' in window) {
  resolveBestJapaneseVoice();
}
