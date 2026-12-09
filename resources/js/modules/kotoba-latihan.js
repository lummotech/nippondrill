import {
  initSfx,
  isSfxEnabled,
  playCorrectSound,
  playWrongSound,
  toggleSfx,
  triggerWrongVibration,
} from '../utils/sfx';
import {
  canPlayJapaneseVoice,
  isSlowVoice,
  prefetchJapaneseAudio,
  speakJapanese,
  stopJapaneseVoice,
  toggleVoiceSpeed,
} from '../utils/jp-voice';

const CAT_CHIP_ACTIVE =
  'inline-flex items-center justify-between gap-1.5 px-2.5 py-2 min-h-[40px] rounded-xl border bg-light-primary text-light-on-primary border-light-primary shadow-sm transition-all duration-state-change ease-state-change touch-manipulation';

const CAT_CHIP_INACTIVE =
  'inline-flex items-center justify-between gap-1.5 px-2.5 py-2 min-h-[40px] rounded-xl border bg-light-surface border-light-outline-variant text-light-on-surface hover:border-light-primary hover:bg-light-surface-container-low/70 transition-all duration-state-change ease-state-change touch-manipulation';

const MODE_CHIP_ACTIVE =
  'inline-flex items-center justify-center px-1.5 xs:px-2 py-2 min-h-[40px] rounded-xl border bg-light-primary text-light-on-primary border-light-primary shadow-sm transition-all duration-state-change ease-state-change text-center leading-tight touch-manipulation';

const MODE_CHIP_INACTIVE =
  'inline-flex items-center justify-center px-1.5 xs:px-2 py-2 min-h-[40px] rounded-xl border bg-light-surface border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low/70 transition-all duration-state-change ease-state-change text-center leading-tight touch-manipulation';

const OPT_BTN_BASE =
  'kotoba-opt-btn jp-opt-btn relative inline-flex flex-col items-center justify-center px-2.5 sm:px-gutter-md md:px-10 py-2.5 sm:py-gutter-md min-h-[54px] sm:min-h-[60px] rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:bg-light-surface-container-low hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.97] transition-all duration-state-change ease-state-change text-center touch-manipulation';

const OPT_BTN_CORRECT =
  'kotoba-opt-btn relative inline-flex flex-col items-center justify-center px-2.5 sm:px-gutter-md md:px-10 py-2.5 sm:py-gutter-md min-h-[54px] sm:min-h-[60px] rounded-lg border border-success bg-success text-white shadow-sm transition-all duration-state-change ease-state-change text-center touch-manipulation';

const OPT_BTN_ERROR =
  'kotoba-opt-btn relative inline-flex flex-col items-center justify-center px-2.5 sm:px-gutter-md md:px-10 py-2.5 sm:py-gutter-md min-h-[54px] sm:min-h-[60px] rounded-lg border border-light-error bg-light-error-container text-light-on-error-container opacity-75 cursor-not-allowed transition-all duration-state-change ease-state-change text-center touch-manipulation';

const STAGE_BASE =
  'relative overflow-hidden py-5 sm:py-gutter-xl px-3 sm:px-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col items-center justify-center text-center gap-2 sm:gap-gutter-sm min-h-[164px] sm:min-h-[224px] transition-colors duration-state-change ease-state-change';

const STAGE_CORRECT =
  'relative overflow-hidden py-5 sm:py-gutter-xl px-3 sm:px-gutter-lg rounded-md bg-success/5 border border-success/50 flex flex-col items-center justify-center text-center gap-2 sm:gap-gutter-sm min-h-[164px] sm:min-h-[224px] transition-colors duration-state-change ease-state-change';

const STAGE_WRONG =
  'relative overflow-hidden py-5 sm:py-gutter-xl px-3 sm:px-gutter-lg rounded-md bg-light-error-container/30 border border-light-error/60 flex flex-col items-center justify-center text-center gap-2 sm:gap-gutter-sm min-h-[164px] sm:min-h-[224px] transition-colors duration-state-change ease-state-change';

