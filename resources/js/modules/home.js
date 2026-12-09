let currentLevel = 'semua';
let currentMode = 'Latihan Santai';

export function setPracticeMode(mode) {
  currentMode = mode;
  const btnSantai = document.getElementById('mode-santai');
  const btnSimulasi = document.getElementById('mode-simulasi');
  const helper = document.getElementById('mode-helper');

  if (!btnSantai || !btnSimulasi || !helper) return;

  if (mode === 'Latihan Santai') {
    btnSantai.setAttribute('aria-selected', 'true');
    btnSantai.className = 'inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-full bg-light-primary text-light-on-primary transition-colors duration-state-change ease-state-change';
    btnSimulasi.setAttribute('aria-selected', 'false');
    btnSimulasi.className = 'inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-full text-light-on-surface-variant hover:text-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change';
    helper.textContent = 'Belajar santai tanpa batas waktu, lengkap dengan pembahasan instan di tiap soal.';
  } else {
    btnSimulasi.setAttribute('aria-selected', 'true');
    btnSimulasi.className = 'inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-full bg-light-primary text-light-on-primary transition-colors duration-state-change ease-state-change';
    btnSantai.setAttribute('aria-selected', 'false');
    btnSantai.className = 'inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-full text-light-on-surface-variant hover:text-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change';
    helper.textContent = 'Dengan pengatur waktu dan skor evaluasi di akhir sesi.';
  }
}

export function filterLevel(level) {
  currentLevel = level;
  const tabs = document.querySelectorAll('.level-tab');
  tabs.forEach((tab) => {
    const isActive = tab.getAttribute('data-level') === level;
    tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
    tab.className = isActive
      ? 'level-tab px-gutter-md py-gutter-sm rounded-full bg-light-primary text-light-on-primary transition-colors duration-state-change ease-state-change'
      : 'level-tab px-gutter-md py-gutter-sm rounded-full text-light-on-surface-variant hover:text-light-primary hover:bg-light-surface transition-colors duration-state-change ease-state-change';
  });

  const cards = document.querySelectorAll('[data-module-card]');
  cards.forEach((card) => {
    const levels = (card.getAttribute('data-levels') || '').split(',');
    const show = level === 'semua' || levels.includes(level);
    card.classList.toggle('hidden', !show);

    const badge = card.querySelector('.level-badge-text');
    if (badge) {
      badge.textContent = level === 'semua' ? 'N5–N1' : (level === 'pemula' ? 'Pemula' : level);
    }
  });

  ['group-dasar', 'group-ujian'].forEach((groupId) => {
    const group = document.getElementById(groupId);
    if (!group) return;
    const visibleCards = group.querySelectorAll('[data-module-card]:not(.hidden)').length;
    group.classList.toggle('hidden', visibleCards === 0);
  });
}

export function openLaunchModal(moduleName, overrideLevel, overrideMode) {
  const modal = document.getElementById('launch-modal');
  if (!modal) return;

  const levelLabel = overrideLevel || (currentLevel === 'semua' ? 'Semua Level' : currentLevel);
  const modeLabel = overrideMode || currentMode;

  const metaEl = document.getElementById('modal-meta');
  const titleEl = document.getElementById('modal-title');
  const descEl = document.getElementById('modal-desc');

  if (metaEl) metaEl.textContent = `SEGERA HADIR • ${levelLabel}`.toUpperCase();
  if (titleEl) titleEl.textContent = `Modul ${moduleName}`;
  if (descEl) {
    descEl.textContent = `Modul ${moduleName} (${levelLabel}) sedang dalam tahap pengembangan. Sementara itu, Anda dapat melatih 2.387 Kanji N5–N1 atau Hiragana & Katakana yang sudah aktif penuh.`;
  }

  modal.classList.remove('hidden');
  document.body.classList.add('overflow-hidden');
}

export function closeLaunchModal() {
  const modal = document.getElementById('launch-modal');
  if (!modal) return;

  modal.classList.add('hidden');
  document.body.classList.remove('overflow-hidden');
}

export function checkMiniQuiz(btn, isCorrect) {
  const feedback = document.getElementById('mini-quiz-feedback');
  const buttons = document.querySelectorAll('.mini-quiz-btn');
  buttons.forEach((b) => {
    b.className = 'mini-quiz-btn px-gutter-md py-gutter-sm rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change';
  });
  if (isCorrect) {
    btn.className = 'mini-quiz-btn px-gutter-md py-gutter-sm rounded-full border border-light-primary bg-light-primary text-light-on-primary transition-colors duration-state-change ease-state-change';
    if (feedback) {
      feedback.textContent = 'Benar! Huruf あ dibaca "a". Yuk lanjut latihan lainnya!';
      feedback.className = 'font-label text-label-md text-success text-center';
    }
  } else {
    btn.className = 'mini-quiz-btn px-gutter-md py-gutter-sm rounded-full border border-light-error bg-light-error-container text-light-on-error-container transition-colors duration-state-change ease-state-change';
    if (feedback) {
      feedback.textContent = 'Hampir tepat! Coba ketuk pilihan lainnya ya.';
      feedback.className = 'font-label text-label-md text-light-error text-center';
    }
  }
}

export function initHomePage() {
  document.addEventListener('click', (event) => {
    const launchBtn = event.target.closest('[data-launch-module]');
    if (launchBtn) {
      openLaunchModal(
        launchBtn.dataset.launchModule,
        launchBtn.dataset.launchLevel || undefined,
        launchBtn.dataset.launchMode || undefined
      );
      return;
    }

    const closeBtn = event.target.closest('[data-close-modal]');
    if (closeBtn) {
      closeLaunchModal();
      return;
    }

    const modal = document.getElementById('launch-modal');
    if (modal && event.target === modal) {
      closeLaunchModal();
    }
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      const modal = document.getElementById('launch-modal');
      if (modal && !modal.classList.contains('hidden')) {
        closeLaunchModal();
      }
    }
  });

  // Expose helpers for any programmatic/template calls
  Object.assign(window, {
    setPracticeMode,
    filterLevel,
    openLaunchModal,
    closeLaunchModal,
    checkMiniQuiz,
  });
}
