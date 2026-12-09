import {
  initSfx,
  isSfxEnabled,
  playCorrectSound,
  playWrongSound,
  toggleSfx,
  triggerWrongVibration,
} from '../utils/sfx';
import {
  SAMPLE_POINTS,
  computeKanjiGrade,
  scoreStroke,
} from '../utils/stroke-scorer';

const SVG_NS = 'http://www.w3.org/2000/svg';

const CHIP_ACTIVE =
  'inline-flex items-center justify-center px-2 py-2 min-h-[38px] rounded-full bg-light-primary text-light-on-primary transition-colors duration-state-change ease-state-change whitespace-nowrap touch-manipulation';

const CHIP_INACTIVE =
  'inline-flex items-center justify-center px-2 py-2 min-h-[38px] rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low/70 transition-colors duration-state-change ease-state-change whitespace-nowrap touch-manipulation';

const FILTER_PANEL_EXPANDED =
  'lg:col-span-4 flex flex-col gap-3 sm:gap-gutter-md p-3.5 sm:p-gutter-md lg:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change';

const FILTER_PANEL_MINIMIZED =
  'lg:col-span-12 max-w-[760px] w-full mx-auto flex flex-col px-3.5 py-2.5 sm:px-gutter-lg sm:py-gutter-md rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change';

const QUIZ_PANEL_SPLIT =
  'lg:col-span-8 flex flex-col gap-3 sm:gap-gutter-md p-3.5 sm:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change';

const QUIZ_PANEL_FOCUS =
  'lg:col-span-12 max-w-[760px] w-full mx-auto flex flex-col gap-3 sm:gap-gutter-md p-3.5 sm:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change';

const STREAK_BADGE_IDLE =
  'inline-flex items-center gap-1 font-mono text-[11px] sm:text-mono-sm tabular-nums px-2 sm:px-3 py-1 sm:py-gutter-xs rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface-variant whitespace-nowrap transition-colors duration-state-change ease-state-change';

const STREAK_BADGE_ACTIVE =
  'inline-flex items-center gap-1 font-mono text-[11px] sm:text-mono-sm tabular-nums px-2 sm:px-3 py-1 sm:py-gutter-xs rounded-full bg-light-secondary-container border border-light-outline-variant text-light-primary whitespace-nowrap transition-colors duration-state-change ease-state-change';

const FEEDBACK_NEUTRAL =
  'font-body text-[13px] leading-[20px] sm:text-body-md text-light-on-surface-variant text-center min-h-[20px] sm:min-h-[24px]';

const FEEDBACK_SUCCESS =
  'font-label text-[13px] leading-[20px] sm:text-label-md text-success text-center min-h-[20px] sm:min-h-[24px]';

const FEEDBACK_ERROR =
  'font-label text-[13px] leading-[20px] sm:text-label-md text-light-error text-center min-h-[20px] sm:min-h-[24px]';

const DIFF_LABELS = {
  all: 'Semua Kesulitan',
  easy: 'Mudah (1–6)',
  medium: 'Menengah (7–12)',
  hard: 'Sulit (13+)',
};

const GUIDE_LABELS = {
  trace: 'Jiplak',
  memory: 'Ingatan',
  free: 'Bebas',
};

const GUIDE_DESCS = {
  trace: 'Garis bayangan, titik bernomor, dan panah arah aktif untuk melatih urutan yang benar.',
  memory: 'Tanpa garis bayangan! Tulis kanji dari ingatan (toleran sedikit geser posisi).',
  free: 'Mode coretan santai dengan Urungkan & toggle bayangan — cocok untuk latihan bebas.',
};

let batchEndpoint = '/kanji/menulis/batch';
let activeLevel = 'N5';
let activeDifficulty = 'all';
let guideMode = 'trace';
let autoNextEnabled = true;
let freeGhostVisible = true;
let filterMinimized = false;

let kanjiQueue = [];
let totalAvailable = 0;
let currentKanji = null;
let currentStrokeIdx = 0;
let missCountOnStroke = 0;
let strokeScores = [];
let totalMistakesOnKanji = 0;
let hintsUsedOnKanji = 0;
let memoryOffset = null;
let kanjiCompleted = false;
let isAnimatingDemo = false;

let totalCorrect = 0;
let streak = 0;

let requestToken = 0;
let isFetchingPrefetch = false;
let autoNextTimer = null;
let wrongBoardTimer = null;
let wrongFadeTimer = null;
let animFrameId = null;
let animRunId = 0;

// SVG Path references for geometry matching
let refStrokePaths = [];
let completedStrokePaths = [];

// Pointer drawing state + Freehand stroke history (resize-safe!)
let isDrawing = false;
let rawUserPoints = []; // [{ x: 0..109, y: 0..109 }]
let freehandStrokes = []; // array of [{ x: 0..109, y: 0..109 }]

function formatNumber(n) {
  return new Intl.NumberFormat('id-ID').format(Number(n) || 0);
}

function createSvgEl(tag, attrs = {}) {
  const el = document.createElementNS(SVG_NS, tag);
  Object.entries(attrs).forEach(([k, v]) => el.setAttribute(k, String(v)));
  return el;
}

function clearTimersAndAnim() {
  animRunId += 1;
  isAnimatingDemo = false;
  isDrawing = false;
  rawUserPoints = [];

  if (animFrameId) {
    cancelAnimationFrame(animFrameId);
    animFrameId = null;
  }
  if (autoNextTimer) {
    clearTimeout(autoNextTimer);
    autoNextTimer = null;
  }
  if (wrongBoardTimer) {
    clearTimeout(wrongBoardTimer);
    wrongBoardTimer = null;
  }
  if (wrongFadeTimer) {
    clearTimeout(wrongFadeTimer);
    wrongFadeTimer = null;
  }
  updateDemoButtonLabel();
}

