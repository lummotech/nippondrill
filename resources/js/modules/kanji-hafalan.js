import {
  initSfx,
  isSfxEnabled,
  playCorrectSound,
  playWrongSound,
  toggleSfx,
  triggerWrongVibration,
} from '../utils/sfx';

const CHIP_ACTIVE =
  'inline-flex items-center justify-center gap-1 px-1.5 xs:px-2 py-2 min-h-[38px] rounded-full bg-light-primary text-light-on-primary transition-colors duration-state-change ease-state-change whitespace-nowrap touch-manipulation';

const CHIP_INACTIVE =
  'inline-flex items-center justify-center gap-1 px-1.5 xs:px-2 py-2 min-h-[38px] rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low/70 transition-colors duration-state-change ease-state-change whitespace-nowrap touch-manipulation';

const OPT_BTN_BASE =
  'kanji-opt-btn jp-opt-btn relative inline-flex flex-col items-center justify-center px-2.5 sm:px-gutter-md py-2.5 sm:py-gutter-md min-h-[54px] sm:min-h-[60px] rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:bg-light-surface-container-low hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.97] transition-all duration-state-change ease-state-change text-center touch-manipulation';

const OPT_BTN_CORRECT =
  'kanji-opt-btn relative inline-flex flex-col items-center justify-center px-2.5 sm:px-gutter-md py-2.5 sm:py-gutter-md min-h-[54px] sm:min-h-[60px] rounded-lg border border-success bg-success text-white shadow-sm transition-all duration-state-change ease-state-change text-center touch-manipulation';

const OPT_BTN_ERROR =
  'kanji-opt-btn relative inline-flex flex-col items-center justify-center px-2.5 sm:px-gutter-md py-2.5 sm:py-gutter-md min-h-[54px] sm:min-h-[60px] rounded-lg border border-light-error bg-light-error-container text-light-on-error-container opacity-75 cursor-not-allowed transition-all duration-state-change ease-state-change text-center touch-manipulation';

const STAGE_BASE =
  'relative overflow-hidden py-4 sm:py-gutter-xl px-3 sm:px-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col items-center justify-center text-center gap-2 sm:gap-gutter-sm min-h-[156px] sm:min-h-[224px] transition-colors duration-state-change ease-state-change';

const STAGE_CORRECT =
  'relative overflow-hidden py-4 sm:py-gutter-xl px-3 sm:px-gutter-lg rounded-md bg-success/5 border border-success/50 flex flex-col items-center justify-center text-center gap-2 sm:gap-gutter-sm min-h-[156px] sm:min-h-[224px] transition-colors duration-state-change ease-state-change';

const STAGE_WRONG =
  'relative overflow-hidden py-4 sm:py-gutter-xl px-3 sm:px-gutter-lg rounded-md bg-light-error-container/30 border border-light-error/60 flex flex-col items-center justify-center text-center gap-2 sm:gap-gutter-sm min-h-[156px] sm:min-h-[224px] transition-colors duration-state-change ease-state-change';

const FILTER_PANEL_EXPANDED =
  'lg:col-span-4 flex flex-col gap-3 sm:gap-gutter-md p-3.5 sm:p-gutter-md lg:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change';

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
  'font-body text-[13px] leading-[20px] sm:text-body-md text-light-on-surface-variant text-center min-h-[22px] sm:min-h-[24px]';

const FEEDBACK_SUCCESS =
  'font-label text-[13px] leading-[20px] sm:text-label-md text-success text-center min-h-[22px] sm:min-h-[24px]';

const FEEDBACK_ERROR =
  'font-label text-[13px] leading-[20px] sm:text-label-md text-light-error text-center min-h-[22px] sm:min-h-[24px]';

const DIFF_LABELS = {
  all: 'Semua Kesulitan',
  easy: 'Mudah (1–6)',
  medium: 'Menengah (7–12)',
  hard: 'Sulit (13+)',
};

const MODE_LABELS = {
  reading: 'Tebak Romaji',
  meaning: 'Tebak Arti',
  kanji: 'Tebak Kanji',
};

const MODE_HEADINGS = {
  reading: 'Tebak Bacaan Romaji',
  meaning: 'Tebak Arti Kanji',
  kanji: 'Pilih Kanji yang Tepat',
};

let batchEndpoint = '/kanji/hafalan/batch';
let activeLevel = 'N5';
let activeDifficulty = 'all';
let activeMode = 'reading';
let showKanaAid = false;
let filterMinimized = false;