const FILTER_PANEL_EXPANDED =
  'lg:col-span-4 flex flex-col gap-3 sm:gap-gutter-md p-3.5 sm:p-gutter-md lg:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change';

const FILTER_PANEL_MINIMIZED =
  'lg:col-span-12 max-w-[760px] w-full mx-auto flex flex-col px-3.5 py-2.5 sm:px-gutter-lg sm:py-gutter-md rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change';

const QUIZ_PANEL_SPLIT =
  'lg:col-span-8 flex flex-col gap-3 sm:gap-gutter-lg p-3.5 sm:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change';

const QUIZ_PANEL_FOCUS =
  'lg:col-span-12 max-w-[760px] w-full mx-auto flex flex-col gap-3 sm:gap-gutter-lg p-3.5 sm:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change';

const STREAK_BADGE_IDLE =
  'inline-flex items-center gap-1 font-mono text-[11px] sm:text-mono-sm tabular-nums px-2 sm:px-3 py-1 sm:py-gutter-xs rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface-variant whitespace-nowrap transition-colors duration-state-change ease-state-change';

const STREAK_BADGE_ACTIVE =
  'inline-flex items-center gap-1 font-mono text-[11px] sm:text-mono-sm tabular-nums px-2 sm:px-3 py-1 sm:py-gutter-xs rounded-full bg-light-secondary-container border border-light-outline-variant text-light-primary whitespace-nowrap transition-colors duration-state-change ease-state-change';

const FEEDBACK_NEUTRAL =
  'font-body text-[13px] leading-[20px] sm:text-body-md text-light-on-surface-variant text-center min-h-[22px] sm:min-h-[24px]';

const FEEDBACK_SUCCESS =
  'font-label text-[13px] leading-[20px] sm:text-label-md text-success text-center min-h-[22px] sm:min-h-[24px]';

const FEEDBACK_ERROR =
  'font-label text-[13px] leading-[20px] sm:text-label-md text-light-error text-center min-h-[22px] sm:min-h-[24px]';

const CAT_LABELS = {
  semua: 'Semua SSW',
  harian: 'Harian',
  kaigo: 'Kaigo',
  restoran: 'Restoran',
  konstruksi: 'Konstruksi',
  pabrik: 'Pabrik',
  pertanian: 'Pertanian',
  perhotelan: 'Perhotelan',
  kebersihan: 'Kebersihan',
  perikanan: 'Perikanan',
};

const MODE_LABELS = {
  romaji: 'Tebak Romaji',
  meaning: 'Tebak Arti',
  word: 'Tebak Kata',
};

const MODE_HEADINGS = {
  romaji: 'Tebak Bacaan Romaji',
  meaning: 'Tebak Arti Kotoba',
  word: 'Pilih Kata Jepang yang Tepat',
};

let batchEndpoint = '/kotoba/latihan/batch';
let activeCat = 'semua';
let activeMode = 'romaji';
let showFurigana = false;
let filterMinimized = false;

let queue = [];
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
  const catLbl = CAT_LABELS[activeCat] || 'Semua SSW';
  const modeLbl = MODE_LABELS[activeMode] || 'Tebak Romaji';

  const compactEl = document.getElementById('kotoba-filter-compact-summary');
  if (compactEl) compactEl.textContent = `${catLbl} • ${modeLbl}`;

  const poolSummary = document.getElementById('kotoba-pool-summary');
  if (poolSummary) {
    poolSummary.textContent = `${formatNumber(totalAvailable)} Kosakata • ${catLbl}`;
  }

  const heading = document.getElementById('kotoba-quiz-heading');
  if (heading) heading.textContent = MODE_HEADINGS[activeMode] || 'Tebak Bacaan Romaji';
}

