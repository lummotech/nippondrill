import {
  initSfx,
  isSfxEnabled,
  playCorrectSound,
  playWrongSound,
  toggleSfx,
  triggerWrongVibration,
} from '../utils/sfx';

const CHIP_ACTIVE =
  'inline-flex items-center justify-center px-2 sm:px-gutter-md py-2 sm:py-gutter-xs min-h-[40px] sm:min-h-[34px] rounded-full bg-light-primary text-light-on-primary transition-colors duration-state-change ease-state-change whitespace-nowrap touch-manipulation';

const CHIP_INACTIVE =
  'inline-flex items-center justify-center px-2 sm:px-gutter-md py-2 sm:py-gutter-xs min-h-[40px] sm:min-h-[34px] rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low/70 transition-colors duration-state-change ease-state-change whitespace-nowrap touch-manipulation';

const OPT_BTN_BASE =
  'word-opt-btn jp-opt-btn relative inline-flex items-center justify-center px-gutter-md py-3.5 sm:py-gutter-md min-h-[54px] sm:min-h-[52px] rounded-lg sm:rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:bg-light-surface-container-low hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.97] transition-all duration-state-change ease-state-change touch-manipulation';

const OPT_BTN_CORRECT =
  'word-opt-btn relative inline-flex items-center justify-center px-gutter-md py-3.5 sm:py-gutter-md min-h-[54px] sm:min-h-[52px] rounded-lg sm:rounded-full border border-success bg-success text-white shadow-sm transition-all duration-state-change ease-state-change touch-manipulation';

const OPT_BTN_ERROR =
  'word-opt-btn relative inline-flex items-center justify-center px-gutter-md py-3.5 sm:py-gutter-md min-h-[54px] sm:min-h-[52px] rounded-lg sm:rounded-full border border-light-error bg-light-error-container text-light-on-error-container opacity-75 cursor-not-allowed transition-all duration-state-change ease-state-change touch-manipulation';

const STAGE_BASE =
  'relative overflow-hidden py-6 sm:py-gutter-xl px-gutter-md sm:px-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col items-center justify-center text-center gap-gutter-sm min-h-[152px] sm:min-h-[200px] transition-colors duration-state-change ease-state-change';

const STAGE_CORRECT =
  'relative overflow-hidden py-6 sm:py-gutter-xl px-gutter-md sm:px-gutter-lg rounded-md bg-success/5 border border-success/50 flex flex-col items-center justify-center text-center gap-gutter-sm min-h-[152px] sm:min-h-[200px] transition-colors duration-state-change ease-state-change';

const STAGE_WRONG =
  'relative overflow-hidden py-6 sm:py-gutter-xl px-gutter-md sm:px-gutter-lg rounded-md bg-light-error-container/30 border border-light-error/60 flex flex-col items-center justify-center text-center gap-gutter-sm min-h-[152px] sm:min-h-[200px] transition-colors duration-state-change ease-state-change';

const FILTER_PANEL_EXPANDED =
  'lg:col-span-4 flex flex-col gap-3 sm:gap-gutter-md lg:gap-gutter-lg p-3.5 sm:p-gutter-md lg:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change';

const FILTER_PANEL_MINIMIZED =
  'lg:col-span-12 max-w-[760px] w-full mx-auto flex flex-col px-3.5 py-2.5 sm:px-gutter-lg sm:py-gutter-md rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change';

const QUIZ_PANEL_SPLIT =
  'lg:col-span-8 flex flex-col gap-3 sm:gap-gutter-lg p-3.5 sm:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change';

const QUIZ_PANEL_FOCUS =
  'lg:col-span-12 max-w-[760px] w-full mx-auto flex flex-col gap-3 sm:gap-gutter-lg p-3.5 sm:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change';

