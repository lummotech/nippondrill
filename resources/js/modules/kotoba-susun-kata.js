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

const PILL_ACTIVE =
  'inline-flex items-center justify-center gap-1.5 px-2.5 py-2 min-h-[40px] rounded-xl border bg-light-primary text-light-on-primary border-light-primary shadow-sm transition-all duration-state-change ease-state-change text-center leading-tight touch-manipulation';

const PILL_INACTIVE =
  'inline-flex items-center justify-center gap-1.5 px-2.5 py-2 min-h-[40px] rounded-xl border bg-light-surface border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low/70 transition-all duration-state-change ease-state-change text-center leading-tight touch-manipulation';

const FILTER_PANEL_EXPANDED =
  'lg:col-span-4 flex flex-col gap-3 sm:gap-gutter-md p-3.5 sm:p-gutter-md lg:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change';

const FILTER_PANEL_MINIMIZED =
  'lg:col-span-12 max-w-[780px] w-full mx-auto flex flex-col px-3.5 py-2.5 sm:px-gutter-lg sm:py-gutter-md rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change';

const QUIZ_PANEL_SPLIT =
  'lg:col-span-8 flex flex-col gap-3.5 sm:gap-gutter-lg p-3.5 sm:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change';

const QUIZ_PANEL_FOCUS =
  'lg:col-span-12 max-w-[780px] w-full mx-auto flex flex-col gap-3.5 sm:gap-gutter-lg p-3.5 sm:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change';

const STAGE_BASE =
  'relative overflow-hidden py-5 sm:py-gutter-lg px-3.5 sm:px-gutter-lg rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-col items-center justify-center text-center gap-2 sm:gap-2.5 min-h-[156px] sm:min-h-[196px] transition-colors duration-state-change ease-state-change';

const STAGE_CORRECT =
  'relative overflow-hidden py-5 sm:py-gutter-lg px-3.5 sm:px-gutter-lg rounded-xl bg-success/5 border border-success/50 flex flex-col items-center justify-center text-center gap-2 sm:gap-2.5 min-h-[156px] sm:min-h-[196px] transition-colors duration-state-change ease-state-change';

const STAGE_WRONG =
  'relative overflow-hidden py-5 sm:py-gutter-lg px-3.5 sm:px-gutter-lg rounded-xl bg-light-error-container/30 border border-light-error/60 flex flex-col items-center justify-center text-center gap-2 sm:gap-2.5 min-h-[156px] sm:min-h-[196px] transition-colors duration-state-change ease-state-change';

const TRAY_BASE =
  'min-h-[68px] sm:min-h-[78px] p-2.5 sm:p-3.5 rounded-xl border-2 border-dashed border-light-outline-variant bg-light-surface-container-low/50 flex flex-wrap items-center justify-center gap-2 transition-colors duration-state-change';

const TRAY_CORRECT =
  'min-h-[68px] sm:min-h-[78px] p-2.5 sm:p-3.5 rounded-xl border-2 border-success/60 bg-success/5 flex flex-wrap items-center justify-center gap-2 transition-colors duration-state-change';

const TRAY_WRONG =
  'min-h-[68px] sm:min-h-[78px] p-2.5 sm:p-3.5 rounded-xl border-2 border-light-error/60 bg-light-error-container/25 flex flex-wrap items-center justify-center gap-2 transition-colors duration-state-change';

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
  kana: 'Susun Kata (Kana)',
  kalimat: 'Susun Kalimat',
};

const DIFF_LABELS = {
  easy: 'Mudah',
  medium: 'Menengah',
  hard: 'Sulit',
};

const DIFF_HINTS_KANA = {
  easy: '2–3 mora pendek • tanpa keping pengecoh • petunjuk Kanji aktif.',
  medium: '4–5 mora menengah • +2 keping pengecoh • petunjuk Kanji aktif.',
  hard: '6–9 mora panjang • +3 pengecoh mirip bunyi • tanpa petunjuk Kanji.',
};

const DIFF_HINTS_KALIMAT = {
  easy: 'Kalimat pendek (≤16 huruf, 3–4 keping) • petunjuk kata fokus aktif.',
  medium: 'Kalimat menengah (17–26 huruf, 4–6 keping) • petunjuk kata fokus aktif.',
  hard: 'Kalimat panjang & kompleks (27+ huruf, 5–8 keping) • tanpa petunjuk kata fokus.',
};