function syncFilterButtons() {
  document.querySelectorAll('.kotoba-drill-cat-btn[data-kotoba-drill-cat]').forEach((btn) => {
    const isSel = btn.dataset.kotobaDrillCat === activeCat;
    const isAll = btn.dataset.kotobaDrillCat === 'semua';
    btn.setAttribute('aria-checked', isSel ? 'true' : 'false');
    btn.className = `kotoba-drill-cat-btn ${isAll ? 'sm:col-span-3 lg:col-span-1 ' : ''}${isSel ? CAT_CHIP_ACTIVE : CAT_CHIP_INACTIVE}`;

    const icon = btn.querySelector('.kotoba-drill-cat-icon');
    const count = btn.querySelector('.kotoba-drill-cat-count');
    if (icon) {
      icon.classList.toggle('text-white', isSel);
      icon.classList.toggle('text-light-primary', !isSel);
    }
    if (count) {
      count.classList.toggle('bg-white/20', isSel);
      count.classList.toggle('text-white', isSel);
      count.classList.toggle('bg-light-surface-container-low', !isSel);
      count.classList.toggle('text-light-on-surface-variant', !isSel);
    }
  });

  document.querySelectorAll('.kotoba-drill-mode-btn[data-kotoba-drill-mode]').forEach((btn) => {
    const isSel = btn.dataset.kotobaDrillMode === activeMode;
    btn.setAttribute('aria-checked', isSel ? 'true' : 'false');
    btn.className = `kotoba-drill-mode-btn ${isSel ? MODE_CHIP_ACTIVE : MODE_CHIP_INACTIVE}`;
  });

  const furiBtn = document.querySelector('[data-toggle-furigana]');
  const furiLbl = document.getElementById('furigana-toggle-label');
  if (furiBtn) {
    furiBtn.setAttribute('aria-pressed', showFurigana ? 'true' : 'false');
    furiBtn.className = showFurigana
      ? 'inline-flex items-center justify-center px-3 py-1.5 min-h-[34px] rounded-full border border-light-primary bg-light-surface-container text-light-primary hover:bg-light-surface-container-high active:scale-[0.97] font-label text-[12px] transition-all touch-manipulation shrink-0'
      : 'inline-flex items-center justify-center px-3 py-1.5 min-h-[34px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:border-light-primary hover:text-light-primary active:scale-[0.97] font-label text-[12px] transition-all touch-manipulation shrink-0';
  }
  if (furiLbl) furiLbl.textContent = showFurigana ? 'Aktif' : 'Mati';

  const slow = isSlowVoice();
  document.querySelectorAll('[data-toggle-voice-speed]').forEach((btn) => {
    btn.setAttribute('aria-pressed', slow ? 'true' : 'false');
    btn.className = slow
      ? 'inline-flex items-center justify-center gap-1 px-3 py-1.5 min-h-[34px] rounded-full border border-light-primary bg-light-surface-container text-light-primary hover:bg-light-surface-container-high active:scale-[0.97] font-mono text-[12px] transition-all touch-manipulation shrink-0'
      : 'inline-flex items-center justify-center gap-1 px-3 py-1.5 min-h-[34px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:border-light-primary hover:text-light-primary active:scale-[0.97] font-mono text-[12px] transition-all touch-manipulation shrink-0';
    const lbl = btn.querySelector('[data-voice-speed-label]');
    if (lbl) lbl.textContent = slow ? 'Pelan 0.78×' : 'Normal';
  });
}

function applyFilterPanelState(minimized) {
  filterMinimized = Boolean(minimized);

  const filterPanel = document.getElementById('kotoba-filter-panel');
  const quizPanel = document.getElementById('kotoba-quiz-panel');
  const filterBody = document.getElementById('kotoba-filter-body');
  const subtitle = document.getElementById('kotoba-filter-subtitle');
  const compactSummary = document.getElementById('kotoba-filter-compact-summary');
  const toggleBtn = document.querySelector('[data-toggle-kotoba-filter]');
  const toggleLabel = document.getElementById('kotoba-filter-toggle-label');
  const toggleIcon = document.getElementById('kotoba-filter-toggle-icon');

  if (filterPanel) filterPanel.className = filterMinimized ? FILTER_PANEL_MINIMIZED : FILTER_PANEL_EXPANDED;
  if (quizPanel) quizPanel.className = filterMinimized ? QUIZ_PANEL_FOCUS : QUIZ_PANEL_SPLIT;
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
  if (toggleBtn) toggleBtn.setAttribute('aria-expanded', filterMinimized ? 'false' : 'true');
  if (toggleLabel) toggleLabel.textContent = filterMinimized ? 'Atur' : 'Tutup';
  if (toggleIcon) {
    toggleIcon.className = filterMinimized
      ? 'material-symbols-outlined text-[18px] rotate-180 transition-transform duration-state-change ease-state-change'
      : 'material-symbols-outlined text-[18px] rotate-0 transition-transform duration-state-change ease-state-change';
  }
}

