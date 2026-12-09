const STORAGE_KEY = 'nihongo_drill_sfx_enabled';

let correctAudio = null;
let wrongAudio = null;
let sfxEnabled = true;

try {
  const saved = window.localStorage.getItem(STORAGE_KEY);
  if (saved !== null) {
    sfxEnabled = saved !== '0';
  }
} catch {
  sfxEnabled = true;
}

function createAudio(url, volume = 0.75) {
  if (!url) return null;
  const audio = new Audio(url);
  audio.preload = 'auto';
  audio.volume = volume;
  return audio;
}

function playAudio(audio) {
  if (!sfxEnabled || !audio) return;
  try {
    audio.currentTime = 0;
    const playPromise = audio.play();
    if (playPromise && typeof playPromise.catch === 'function') {
      playPromise.catch(() => {});
    }
  } catch {
    // Ignore playback errors
  }
}

export function initCorrectSound(url) {
  correctAudio = createAudio(url, 0.75);
}

export function initWrongSound(url) {
  wrongAudio = createAudio(url, 0.75);
}

export function initSfx({ correctUrl, wrongUrl } = {}) {
  if (correctUrl) initCorrectSound(correctUrl);
  if (wrongUrl) initWrongSound(wrongUrl);
}

export function isSfxEnabled() {
  return sfxEnabled;
}

export function setSfxEnabled(enabled) {
  sfxEnabled = Boolean(enabled);
  try {
    window.localStorage.setItem(STORAGE_KEY, sfxEnabled ? '1' : '0');
  } catch {
    // Ignore storage restriction in private browsing
  }
  return sfxEnabled;
}

export function toggleSfx() {
  return setSfxEnabled(!sfxEnabled);
}

export function playCorrectSound() {
  playAudio(correctAudio);
}

export function playWrongSound() {
  playAudio(wrongAudio);
}

export function triggerWrongVibration() {
  try {
    if (typeof navigator !== 'undefined' && typeof navigator.vibrate === 'function') {
      navigator.vibrate([45, 35, 45]);
    }
  } catch {
    // Ignore unsupported vibration
  }
}
