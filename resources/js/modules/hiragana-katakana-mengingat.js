import { BASIC_KANA_ROWS, DAKUTEN_KANA_ROWS, KANA_ROWS, YOON_KANA_ROWS } from '../data/kana-rows';
import {
  initSfx,
  isSfxEnabled,
  playCorrectSound,
  playWrongSound,
  toggleSfx,
  triggerWrongVibration,
} from '../utils/sfx';

const ROMAJI_BY_GROUP = {
  basic: Array.from(new Set(BASIC_KANA_ROWS.flatMap((row) => row.items.map((item) => item.r)))),
  dakuten: Array.from(
    new Set([...DAKUTEN_KANA_ROWS, ...BASIC_KANA_ROWS].flatMap((row) => row.items.map((item) => item.r)))
  ),
  yoon: Array.from(new Set(YOON_KANA_ROWS.flatMap((row) => row.items.map((item) => item.r)))),
};

const GROUP_TAB_ACTIVE =
  'kana-group-tab inline-flex items-center justify-center gap-1 px-2 py-1.5 min-h-[36px] rounded-full bg-light-primary text-light-on-primary font-label text-[12px] transition-colors touch-manipulation';

const GROUP_TAB_INACTIVE =
  'kana-group-tab inline-flex items-center justify-center gap-1 px-2 py-1.5 min-h-[36px] rounded-full text-light-on-surface-variant hover:text-light-primary font-label text-[12px] transition-colors touch-manipulation';

const SCRIPT_BTN_ACTIVE =
  'quiz-script-btn inline-flex items-center justify-center px-2 sm:px-gutter-md py-2 sm:py-gutter-xs min-h-[40px] sm:min-h-[34px] rounded-full bg-light-primary text-light-on-primary transition-colors duration-state-change ease-state-change whitespace-nowrap touch-manipulation';

const SCRIPT_BTN_INACTIVE =
  'quiz-script-btn inline-flex items-center justify-center px-2 sm:px-gutter-md py-2 sm:py-gutter-xs min-h-[40px] sm:min-h-[34px] rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low/70 transition-colors duration-state-change ease-state-change whitespace-nowrap touch-manipulation';

const OPT_BTN_BASE =
  'shuffle-opt-btn jp-opt-btn relative inline-flex items-center justify-center px-gutter-md py-3.5 sm:py-gutter-md min-h-[54px] sm:min-h-[52px] rounded-lg sm:rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:bg-light-surface-container-low hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.97] transition-all duration-state-change ease-state-change touch-manipulation';

const OPT_BTN_CORRECT =
  'shuffle-opt-btn relative inline-flex items-center justify-center px-gutter-md py-3.5 sm:py-gutter-md min-h-[54px] sm:min-h-[52px] rounded-lg sm:rounded-full border border-success bg-success text-white shadow-sm transition-all duration-state-change ease-state-change touch-manipulation';

const OPT_BTN_ERROR =
  'shuffle-opt-btn relative inline-flex items-center justify-center px-gutter-md py-3.5 sm:py-gutter-md min-h-[54px] sm:min-h-[52px] rounded-lg sm:rounded-full border border-light-error bg-light-error-container text-light-on-error-container opacity-75 cursor-not-allowed transition-all duration-state-change ease-state-change touch-manipulation';

const STAGE_BASE =
  'relative overflow-hidden py-6 sm:py-gutter-xl px-gutter-md sm:px-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col items-center justify-center text-center gap-gutter-sm min-h-[152px] sm:min-h-[200px] transition-colors duration-state-change ease-state-change';

const STAGE_CORRECT =
  'relative overflow-hidden py-6 sm:py-gutter-xl px-gutter-md sm:px-gutter-lg rounded-md bg-success/5 border border-success/50 flex flex-col items-center justify-center text-center gap-gutter-sm min-h-[152px] sm:min-h-[200px] transition-colors duration-state-change ease-state-change';

const STAGE_WRONG =
  'relative overflow-hidden py-6 sm:py-gutter-xl px-gutter-md sm:px-gutter-lg rounded-md bg-light-error-container/30 border border-light-error/60 flex flex-col items-center justify-center text-center gap-gutter-sm min-h-[152px] sm:min-h-[200px] transition-colors duration-state-change ease-state-change';