const STREAK_BADGE_IDLE =
  'inline-flex items-center gap-1 font-mono text-[11px] sm:text-mono-sm tabular-nums px-2.5 sm:px-3 py-1 sm:py-gutter-xs rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface-variant whitespace-nowrap transition-colors duration-state-change ease-state-change';

const STREAK_BADGE_ACTIVE =
  'inline-flex items-center gap-1 font-mono text-[11px] sm:text-mono-sm tabular-nums px-2.5 sm:px-3 py-1 sm:py-gutter-xs rounded-full bg-light-secondary-container border border-light-outline-variant text-light-primary whitespace-nowrap transition-colors duration-state-change ease-state-change';

const FEEDBACK_NEUTRAL =
  'font-body text-[13px] leading-[20px] sm:text-body-md text-light-on-surface-variant text-center min-h-[20px] sm:min-h-[24px]';

const FEEDBACK_SUCCESS =
  'font-label text-[13px] leading-[20px] sm:text-label-md text-success text-center min-h-[20px] sm:min-h-[24px]';

const FEEDBACK_ERROR =
  'font-label text-[13px] leading-[20px] sm:text-label-md text-light-error text-center min-h-[20px] sm:min-h-[24px]';

const SCRIPT_LABELS = {
  hiragana: 'Hiragana',
  katakana: 'Katakana',
  both: 'Campur',
};

const LEN_LABELS = {
  all: 'Semua Panjang',
  short: '2 Suku Kata',
  medium: '3+ Suku Kata',
};

let batchEndpoint = '/hiragana-katakana/baca-kata/batch';
let wordScript = 'hiragana';
let wordLength = 'all';
let filterMinimized = false;
let wordQueue = [];
let totalAvailable = 0;
let currentWord = null;
let totalCorrect = 0;
let streak = 0;
let wordSolved = false;
let autoNextTimer = null;
let wrongStageTimer = null;
let requestToken = 0;
let isFetchingPrefetch = false;

function clearTimers() {
  if (autoNextTimer) {
    clearTimeout(autoNextTimer);
    autoNextTimer = null;
  }
  if (wrongStageTimer) {
    clearTimeout(wrongStageTimer);
    wrongStageTimer = null;
  }
}

function restartAnimation(el, className) {
  if (!el) return;
  el.classList.remove(
    'animate-kana-in',
    'animate-kana-correct',
    'animate-kana-shake',
    'animate-score-bump',
    'animate-drill-progress-word'
  );
  void el.offsetWidth;
  el.classList.add(className);
}

function shuffleArray(arr) {
  const copy = [...arr];
  for (let i = copy.length - 1; i > 0; i -= 1) {
    const j = Math.floor(Math.random() * (i + 1));
    [copy[i], copy[j]] = [copy[j], copy[i]];
  }
  return copy;
}

function escapeHtml(text) {
  return String(text)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#39;');
}

function syncSfxButton() {
  const btn = document.querySelector('[data-toggle-sfx]');
  const icon = document.getElementById('sfx-icon');
  const enabled = isSfxEnabled();
  if (btn) {
    btn.setAttribute('aria-pressed', enabled ? 'true' : 'false');
    btn.setAttribute('aria-label', enabled ? 'Matikan efek suara' : 'Aktifkan efek suara');
    btn.setAttribute('title', enabled ? 'Efek suara aktif (klik untuk bisukan)' : 'Efek suara mati (klik untuk aktifkan)');
  }
  if (icon) {
    icon.textContent = enabled ? 'volume_up' : 'volume_off';
  }
}

function updateScoreBadge(animateMode = 'none') {
  const scoreEl = document.getElementById('score-badge');
  if (scoreEl) {
    scoreEl.textContent = `Benar: ${totalCorrect}`;
    if (animateMode === 'bump') restartAnimation(scoreEl, 'animate-score-bump');
  }

  const streakBadge = document.getElementById('streak-badge');
  const streakCount = document.getElementById('streak-count');
  if (streakBadge && streakCount) {
    streakCount.textContent = String(streak);
    streakBadge.className = streak > 0 ? STREAK_BADGE_ACTIVE : STREAK_BADGE_IDLE;
    if (animateMode === 'bump') {
      restartAnimation(streakBadge, 'animate-score-bump');
    } else if (animateMode === 'reset') {
      restartAnimation(streakBadge, 'animate-kana-shake');
    }
  }
}