function resetStageVisuals() {
  clearTimers();
  stopJapaneseVoice();
  const stageEl = document.getElementById('kotoba-stage');
  const progressBar = document.getElementById('kotoba-progress-bar');
  const revealCard = document.getElementById('kotoba-meaning-reveal');
  const metaBadge = document.getElementById('kotoba-meta-badge');

  if (stageEl) {
    stageEl.className = STAGE_BASE;
    stageEl.classList.remove('animate-kana-shake');
  }
  if (progressBar) {
    progressBar.classList.add('hidden');
    progressBar.classList.remove('animate-drill-progress-kanji');
  }
  if (revealCard) {
    revealCard.classList.add('hidden');
    revealCard.classList.remove('animate-meaning-reveal');
  }
  if (metaBadge) metaBadge.classList.remove('hidden');
}

function renderOptionButtons(item) {
  const optionsEl = document.getElementById('kotoba-options');
  if (!optionsEl || !item) return;

  const isWordMode = activeMode === 'word';
  optionsEl.innerHTML = (item.options || [])
    .map((opt, idx) => {
      const labelClass = isWordMode
        ? 'font-headline text-[19px] leading-6 sm:text-title-lg'
        : 'font-label text-[13px] xs:text-[14px] leading-snug sm:text-label-lg text-balance break-words';
      const langAttr = isWordMode ? ' lang="ja"' : '';
      const subHtml =
        showFurigana && opt.sub && (activeMode === 'romaji' || activeMode === 'word')
          ? `<span lang="ja" class="opt-sub font-mono text-[11px] text-light-outline mt-0.5">${escapeHtml(opt.sub)}</span>`
          : '';

      return `
        <button type="button" data-kotoba-choice="${escapeHtml(opt.value)}" data-option-index="${idx + 1}" class="${OPT_BTN_BASE}">
          <span class="hidden md:inline-flex items-center justify-center w-5 h-5 rounded-full bg-light-surface-container-low border border-light-outline-variant font-mono text-[11px] text-light-on-surface-variant absolute left-3" aria-hidden="true">${idx + 1}</span>
          <span class="${labelClass}"${langAttr}>${escapeHtml(opt.label)}</span>
          ${subHtml}
        </button>
      `;
    })
    .join('');
}