let batchEndpoint = '/kotoba/susun-kata/batch';
let activeCat = 'semua';
let activeMode = 'kana';
let activeDifficulty = 'medium';
let filterMinimized = false;

let queue = [];
let seenIds = [];
let totalAvailable = 0;
let currentItem = null;
let placedIndices = [];
let hintedPositions = new Set();
let totalCorrect = 0;
let streak = 0;
let solved = false;
let usedHintOnCurrent = false;
let autoNextTimer = null;
let autoCheckTimer = null;
let wrongVisualTimer = null;
let requestToken = 0;
let isFetchingPrefetch = false;

function formatNumber(n) {
  return new Intl.NumberFormat('id-ID').format(Number(n) || 0);
}

function escapeHtml(value) {
  return String(value ?? '')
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
  if (autoCheckTimer) {
    clearTimeout(autoCheckTimer);
    autoCheckTimer = null;
  }
  if (wrongVisualTimer) {
    clearTimeout(wrongVisualTimer);
    wrongVisualTimer = null;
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

function syncUrl() {
  try {
    const url = new URL(window.location.href);
    if (activeCat === 'semua') url.searchParams.delete('cat');
    else url.searchParams.set('cat', activeCat);

    if (activeMode === 'kana') url.searchParams.delete('mode');
    else url.searchParams.set('mode', activeMode);

    if (activeDifficulty === 'medium') url.searchParams.delete('difficulty');
    else url.searchParams.set('difficulty', activeDifficulty);

    window.history.replaceState(null, '', url.toString());
  } catch {
    // Ignore history API errors
  }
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
  const modeLbl = MODE_LABELS[activeMode] || 'Susun Kata (Kana)';
  const diffLbl = DIFF_LABELS[activeDifficulty] || 'Menengah';

  const compactEl = document.getElementById('susun-filter-compact-summary');
  if (compactEl) compactEl.textContent = `${modeLbl} • ${diffLbl} • ${catLbl}`;

  const poolSummary = document.getElementById('susun-pool-summary');
  if (poolSummary) {
    const unit = activeMode === 'kalimat' ? 'Kalimat' : 'Kosakata';
    poolSummary.textContent = `${formatNumber(totalAvailable)} ${unit} • ${catLbl} • ${diffLbl}`;
  }

  const heading = document.getElementById('susun-quiz-heading');
  if (heading) {
    heading.textContent =
      activeMode === 'kalimat' ? 'Susun Frasa Menjadi Kalimat' : 'Susun Huruf Kana Menjadi Kata';
  }

  const diffHint = document.getElementById('susun-diff-hint');
  if (diffHint) {
    const hints = activeMode === 'kalimat' ? DIFF_HINTS_KALIMAT : DIFF_HINTS_KANA;
    diffHint.textContent = hints[activeDifficulty] || hints.medium;
  }
}

function syncFilterButtons() {
  document.querySelectorAll('.susun-mode-btn[data-susun-mode]').forEach((btn) => {
    const isSel = btn.dataset.susunMode === activeMode;
    btn.setAttribute('aria-checked', isSel ? 'true' : 'false');
    btn.className = `susun-mode-btn ${isSel ? PILL_ACTIVE : PILL_INACTIVE}`;
  });

  document.querySelectorAll('.susun-diff-btn[data-susun-diff]').forEach((btn) => {
    const isSel = btn.dataset.susunDiff === activeDifficulty;
    btn.setAttribute('aria-checked', isSel ? 'true' : 'false');
    btn.className = `susun-diff-btn ${isSel ? PILL_ACTIVE : PILL_INACTIVE}`;
  });

  document.querySelectorAll('.susun-cat-btn[data-susun-cat]').forEach((btn) => {
    const isSel = btn.dataset.susunCat === activeCat;
    const isAll = btn.dataset.susunCat === 'semua';
    btn.setAttribute('aria-checked', isSel ? 'true' : 'false');
    btn.className = `susun-cat-btn ${isAll ? 'sm:col-span-3 lg:col-span-1 ' : ''}${isSel ? CAT_CHIP_ACTIVE : CAT_CHIP_INACTIVE}`;

    const icon = btn.querySelector('.susun-cat-icon');
    const count = btn.querySelector('.susun-cat-count');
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

  const filterPanel = document.getElementById('susun-filter-panel');
  const quizPanel = document.getElementById('susun-quiz-panel');
  const filterBody = document.getElementById('susun-filter-body');
  const subtitle = document.getElementById('susun-filter-subtitle');
  const compactSummary = document.getElementById('susun-filter-compact-summary');
  const toggleBtn = document.querySelector('[data-toggle-susun-filter]');
  const toggleLabel = document.getElementById('susun-filter-toggle-label');
  const toggleIcon = document.getElementById('susun-filter-toggle-icon');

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

  const stageEl = document.getElementById('susun-stage');
  const trayEl = document.getElementById('susun-answer-tray');
  const progressBar = document.getElementById('susun-progress-bar');
  const revealCard = document.getElementById('susun-meaning-reveal');

  if (stageEl) {
    stageEl.className = STAGE_BASE;
    stageEl.classList.remove('animate-kana-shake');
  }
  if (trayEl) {
    trayEl.className = TRAY_BASE;
    trayEl.classList.remove('animate-kana-shake');
  }
  if (progressBar) {
    progressBar.classList.add('hidden');
    progressBar.classList.remove('animate-drill-progress-kanji');
  }
  if (revealCard) {
    revealCard.classList.add('hidden');
    revealCard.classList.remove('animate-meaning-reveal');
  }
}

function renderTrayAndBank({ markValidation = false } = {}) {
  const trayEl = document.getElementById('susun-answer-tray');
  const bankEl = document.getElementById('susun-tile-bank');
  const counterEl = document.getElementById('susun-slot-counter');
  const backspaceBtn = document.getElementById('btn-susun-backspace');
  const clearBtn = document.getElementById('btn-susun-clear');
  const hintBtn = document.getElementById('btn-susun-hint');
  const checkBtn = document.getElementById('btn-susun-check');
  const checkLabel = document.getElementById('susun-check-label');

  if (!currentItem || !trayEl || !bankEl) return;

  const answerTokens = currentItem.answerTokens || [];
  const tiles = currentItem.tiles || [];
  const isSentence = currentItem.puzzleMode === 'kalimat';
  const expectedLen = answerTokens.length;

  if (counterEl) {
    counterEl.textContent = `${placedIndices.length} / ${expectedLen} keping`;
  }

  // Render Answer Tray
  if (placedIndices.length === 0 && isSentence) {
    trayEl.innerHTML =
      '<span class="font-body text-[13px] text-light-outline select-none">Ketuk potongan frasa di bawah untuk menyusun kalimat Jepang...</span>';
  } else {
    const slotPieces = [];
    for (let pos = 0; pos < placedIndices.length; pos++) {
      const bankIdx = placedIndices[pos];
      const text = tiles[bankIdx] ?? '';
      const isHinted = hintedPositions.has(pos);
      let toneClass =
        'border-light-primary bg-light-surface text-light-primary shadow-sm hover:bg-light-surface-container-low';
      if (solved) {
        toneClass = 'border-success bg-success text-white shadow-sm';
      } else if (markValidation) {
        const rightHere = text === answerTokens[pos];
        toneClass = rightHere
          ? 'border-success bg-success/10 text-success'
          : 'border-light-error bg-light-error-container text-light-on-error-container';
      } else if (isHinted) {
        toneClass = 'border-warning bg-warning/10 text-warning shadow-sm';
      }

      const sizeClass = isSentence
        ? 'px-3 py-2 min-h-[42px] text-[15px] sm:text-[16px]'
        : 'px-3 py-2 min-h-[44px] min-w-[44px] text-[19px] sm:text-[21px]';

      slotPieces.push(
        `<button type="button" lang="ja" data-remove-slot="${pos}" ${solved ? 'disabled' : ''} title="Ketuk untuk melepas keping ini" class="susun-placed-tile inline-flex items-center justify-center rounded-xl border-2 border-b-4 font-headline leading-none transition-all active:translate-y-0.5 touch-manipulation ${sizeClass} ${toneClass}">${escapeHtml(text)}</button>`
      );
    }

    // In Kana mode, show crisp empty slots so learner knows exact word length!
    if (!isSentence && !solved) {
      for (let emptyPos = placedIndices.length; emptyPos < expectedLen; emptyPos++) {
        slotPieces.push(
          '<span aria-hidden="true" class="inline-flex items-center justify-center min-h-[44px] min-w-[44px] rounded-xl border-2 border-dashed border-light-outline-variant/80 bg-light-surface/60 text-light-outline font-mono text-[12px] select-none">•</span>'
        );
      }
    }

    trayEl.innerHTML = slotPieces.join('');
  }

  // Render Shuffled Tactile Tile Bank
  const placedSet = new Set(placedIndices);
  bankEl.innerHTML = tiles
    .map((text, idx) => {
      const isUsed = placedSet.has(idx);
      const sizeClass = isSentence
        ? 'px-3.5 py-2 min-h-[44px] text-[15px] sm:text-[16px]'
        : 'px-3.5 py-2 min-h-[46px] min-w-[48px] text-[20px] sm:text-[22px]';

      if (isUsed) {
        return `<span lang="ja" aria-hidden="true" class="inline-flex items-center justify-center rounded-xl border-2 border-dashed border-light-outline-variant/60 bg-light-surface-container-low/40 text-transparent font-headline leading-none select-none pointer-events-none ${sizeClass}">${escapeHtml(text)}</span>`;
      }

      return `<button type="button" lang="ja" data-bank-tile="${idx}" ${solved ? 'disabled' : ''} class="susun-bank-tile jp-opt-btn inline-flex items-center justify-center rounded-xl border-2 border-b-4 border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:bg-light-surface-container-low hover:-translate-y-0.5 active:border-b-2 active:translate-y-0.5 font-headline leading-none shadow-xs transition-all duration-state-change touch-manipulation ${sizeClass}">${escapeHtml(text)}</button>`;
    })
    .join('');

  // Sync Action Controls
  if (backspaceBtn) backspaceBtn.disabled = solved || placedIndices.length === 0;
  if (clearBtn) clearBtn.disabled = solved || placedIndices.length === 0;
  if (hintBtn) hintBtn.disabled = solved || placedIndices.length >= expectedLen;
  if (checkBtn) {
    checkBtn.disabled = !solved && placedIndices.length === 0;
  }
  if (checkLabel) {
    checkLabel.textContent = solved ? 'Soal Berikutnya →' : 'Periksa Jawaban';
  }
}

function renderPromptForItem(item) {
  const metaBadge = document.getElementById('susun-meta-badge');
  const hintChip = document.getElementById('susun-prompt-hint');
  const meaningEl = document.getElementById('susun-prompt-meaning');
  const feedbackEl = document.getElementById('susun-feedback');
  const speakBtn = document.getElementById('susun-speak-current');

  const isSentence = item.puzzleMode === 'kalimat';

  if (metaBadge) metaBadge.textContent = item.catLabel || 'SSW';

  if (hintChip) {
    const hideHintOnHard = activeDifficulty === 'hard';
    if (hideHintOnHard) {
      hintChip.classList.add('hidden');
      hintChip.textContent = '';
    } else if (isSentence) {
      hintChip.classList.remove('hidden');
      hintChip.textContent = `Fokus: ${item.word} (${item.romaji})`;
    } else if (item.word && item.word !== item.reading) {
      hintChip.classList.remove('hidden');
      hintChip.textContent = `Kanji: ${item.word}`;
    } else {
      hintChip.classList.add('hidden');
      hintChip.textContent = '';
    }
  }

  if (meaningEl) {
    meaningEl.textContent = isSentence ? item.exampleId || item.meaning : item.meaning;
    restartAnimation(meaningEl, 'animate-kana-in');
  }

  if (speakBtn) {
    const targetAudio = isSentence ? item.exampleAudioUrl : item.audioUrl;
    const canSpeak = canPlayJapaneseVoice(Boolean(targetAudio));
    speakBtn.classList.toggle('hidden', !canSpeak);
  }

  if (feedbackEl) {
    feedbackEl.className = FEEDBACK_NEUTRAL;
    feedbackEl.textContent = isSentence
      ? 'Ketuk potongan frasa secara berurutan untuk membentuk kalimat Jepang!'
      : 'Ketuk keping huruf Kana sesuai urutan untuk membentuk kosakata di atas!';
  }

  renderTrayAndBank();
}

function handleCorrectSolution() {
  if (!currentItem || solved) return;
  solved = true;
  clearTimers();

  totalCorrect += 1;
  if (!usedHintOnCurrent) {
    streak += 1;
  }
  playCorrectSound();
  updateScoreBadge('bump');

  const stageEl = document.getElementById('susun-stage');
  const trayEl = document.getElementById('susun-answer-tray');
  const feedbackEl = document.getElementById('susun-feedback');
  const progressBar = document.getElementById('susun-progress-bar');
  const revealCard = document.getElementById('susun-meaning-reveal');
  const revealJp = document.getElementById('susun-reveal-jp');
  const revealReading = document.getElementById('susun-reveal-reading');
  const revealExampleRow = document.getElementById('susun-reveal-example-row');
  const revealExample = document.getElementById('susun-reveal-example');
  const speakExBtn = document.getElementById('susun-speak-example');

  if (stageEl) stageEl.className = STAGE_CORRECT;
  if (trayEl) trayEl.className = TRAY_CORRECT;

  const isSentence = currentItem.puzzleMode === 'kalimat';
  if (revealJp) {
    revealJp.textContent = isSentence ? currentItem.example : currentItem.word;
  }
  if (revealReading) {
    revealReading.textContent = `${currentItem.word} • ${currentItem.reading} (${currentItem.romaji}) — ${currentItem.meaning}`;
  }
  if (revealExampleRow && revealExample) {
    if (!isSentence && currentItem.example) {
      revealExample.textContent = currentItem.example;
      revealExampleRow.classList.remove('hidden');
      if (speakExBtn) {
        speakExBtn.classList.toggle(
          'hidden',
          !canPlayJapaneseVoice(Boolean(currentItem.exampleAudioUrl))
        );
      }
    } else {
      revealExampleRow.classList.add('hidden');
    }
  }
  if (revealCard) {
    revealCard.classList.remove('hidden');
    restartAnimation(revealCard, 'animate-meaning-reveal');
  }

  if (feedbackEl) {
    feedbackEl.className = FEEDBACK_SUCCESS;
    feedbackEl.textContent = isSentence
      ? `Hebat! Susunan kalimat tepat (${currentItem.word} = ${currentItem.meaning}).`
      : `Benar! ${currentItem.word} dibaca ${currentItem.reading} (${currentItem.romaji}).`;
  }

  renderTrayAndBank();

  if (progressBar) {
    progressBar.classList.remove('hidden');
    restartAnimation(progressBar, 'animate-drill-progress-kanji');
  }

  autoNextTimer = setTimeout(() => {
    renderNextFromQueue();
  }, 2400);
}

function checkCurrentAnswer() {
  if (!currentItem) return;
  if (solved) {
    renderNextFromQueue();
    return;
  }
  if (placedIndices.length === 0) return;

  const tiles = currentItem.tiles || [];
  const assembled = placedIndices.map((idx) => tiles[idx] ?? '').join('');
  const expected = currentItem.answerText || '';

  if (assembled === expected) {
    handleCorrectSolution();
    return;
  }

  // Wrong answer feedback (keeps tiles placed so learner can fix just the wrong spots!)
  playWrongSound();
  triggerWrongVibration();

  const hadStreak = streak > 0;
  streak = 0;
  updateScoreBadge(hadStreak ? 'reset' : 'none');

  const stageEl = document.getElementById('susun-stage');
  const trayEl = document.getElementById('susun-answer-tray');
  const feedbackEl = document.getElementById('susun-feedback');

  if (stageEl) {
    stageEl.className = STAGE_WRONG;
    restartAnimation(stageEl, 'animate-kana-shake');
  }
  if (trayEl) {
    trayEl.className = TRAY_WRONG;
    restartAnimation(trayEl, 'animate-kana-shake');
  }

  renderTrayAndBank({ markValidation: true });

  if (feedbackEl) {
    feedbackEl.className = FEEDBACK_ERROR;
    feedbackEl.textContent =
      'Urutannya belum tepat — ketuk keping merah untuk melepasnya, atau tekan Petunjuk.';
  }

  if (wrongVisualTimer) clearTimeout(wrongVisualTimer);
  wrongVisualTimer = setTimeout(() => {
    if (!solved && stageEl) stageEl.className = STAGE_BASE;
    if (!solved && trayEl) trayEl.className = TRAY_BASE;
  }, 550);
}

function placeBankTile(bankIdx) {
  if (!currentItem || solved) return;
  if (placedIndices.includes(bankIdx)) return;

  const expectedLen = (currentItem.answerTokens || []).length;
  if (placedIndices.length >= expectedLen) return;

  placedIndices.push(bankIdx);
  renderTrayAndBank();

  // Auto-check smoothly once all required slots are filled
  if (placedIndices.length === expectedLen) {
    if (autoCheckTimer) clearTimeout(autoCheckTimer);
    autoCheckTimer = setTimeout(() => {
      if (!solved && placedIndices.length === expectedLen) {
        checkCurrentAnswer();
      }
    }, 180);
  }
}

function removeSlotAt(slotPos) {
  if (!currentItem || solved) return;
  if (slotPos < 0 || slotPos >= placedIndices.length) return;
  if (autoCheckTimer) {
    clearTimeout(autoCheckTimer);
    autoCheckTimer = null;
  }
  placedIndices.splice(slotPos, 1);
  // Shift hint tracking for positions after removed slot
  const nextHints = new Set();
  hintedPositions.forEach((p) => {
    if (p < slotPos) nextHints.add(p);
    else if (p > slotPos) nextHints.add(p - 1);
  });
  hintedPositions = nextHints;
  renderTrayAndBank();
}

function applyOneStepHint() {
  if (!currentItem || solved) return;
  const answerTokens = currentItem.answerTokens || [];
  const tiles = currentItem.tiles || [];
  if (answerTokens.length === 0) return;

  if (autoCheckTimer) {
    clearTimeout(autoCheckTimer);
    autoCheckTimer = null;
  }

  usedHintOnCurrent = true;
  if (streak > 0) {
    streak = 0;
    updateScoreBadge('reset');
  }

  // Find first mismatch or empty position
  let mismatchPos = 0;
  while (
    mismatchPos < placedIndices.length &&
    mismatchPos < answerTokens.length &&
    tiles[placedIndices[mismatchPos]] === answerTokens[mismatchPos]
  ) {
    mismatchPos += 1;
  }

  if (mismatchPos >= answerTokens.length) return;

  // Trim any incorrect suffix from mismatchPos onwards
  if (mismatchPos < placedIndices.length) {
    placedIndices = placedIndices.slice(0, mismatchPos);
    const nextHints = new Set();
    hintedPositions.forEach((p) => {
      if (p < mismatchPos) nextHints.add(p);
    });
    hintedPositions = nextHints;
  }

  // Find first unused bank tile matching answerTokens[mismatchPos]
  const targetText = answerTokens[mismatchPos];
  const usedSet = new Set(placedIndices);
  let foundIdx = -1;
  for (let i = 0; i < tiles.length; i++) {
    if (!usedSet.has(i) && tiles[i] === targetText) {
      foundIdx = i;
      break;
    }
  }

  if (foundIdx >= 0) {
    placedIndices.push(foundIdx);
    hintedPositions.add(mismatchPos);
    renderTrayAndBank();

    const feedbackEl = document.getElementById('susun-feedback');
    if (feedbackEl) {
      feedbackEl.className = FEEDBACK_NEUTRAL;
      feedbackEl.textContent = `Petunjuk: keping "${targetText}" dipasang di posisi ke-${mismatchPos + 1}.`;
    }

    if (placedIndices.length === answerTokens.length) {
      autoCheckTimer = setTimeout(() => {
        if (!solved) checkCurrentAnswer();
      }, 260);
    }
  }
}

async function fetchBatch(cat, mode, difficulty, limit = 30) {
  const params = new URLSearchParams({
    cat,
    mode,
    difficulty,
    limit: String(limit),
  });
  const response = await fetch(`${batchEndpoint}?${params.toString()}`, {
    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
  });
  if (!response.ok) throw new Error(`HTTP ${response.status}`);
  return response.json();
}

function enqueueFreshItems(incoming) {
  if (!Array.isArray(incoming) || incoming.length === 0) return;
  const recentSet = new Set(seenIds);
  const queuedIds = new Set(queue.map((q) => q.id));
  const fresh = incoming.filter((it) => !recentSet.has(it.id) && !queuedIds.has(it.id));
  const toPush = fresh.length > 0 ? fresh : incoming.filter((it) => !queuedIds.has(it.id));
  queue.push(...(toPush.length > 0 ? toPush : incoming));
}

async function prefetchMoreIfNeeded() {
  if (isFetchingPrefetch || totalAvailable === 0 || queue.length > 6) return;
  const token = requestToken;
  isFetchingPrefetch = true;
  try {
    const data = await fetchBatch(activeCat, activeMode, activeDifficulty, 30);
    if (token !== requestToken) return;
    totalAvailable = Number(data.total || totalAvailable);
    enqueueFreshItems(data.items);
  } catch {
    // Silent retry
  } finally {
    if (token === requestToken) isFetchingPrefetch = false;
  }
}

function renderNextFromQueue() {
  resetStageVisuals();
  solved = false;
  usedHintOnCurrent = false;
  placedIndices = [];
  hintedPositions = new Set();

  if (queue.length === 0) {
    currentItem = null;
    updateSummaries();
    const meaningEl = document.getElementById('susun-prompt-meaning');
    const trayEl = document.getElementById('susun-answer-tray');
    const bankEl = document.getElementById('susun-tile-bank');
    const feedbackEl = document.getElementById('susun-feedback');
    if (meaningEl) meaningEl.textContent = 'Belum ada soal di kombinasi filter ini';
    if (trayEl) trayEl.innerHTML = '';
    if (bankEl) bankEl.innerHTML = '';
    if (feedbackEl) {
      feedbackEl.className = FEEDBACK_NEUTRAL;
      feedbackEl.textContent = 'Coba pilih bidang SSW atau mode latihan lain di Pengaturan Latihan.';
    }
    return;
  }

  if (currentItem && queue.length > 1 && queue[0].id === currentItem.id) {
    queue.push(queue.shift());
  }

  currentItem = queue.shift();
  if (currentItem?.id) {
    seenIds.push(currentItem.id);
    if (seenIds.length > 80) seenIds.shift();
  }
  updateSummaries();
  renderPromptForItem(currentItem);

  // Predictively prefetch Neural MP3 audio into RAM for 0ms playback delay
  if (currentItem.puzzleMode === 'kalimat') {
    if (currentItem.exampleAudioUrl) prefetchJapaneseAudio(currentItem.exampleAudioUrl);
    if (currentItem.audioUrl) prefetchJapaneseAudio(currentItem.audioUrl);
    if (queue[0]?.exampleAudioUrl) prefetchJapaneseAudio(queue[0].exampleAudioUrl);
  } else {
    if (currentItem.audioUrl) prefetchJapaneseAudio(currentItem.audioUrl);
    if (currentItem.exampleAudioUrl) prefetchJapaneseAudio(currentItem.exampleAudioUrl);
    if (queue[0]?.audioUrl) prefetchJapaneseAudio(queue[0].audioUrl);
  }

  prefetchMoreIfNeeded();
}

async function reloadBatchForCurrentFilter() {
  const token = ++requestToken;
  isFetchingPrefetch = false;
  seenIds = [];
  resetStageVisuals();
  syncFilterButtons();
  updateSummaries();
  syncUrl();

  const stageLoader = document.getElementById('susun-stage-loader');
  if (stageLoader) stageLoader.classList.remove('hidden');

  const feedbackEl = document.getElementById('susun-feedback');
  if (feedbackEl) {
    feedbackEl.className = FEEDBACK_NEUTRAL;
    feedbackEl.textContent = 'Menyiapkan keping susunan kata...';
  }

  try {
    const data = await fetchBatch(activeCat, activeMode, activeDifficulty, 30);
    if (token !== requestToken) return;
    totalAvailable = Number(data.total || 0);
    queue = Array.isArray(data.items) ? [...data.items] : [];
    renderNextFromQueue();
  } catch {
    if (token !== requestToken) return;
    if (feedbackEl) {
      feedbackEl.className = FEEDBACK_ERROR;
      feedbackEl.textContent = 'Gagal memuat soal. Coba tekan Acak Soal lagi.';
    }
  } finally {
    if (token === requestToken && stageLoader) {
      stageLoader.classList.add('hidden');
    }
  }
}

export function initKotobaSusunKataPage() {
  const workspace = document.getElementById('kotoba-susun-workspace');
  if (!workspace) return;

  batchEndpoint = workspace.dataset.batchUrl || '/kotoba/susun-kata/batch';
  activeCat = workspace.dataset.initialCat || 'semua';
  activeMode = workspace.dataset.initialMode || 'kana';
  activeDifficulty = workspace.dataset.initialDifficulty || 'medium';

  initSfx({
    correctUrl: workspace.dataset.correctSound || '/sounds/correct.mp3',
    wrongUrl: workspace.dataset.wrongSound || '/sounds/wrong.mp3',
  });
  syncSfxButton();

  applyFilterPanelState(window.innerWidth < 1024);

  const initialScript = document.getElementById('kotoba-susun-initial-batch');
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

    if (event.target.closest('[data-toggle-susun-filter]')) {
      applyFilterPanelState(!filterMinimized);
      return;
    }

    if (event.target.closest('[data-toggle-voice-speed]')) {
      toggleVoiceSpeed();
      syncFilterButtons();
      return;
    }

    const speakBtn = event.target.closest('[data-speak-current]');
    if (speakBtn && currentItem) {
      const isSentence = currentItem.puzzleMode === 'kalimat';
      speakJapanese({
        audioUrl: isSentence ? currentItem.exampleAudioUrl || '' : currentItem.audioUrl || '',
        text: isSentence ? currentItem.example : currentItem.reading || currentItem.word,
        buttonEl: speakBtn,
      });
      return;
    }

    const speakExBtn = event.target.closest('[data-speak-example]');
    if (speakExBtn && currentItem?.example) {
      speakJapanese({
        audioUrl: currentItem.exampleAudioUrl || '',
        text: currentItem.example,
        buttonEl: speakExBtn,
      });
      return;
    }

    const modeBtn = event.target.closest('.susun-mode-btn[data-susun-mode]');
    if (modeBtn) {
      const next = modeBtn.dataset.susunMode;
      if (next && next !== activeMode) {
        activeMode = next;
        reloadBatchForCurrentFilter();
      }
      return;
    }

    const diffBtn = event.target.closest('.susun-diff-btn[data-susun-diff]');
    if (diffBtn) {
      const next = diffBtn.dataset.susunDiff;
      if (next && next !== activeDifficulty) {
        activeDifficulty = next;
        reloadBatchForCurrentFilter();
      }
      return;
    }

    const catBtn = event.target.closest('.susun-cat-btn[data-susun-cat]');
    if (catBtn) {
      const next = catBtn.dataset.susunCat;
      if (next && next !== activeCat) {
        activeCat = next;
        reloadBatchForCurrentFilter();
      }
      return;
    }

    const bankBtn = event.target.closest('[data-bank-tile]');
    if (bankBtn) {
      const idx = Number(bankBtn.getAttribute('data-bank-tile'));
      if (!Number.isNaN(idx)) placeBankTile(idx);
      return;
    }

    const placedBtn = event.target.closest('[data-remove-slot]');
    if (placedBtn) {
      const pos = Number(placedBtn.getAttribute('data-remove-slot'));
      if (!Number.isNaN(pos)) removeSlotAt(pos);
      return;
    }

    if (event.target.closest('[data-susun-backspace]')) {
      if (placedIndices.length > 0) removeSlotAt(placedIndices.length - 1);
      return;
    }

    if (event.target.closest('[data-susun-clear]')) {
      if (!solved && placedIndices.length > 0) {
        if (autoCheckTimer) {
          clearTimeout(autoCheckTimer);
          autoCheckTimer = null;
        }
        placedIndices = [];
        hintedPositions = new Set();
        renderTrayAndBank();
      }
      return;
    }

    if (event.target.closest('[data-susun-hint]')) {
      applyOneStepHint();
      return;
    }

    if (event.target.closest('[data-susun-check]')) {
      checkCurrentAnswer();
      return;
    }

    if (event.target.closest('[data-next-susun]')) {
      if (queue.length === 0) {
        reloadBatchForCurrentFilter();
      } else {
        renderNextFromQueue();
      }
    }
  });

  document.addEventListener('keydown', (event) => {
    const tag = (event.target?.tagName || '').toLowerCase();
    if (tag === 'input' || tag === 'textarea' || tag === 'select') return;

    if (event.key === 'Backspace') {
      if (!solved && placedIndices.length > 0) {
        event.preventDefault();
        removeSlotAt(placedIndices.length - 1);
      }
    } else if (event.key === 'Enter') {
      if (tag === 'button' || tag === 'a') return;
      if (solved || placedIndices.length > 0) {
        event.preventDefault();
        checkCurrentAnswer();
      }
    } else if (event.key === 'ArrowRight') {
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