function updateCompactSummary() {
  const scriptLabel = SCRIPT_LABELS[wordScript] || 'Hiragana';
  const lenLabel = LEN_LABELS[wordLength] || 'Semua Panjang';

  const compactEl = document.getElementById('word-filter-compact-summary');
  if (compactEl) {
    compactEl.textContent = `${scriptLabel} • ${lenLabel}`;
  }

  const poolSummary = document.getElementById('word-pool-summary');
  if (poolSummary) {
    poolSummary.textContent = `${totalAvailable} Kata ${scriptLabel} • ${lenLabel}`;
  }
}

function resetStageVisuals() {
  clearTimers();
  const stageEl = document.getElementById('word-stage');
  const progressBar = document.getElementById('word-progress-bar');
  if (stageEl) {
    stageEl.className = STAGE_BASE;
    stageEl.classList.remove('animate-kana-shake');
  }
  if (progressBar) {
    progressBar.classList.add('hidden');
    progressBar.classList.remove('animate-drill-progress-word');
  }
}

async function fetchBatch(script, len, limit = 30) {
  const params = new URLSearchParams({
    script,
    len,
    limit: String(limit),
  });
  const response = await fetch(`${batchEndpoint}?${params.toString()}`, {
    headers: { Accept: 'application/json' },
  });
  if (!response.ok) {
    throw new Error(`HTTP ${response.status}`);
  }
  return response.json();
}

async function reloadBatchForCurrentFilter() {
  const token = ++requestToken;
  isFetchingPrefetch = false;

  const stageLoader = document.getElementById('word-stage-loader');
  if (stageLoader) stageLoader.classList.remove('hidden');

  const feedbackEl = document.getElementById('word-feedback');
  if (feedbackEl) {
    feedbackEl.textContent = 'Menyiapkan kata...';
    feedbackEl.className = FEEDBACK_NEUTRAL;
  }

  try {
    const data = await fetchBatch(wordScript, wordLength, 30);
    if (token !== requestToken) return;

    totalAvailable = Number(data.total || 0);
    wordQueue = Array.isArray(data.words) ? [...data.words] : [];
    renderNextFromQueue();
  } catch {
    if (token !== requestToken) return;
    if (feedbackEl) {
      feedbackEl.textContent = 'Gagal memuat soal dari server. Coba tekan Acak Kata lagi.';
      feedbackEl.className = FEEDBACK_ERROR;
    }
  } finally {
    if (token === requestToken && stageLoader) {
      stageLoader.classList.add('hidden');
    }
  }
}

async function prefetchMoreIfNeeded() {
  if (isFetchingPrefetch || totalAvailable === 0 || wordQueue.length > 4) return;
  const token = requestToken;
  isFetchingPrefetch = true;
  try {
    const data = await fetchBatch(wordScript, wordLength, 30);
    if (token !== requestToken) return;
    totalAvailable = Number(data.total || totalAvailable);
    if (Array.isArray(data.words) && data.words.length > 0) {
      wordQueue.push(...data.words);
    }
  } catch {
    // Silent retry on next question
  } finally {
    if (token === requestToken) {
      isFetchingPrefetch = false;
    }
  }
}

function renderEmptyState() {
  const displayEl = document.getElementById('word-display');
  const badgeEl = document.getElementById('word-type-badge');
  const optionsEl = document.getElementById('word-options');
  const feedbackEl = document.getElementById('word-feedback');

  currentWord = null;
  if (displayEl) displayEl.textContent = '？';
  if (badgeEl) badgeEl.textContent = 'Belum ada kata';
  if (optionsEl) optionsEl.innerHTML = '';
  if (feedbackEl) {
    feedbackEl.textContent = 'Belum ada kata untuk filter ini di database.';
    feedbackEl.className = FEEDBACK_NEUTRAL;
  }
}