function renderPromptForItem(item) {
  const displayEl = document.getElementById('kotoba-display');
  const readingEl = document.getElementById('kotoba-prompt-reading');
  const metaEl = document.getElementById('kotoba-meta-badge');
  const feedbackEl = document.getElementById('kotoba-feedback');
  const speakBtn = document.getElementById('kotoba-speak-current');

  if (displayEl) {
    if (activeMode === 'word') {
      displayEl.setAttribute('lang', 'id');
      displayEl.className =
        'font-display text-[22px] leading-[30px] xs:text-[26px] xs:leading-[34px] sm:text-[34px] sm:leading-[44px] text-light-primary select-none text-balance';
      displayEl.textContent = item.meaning;
    } else {
      displayEl.setAttribute('lang', 'ja');
      displayEl.className =
        'font-display text-[36px] leading-[44px] xs:text-[42px] xs:leading-[52px] sm:text-[54px] sm:leading-[64px] text-light-primary select-none break-keep';
      displayEl.textContent = item.word;
    }
    restartAnimation(displayEl, 'animate-kana-in');
  }

  if (readingEl) {
    const showPromptFuri =
      (activeMode === 'meaning' && showFurigana) ||
      (activeMode === 'word' && showFurigana);
    readingEl.textContent = activeMode === 'word' ? `${item.romaji} (${item.reading})` : item.reading;
    readingEl.classList.toggle('hidden', !showPromptFuri);
  }

  if (speakBtn) {
    const canSpeak = canPlayJapaneseVoice(Boolean(item.audioUrl));
    // Hide speaker button before answer in 'word' mode so it doesn't spoil the reading
    speakBtn.classList.toggle('hidden', !canSpeak || (activeMode === 'word' && !solved));
  }

  if (metaEl) metaEl.textContent = item.catLabel || 'SSW';

  if (feedbackEl) {
    feedbackEl.className = FEEDBACK_NEUTRAL;
    if (activeMode === 'meaning') {
      feedbackEl.textContent = 'Pilih arti bahasa Indonesia yang tepat untuk kosakata di atas!';
    } else if (activeMode === 'word') {
      feedbackEl.textContent = 'Pilih kosakata bahasa Jepang yang sesuai dengan arti di atas!';
    } else {
      feedbackEl.textContent = 'Pilih bacaan romaji yang tepat untuk kosakata di atas!';
    }
  }

  renderOptionButtons(item);
}

async function fetchBatch(cat, mode, limit = 30) {
  const params = new URLSearchParams({ cat, mode, limit: String(limit) });
  const response = await fetch(`${batchEndpoint}?${params.toString()}`, {
    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
  });
  if (!response.ok) throw new Error(`HTTP ${response.status}`);
  return response.json();
}

async function prefetchMoreIfNeeded() {
  if (isFetchingPrefetch || totalAvailable === 0 || queue.length > 4) return;
  const token = requestToken;
  isFetchingPrefetch = true;
  try {
    const data = await fetchBatch(activeCat, activeMode, 30);
    if (token !== requestToken) return;
    totalAvailable = Number(data.total || totalAvailable);
    if (Array.isArray(data.items) && data.items.length > 0) {
      queue.push(...data.items);
    }
  } catch {
    // Silent retry
  } finally {
    if (token === requestToken) isFetchingPrefetch = false;
  }
}

function renderNextFromQueue() {
  resetStageVisuals();
  solved = false;

  if (queue.length === 0) {
    currentItem = null;
    updateSummaries();
    const displayEl = document.getElementById('kotoba-display');
    const optionsEl = document.getElementById('kotoba-options');
    const feedbackEl = document.getElementById('kotoba-feedback');
    if (displayEl) {
      displayEl.className = 'font-headline text-title-lg text-light-on-surface-variant';
      displayEl.textContent = 'Belum ada kosakata di kategori ini';
    }
    if (optionsEl) optionsEl.innerHTML = '';
    if (feedbackEl) {
      feedbackEl.className = FEEDBACK_NEUTRAL;
      feedbackEl.textContent = 'Pilih bidang SSW lain di Pengaturan Kotoba.';
    }
    return;
  }

  if (currentItem && queue.length > 1 && queue[0].word === currentItem.word) {
    queue.push(queue.shift());
  }

  currentItem = queue.shift();
  updateSummaries();
  renderPromptForItem(currentItem);

  // Predictively warm current word, example sentence, and next queued word in RAM
  // so clicking Speaker in Latihan Kotoba plays with 0ms perceptible delay!
  if (currentItem.audioUrl) {
    prefetchJapaneseAudio(currentItem.audioUrl);
  }
  if (currentItem.exampleAudioUrl) {
    prefetchJapaneseAudio(currentItem.exampleAudioUrl);
  }
  if (queue[0]?.audioUrl) {
    prefetchJapaneseAudio(queue[0].audioUrl);
  }

  prefetchMoreIfNeeded();
}