const FILTER_PANEL_EXPANDED =
  'lg:col-span-5 flex flex-col gap-3 sm:gap-gutter-md lg:gap-gutter-lg p-3.5 sm:p-gutter-md lg:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change';

const FILTER_PANEL_MINIMIZED =
  'lg:col-span-12 max-w-[760px] w-full mx-auto flex flex-col px-3.5 py-2.5 sm:px-gutter-lg sm:py-gutter-md rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change';

const QUIZ_PANEL_SPLIT =
  'lg:col-span-7 flex flex-col gap-3 sm:gap-gutter-lg p-3.5 sm:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change';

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

let quizScript = 'hiragana';
let activeGroupTab = 'basic';
let selectedRows = new Set(['a', 'ka', 'sa', 'ta']);
let filterMinimized = false;
let currentQuestion = null;
let totalAnswered = 0;
let totalCorrect = 0;
let streak = 0;
let questionSolved = false;
let autoNextTimer = null;
let wrongStageTimer = null;

function clearAutoNextTimer() {
  if (autoNextTimer) {
    clearTimeout(autoNextTimer);
    autoNextTimer = null;
  }
}

function clearWrongStageTimer() {
  if (wrongStageTimer) {
    clearTimeout(wrongStageTimer);
    wrongStageTimer = null;
  }
}