function renderNextFromQueue() {
  resetStageVisuals();
  updateCompactSummary();

  const displayEl = document.getElementById('word-display');
  const badgeEl = document.getElementById('word-type-badge');
  const optionsEl = document.getElementById('word-options');
  const feedbackEl = document.getElementById('word-feedback');

  wordSolved = false;

  if (totalAvailable === 0) {
    renderEmptyState();
    return;
  }

  if (wordQueue.length === 0) {
    reloadBatchForCurrentFilter();
    return;
  }

  // Avoid repeating the exact same word back-to-back when multiple exist
  let pickedIndex = 0;
  if (currentWord && wordQueue.length > 1 && wordQueue[0].word === currentWord.word) {
    pickedIndex = 1;
  }
  const [picked] = wordQueue.splice(pickedIndex, 1);
  currentWord = picked;

  if (displayEl) {
    displayEl.textContent = picked.word;
    restartAnimation(displayEl, 'animate-kana-in');
  }
  if (badgeEl) {
    badgeEl.textContent = `${picked.script === 'hiragana' ? 'Hiragana' : 'Katakana'} • ${picked.lenLabel}`;
  }

  const distractors = Array.isArray(picked.distractors) ? picked.distractors.slice(0, 3) : [];
  const choices = shuffleArray([picked.romaji, ...distractors]);

  if (optionsEl) {
    optionsEl.innerHTML = choices
      .map((choice, index) => {
        const safeChoice = escapeHtml(choice);
        return `
          <button type="button" data-word-choice="${safeChoice}" data-option-index="${index + 1}" class="${OPT_BTN_BASE}">
            <span class="hidden md:inline-flex items-center justify-center w-5 h-5 rounded-full bg-light-surface-container-low border border-light-outline-variant font-mono text-[11px] text-light-on-surface-variant absolute left-3" aria-hidden="true">${index + 1}</span>
            <span class="font-label text-[15px] leading-6 sm:text-label-lg" data-design-text-token="label-lg">${safeChoice}</span>
          </button>
        `;
      })
      .join('');
  }

  if (feedbackEl) {
    feedbackEl.textContent = 'Pilih bacaan romaji yang tepat untuk kata di atas!';
    feedbackEl.className = FEEDBACK_NEUTRAL;
  }

  prefetchMoreIfNeeded();
}

export function setWordFilterMinimized(minimized) {
  filterMinimized = Boolean(minimized);

  const filterPanel = document.getElementById('word-filter-panel');
  const quizPanel = document.getElementById('word-quiz-panel');
  const filterBody = document.getElementById('word-filter-body');
  const filterSubtitle = document.getElementById('word-filter-subtitle');
  const compactSummary = document.getElementById('word-filter-compact-summary');
  const toggleBtn = document.querySelector('[data-toggle-word-filter]');
  const toggleLabel = document.getElementById('word-filter-toggle-label');
  const toggleIcon = document.getElementById('word-filter-toggle-icon');

  if (filterPanel) {
    filterPanel.className = filterMinimized ? FILTER_PANEL_MINIMIZED : FILTER_PANEL_EXPANDED;
  }
  if (quizPanel) {
    quizPanel.className = filterMinimized ? QUIZ_PANEL_FOCUS : QUIZ_PANEL_SPLIT;
  }
  if (filterBody) {
    filterBody.className = filterMinimized
      ? 'hidden flex-col gap-3 sm:gap-gutter-md lg:gap-gutter-lg pt-1 lg:pt-0'
      : 'flex flex-col gap-3 sm:gap-gutter-md lg:gap-gutter-lg pt-1 lg:pt-0';
  }
  if (filterSubtitle) {
    filterSubtitle.className = filterMinimized
      ? 'hidden font-body text-body-md text-light-on-surface-variant text-pretty'
      : 'font-body text-body-md text-light-on-surface-variant text-pretty';
  }
  if (compactSummary) {
    compactSummary.className = filterMinimized
      ? 'font-mono text-[11px] sm:text-mono-sm text-light-primary truncate'
      : 'hidden font-mono text-[11px] sm:text-mono-sm text-light-primary truncate';
  }
  if (toggleBtn) {
    toggleBtn.setAttribute('aria-expanded', filterMinimized ? 'false' : 'true');
  }
  if (toggleLabel) {
    toggleLabel.textContent = filterMinimized ? 'Atur' : 'Perkecil';
  }
  if (toggleIcon) {
    toggleIcon.className = filterMinimized
      ? 'material-symbols-outlined text-[18px] rotate-180 transition-transform duration-state-change ease-state-change'
      : 'material-symbols-outlined text-[18px] transition-transform duration-state-change ease-state-change';
  }

  updateCompactSummary();
}