async function reloadBatchForCurrentFilter() {
  const token = ++requestToken;
  isFetchingPrefetch = false;
  resetStageVisuals();
  syncFilterButtons();
  updateSummaries();

  const stageLoader = document.getElementById('kotoba-stage-loader');
  if (stageLoader) stageLoader.classList.remove('hidden');

  const feedbackEl = document.getElementById('kotoba-feedback');
  if (feedbackEl) {
    feedbackEl.className = FEEDBACK_NEUTRAL;
    feedbackEl.textContent = 'Menyiapkan kosakata sesuai bidang pilihanmu...';
  }

  try {
    const data = await fetchBatch(activeCat, activeMode, 30);
    if (token !== requestToken) return;
    totalAvailable = Number(data.total || 0);
    queue = Array.isArray(data.items) ? [...data.items] : [];
    renderNextFromQueue();
  } catch {
    if (token !== requestToken) return;
    if (feedbackEl) {
      feedbackEl.className = FEEDBACK_ERROR;
      feedbackEl.textContent = 'Gagal memuat kosakata. Coba tekan Acak Kata lagi.';
    }
  } finally {
    if (token === requestToken && stageLoader) {
      stageLoader.classList.add('hidden');
    }
  }
}

function handleChoice(btn) {
  if (!currentItem || solved || btn.disabled) return;

  const chosen = btn.dataset.kotobaChoice || '';
  const isCorrect = chosen === currentItem.answer;
  const stageEl = document.getElementById('kotoba-stage');
  const displayEl = document.getElementById('kotoba-display');
  const feedbackEl = document.getElementById('kotoba-feedback');
  const progressBar = document.getElementById('kotoba-progress-bar');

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
    document.querySelectorAll('.kotoba-opt-btn').forEach((b) => {
      b.disabled = true;
    });

    if (stageEl) stageEl.className = STAGE_CORRECT;
    if (displayEl) restartAnimation(displayEl, 'animate-kana-correct');

    const metaBadge = document.getElementById('kotoba-meta-badge');
    const revealCard = document.getElementById('kotoba-meaning-reveal');
    const revealMeaning = document.getElementById('kotoba-reveal-meaning');
    const revealReading = document.getElementById('kotoba-reveal-reading');
    const revealExample = document.getElementById('kotoba-reveal-example');

    if (metaBadge) metaBadge.classList.add('hidden');
    if (revealMeaning) {
      revealMeaning.textContent =
        activeMode === 'word'
          ? `${currentItem.word} — ${currentItem.meaning}`
          : currentItem.meaning;
    }
    if (revealReading) {
      revealReading.textContent = `${currentItem.reading} (${currentItem.romaji})`;
    }
    if (revealExample) {
      revealExample.textContent = currentItem.example || '';
      revealExample.classList.toggle('hidden', !currentItem.example);
    }
    const speakExBtn = document.getElementById('kotoba-speak-example');
    if (speakExBtn) {
      const canSpeakEx = Boolean(currentItem.example) && canPlayJapaneseVoice(Boolean(currentItem.exampleAudioUrl));
      speakExBtn.classList.toggle('hidden', !canSpeakEx);
    }
    const speakWordBtn = document.getElementById('kotoba-speak-current');
    if (speakWordBtn && canPlayJapaneseVoice(Boolean(currentItem.audioUrl))) {
      speakWordBtn.classList.remove('hidden');
    }
    if (revealCard) {
      revealCard.classList.remove('hidden');
      restartAnimation(revealCard, 'animate-meaning-reveal');
    }

    if (feedbackEl) {
      feedbackEl.className = FEEDBACK_SUCCESS;
      feedbackEl.textContent = `Benar! ${currentItem.word} (${currentItem.romaji}) = ${currentItem.meaning}.`;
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

export function initKotobaLatihanPage() {
  const workspace = document.getElementById('kotoba-latihan-workspace');
  if (!workspace) return;

  batchEndpoint = workspace.dataset.batchUrl || '/kotoba/latihan/batch';
  activeCat = workspace.dataset.initialCat || 'semua';
  activeMode = workspace.dataset.initialMode || 'romaji';

  initSfx({
    correctUrl: workspace.dataset.correctSound || '/sounds/correct.mp3',
    wrongUrl: workspace.dataset.wrongSound || '/sounds/wrong.mp3',
  });
  syncSfxButton();

  applyFilterPanelState(window.innerWidth < 1024);

  const initialScript = document.getElementById('kotoba-latihan-initial-batch');
  if (initialScript) {
    try {
      const data = JSON.parse(initialScript.textContent || '{}');
      totalAvailable = Number(data.total || 0);
      queue = Array.isArray(data.items) ? [...data.items] : [];
    } catch {
      queue = [];
    }
  }

  syncFilterButtons();
  updateScoreBadge('none');

  if (queue.length > 0) {
    renderNextFromQueue();
  } else {
    reloadBatchForCurrentFilter();
  }

  document.addEventListener('click', (event) => {
    if (event.target.closest('[data-toggle-sfx]')) {
      toggleSfx();
      syncSfxButton();
      return;
    }

    if (event.target.closest('[data-toggle-kotoba-filter]')) {
      applyFilterPanelState(!filterMinimized);
      return;
    }

    const speakBtn = event.target.closest('[data-speak-current]');
    if (speakBtn) {
      if (currentItem) {
        speakJapanese({
          audioUrl: currentItem.audioUrl || '',
          text: currentItem.reading || currentItem.word,
          buttonEl: speakBtn,
        });
      }
      return;
    }

    const speakExBtn = event.target.closest('[data-speak-example]');
    if (speakExBtn) {
      if (currentItem && currentItem.example) {
        speakJapanese({
          audioUrl: currentItem.exampleAudioUrl || '',
          text: currentItem.example,
          buttonEl: speakExBtn,
        });
      }
      return;
    }

    if (event.target.closest('[data-toggle-voice-speed]')) {
      toggleVoiceSpeed();
      syncFilterButtons();
      return;
    }

    const catBtn = event.target.closest('.kotoba-drill-cat-btn[data-kotoba-drill-cat]');
    if (catBtn) {
      const next = catBtn.dataset.kotobaDrillCat;
      if (next && next !== activeCat) {
        activeCat = next;
        try {
          const url = new URL(window.location.href);
          if (activeCat === 'semua') url.searchParams.delete('cat');
          else url.searchParams.set('cat', activeCat);
          window.history.replaceState(null, '', url.toString());
        } catch {
          // Ignore
        }
        reloadBatchForCurrentFilter();
      }
      return;
    }

    const modeBtn = event.target.closest('.kotoba-drill-mode-btn[data-kotoba-drill-mode]');
    if (modeBtn) {
      const next = modeBtn.dataset.kotobaDrillMode;
      if (next && next !== activeMode) {
        activeMode = next;
        reloadBatchForCurrentFilter();
      }
      return;
    }

    if (event.target.closest('[data-toggle-furigana]')) {
      showFurigana = !showFurigana;
      syncFilterButtons();
      if (currentItem && !solved) {
        renderPromptForItem(currentItem);
      }
      return;
    }

    if (event.target.closest('[data-next-kotoba]')) {
      if (queue.length === 0) {
        reloadBatchForCurrentFilter();
      } else {
        renderNextFromQueue();
      }
      return;
    }

    const optBtn = event.target.closest('.kotoba-opt-btn[data-kotoba-choice]');
    if (optBtn) {
      handleChoice(optBtn);
    }
  });

  document.addEventListener('keydown', (event) => {
    const tag = (event.target?.tagName || '').toLowerCase();
    if (tag === 'input' || tag === 'textarea' || tag === 'select') return;

    if (event.key >= '1' && event.key <= '4') {
      const idx = Number(event.key) - 1;
      const buttons = document.querySelectorAll('.kotoba-opt-btn');
      if (buttons[idx] && !buttons[idx].disabled) {
        event.preventDefault();
        handleChoice(buttons[idx]);
      }
    } else if (event.code === 'Space' || event.key === 'ArrowRight') {
      if (tag === 'button' || tag === 'a') return;
      event.preventDefault();
      if (queue.length === 0) {
        reloadBatchForCurrentFilter();
      } else {
        renderNextFromQueue();
      }
    }
  });
}