function restartAnimation(el, className) {
  if (!el) return;
  el.classList.remove(
    'animate-kana-in',
    'animate-kana-correct',
    'animate-kana-shake',
    'animate-score-bump',
    'animate-meaning-reveal',
    'animate-drill-progress-kanji',
    'animate-drill-progress-write'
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

function updateDemoButtonLabel() {
  const lbl = document.getElementById('write-demo-label');
  if (lbl) {
    lbl.textContent = isAnimatingDemo ? 'Hentikan' : 'Lihat Animasi';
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

function syncFilterButtons() {
  document.querySelectorAll('.write-level-btn[data-write-level]').forEach((btn) => {
    const isSel = btn.dataset.writeLevel === activeLevel;
    btn.setAttribute('aria-checked', isSel ? 'true' : 'false');
    btn.className = `write-level-btn ${isSel ? CHIP_ACTIVE : CHIP_INACTIVE}`;
  });

  document.querySelectorAll('.write-diff-btn[data-write-difficulty]').forEach((btn) => {
    const isSel = btn.dataset.writeDifficulty === activeDifficulty;
    btn.setAttribute('aria-checked', isSel ? 'true' : 'false');
    btn.className = `write-diff-btn ${isSel ? CHIP_ACTIVE : CHIP_INACTIVE}`;
  });

  document.querySelectorAll('.write-guide-btn[data-write-guide]').forEach((btn) => {
    const isSel = btn.dataset.writeGuide === guideMode;
    btn.setAttribute('aria-checked', isSel ? 'true' : 'false');
    btn.className = `write-guide-btn ${isSel ? CHIP_ACTIVE : CHIP_INACTIVE}`;
  });

  const guideDesc = document.getElementById('write-guide-desc');
  if (guideDesc) {
    guideDesc.textContent = GUIDE_DESCS[guideMode] || GUIDE_DESCS.trace;
  }

  const autoBtn = document.querySelector('[data-toggle-auto-next]');
  const autoLbl = document.getElementById('auto-next-label');
  if (autoBtn) {
    autoBtn.setAttribute('aria-pressed', autoNextEnabled ? 'true' : 'false');
    autoBtn.className = autoNextEnabled
      ? 'inline-flex items-center justify-center px-3 py-1.5 min-h-[34px] rounded-full border border-light-primary bg-light-surface-container text-light-primary hover:bg-light-surface-container-high active:scale-[0.97] font-label text-[12px] transition-all touch-manipulation shrink-0'
      : 'inline-flex items-center justify-center px-3 py-1.5 min-h-[34px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:border-light-primary hover:text-light-primary active:scale-[0.97] font-label text-[12px] transition-all touch-manipulation shrink-0';
  }
  if (autoLbl) {
    autoLbl.textContent = autoNextEnabled ? 'Aktif' : 'Manual';
  }

  const isFree = guideMode === 'free';
  document.getElementById('write-hint-btn')?.classList.toggle('hidden', isFree);
  document.getElementById('write-free-undo-btn')?.classList.toggle('hidden', !isFree);
  document.getElementById('write-free-ghost-btn')?.classList.toggle('hidden', !isFree);
  document.getElementById('write-free-done-btn')?.classList.toggle('hidden', !isFree);

  syncFreeGhostButton();
}

function syncFreeGhostButton() {
  const ghostBtn = document.getElementById('write-free-ghost-btn');
  const ghostLbl = document.getElementById('write-free-ghost-label');
  if (ghostBtn) {
    ghostBtn.setAttribute('aria-pressed', freeGhostVisible ? 'true' : 'false');
    ghostBtn.className = `${guideMode === 'free' ? '' : 'hidden '}inline-flex items-center justify-center gap-1.5 px-3.5 py-2 min-h-[40px] rounded-full border active:scale-[0.98] font-label text-label-md transition-all touch-manipulation ${
      freeGhostVisible
        ? 'border-light-primary bg-light-surface-container text-light-primary hover:bg-light-surface-container-high'
        : 'border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low'
    }`;
  }
  if (ghostLbl) {
    ghostLbl.textContent = freeGhostVisible ? 'Bayangan' : 'Kosong';
  }

  const ghostGroup = document.getElementById('write-ghost-group');
  if (ghostGroup && guideMode === 'free') {
    ghostGroup.setAttribute('opacity', freeGhostVisible ? '1' : '0');
  }
}

function renderStrokeProgressDots() {
  const dotsWrap = document.getElementById('write-stroke-dots');
  if (!dotsWrap || !currentKanji) return;

  if (guideMode === 'free') {
    dotsWrap.innerHTML = '';
    return;
  }

  const total = currentKanji.strokes?.length || 0;
  if (total === 0) {
    dotsWrap.innerHTML = '';
    return;
  }

  dotsWrap.innerHTML = Array.from({ length: total })
    .map((_, idx) => {
      if (idx < currentStrokeIdx) {
        return '<span class="w-2.5 h-1.5 rounded-full bg-success transition-all"></span>';
      }
      if (idx === currentStrokeIdx && !kanjiCompleted) {
        return '<span class="w-4 h-1.5 rounded-full bg-light-primary transition-all"></span>';
      }
      return '<span class="w-2 h-1.5 rounded-full bg-light-outline-variant/80 transition-all"></span>';
    })
    .join('');
}

function updateSummaries() {
  const lvlLabel = activeLevel === 'all' ? 'N5–N1' : activeLevel;
  const diffLabel = DIFF_LABELS[activeDifficulty] || 'Semua Kesulitan';
  const gLabel = GUIDE_LABELS[guideMode] || 'Jiplak';

  const compactEl = document.getElementById('write-filter-compact-summary');
  if (compactEl) {
    compactEl.textContent = `${lvlLabel} • ${diffLabel} • ${gLabel}`;
  }

  const poolSummary = document.getElementById('write-pool-summary');
  if (poolSummary) {
    poolSummary.textContent = `${formatNumber(totalAvailable)} Kanji ${lvlLabel}`;
  }

  const metaBadge = document.getElementById('write-meta-badge');
  if (metaBadge && currentKanji) {
    const totalS = currentKanji.strokes?.length || currentKanji.stroke_count || 0;
    if (guideMode === 'free') {
      metaBadge.textContent = `${currentKanji.level} • ${totalS} Goresan (Bebas)`;
    } else if (kanjiCompleted) {
      metaBadge.textContent = `${currentKanji.level} • Selesai (${totalS}/${totalS})`;
    } else {
      metaBadge.textContent = `${currentKanji.level} • Goresan ${Math.min(currentStrokeIdx + 1, totalS)} / ${totalS}`;
    }
  }

  const resetLbl = document.getElementById('write-reset-label');
  if (resetLbl) {
    resetLbl.textContent = kanjiCompleted ? 'Tulis Lagi' : 'Ulangi';
  }

  renderStrokeProgressDots();
}

function applyFilterPanelState(minimized) {
  filterMinimized = Boolean(minimized);

  const filterPanel = document.getElementById('write-filter-panel');
  const quizPanel = document.getElementById('write-quiz-panel');
  const filterBody = document.getElementById('write-filter-body');
  const subtitle = document.getElementById('write-filter-subtitle');
  const compactSummary = document.getElementById('write-filter-compact-summary');
  const toggleBtn = document.querySelector('[data-toggle-write-filter]');
  const toggleLabel = document.getElementById('write-filter-toggle-label');
  const toggleIcon = document.getElementById('write-filter-toggle-icon');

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

  requestAnimationFrame(resizeCanvas);
}

// =========================================================================
// Resize-Safe High-DPI Canvas & Freehand Redraw
// =========================================================================

function configureCanvasCtx(canvas, rect, dpr) {
  const ctx = canvas.getContext('2d');
  if (!ctx) return null;
  ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
  ctx.lineCap = 'round';
  ctx.lineJoin = 'round';
  ctx.lineWidth = Math.max(5.5, rect.width * 0.032);
  return ctx;
}

function redrawFreehandCanvas() {
  const canvas = document.getElementById('write-canvas');
  if (!canvas) return;
  const rect = canvas.getBoundingClientRect();
  if (rect.width === 0 || rect.height === 0) return;

  const dpr = Math.min(window.devicePixelRatio || 1, 2);
  const ctx = configureCanvasCtx(canvas, rect, dpr);
  if (!ctx) return;

  ctx.clearRect(0, 0, rect.width, rect.height);
  if (guideMode !== 'free' || freehandStrokes.length === 0) return;

  ctx.strokeStyle = '#271716';
  ctx.fillStyle = '#271716';

  freehandStrokes.forEach((pts) => {
    if (!pts || pts.length === 0) return;
    const p0x = (pts[0].x / 109) * rect.width;
    const p0y = (pts[0].y / 109) * rect.height;

    if (pts.length === 1) {
      ctx.beginPath();
      ctx.arc(p0x, p0y, ctx.lineWidth / 2, 0, Math.PI * 2);
      ctx.fill();
      return;
    }

    ctx.beginPath();
    ctx.moveTo(p0x, p0y);
    for (let i = 1; i < pts.length; i += 1) {
      ctx.lineTo((pts[i].x / 109) * rect.width, (pts[i].y / 109) * rect.height);
    }
    ctx.stroke();
  });
}

function resizeCanvas() {
  const canvas = document.getElementById('write-canvas');
  if (!canvas) return;
  const rect = canvas.getBoundingClientRect();
  if (rect.width === 0 || rect.height === 0) return;

  const dpr = Math.min(window.devicePixelRatio || 1, 2);
  const targetW = Math.round(rect.width * dpr);
  const targetH = Math.round(rect.height * dpr);

  // Only reset backing buffer when physical dimensions actually changed (prevents mobile scroll-bar wipes!)
  if (Math.abs(canvas.width - targetW) <= 1 && Math.abs(canvas.height - targetH) <= 1) {
    return;
  }

  canvas.width = targetW;
  canvas.height = targetH;
  configureCanvasCtx(canvas, rect, dpr);
  redrawFreehandCanvas();
}

function clearCanvas() {
  const canvas = document.getElementById('write-canvas');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  if (ctx) {
    ctx.save();
    ctx.setTransform(1, 0, 0, 1, 0, 0);
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.restore();
  }
}

function flashWrongStrokeOnCanvas(userPts) {
  const canvas = document.getElementById('write-canvas');
  if (!canvas || userPts.length === 0) return;
  const rect = canvas.getBoundingClientRect();
  const dpr = Math.min(window.devicePixelRatio || 1, 2);
  const ctx = configureCanvasCtx(canvas, rect, dpr);
  if (!ctx) return;

  if (wrongFadeTimer) clearTimeout(wrongFadeTimer);

  // Show user's stroke briefly in translucent crimson so they can see where it missed
  ctx.clearRect(0, 0, rect.width, rect.height);
  ctx.strokeStyle = 'rgba(186, 26, 26, 0.55)';
  ctx.beginPath();
  ctx.moveTo((userPts[0].x / 109) * rect.width, (userPts[0].y / 109) * rect.height);
  for (let i = 1; i < userPts.length; i += 1) {
    ctx.lineTo((userPts[i].x / 109) * rect.width, (userPts[i].y / 109) * rect.height);
  }
  ctx.stroke();

  wrongFadeTimer = setTimeout(() => {
    if (!isDrawing && guideMode !== 'free') {
      clearCanvas();
    }
  }, 420);
}

// =========================================================================
// SVG Board Rendering (Ghost + Sumi Ink + Start Dot & Direction Arrow)
// =========================================================================

function getStrokeWidthForCount(count) {
  if (count >= 14) return { ghost: '3.2', ink: '3.6', badgeR: 3.7, fontSize: 4.8 };
  if (count >= 7) return { ghost: '4.0', ink: '4.5', badgeR: 4.4, fontSize: 5.5 };
  return { ghost: '5.0', ink: '5.5', badgeR: 5.2, fontSize: 6.4 };
}

function buildBoardSvg() {
  const svg = document.getElementById('write-guide-svg');
  if (!svg || !currentKanji) return;
  svg.innerHTML = '';

  const strokes = currentKanji.strokes || [];
  const cfg = getStrokeWidthForCount(strokes.length);
  const showGhost = guideMode === 'trace' || (guideMode === 'free' && freeGhostVisible);

  // 1. Faint ghost guide strokes
  const ghostGroup = createSvgEl('g', {
    id: 'write-ghost-group',
    fill: 'none',
    stroke: '#EFE1DF',
    'stroke-linecap': 'round',
    'stroke-linejoin': 'round',
    opacity: showGhost ? '1' : '0',
  });
  refStrokePaths = strokes.map((s) => {
    const p = createSvgEl('path', {
      d: s.d,
      'stroke-width': cfg.ghost,
    });
    ghostGroup.appendChild(p);
    return p;
  });
  svg.appendChild(ghostGroup);

  // 2. Completed user strokes (crisp Sumi ink)
  const inkGroup = createSvgEl('g', {
    id: 'write-ink-group',
    fill: 'none',
    'stroke-linecap': 'round',
    'stroke-linejoin': 'round',
  });
  completedStrokePaths = strokes.map((s) => {
    const p = createSvgEl('path', {
      d: s.d,
      stroke: '#271716',
      'stroke-width': cfg.ink,
      visibility: 'hidden',
    });
    inkGroup.appendChild(p);
    return p;
  });
  svg.appendChild(inkGroup);

  // 3. Dedicated layer for animated hint / demo stroke
  svg.appendChild(
    createSvgEl('g', {
      id: 'write-hint-layer',
      fill: 'none',
      'stroke-linecap': 'round',
      'stroke-linejoin': 'round',
    })
  );

  // 4. Active stroke start marker + direction arrow cue
  svg.appendChild(createSvgEl('g', { id: 'write-start-marker' }));

  updateBoardMarkers();
}

function updateBoardMarkers(justCommittedIdx = -1) {
  if (!currentKanji) return;
  const strokes = currentKanji.strokes || [];
  const cfg = getStrokeWidthForCount(strokes.length);

  completedStrokePaths.forEach((p, idx) => {
    const isDone = !isAnimatingDemo && idx < currentStrokeIdx;
    p.setAttribute('visibility', isDone ? 'visible' : 'hidden');

    if (isDone && idx === justCommittedIdx) {
      // Brief vermilion brush settle into Sumi ink
      p.setAttribute('stroke', '#C81E2B');
      setTimeout(() => {
        p.setAttribute('stroke', '#271716');
      }, 220);
    } else {
      p.setAttribute('stroke', '#271716');
    }
  });

  const markerLayer = document.getElementById('write-start-marker');
  if (markerLayer) {
    markerLayer.innerHTML = '';

    if (
      guideMode === 'trace' &&
      !kanjiCompleted &&
      !isAnimatingDemo &&
      currentStrokeIdx < strokes.length &&
      refStrokePaths[currentStrokeIdx]
    ) {
      try {
        const refPath = refStrokePaths[currentStrokeIdx];
        const refLen = Math.max(1, refPath.getTotalLength());
        const startPt = refPath.getPointAtLength(0);
        const dirPt = refPath.getPointAtLength(Math.min(refLen, 13));

        const cx = Math.max(cfg.badgeR + 1.5, Math.min(107.5 - cfg.badgeR, startPt.x));
        const cy = Math.max(cfg.badgeR + 1.5, Math.min(107.5 - cfg.badgeR, startPt.y));

        // Initial brush direction chevron arrow (helps disambiguate corners like 日 stroke 1 vs 2)
        const vx = dirPt.x - startPt.x;
        const vy = dirPt.y - startPt.y;
        const vLen = Math.hypot(vx, vy);
        if (vLen > 2.5) {
          const ux = vx / vLen;
          const uy = vy / vLen;
          const arrowDist = cfg.badgeR + 5.8;
          const ax = startPt.x + ux * arrowDist;
          const ay = startPt.y + uy * arrowDist;
          const angleDeg = (Math.atan2(uy, ux) * 180) / Math.PI;

          if (ax > 4 && ax < 105 && ay > 4 && ay < 105) {
            markerLayer.appendChild(
              createSvgEl('path', {
                d: 'M-2.6,-2.4 L2.6,0 L-2.6,2.4',
                fill: 'none',
                stroke: '#C81E2B',
                'stroke-width': '1.6',
                'stroke-linecap': 'round',
                'stroke-linejoin': 'round',
                opacity: '0.85',
                transform: `translate(${ax.toFixed(1)} ${ay.toFixed(1)}) rotate(${angleDeg.toFixed(1)})`,
              })
            );
          }
        }

        // Pulsing halo ring
        markerLayer.appendChild(
          createSvgEl('circle', {
            class: 'write-start-pulse',
            cx: cx.toFixed(1),
            cy: cy.toFixed(1),
            r: (cfg.badgeR + 2.8).toFixed(1),
            fill: 'rgba(200, 30, 43, 0.22)',
          })
        );
        markerLayer.appendChild(
          createSvgEl('circle', {
            cx: cx.toFixed(1),
            cy: cy.toFixed(1),
            r: String(cfg.badgeR),
            fill: '#C81E2B',
            stroke: '#FFFFFF',
            'stroke-width': '1',
          })
        );
        const num = createSvgEl('text', {
          x: cx.toFixed(1),
          y: (cy + cfg.fontSize * 0.36).toFixed(1),
          'text-anchor': 'middle',
          fill: '#FFFFFF',
          'font-size': String(cfg.fontSize),
          'font-weight': '700',
          'font-family': 'Plus Jakarta Sans, sans-serif',
        });
        num.textContent = String(currentStrokeIdx + 1);
        markerLayer.appendChild(num);
      } catch {
        // Ignore point error
      }
    }
  }

  updateSummaries();
}

function sampleSvgPathPoints(pathEl, count = SAMPLE_POINTS) {
  const totalLen = Math.max(0.5, pathEl.getTotalLength());
  const pts = [];
  for (let i = 0; i < count; i += 1) {
    const pt = pathEl.getPointAtLength((totalLen * i) / (count - 1));
    pts.push({ x: pt.x, y: pt.y });
  }
  return { pts, totalLen };
}

// =========================================================================
// Animated Stroke Hint & Full Demo Playback
// =========================================================================

function animateSingleHintStroke(strokeIndex, countAsHint = true) {
  if (!currentKanji || !refStrokePaths[strokeIndex]) return;
  const hintLayer = document.getElementById('write-hint-layer');
  if (!hintLayer) return;

  if (countAsHint) {
    hintsUsedOnKanji += 1;
  }

  const myRun = ++animRunId;
  hintLayer.innerHTML = '';

  const strokes = currentKanji.strokes || [];
  const cfg = getStrokeWidthForCount(strokes.length);
  const pathData = strokes[strokeIndex].d;

  const hintPath = createSvgEl('path', {
    d: pathData,
    stroke: '#C81E2B',
    'stroke-width': cfg.ink,
    opacity: '0.9',
  });
  hintLayer.appendChild(hintPath);

  const tipDot = createSvgEl('circle', {
    r: '3.6',
    fill: '#C81E2B',
    stroke: '#FFFFFF',
    'stroke-width': '1.2',
  });
  hintLayer.appendChild(tipDot);

  const totalLen = Math.max(1, hintPath.getTotalLength());
  hintPath.style.strokeDasharray = `${totalLen}`;
  hintPath.style.strokeDashoffset = `${totalLen}`;

  const duration = Math.max(360, Math.min(900, totalLen * 7.5));
  const start = performance.now();

  function tick(now) {
    if (myRun !== animRunId) return;
    const progress = Math.min(1, (now - start) / duration);
    const eased = progress < 0.5 ? 2 * progress * progress : 1 - Math.pow(-2 * progress + 2, 2) / 2;
    const drawn = totalLen * eased;
    hintPath.style.strokeDashoffset = `${Math.max(0, totalLen - drawn)}`;

    try {
      const pt = hintPath.getPointAtLength(drawn);
      tipDot.setAttribute('cx', pt.x.toFixed(1));
      tipDot.setAttribute('cy', pt.y.toFixed(1));
    } catch {
      // Ignore
    }

    if (progress < 1) {
      animFrameId = requestAnimationFrame(tick);
    } else {
      tipDot.setAttribute('visibility', 'hidden');
      setTimeout(() => {
        if (myRun === animRunId && hintLayer) {
          hintLayer.innerHTML = '';
        }
      }, 650);
    }
  }

  animFrameId = requestAnimationFrame(tick);
}

function stopDemoAndRestore() {
  const hintLayer = document.getElementById('write-hint-layer');
  if (hintLayer) hintLayer.innerHTML = '';
  clearTimersAndAnim();
  updateBoardMarkers();
  redrawFreehandCanvas();

  const feedbackEl = document.getElementById('write-feedback');
  if (feedbackEl && !kanjiCompleted) {
    feedbackEl.className = FEEDBACK_NEUTRAL;
    feedbackEl.textContent =
      guideMode === 'free'
        ? 'Silakan latihan menulis bebas di kotak genkouyoushi!'
        : `Giliranmu! Tarik goresan ke-${currentStrokeIdx + 1}.`;
  }
}

function playFullDemoAnimation() {
  if (!currentKanji || !currentKanji.strokes?.length) return;

  // Clicking "Hentikan" stops the demo immediately
  if (isAnimatingDemo) {
    stopDemoAndRestore();
    return;
  }

  const hintLayer = document.getElementById('write-hint-layer');
  if (!hintLayer) return;

  clearTimersAndAnim();
  clearCanvas();
  isAnimatingDemo = true;
  updateDemoButtonLabel();
  updateBoardMarkers(); // Hides completed ink & start marker cleanly during demo!

  const myRun = animRunId;
  const strokes = currentKanji.strokes;
  const cfg = getStrokeWidthForCount(strokes.length);
  hintLayer.innerHTML = '';

  const demoPaths = strokes.map((s) => {
    const p = createSvgEl('path', {
      d: s.d,
      stroke: '#C81E2B',
      'stroke-width': cfg.ink,
      visibility: 'hidden',
    });
    hintLayer.appendChild(p);
    return p;
  });

  const tipDot = createSvgEl('circle', {
    r: '3.4',
    fill: '#C81E2B',
    stroke: '#FFFFFF',
    'stroke-width': '1.1',
    visibility: 'hidden',
  });
  hintLayer.appendChild(tipDot);

  const lengths = demoPaths.map((p) => {
    try {
      return Math.max(1, p.getTotalLength());
    } catch {
      return 60;
    }
  });

  demoPaths.forEach((p, i) => {
    p.style.strokeDasharray = `${lengths[i]}`;
    p.style.strokeDashoffset = `${lengths[i]}`;
  });

  const feedbackEl = document.getElementById('write-feedback');
  if (feedbackEl) {
    feedbackEl.className = FEEDBACK_NEUTRAL;
    feedbackEl.textContent = `Memutar urutan goresan (${strokes.length} goresan)...`;
  }

  let idx = 0;
  let phase = 'draw';
  let phaseStart = performance.now();

  function tick(now) {
    if (myRun !== animRunId) return;
    const totalLen = lengths[idx];
    const drawDur = Math.max(190, Math.min(600, totalLen * 5.2));
    const elapsed = now - phaseStart;

    if (phase === 'draw') {
      demoPaths[idx].setAttribute('visibility', 'visible');
      const progress = Math.min(1, elapsed / drawDur);
      const eased =
        progress < 0.5 ? 2 * progress * progress : 1 - Math.pow(-2 * progress + 2, 2) / 2;
      const drawn = totalLen * eased;
      demoPaths[idx].style.strokeDashoffset = `${Math.max(0, totalLen - drawn)}`;

      try {
        const pt = demoPaths[idx].getPointAtLength(drawn);
        tipDot.setAttribute('cx', pt.x.toFixed(1));
        tipDot.setAttribute('cy', pt.y.toFixed(1));
        tipDot.setAttribute('visibility', 'visible');
      } catch {
        tipDot.setAttribute('visibility', 'hidden');
      }

      if (progress >= 1) {
        demoPaths[idx].style.strokeDasharray = 'none';
        demoPaths[idx].style.strokeDashoffset = '0';
        demoPaths[idx].setAttribute('stroke', '#271716');
        tipDot.setAttribute('visibility', 'hidden');

        if (idx + 1 >= strokes.length) {
          setTimeout(() => {
            if (myRun !== animRunId) return;
            stopDemoAndRestore();
          }, 550);
          return;
        }
        phase = 'pause';
        phaseStart = now;
      }
    } else if (elapsed >= 110) {
      idx += 1;
      phase = 'draw';
      phaseStart = now;
    }

    animFrameId = requestAnimationFrame(tick);
  }

  animFrameId = requestAnimationFrame(tick);
}

// =========================================================================
// Completion Grading (Hanko Stamp), Reset, Queue & Batch Fetching
// =========================================================================

function buildReadingSummary(item) {
  const parts = [];
  if (item.on && item.on !== '—') {
    const shortOn = item.on.split('・').slice(0, 2).join('・');
    const shortOnR = item.on_romaji ? item.on_romaji.split(' · ').slice(0, 2).join(' · ') : '';
    parts.push(shortOnR ? `On: ${shortOn} (${shortOnR})` : `On: ${shortOn}`);
  }
  if (item.kun && item.kun !== '—') {
    const shortKun = item.kun.split('・').slice(0, 2).join('・');
    const shortKunR = item.kun_romaji ? item.kun_romaji.split(' · ').slice(0, 2).join(' · ') : '';
    parts.push(shortKunR ? `Kun: ${shortKun} (${shortKunR})` : `Kun: ${shortKun}`);
  }
  return parts.join(' • ');
}

function handleKanjiComplete(isFreehand = false) {
  if (!currentKanji || kanjiCompleted) return;
  kanjiCompleted = true;
  totalCorrect += 1;
  streak += 1;
  playCorrectSound();
  updateScoreBadge('bump');
  updateBoardMarkers();

  const board = document.getElementById('write-board-wrap');
  if (board) {
    board.classList.remove('border-light-outline-variant', 'border-light-error');
    board.classList.add('border-success');
  }

  const grade = isFreehand
    ? { accuracy: 100, stamp: '良', label: 'Latihan Bebas', tone: 'primary' }
    : computeKanjiGrade(strokeScores, totalMistakesOnKanji, hintsUsedOnKanji);

  const revealCard = document.getElementById('write-meaning-reveal');
  const revealChar = document.getElementById('write-reveal-char');
  const revealMeaning = document.getElementById('write-reveal-meaning');
  const revealReading = document.getElementById('write-reveal-reading');
  const revealAcc = document.getElementById('write-reveal-accuracy');
  const revealStamp = document.getElementById('write-reveal-stamp');

  if (revealChar) revealChar.textContent = currentKanji.k;
  if (revealMeaning) revealMeaning.textContent = currentKanji.meaning;
  if (revealReading) revealReading.textContent = buildReadingSummary(currentKanji);
  if (revealAcc) {
    revealAcc.textContent = isFreehand
      ? 'Selesai (Mode Bebas)'
      : `Akurasi ${grade.accuracy}% • ${grade.label}`;
  }
  if (revealStamp) {
    revealStamp.textContent = grade.stamp;
    revealStamp.title = `Nilai ${grade.stamp} (${grade.label})`;
    const toneClass =
      grade.tone === 'success'
        ? 'border-success bg-success/10 text-success'
        : grade.tone === 'warning'
          ? 'border-warning bg-warning/10 text-warning'
          : 'border-light-primary bg-light-surface-container text-light-primary';
    revealStamp.className = `inline-flex items-center justify-center w-11 h-11 rounded-full border-2 font-headline text-[22px] leading-none font-bold shrink-0 -rotate-6 select-none ${toneClass}`;
  }

  if (revealCard) {
    revealCard.classList.remove('hidden');
    restartAnimation(revealCard, 'animate-meaning-reveal');
  }

  const feedbackEl = document.getElementById('write-feedback');
  if (feedbackEl) {
    feedbackEl.className = FEEDBACK_SUCCESS;
    feedbackEl.textContent = autoNextEnabled
      ? `Hebat! "${currentKanji.k}" (${currentKanji.meaning}) selesai — lanjut otomatis...`
      : `Hebat! "${currentKanji.k}" (${currentKanji.meaning}) selesai. Tekan Tulis Lagi atau Acak Kanji.`;
  }

  const progressBar = document.getElementById('write-progress-bar');
  if (autoNextEnabled) {
    if (progressBar) {
      progressBar.classList.remove('hidden');
      restartAnimation(progressBar, 'animate-drill-progress-write');
    }
    autoNextTimer = setTimeout(() => {
      renderNextFromQueue();
    }, 2250);
  }
}

function resetCurrentKanjiVisuals() {
  clearTimersAndAnim();
  clearCanvas();
  freehandStrokes = [];
  currentStrokeIdx = 0;
  missCountOnStroke = 0;
  strokeScores = [];
  totalMistakesOnKanji = 0;
  hintsUsedOnKanji = 0;
  memoryOffset = null;
  kanjiCompleted = false;

  const board = document.getElementById('write-board-wrap');
  if (board) {
    board.classList.remove('border-success', 'border-light-error', 'animate-kana-shake');
    board.classList.add('border-light-outline-variant');
  }

  const revealCard = document.getElementById('write-meaning-reveal');
  if (revealCard) {
    revealCard.classList.add('hidden');
    revealCard.classList.remove('animate-meaning-reveal');
  }

  const progressBar = document.getElementById('write-progress-bar');
  if (progressBar) {
    progressBar.classList.add('hidden');
    progressBar.classList.remove('animate-drill-progress-kanji', 'animate-drill-progress-write');
  }

  if (currentKanji) {
    buildBoardSvg();
    const feedbackEl = document.getElementById('write-feedback');
    if (feedbackEl) {
      feedbackEl.className = FEEDBACK_NEUTRAL;
      feedbackEl.textContent =
        guideMode === 'free'
          ? 'Mode Tulis Bebas — coret sesukamu, tekan Urungkan untuk hapus 1 goresan.'
          : guideMode === 'memory'
            ? 'Tulis goresan ke-1 dari ingatanmu (tekan Petunjuk jika lupa).'
            : 'Tarik goresan ke-1 mengikuti panah dari titik merah bernomor.';
    }
  }
}

function renderPromptHeader(item) {
  const meaningEl = document.getElementById('write-prompt-meaning');
  const readingEl = document.getElementById('write-prompt-reading');

  if (meaningEl) {
    meaningEl.textContent = item.meaning;
  }
  if (readingEl) {
    const parts = [];
    if (item.on_romaji) {
      const shortOnR = item.on_romaji.split(' · ').slice(0, 2).join(' · ');
      const shortOnK = item.on && item.on !== '—' ? item.on.split('・').slice(0, 2).join('・') : '';
      parts.push(shortOnK ? `On: ${shortOnR} (${shortOnK})` : `On: ${shortOnR}`);
    }
    if (item.kun_romaji) {
      const shortKunR = item.kun_romaji.split(' · ').slice(0, 2).join(' · ');
      const shortKunK = item.kun && item.kun !== '—' ? item.kun.split('・').slice(0, 2).join('・') : '';
      parts.push(shortKunK ? `Kun: ${shortKunR} (${shortKunK})` : `Kun: ${shortKunR}`);
    }
    readingEl.textContent = parts.join(' • ');
  }
}

async function fetchBatch(level, difficulty, limit = 15) {
  const params = new URLSearchParams({
    level,
    difficulty,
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
  if (isFetchingPrefetch || totalAvailable === 0 || kanjiQueue.length > 3) return;
  const token = requestToken;
  isFetchingPrefetch = true;
  try {
    const data = await fetchBatch(activeLevel, activeDifficulty, 15);
    if (token !== requestToken) return;
    totalAvailable = Number(data.total || totalAvailable);
    if (Array.isArray(data.items) && data.items.length > 0) {
      kanjiQueue.push(...data.items);
    }
  } catch {
    // Silent retry
  } finally {
    if (token === requestToken) {
      isFetchingPrefetch = false;
    }
  }
}

function renderNextFromQueue() {
  clearTimersAndAnim();

  if (kanjiQueue.length === 0) {
    currentKanji = null;
    updateSummaries();
    const feedbackEl = document.getElementById('write-feedback');
    if (feedbackEl) {
      feedbackEl.className = FEEDBACK_NEUTRAL;
      feedbackEl.textContent = 'Tidak ada kanji untuk kombinasi filter ini. Coba ganti level atau kesulitan.';
    }
    return;
  }

  if (currentKanji && kanjiQueue.length > 1 && kanjiQueue[0].k === currentKanji.k) {
    kanjiQueue.push(kanjiQueue.shift());
  }

  currentKanji = kanjiQueue.shift();
  renderPromptHeader(currentKanji);
  resetCurrentKanjiVisuals();
  requestAnimationFrame(resizeCanvas);
  prefetchMoreIfNeeded();
}

async function reloadBatchForCurrentFilter() {
  const token = ++requestToken;
  isFetchingPrefetch = false;
  clearTimersAndAnim();
  syncFilterButtons();
  updateSummaries();

  const stageLoader = document.getElementById('write-stage-loader');
  if (stageLoader) stageLoader.classList.remove('hidden');

  const feedbackEl = document.getElementById('write-feedback');
  if (feedbackEl) {
    feedbackEl.className = FEEDBACK_NEUTRAL;
    feedbackEl.textContent = 'Menyiapkan soal latihan menulis...';
  }

  try {
    const data = await fetchBatch(activeLevel, activeDifficulty, 15);
    if (token !== requestToken) return;
    totalAvailable = Number(data.total || 0);
    kanjiQueue = Array.isArray(data.items) ? [...data.items] : [];
    renderNextFromQueue();
  } catch {
    if (token !== requestToken) return;
    if (feedbackEl) {
      feedbackEl.className = FEEDBACK_ERROR;
      feedbackEl.textContent = 'Gagal memuat latihan menulis. Tekan Acak Kanji untuk mencoba lagi.';
    }
  } finally {
    if (token === requestToken && stageLoader) {
      stageLoader.classList.add('hidden');
    }
  }
}

// =========================================================================
// Pointer Drawing Event Handlers
// =========================================================================

function initCanvasPointerListeners() {
  const canvas = document.getElementById('write-canvas');
  if (!canvas) return;

  function getCoords(e) {
    const rect = canvas.getBoundingClientRect();
    const px = e.clientX - rect.left;
    const py = e.clientY - rect.top;
    return {
      px,
      py,
      vx: (px / Math.max(1, rect.width)) * 109,
      vy: (py / Math.max(1, rect.height)) * 109,
    };
  }

  canvas.addEventListener('pointerdown', (e) => {
    if (!currentKanji || kanjiCompleted || isAnimatingDemo) return;
    if (wrongFadeTimer) {
      clearTimeout(wrongFadeTimer);
      wrongFadeTimer = null;
      if (guideMode !== 'free') clearCanvas();
    }

    isDrawing = true;
    canvas.setPointerCapture(e.pointerId);
    const pt = getCoords(e);
    rawUserPoints = [{ x: pt.vx, y: pt.vy }];

    const rect = canvas.getBoundingClientRect();
    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    const ctx = configureCanvasCtx(canvas, rect, dpr);
    if (ctx) {
      const inkColor = guideMode === 'free' ? '#271716' : '#C81E2B';
      ctx.strokeStyle = inkColor;
      ctx.fillStyle = inkColor;
      ctx.beginPath();
      ctx.arc(pt.px, pt.py, ctx.lineWidth / 2, 0, Math.PI * 2);
      ctx.fill();
      ctx.beginPath();
      ctx.moveTo(pt.px, pt.py);
    }
  });

  canvas.addEventListener('pointermove', (e) => {
    if (!isDrawing) return;
    const pt = getCoords(e);
    rawUserPoints.push({ x: pt.vx, y: pt.vy });

    const ctx = canvas.getContext('2d');
    if (ctx) {
      ctx.lineTo(pt.px, pt.py);
      ctx.stroke();
      ctx.beginPath();
      ctx.moveTo(pt.px, pt.py);
    }
  });

  function finishStroke() {
    if (!isDrawing) return;
    isDrawing = false;

    const capturedPts = rawUserPoints;
    rawUserPoints = [];

    if (!currentKanji || kanjiCompleted) {
      return;
    }

    // Freehand mode: persist stroke for resize-safety & Undo
    if (guideMode === 'free') {
      if (capturedPts.length > 0) {
        freehandStrokes.push(capturedPts);
      }
      return;
    }

    const targetPath = refStrokePaths[currentStrokeIdx];
    if (!targetPath) {
      clearCanvas();
      return;
    }

    const { pts: refPts, totalLen: refLen } = sampleSvgPathPoints(targetPath, SAMPLE_POINTS);
    const result = scoreStroke(capturedPts, refPts, {
      refLen,
      mode: guideMode,
      memoryOffset,
    });

    if (result.ok) {
      clearCanvas();
      if (guideMode === 'memory' && !memoryOffset) {
        memoryOffset = result.offset;
      }

      const committedIdx = currentStrokeIdx;
      strokeScores.push(result.score);
      currentStrokeIdx += 1;
      missCountOnStroke = 0;

      const totalStrokes = currentKanji.strokes.length;
      if (currentStrokeIdx >= totalStrokes) {
        handleKanjiComplete(false);
      } else {
        updateBoardMarkers(committedIdx);
        const feedbackEl = document.getElementById('write-feedback');
        if (feedbackEl) {
          feedbackEl.className = FEEDBACK_SUCCESS;
          feedbackEl.textContent = `Tepat (${result.score}%)! Lanjut goresan ke-${currentStrokeIdx + 1} dari ${totalStrokes}.`;
        }
      }
      return;
    }

    // Ignore accidental micro-tap without penalty
    if (result.reason === 'tap') {
      clearCanvas();
      return;
    }

    // Stroke mismatch feedback (keep translucent red stroke briefly so user sees WHY it missed!)
    flashWrongStrokeOnCanvas(capturedPts);
    missCountOnStroke += 1;
    totalMistakesOnKanji += 1;
    playWrongSound();
    triggerWrongVibration();

    const hadStreak = streak > 0;
    streak = 0;
    updateScoreBadge(hadStreak ? 'reset' : 'none');

    const board = document.getElementById('write-board-wrap');
    if (board) {
      board.classList.remove('border-light-outline-variant');
      board.classList.add('border-light-error');
      restartAnimation(board, 'animate-kana-shake');
      if (wrongBoardTimer) clearTimeout(wrongBoardTimer);
      wrongBoardTimer = setTimeout(() => {
        if (!kanjiCompleted && board) {
          board.classList.remove('border-light-error');
          board.classList.add('border-light-outline-variant');
        }
      }, 420);
    }

    const reasonMessages = {
      reversed: `Arah goresan ke-${currentStrokeIdx + 1} terbalik! Ikuti arah panah dari titik merah.`,
      direction: `Arah tarikan goresan ke-${currentStrokeIdx + 1} belum sesuai (perhatikan garis mendatar/menurun).`,
      corner: `Ikuti sudut lekukan goresan ke-${currentStrokeIdx + 1} tanpa memotong langsung.`,
      length: `Panjang goresan ke-${currentStrokeIdx + 1} terlalu pendek atau terlalu panjang.`,
      position: `Posisi goresan ke-${currentStrokeIdx + 1} sedikit meleset. Coba lagi!`,
    };

    const feedbackEl = document.getElementById('write-feedback');
    if (feedbackEl) {
      feedbackEl.className = FEEDBACK_ERROR;
      feedbackEl.textContent = reasonMessages[result.reason] || reasonMessages.position;
    }

    // Auto-show animated stroke hint after 2 consecutive misses (doesn't add extra hint penalty)
    if (missCountOnStroke >= 2) {
      animateSingleHintStroke(currentStrokeIdx, false);
    }
  }

  canvas.addEventListener('pointerup', finishStroke);
  canvas.addEventListener('pointercancel', finishStroke);
}

export function initKanjiMenulisPage() {
  const workspace = document.getElementById('kanji-menulis-workspace');
  if (!workspace) return;

  batchEndpoint = workspace.dataset.batchUrl || '/kanji/menulis/batch';
  activeLevel = workspace.dataset.initialLevel || 'N5';
  activeDifficulty = workspace.dataset.initialDifficulty || 'all';
  guideMode = workspace.dataset.initialGuide || 'trace';

  initSfx({
    correctUrl: workspace.dataset.correctSound || '/sounds/correct.mp3',
    wrongUrl: workspace.dataset.wrongSound || '/sounds/wrong.mp3',
  });
  syncSfxButton();
  initCanvasPointerListeners();

  // Auto-minimize settings panel on mobile/tablet so canvas fits in 1 screen
  applyFilterPanelState(window.innerWidth < 1024);

  const initialScript = document.getElementById('kanji-menulis-initial-batch');
  if (initialScript) {
    try {
      const data = JSON.parse(initialScript.textContent || '{}');
      totalAvailable = Number(data.total || 0);
      kanjiQueue = Array.isArray(data.items) ? [...data.items] : [];
    } catch {
      kanjiQueue = [];
    }
  }

  syncFilterButtons();
  updateScoreBadge('none');

  if (kanjiQueue.length > 0) {
    renderNextFromQueue();
  } else {
    reloadBatchForCurrentFilter();
  }

  window.addEventListener('resize', resizeCanvas);

  document.addEventListener('click', (event) => {
    if (event.target.closest('[data-toggle-sfx]')) {
      toggleSfx();
      syncSfxButton();
      return;
    }

    if (event.target.closest('[data-toggle-write-filter]')) {
      applyFilterPanelState(!filterMinimized);
      return;
    }

    if (event.target.closest('[data-toggle-auto-next]')) {
      autoNextEnabled = !autoNextEnabled;
      syncFilterButtons();
      return;
    }

    const lvlBtn = event.target.closest('.write-level-btn[data-write-level]');
    if (lvlBtn) {
      const next = lvlBtn.dataset.writeLevel;
      if (next && next !== activeLevel) {
        activeLevel = next;
        reloadBatchForCurrentFilter();
      }
      return;
    }

    const diffBtn = event.target.closest('.write-diff-btn[data-write-difficulty]');
    if (diffBtn) {
      const next = diffBtn.dataset.writeDifficulty;
      if (next && next !== activeDifficulty) {
        activeDifficulty = next;
        reloadBatchForCurrentFilter();
      }
      return;
    }

    const guideBtn = event.target.closest('.write-guide-btn[data-write-guide]');
    if (guideBtn) {
      const next = guideBtn.dataset.writeGuide;
      if (next && next !== guideMode) {
        guideMode = next;
        syncFilterButtons();
        resetCurrentKanjiVisuals();
      }
      return;
    }

    if (event.target.closest('[data-write-hint]')) {
      if (currentKanji && !kanjiCompleted && !isAnimatingDemo && guideMode !== 'free') {
        animateSingleHintStroke(currentStrokeIdx, true);
      }
      return;
    }

    if (event.target.closest('[data-write-demo]')) {
      playFullDemoAnimation();
      return;
    }

    if (event.target.closest('[data-write-free-undo]')) {
      if (guideMode === 'free' && freehandStrokes.length > 0) {
        freehandStrokes.pop();
        redrawFreehandCanvas();
      }
      return;
    }

    if (event.target.closest('[data-write-free-ghost]')) {
      if (guideMode === 'free') {
        freeGhostVisible = !freeGhostVisible;
        syncFreeGhostButton();
      }
      return;
    }

    if (event.target.closest('[data-write-reset]')) {
      resetCurrentKanjiVisuals();
      return;
    }

    if (event.target.closest('[data-write-free-done]')) {
      if (guideMode === 'free' && currentKanji && !kanjiCompleted) {
        currentStrokeIdx = currentKanji.strokes.length;
        freehandStrokes = [];
        clearCanvas();
        handleKanjiComplete(true);
      }
      return;
    }

    if (event.target.closest('[data-write-next]')) {
      if (kanjiQueue.length === 0) {
        reloadBatchForCurrentFilter();
      } else {
        renderNextFromQueue();
      }
    }
  });

  document.addEventListener('keydown', (event) => {
    const tag = (event.target?.tagName || '').toLowerCase();
    if (tag === 'input' || tag === 'textarea' || tag === 'select') return;

    if (event.code === 'Space' || event.key === 'ArrowRight') {
      if (tag === 'button' || tag === 'a') return;
      event.preventDefault();
      if (kanjiQueue.length === 0) {
        reloadBatchForCurrentFilter();
      } else {
        renderNextFromQueue();
      }
    } else if (event.key.toLowerCase() === 'h') {
      if (currentKanji && !kanjiCompleted && !isAnimatingDemo && guideMode !== 'free') {
        animateSingleHintStroke(currentStrokeIdx, true);
      }
    } else if (event.key.toLowerCase() === 'r') {
      resetCurrentKanjiVisuals();
    } else if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'z' && guideMode === 'free') {
      event.preventDefault();
      if (freehandStrokes.length > 0) {
        freehandStrokes.pop();
        redrawFreehandCanvas();
      }
    }
  });
}