export function setWordScript(script) {
  wordScript = script;
  document.querySelectorAll('.word-script-btn').forEach((btn) => {
    const active = btn.getAttribute('data-word-script') === script;
    btn.setAttribute('aria-checked', active ? 'true' : 'false');
    btn.className = `word-script-btn ${active ? CHIP_ACTIVE : CHIP_INACTIVE}`;
  });
  reloadBatchForCurrentFilter();
}

export function setWordLength(len) {
  wordLength = len;
  document.querySelectorAll('.word-len-btn').forEach((btn) => {
    const active = btn.getAttribute('data-word-len') === len;
    btn.setAttribute('aria-checked', active ? 'true' : 'false');
    btn.className = `word-len-btn ${active ? CHIP_ACTIVE : CHIP_INACTIVE}`;
  });
  reloadBatchForCurrentFilter();
}

export function nextWordQuestion() {
  renderNextFromQueue();
}

export function checkWordAnswer(btn, chosen) {
  if (!currentWord || wordSolved || btn.disabled) return;

  const feedbackEl = document.getElementById('word-feedback');
  const displayEl = document.getElementById('word-display');
  const stageEl = document.getElementById('word-stage');
  const progressBar = document.getElementById('word-progress-bar');

  if (chosen === currentWord.romaji) {
    wordSolved = true;
    totalCorrect += 1;
    streak += 1;
    playCorrectSound();
    updateScoreBadge('bump');

    document.querySelectorAll('.word-opt-btn').forEach((b) => {
      b.disabled = true;
      if (b !== btn && !b.classList.contains('opacity-75')) {
        b.classList.add('opacity-50');
      }
    });

    btn.className = OPT_BTN_CORRECT;
    if (stageEl) stageEl.className = STAGE_CORRECT;
    if (displayEl) restartAnimation(displayEl, 'animate-kana-correct');

    if (progressBar) {
      progressBar.classList.remove('hidden');
      restartAnimation(progressBar, 'animate-drill-progress-word');
    }

    if (feedbackEl) {
      const streakText = streak >= 3 ? ` 🔥 ${streak}x beruntun!` : '';
      feedbackEl.textContent = `Benar! ${currentWord.word} dibaca "${currentWord.romaji}" (${currentWord.meaning})${streakText}`;
      feedbackEl.className = FEEDBACK_SUCCESS;
    }

    clearTimers();
    autoNextTimer = setTimeout(() => {
      renderNextFromQueue();
    }, 1100);
  } else {
    const hadStreak = streak > 0;
    streak = 0;
    playWrongSound();
    triggerWrongVibration();
    updateScoreBadge(hadStreak ? 'reset' : 'none');

    btn.disabled = true;
    btn.className = OPT_BTN_ERROR;
    restartAnimation(btn, 'animate-kana-shake');

    if (stageEl) {
      stageEl.className = STAGE_WRONG;
      restartAnimation(stageEl, 'animate-kana-shake');
      if (wrongStageTimer) clearTimeout(wrongStageTimer);
      wrongStageTimer = setTimeout(() => {
        if (!wordSolved && stageEl) {
          stageEl.className = STAGE_BASE;
        }
      }, 320);
    }

    if (feedbackEl) {
      feedbackEl.textContent = hadStreak
        ? 'Belum tepat! Streak kembali ke 0. Coba baca lagi per suku kata.'
        : 'Belum tepat! Coba baca lagi pelan-pelan per suku kata.';
      feedbackEl.className = FEEDBACK_ERROR;
    }
  }
}