function restartAnimation(el, className) {
  if (!el) return;
  el.classList.remove('animate-kana-in', 'animate-kana-correct', 'animate-kana-shake', 'animate-score-bump', 'animate-drill-progress');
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

function updateGroupCountBadges() {
  const counts = { basic: 0, dakuten: 0, yoon: 0 };
  KANA_ROWS.forEach((row) => {
    if (selectedRows.has(row.id) && counts[row.group] !== undefined) {
      counts[row.group] += 1;
    }
  });

  ['basic', 'dakuten', 'yoon'].forEach((group) => {
    const el = document.getElementById(`group-count-${group}`);
    if (el) el.textContent = `(${counts[group]})`;
  });
}

function setActiveGroupTab(group) {
  activeGroupTab = group;

  document.querySelectorAll('.kana-group-tab[data-kana-group-tab]').forEach((tab) => {
    const isActive = tab.getAttribute('data-kana-group-tab') === group;
    tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
    tab.className = isActive ? GROUP_TAB_ACTIVE : GROUP_TAB_INACTIVE;
  });

  document.querySelectorAll('[data-kana-group-panel]').forEach((panel) => {
    const isMatch = panel.getAttribute('data-kana-group-panel') === group;
    panel.classList.toggle('hidden', !isMatch);
  });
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

function syncCheckboxesFromState() {
  document.querySelectorAll('[data-row-checkbox]').forEach((input) => {
    input.checked = selectedRows.has(input.value);
  });
  updateGroupCountBadges();
}

function getActivePool() {
  const pool = [];
  KANA_ROWS.forEach((row) => {
    if (!selectedRows.has(row.id)) return;
    row.items.forEach((item) => {
      if (quizScript === 'hiragana' || quizScript === 'both') {
        pool.push({ char: item.h, romaji: item.r, rowLabel: row.label, group: row.group, typeLabel: 'Hiragana' });
      }
      if (quizScript === 'katakana' || quizScript === 'both') {
        pool.push({ char: item.k, romaji: item.r, rowLabel: row.label, group: row.group, typeLabel: 'Katakana' });
      }
    });
  });
  return pool;
}

function resetStageVisuals() {
  clearWrongStageTimer();
  const stageEl = document.getElementById('quiz-stage');
  const progressBar = document.getElementById('quiz-progress-bar');
  if (stageEl) {
    stageEl.className = STAGE_BASE;
    stageEl.classList.remove('animate-kana-shake');
  }
  if (progressBar) {
    progressBar.classList.add('hidden');
    progressBar.classList.remove('animate-drill-progress');
  }
}

export function selectAllRows(selectAll) {
  selectedRows = selectAll ? new Set(KANA_ROWS.map((r) => r.id)) : new Set();
  syncCheckboxesFromState();
  nextShuffleQuestion();
}

export function selectGroupRows(group, selectAll) {
  KANA_ROWS.forEach((row) => {
    if (row.group !== group) return;
    if (selectAll) {
      selectedRows.add(row.id);
    } else {
      selectedRows.delete(row.id);
    }
  });
  syncCheckboxesFromState();
  nextShuffleQuestion();
}

export function toggleRow(rowId, isChecked) {
  if (typeof isChecked === 'boolean') {
    if (isChecked) {
      selectedRows.add(rowId);
    } else {
      selectedRows.delete(rowId);
    }
  } else if (selectedRows.has(rowId)) {
    selectedRows.delete(rowId);
  } else {
    selectedRows.add(rowId);
  }
  updateGroupCountBadges();
  nextShuffleQuestion();
}

export function setQuizScript(script) {
  quizScript = script;
  document.querySelectorAll('.quiz-script-btn').forEach((btn) => {
    const active = btn.getAttribute('data-quiz-script') === script;
    btn.setAttribute('aria-checked', active ? 'true' : 'false');
    btn.className = active ? SCRIPT_BTN_ACTIVE : SCRIPT_BTN_INACTIVE;
  });
  nextShuffleQuestion();
}

function updateCompactSummary() {
  const el = document.getElementById('filter-compact-summary');
  if (!el) return;

  const scriptLabel = SCRIPT_LABELS[quizScript] || 'Hiragana';
  const activeLabels = KANA_ROWS.filter((r) => selectedRows.has(r.id)).map((r) => r.label);

  if (activeLabels.length === 0) {
    el.textContent = `${scriptLabel} • Belum ada baris dipilih`;
  } else if (activeLabels.length === KANA_ROWS.length) {
    el.textContent = `${scriptLabel} • Semua Baris (${KANA_ROWS.length})`;
  } else if (activeLabels.length > 5) {
    el.textContent = `${scriptLabel} • ${activeLabels.length} Baris (${activeLabels.slice(0, 4).join(', ')}…)`;
  } else {
    el.textContent = `${scriptLabel} • ${activeLabels.length} Baris (${activeLabels.join(', ')})`;
  }
}

export function setFilterMinimized(minimized) {
  filterMinimized = Boolean(minimized);

  const filterPanel = document.getElementById('filter-panel');
  const quizPanel = document.getElementById('quiz-panel');
  const filterBody = document.getElementById('filter-body');
  const filterSubtitle = document.getElementById('filter-subtitle');
  const compactSummary = document.getElementById('filter-compact-summary');
  const toggleBtn = document.querySelector('[data-toggle-filter]');
  const toggleLabel = document.getElementById('filter-toggle-label');
  const toggleIcon = document.getElementById('filter-toggle-icon');

  if (filterPanel) {
    filterPanel.className = filterMinimized ? FILTER_PANEL_MINIMIZED : FILTER_PANEL_EXPANDED;
  }
  if (quizPanel) {
    quizPanel.className = filterMinimized ? QUIZ_PANEL_FOCUS : QUIZ_PANEL_SPLIT;
  }
  if (filterBody) {
    filterBody.className = filterMinimized
      ? 'hidden flex-col gap-3 sm:gap-gutter-md pt-1 lg:pt-0'
      : 'flex flex-col gap-3 sm:gap-gutter-md pt-1 lg:pt-0';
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

export function nextShuffleQuestion() {
  clearAutoNextTimer();
  resetStageVisuals();
  updateCompactSummary();

  const pool = getActivePool();
  const summary = document.getElementById('pool-summary');
  const charEl = document.getElementById('quiz-char');
  const badgeEl = document.getElementById('quiz-type-badge');
  const optionsEl = document.getElementById('quiz-options');
  const feedbackEl = document.getElementById('quiz-feedback');

  questionSolved = false;
  const activeRowLabels = KANA_ROWS.filter((r) => selectedRows.has(r.id)).map((r) => r.label);

  if (pool.length === 0) {
    currentQuestion = null;
    if (summary) summary.textContent = '0 Huruf dipilih';
    if (charEl) {
      charEl.className = 'font-display text-[64px] leading-[72px] sm:text-[72px] sm:leading-[80px] text-light-primary select-none';
      charEl.textContent = '？';
      restartAnimation(charEl, 'animate-kana-in');
    }
    if (badgeEl) badgeEl.textContent = 'Belum ada baris dipilih';
    if (optionsEl) optionsEl.innerHTML = '';
    if (feedbackEl) {
      feedbackEl.textContent = 'Tekan "Atur" lalu centang minimal 1 baris huruf.';
      feedbackEl.className = FEEDBACK_NEUTRAL;
    }
    return;
  }

  if (summary) {
    const labelSummary =
      activeRowLabels.length > 6
        ? `${activeRowLabels.slice(0, 5).join(', ')} +${activeRowLabels.length - 5} baris`
        : activeRowLabels.join(', ');
    summary.textContent = `${pool.length} Huruf • Baris: ${labelSummary}`;
  }

  const candidates =
    pool.length > 1 && currentQuestion
      ? pool.filter((item) => item.char !== currentQuestion.char)
      : pool;

  const picked = candidates[Math.floor(Math.random() * candidates.length)];
  currentQuestion = picked;

  if (charEl) {
    const isMultiChar = Array.from(picked.char).length > 1;
    charEl.className = isMultiChar
      ? 'font-display text-[48px] leading-[58px] sm:text-[60px] sm:leading-[70px] text-light-primary select-none break-keep'
      : 'font-display text-[64px] leading-[72px] sm:text-[72px] sm:leading-[80px] text-light-primary select-none';
    charEl.textContent = picked.char;
    restartAnimation(charEl, 'animate-kana-in');
  }
  if (badgeEl) badgeEl.textContent = `${picked.typeLabel} • Baris ${picked.rowLabel}`;

  const distractorPool = ROMAJI_BY_GROUP[picked.group] || ROMAJI_BY_GROUP.basic;
  const distractors = shuffleArray(distractorPool.filter((r) => r !== picked.romaji)).slice(0, 3);
  const choices = shuffleArray([picked.romaji, ...distractors]);

  if (optionsEl) {
    optionsEl.innerHTML = choices
      .map(
        (choice, index) => `
          <button type="button" data-option-choice="${choice}" data-option-index="${index + 1}" class="${OPT_BTN_BASE}">
            <span class="hidden md:inline-flex items-center justify-center w-5 h-5 rounded-full bg-light-surface-container-low border border-light-outline-variant font-mono text-[11px] text-light-on-surface-variant absolute left-3" aria-hidden="true">${index + 1}</span>
            <span class="font-label text-[16px] leading-6 sm:text-label-lg" data-design-text-token="label-lg">${choice}</span>
          </button>
        `
      )
      .join('');
  }

  if (feedbackEl) {
    feedbackEl.textContent = 'Pilih bacaan romaji yang tepat!';
    feedbackEl.className = FEEDBACK_NEUTRAL;
  }
}

export function checkShuffleAnswer(btn, chosen) {
  if (!currentQuestion || questionSolved || btn.disabled) return;

  const feedbackEl = document.getElementById('quiz-feedback');
  const charEl = document.getElementById('quiz-char');
  const stageEl = document.getElementById('quiz-stage');
  const progressBar = document.getElementById('quiz-progress-bar');

  if (chosen === currentQuestion.romaji) {
    questionSolved = true;
    totalAnswered += 1;
    totalCorrect += 1;
    streak += 1;
    playCorrectSound();
    updateScoreBadge('bump');

    document.querySelectorAll('.shuffle-opt-btn').forEach((b) => {
      b.disabled = true;
      if (b !== btn && !b.classList.contains('opacity-75')) {
        b.classList.add('opacity-50');
      }
    });

    btn.className = OPT_BTN_CORRECT;
    if (stageEl) stageEl.className = STAGE_CORRECT;
    if (charEl) restartAnimation(charEl, 'animate-kana-correct');

    if (progressBar) {
      progressBar.classList.remove('hidden');
      restartAnimation(progressBar, 'animate-drill-progress');
    }

    if (feedbackEl) {
      const streakText = streak >= 3 ? ` 🔥 ${streak}x beruntun!` : '';
      feedbackEl.textContent = `Benar! ${currentQuestion.char} dibaca "${currentQuestion.romaji}"${streakText}`;
      feedbackEl.className = FEEDBACK_SUCCESS;
    }

    clearAutoNextTimer();
    autoNextTimer = setTimeout(() => {
      nextShuffleQuestion();
    }, 650);
  } else {
    const hadStreak = streak > 0;
    totalAnswered += 1;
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
      clearWrongStageTimer();
      wrongStageTimer = setTimeout(() => {
        if (!questionSolved && stageEl) {
          stageEl.className = STAGE_BASE;
        }
      }, 320);
    }

    if (feedbackEl) {
      feedbackEl.textContent = hadStreak
        ? 'Belum tepat! Streak kembali ke 0. Coba pilihan lain ya.'
        : 'Belum tepat! Coba pilihan lain ya.';
      feedbackEl.className = FEEDBACK_ERROR;
    }
  }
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

export function initMengingatPage() {
  const workspace = document.getElementById('mengingat-workspace');
  if (workspace) {
    initSfx({
      correctUrl: workspace.dataset.correctSound,
      wrongUrl: workspace.dataset.wrongSound,
    });
  }
  syncSfxButton();

  const checkedInputs = document.querySelectorAll('[data-row-checkbox]:checked');
  if (checkedInputs.length > 0) {
    selectedRows = new Set(Array.from(checkedInputs).map((el) => el.value));
  }
  updateGroupCountBadges();

  // Start minimized on mobile/tablet (< 1024px) so the game fits comfortably on 1 screen
  setFilterMinimized(window.innerWidth < 1024);

  document.addEventListener('change', (event) => {
    const checkbox = event.target.closest('[data-row-checkbox]');
    if (!checkbox) return;
    toggleRow(checkbox.value, checkbox.checked);
  });

  document.addEventListener('click', (event) => {
    const sfxBtn = event.target.closest('[data-toggle-sfx]');
    if (sfxBtn) {
      toggleSfx();
      syncSfxButton();
      return;
    }

    const toggleBtn = event.target.closest('[data-toggle-filter]');
    if (toggleBtn) {
      setFilterMinimized(!filterMinimized);
      return;
    }

    const groupTab = event.target.closest('.kana-group-tab[data-kana-group-tab]');
    if (groupTab) {
      const group = groupTab.getAttribute('data-kana-group-tab');
      if (group) setActiveGroupTab(group);
      return;
    }

    const activeGroupAction = event.target.closest('[data-select-active-group]');
    if (activeGroupAction) {
      selectGroupRows(activeGroupTab, activeGroupAction.getAttribute('data-select-active-group') === 'all');
      return;
    }

    const selectBtn = event.target.closest('[data-select-rows]');
    if (selectBtn) {
      selectAllRows(selectBtn.getAttribute('data-select-rows') === 'all');
      return;
    }

    const scriptBtn = event.target.closest('.quiz-script-btn[data-quiz-script]');
    if (scriptBtn) {
      setQuizScript(scriptBtn.getAttribute('data-quiz-script'));
      return;
    }

    const nextBtn = event.target.closest('[data-next-question]');
    if (nextBtn) {
      nextShuffleQuestion();
      return;
    }

    const optionBtn = event.target.closest('[data-option-choice]');
    if (optionBtn) {
      checkShuffleAnswer(optionBtn, optionBtn.getAttribute('data-option-choice'));
    }
  });

  document.addEventListener('keydown', (event) => {
    const tag = event.target?.tagName;
    if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT') return;

    if (event.key >= '1' && event.key <= '4') {
      const btn = document.querySelector(`.shuffle-opt-btn[data-option-index="${event.key}"]`);
      if (btn && !btn.disabled) {
        event.preventDefault();
        checkShuffleAnswer(btn, btn.getAttribute('data-option-choice'));
      }
      return;
    }

    if (event.code === 'Space' || event.key === 'ArrowRight') {
      if (tag === 'BUTTON' || tag === 'A') return;
      event.preventDefault();
      nextShuffleQuestion();
    }
  });

  nextShuffleQuestion();

  Object.assign(window, {
    selectAllRows,
    selectGroupRows,
    toggleRow,
    setQuizScript,
    setFilterMinimized,
    nextShuffleQuestion,
    checkShuffleAnswer,
  });
}