let questionQueue = [];
let totalAvailable = 0;
let currentItem = null;
let totalCorrect = 0;
let streak = 0;
let solved = false;
let autoNextTimer = null;
let wrongStageTimer = null;
let requestToken = 0;
let isFetchingPrefetch = false;

function formatNumber(n) {
  return new Intl.NumberFormat('id-ID').format(Number(n) || 0);
}

function escapeHtml(text) {
  return String(text ?? '')
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#39;');
}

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
    'animate-meaning-reveal',
    'animate-drill-progress-word',
    'animate-drill-progress-kanji'
  );
  void el.offsetWidth;
  el.classList.add(className);
}

function syncSfxButton() {
  const btn = document.querySelector('[data-toggle-sfx]');
  const icon = document.getElementById('sfx-icon');
  const enabled = isSfxEnabled();
  if (btn) {
    btn.setAttribute('aria-pressed', enabled ? 'true' : 'false');
    btn.setAttribute('aria-label', enabled ? 'Matikan efek suara' : 'Aktifkan efek suara');
    btn.setAttribute(
      'title',
      enabled ? 'Efek suara aktif (klik untuk bisukan)' : 'Efek suara mati (klik untuk aktifkan)'
    );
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

function updateSummaries() {
  const lvlLabel = activeLevel === 'all' ? 'N5–N1' : activeLevel;
  const diffLabel = DIFF_LABELS[activeDifficulty] || 'Semua Kesulitan';
  const modeLabel = MODE_LABELS[activeMode] || 'Tebak Arti';

  const compactEl = document.getElementById('kanji-filter-compact-summary');
  if (compactEl) {
    compactEl.textContent = `${lvlLabel} • ${diffLabel} • ${modeLabel}`;
  }

  const poolSummary = document.getElementById('kanji-pool-summary');
  if (poolSummary) {
    poolSummary.textContent = `${formatNumber(totalAvailable)} Kanji ${lvlLabel} • ${diffLabel}`;
  }

  const heading = document.getElementById('kanji-quiz-heading');
  if (heading) {
    heading.textContent = MODE_HEADINGS[activeMode] || 'Tebak Arti Kanji';
  }
}

function syncFilterButtons() {
  document.querySelectorAll('.drill-level-btn[data-drill-level]').forEach((btn) => {
    const isSel = btn.dataset.drillLevel === activeLevel;
    btn.setAttribute('aria-checked', isSel ? 'true' : 'false');
    btn.className = `drill-level-btn ${isSel ? CHIP_ACTIVE : CHIP_INACTIVE}`;
  });

  document.querySelectorAll('.drill-diff-btn[data-drill-difficulty]').forEach((btn) => {
    const isSel = btn.dataset.drillDifficulty === activeDifficulty;
    btn.setAttribute('aria-checked', isSel ? 'true' : 'false');
    btn.className = `drill-diff-btn ${isSel ? CHIP_ACTIVE : CHIP_INACTIVE}`;
  });

  document.querySelectorAll('.drill-mode-btn[data-drill-mode]').forEach((btn) => {
    const isSel = btn.dataset.drillMode === activeMode;
    btn.setAttribute('aria-checked', isSel ? 'true' : 'false');
    btn.className = `drill-mode-btn ${isSel ? CHIP_ACTIVE : CHIP_INACTIVE}`;
  });

  const kanaBtn = document.querySelector('[data-toggle-kana]');
  const kanaLabel = document.getElementById('kana-toggle-label');
  if (kanaBtn) {
    kanaBtn.setAttribute('aria-pressed', showKanaAid ? 'true' : 'false');
    kanaBtn.className = showKanaAid
      ? 'inline-flex items-center justify-center px-3 py-1.5 min-h-[34px] rounded-full border border-light-primary bg-light-surface-container text-light-primary hover:bg-light-surface-container-high active:scale-[0.97] font-label text-[12px] transition-all touch-manipulation shrink-0'
      : 'inline-flex items-center justify-center px-3 py-1.5 min-h-[34px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:border-light-primary hover:text-light-primary active:scale-[0.97] font-label text-[12px] transition-all touch-manipulation shrink-0';
  }
  if (kanaLabel) {
    kanaLabel.textContent = showKanaAid ? 'Aktif' : 'Mati';
  }
}

function applyFilterPanelState(minimized) {
  filterMinimized = Boolean(minimized);

  const filterPanel = document.getElementById('kanji-filter-panel');
  const quizPanel = document.getElementById('kanji-quiz-panel');
  const filterBody = document.getElementById('kanji-filter-body');
  const subtitle = document.getElementById('kanji-filter-subtitle');
  const compactSummary = document.getElementById('kanji-filter-compact-summary');
  const toggleBtn = document.querySelector('[data-toggle-kanji-filter]');
  const toggleLabel = document.getElementById('kanji-filter-toggle-label');
  const toggleIcon = document.getElementById('kanji-filter-toggle-icon');

  if (filterPanel) {
    filterPanel.className = filterMinimized ? FILTER_PANEL_MINIMIZED : FILTER_PANEL_EXPANDED;
  }
  if (quizPanel) {
    quizPanel.className = filterMinimized ? QUIZ_PANEL_FOCUS : QUIZ_PANEL_SPLIT;
  }
  if (filterBody) {
    filterBody.className = filterMinimized
      ? 'hidden flex-col gap-3 sm:gap-gutter-md pt-1'
      : 'flex flex-col gap-3 sm:gap-gutter-md pt-1 lg:pt-0';
  }
  if (subtitle) {
    subtitle.className = filterMinimized
      ? 'hidden font-body text-body-md text-light-on-surface-variant text-pretty'
      : 'hidden lg:block font-body text-body-md text-light-on-surface-variant text-pretty';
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
    toggleLabel.textContent = filterMinimized ? 'Atur' : 'Tutup';
  }
  if (toggleIcon) {
    toggleIcon.className = filterMinimized
      ? 'material-symbols-outlined text-[18px] rotate-180 transition-transform duration-state-change ease-state-change'
      : 'material-symbols-outlined text-[18px] rotate-0 transition-transform duration-state-change ease-state-change';
  }
}

function resetStageVisuals() {
  clearTimers();
  const stageEl = document.getElementById('kanji-stage');
  const progressBar = document.getElementById('kanji-progress-bar');
  const revealCard = document.getElementById('kanji-meaning-reveal');
  const metaBadge = document.getElementById('kanji-meta-badge');
  if (stageEl) {
    stageEl.className = STAGE_BASE;
    stageEl.classList.remove('animate-kana-shake');
  }
  if (progressBar) {
    progressBar.classList.add('hidden');
    progressBar.classList.remove('animate-drill-progress-word', 'animate-drill-progress-kanji');
  }
  if (revealCard) {
    revealCard.classList.add('hidden');
    revealCard.classList.remove('animate-meaning-reveal');
  }
  if (metaBadge) {
    metaBadge.classList.remove('hidden');
  }
}

function buildReadingSummary(item, includeKana = true) {
  const parts = [];
  if (item.on && item.on !== '—') {
    const shortOn = item.on.split('・').slice(0, 2).join('・');
    const shortOnR = item.on_romaji ? item.on_romaji.split(' · ').slice(0, 2).join(' · ') : '';
    parts.push(includeKana && shortOnR ? `On: ${shortOn} (${shortOnR})` : `On: ${shortOnR || shortOn}`);
  }
  if (item.kun && item.kun !== '—') {
    const shortKun = item.kun.split('・').slice(0, 2).join('・');
    const shortKunR = item.kun_romaji ? item.kun_romaji.split(' · ').slice(0, 2).join(' · ') : '';
    parts.push(includeKana && shortKunR ? `Kun: ${shortKun} (${shortKunR})` : `Kun: ${shortKunR || shortKun}`);
  }
  return parts.join(' • ');
}

function renderOptionButtons(item) {
  const optionsEl = document.getElementById('kanji-options');
  if (!optionsEl || !item) return;

  const isKanjiMode = activeMode === 'kanji';
  const isReadingMode = activeMode === 'reading';

  optionsEl.innerHTML = (item.options || [])
    .map((opt, idx) => {
      const labelClass = isKanjiMode
        ? 'font-headline text-[28px] leading-8'
        : 'font-label text-[14px] xs:text-[15px] leading-snug sm:text-label-lg text-balance';
      const langAttr = isKanjiMode ? ' lang="ja"' : '';
      const subHtml =
        isReadingMode && showKanaAid && opt.sub
          ? `<span lang="ja" class="opt-sub font-mono text-[11px] text-light-outline mt-0.5">${escapeHtml(opt.sub)}</span>`
          : '';

      return `
        <button type="button" data-kanji-choice="${escapeHtml(opt.value)}" data-option-index="${idx + 1}" class="${OPT_BTN_BASE}">
          <span class="hidden md:inline-flex items-center justify-center w-5 h-5 rounded-full bg-light-surface-container-low border border-light-outline-variant font-mono text-[11px] text-light-on-surface-variant absolute left-3" aria-hidden="true">${idx + 1}</span>
          <span class="${labelClass}"${langAttr}>${escapeHtml(opt.label)}</span>
          ${subHtml}
        </button>
      `;
    })
    .join('');
}

function renderPromptForItem(item) {
  const displayEl = document.getElementById('kanji-display');
  const subEl = document.getElementById('kanji-prompt-sub');
  const metaEl = document.getElementById('kanji-meta-badge');
  const feedbackEl = document.getElementById('kanji-feedback');

  if (displayEl) {
    if (activeMode === 'kanji') {
      displayEl.setAttribute('lang', 'id');
      displayEl.className =
        'font-display text-[22px] leading-[30px] xs:text-[26px] xs:leading-[34px] sm:text-[34px] sm:leading-[44px] text-light-primary select-none text-balance';
      displayEl.textContent = item.meaning;
    } else {
      displayEl.setAttribute('lang', 'ja');
      displayEl.className =
        'font-display text-[52px] leading-[60px] xs:text-[60px] xs:leading-[68px] sm:text-[82px] sm:leading-[90px] text-light-primary select-none';
      displayEl.textContent = item.k;
    }
    restartAnimation(displayEl, 'animate-kana-in');
  }

  if (subEl) {
    if (activeMode === 'kanji') {
      const clue = buildReadingSummary(item, showKanaAid);
      subEl.textContent = clue;
      subEl.classList.toggle('hidden', !clue);
    } else {
      subEl.textContent = '';
      subEl.classList.add('hidden');
    }
  }

  if (metaEl) {
    const strokesPart = item.strokes ? ` • ${item.strokes} Goresan` : '';
    metaEl.textContent = `${item.level}${strokesPart}`;
  }

  if (feedbackEl) {
    feedbackEl.className = FEEDBACK_NEUTRAL;
    if (activeMode === 'reading') {
      feedbackEl.textContent = 'Pilih bacaan romaji yang tepat untuk kanji di atas!';
    } else if (activeMode === 'kanji') {
      feedbackEl.textContent = 'Pilih karakter Kanji yang sesuai dengan arti di atas!';
    } else {
      feedbackEl.textContent = 'Pilih arti bahasa Indonesia yang tepat untuk kanji di atas!';
    }
  }

  renderOptionButtons(item);
}

async function fetchBatch(level, difficulty, mode, limit = 30) {
  const params = new URLSearchParams({
    level,
    difficulty,
    mode,
    limit: String(limit),
  });
  const response = await fetch(`${batchEndpoint}?${params.toString()}`, {
    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
  });
  if (!response.ok) {
    throw new Error(`HTTP ${response.status}`);
  }
  return response.json();
}

async function prefetchMoreIfNeeded() {
  if (isFetchingPrefetch || totalAvailable === 0 || questionQueue.length > 4) return;
  const token = requestToken;
  isFetchingPrefetch = true;
  try {
    const data = await fetchBatch(activeLevel, activeDifficulty, activeMode, 30);
    if (token !== requestToken) return;
    totalAvailable = Number(data.total || totalAvailable);
    if (Array.isArray(data.items) && data.items.length > 0) {
      questionQueue.push(...data.items);
    }
  } catch {
    // Silent retry next turn
  } finally {
    if (token === requestToken) {
      isFetchingPrefetch = false;
    }
  }
}

function renderNextFromQueue() {
  resetStageVisuals();
  solved = false;

  if (questionQueue.length === 0) {
    currentItem = null;
    updateSummaries();
    const displayEl = document.getElementById('kanji-display');
    const subEl = document.getElementById('kanji-prompt-sub');
    const optionsEl = document.getElementById('kanji-options');
    const feedbackEl = document.getElementById('kanji-feedback');

    if (displayEl) {
      displayEl.className = 'font-headline text-title-lg text-light-on-surface-variant';
      displayEl.textContent = 'Tidak ada kanji untuk kombinasi filter ini';
    }
    if (subEl) subEl.classList.add('hidden');
    if (optionsEl) optionsEl.innerHTML = '';
    if (feedbackEl) {
      feedbackEl.className = FEEDBACK_NEUTRAL;
      feedbackEl.textContent = 'Coba ubah kategori Level JLPT atau Tingkat Kesulitan Goresan.';
    }
    return;
  }

  // Avoid immediately repeating the exact same Kanji
  if (currentItem && questionQueue.length > 1 && questionQueue[0].k === currentItem.k) {
    questionQueue.push(questionQueue.shift());
  }

  currentItem = questionQueue.shift();
  updateSummaries();
  renderPromptForItem(currentItem);
  prefetchMoreIfNeeded();
}

async function reloadBatchForCurrentFilter() {
  const token = ++requestToken;
  isFetchingPrefetch = false;
  resetStageVisuals();
  syncFilterButtons();
  updateSummaries();

  const stageLoader = document.getElementById('kanji-stage-loader');
  if (stageLoader) stageLoader.classList.remove('hidden');

  const feedbackEl = document.getElementById('kanji-feedback');
  if (feedbackEl) {
    feedbackEl.className = FEEDBACK_NEUTRAL;
    feedbackEl.textContent = 'Menyiapkan soal kanji sesuai pilihanmu...';
  }

  try {
    const data = await fetchBatch(activeLevel, activeDifficulty, activeMode, 30);
    if (token !== requestToken) return;

    totalAvailable = Number(data.total || 0);
    questionQueue = Array.isArray(data.items) ? [...data.items] : [];
    renderNextFromQueue();
  } catch {
    if (token !== requestToken) return;
    if (feedbackEl) {
      feedbackEl.className = FEEDBACK_ERROR;
      feedbackEl.textContent = 'Gagal memuat soal kanji. Coba tekan Acak Kanji lagi.';
    }
  } finally {
    if (token === requestToken && stageLoader) {
      stageLoader.classList.add('hidden');
    }
  }
}

function handleChoice(btn) {
  if (!currentItem || solved || btn.disabled) return;

  const chosen = btn.dataset.kanjiChoice || '';
  const isCorrect = chosen === currentItem.answer;
  const stageEl = document.getElementById('kanji-stage');
  const displayEl = document.getElementById('kanji-display');
  const feedbackEl = document.getElementById('kanji-feedback');
  const progressBar = document.getElementById('kanji-progress-bar');

  if (isCorrect) {
    solved = true;
    totalCorrect += 1;
    streak += 1;
    playCorrectSound();
    updateScoreBadge('bump');

    btn.className = OPT_BTN_CORRECT;
    btn.querySelectorAll('.opt-sub').forEach((sub) => {
      sub.classList.remove('text-light-outline');
      sub.classList.add('text-white/90');
    });

    document.querySelectorAll('.kanji-opt-btn').forEach((b) => {
      b.disabled = true;
    });

    if (stageEl) stageEl.className = STAGE_CORRECT;
    if (displayEl) restartAnimation(displayEl, 'animate-kana-correct');

    // Animated Indonesian Meaning Reveal inside stage
    const metaBadge = document.getElementById('kanji-meta-badge');
    const revealCard = document.getElementById('kanji-meaning-reveal');
    const revealText = document.getElementById('kanji-meaning-reveal-text');
    const revealReading = document.getElementById('kanji-meaning-reveal-reading');
    const readingInfo = buildReadingSummary(currentItem, true);

    if (metaBadge) metaBadge.classList.add('hidden');
    if (revealText) {
      revealText.textContent =
        activeMode === 'kanji'
          ? `${currentItem.k} — ${currentItem.meaning}`
          : currentItem.meaning;
    }
    if (revealReading) {
      revealReading.textContent = readingInfo;
      revealReading.classList.toggle('hidden', !readingInfo);
    }
    if (revealCard) {
      revealCard.classList.remove('hidden');
      restartAnimation(revealCard, 'animate-meaning-reveal');
    }

    if (feedbackEl) {
      feedbackEl.className = FEEDBACK_SUCCESS;
      feedbackEl.textContent = `Benar! "${currentItem.k}" berarti ${currentItem.meaning}.`;
    }

    if (progressBar) {
      progressBar.classList.remove('hidden');
      restartAnimation(progressBar, 'animate-drill-progress-kanji');
    }

    autoNextTimer = setTimeout(() => {
      renderNextFromQueue();
    }, 1700);
  } else {
    playWrongSound();
    triggerWrongVibration();

    const hadStreak = streak > 0;
    streak = 0;
    updateScoreBadge(hadStreak ? 'reset' : 'none');

    btn.disabled = true;
    btn.className = OPT_BTN_ERROR;
    restartAnimation(btn, 'animate-kana-shake');

    if (stageEl) {
      stageEl.className = STAGE_WRONG;
      restartAnimation(stageEl, 'animate-kana-shake');
      if (wrongStageTimer) clearTimeout(wrongStageTimer);
      wrongStageTimer = setTimeout(() => {
        if (!solved && stageEl) stageEl.className = STAGE_BASE;
      }, 420);
    }

    if (feedbackEl) {
      feedbackEl.className = FEEDBACK_ERROR;
      feedbackEl.textContent = 'Belum tepat, coba pilih jawaban lainnya!';
    }
  }
}

export function initKanjiHafalanPage() {
  const workspace = document.getElementById('kanji-hafalan-workspace');
  if (!workspace) return;

  batchEndpoint = workspace.dataset.batchUrl || '/kanji/hafalan/batch';
  activeLevel = workspace.dataset.initialLevel || 'N5';
  activeDifficulty = workspace.dataset.initialDifficulty || 'all';
  activeMode = workspace.dataset.initialMode || 'reading';

  initSfx({
    correctUrl: workspace.dataset.correctSound || '/sounds/correct.mp3',
    wrongUrl: workspace.dataset.wrongSound || '/sounds/wrong.mp3',
  });
  syncSfxButton();

  // Auto-minimize settings on mobile/tablet so the whole drill fits in 1 screen
  applyFilterPanelState(window.innerWidth < 1024);

  // Hydrate initial SSR batch
  const initialScript = document.getElementById('kanji-hafalan-initial-batch');
  if (initialScript) {
    try {
      const data = JSON.parse(initialScript.textContent || '{}');
      totalAvailable = Number(data.total || 0);
      questionQueue = Array.isArray(data.items) ? [...data.items] : [];
    } catch {
      questionQueue = [];
    }
  }

  syncFilterButtons();
  updateScoreBadge('none');

  if (questionQueue.length > 0) {
    renderNextFromQueue();
  } else {
    reloadBatchForCurrentFilter();
  }

  // Click delegation
  document.addEventListener('click', (event) => {
    if (event.target.closest('[data-toggle-sfx]')) {
      toggleSfx();
      syncSfxButton();
      return;
    }

    if (event.target.closest('[data-toggle-kanji-filter]')) {
      applyFilterPanelState(!filterMinimized);
      return;
    }

    const levelBtn = event.target.closest('.drill-level-btn[data-drill-level]');
    if (levelBtn) {
      const next = levelBtn.dataset.drillLevel;
      if (next && next !== activeLevel) {
        activeLevel = next;
        reloadBatchForCurrentFilter();
      }
      return;
    }

    const diffBtn = event.target.closest('.drill-diff-btn[data-drill-difficulty]');
    if (diffBtn) {
      const next = diffBtn.dataset.drillDifficulty;
      if (next && next !== activeDifficulty) {
        activeDifficulty = next;
        reloadBatchForCurrentFilter();
      }
      return;
    }

    const modeBtn = event.target.closest('.drill-mode-btn[data-drill-mode]');
    if (modeBtn) {
      const next = modeBtn.dataset.drillMode;
      if (next && next !== activeMode) {
        activeMode = next;
        reloadBatchForCurrentFilter();
      }
      return;
    }

    if (event.target.closest('[data-toggle-kana]')) {
      showKanaAid = !showKanaAid;
      syncFilterButtons();
      if (currentItem && !solved) {
        renderPromptForItem(currentItem);
      }
      return;
    }

    if (event.target.closest('[data-next-kanji]')) {
      if (questionQueue.length === 0) {
        reloadBatchForCurrentFilter();
      } else {
        renderNextFromQueue();
      }
      return;
    }

    const optBtn = event.target.closest('.kanji-opt-btn[data-kanji-choice]');
    if (optBtn) {
      handleChoice(optBtn);
    }
  });

  // Keyboard shortcuts (1-4 & Space / ArrowRight)
  document.addEventListener('keydown', (event) => {
    const tag = (event.target?.tagName || '').toLowerCase();
    if (tag === 'input' || tag === 'textarea' || tag === 'select') return;

    if (event.key >= '1' && event.key <= '4') {
      const idx = Number(event.key) - 1;
      const buttons = document.querySelectorAll('.kanji-opt-btn');
      if (buttons[idx] && !buttons[idx].disabled) {
        event.preventDefault();
        handleChoice(buttons[idx]);
      }
    } else if (event.code === 'Space' || event.key === 'ArrowRight') {
      if (tag === 'button' || tag === 'a') return;
      event.preventDefault();
      if (questionQueue.length === 0) {
        reloadBatchForCurrentFilter();
      } else {
        renderNextFromQueue();
      }
    }
  });
}