export function initBacaKataPage() {
  const workspace = document.getElementById('baca-kata-workspace');
  if (workspace) {
    if (workspace.dataset.batchUrl) {
      batchEndpoint = workspace.dataset.batchUrl;
    }
    initSfx({
      correctUrl: workspace.dataset.correctSound,
      wrongUrl: workspace.dataset.wrongSound,
    });
  }
  syncSfxButton();

  // Load initial SSR batch (zero extra HTTP requests on first render)
  const initialScriptEl = document.getElementById('baca-kata-initial-batch');
  if (initialScriptEl) {
    try {
      const parsed = JSON.parse(initialScriptEl.textContent || '{}');
      totalAvailable = Number(parsed.total || 0);
      wordQueue = Array.isArray(parsed.words) ? [...parsed.words] : [];
    } catch {
      totalAvailable = 0;
      wordQueue = [];
    }
  }

  // Auto-minimize settings panel on mobile/tablet so the game fits in 1 screen
  setWordFilterMinimized(window.innerWidth < 1024);

  document.addEventListener('click', (event) => {
    const sfxBtn = event.target.closest('[data-toggle-sfx]');
    if (sfxBtn) {
      toggleSfx();
      syncSfxButton();
      return;
    }

    const toggleBtn = event.target.closest('[data-toggle-word-filter]');
    if (toggleBtn) {
      setWordFilterMinimized(!filterMinimized);
      return;
    }

    const scriptBtn = event.target.closest('.word-script-btn[data-word-script]');
    if (scriptBtn) {
      setWordScript(scriptBtn.getAttribute('data-word-script'));
      return;
    }

    const lenBtn = event.target.closest('.word-len-btn[data-word-len]');
    if (lenBtn) {
      setWordLength(lenBtn.getAttribute('data-word-len'));
      return;
    }

    const nextBtn = event.target.closest('[data-next-word]');
    if (nextBtn) {
      nextWordQuestion();
      return;
    }

    const choiceBtn = event.target.closest('[data-word-choice]');
    if (choiceBtn) {
      checkWordAnswer(choiceBtn, choiceBtn.getAttribute('data-word-choice'));
    }
  });

  document.addEventListener('keydown', (event) => {
    const tag = event.target?.tagName;
    if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT') return;

    if (event.key >= '1' && event.key <= '4') {
      const btn = document.querySelector(`.word-opt-btn[data-option-index="${event.key}"]`);
      if (btn && !btn.disabled) {
        event.preventDefault();
        checkWordAnswer(btn, btn.getAttribute('data-word-choice'));
      }
      return;
    }

    if (event.code === 'Space' || event.key === 'ArrowRight') {
      if (tag === 'BUTTON' || tag === 'A') return;
      event.preventDefault();
      nextWordQuestion();
    }
  });

  if (wordQueue.length > 0) {
    renderNextFromQueue();
  } else {
    reloadBatchForCurrentFilter();
  }

  Object.assign(window, {
    setWordScript,
    setWordLength,
    setWordFilterMinimized,
    nextWordQuestion,
    checkWordAnswer,
  });
}
