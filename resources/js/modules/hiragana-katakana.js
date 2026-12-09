const SVG_NS = 'http://www.w3.org/2000/svg';

const SMALL_YOON_MAP = {
  ゃ: 'や',
  ゅ: 'ゆ',
  ょ: 'よ',
  ャ: 'ヤ',
  ュ: 'ユ',
  ョ: 'ヨ',
};

const ACTIVE_TAB_CLASS =
  'chart-tab inline-flex items-center justify-center px-3 sm:px-gutter-md py-2 sm:py-gutter-xs min-h-[40px] sm:min-h-[34px] rounded-full bg-light-primary text-light-on-primary transition-colors duration-state-change ease-state-change touch-manipulation';

const INACTIVE_TAB_CLASS =
  'chart-tab inline-flex items-center justify-center px-3 sm:px-gutter-md py-2 sm:py-gutter-xs min-h-[40px] sm:min-h-[34px] rounded-full text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change ease-state-change touch-manipulation';

const MODAL_SCRIPT_ACTIVE =
  'stroke-script-tab inline-flex items-center justify-center gap-1.5 px-3 py-1.5 min-h-[36px] rounded-full bg-light-primary text-light-on-primary font-label text-label-md transition-colors touch-manipulation';

const MODAL_SCRIPT_INACTIVE =
  'stroke-script-tab inline-flex items-center justify-center gap-1.5 px-3 py-1.5 min-h-[36px] rounded-full text-light-on-surface-variant hover:text-light-primary font-label text-label-md transition-colors touch-manipulation';

let strokeDataCache = null;
let kanaList = [];
let activeKanaIndex = 0;
let activeStrokeScript = 'hiragana';
let showStrokeNumbers = true;
let slowMode = false;
let traceMode = false;
let currentStep = 0;
let animFrameId = null;
let animRunId = 0;

// Tracing canvas state
let isDrawing = false;
let lastPoint = null;

function stopAnimation() {
  animRunId += 1;
  if (animFrameId) {
    cancelAnimationFrame(animFrameId);
    animFrameId = null;
  }
}

async function loadStrokeData() {
  if (strokeDataCache) return strokeDataCache;
  const loadingEl = document.getElementById('stroke-loading');
  if (loadingEl) loadingEl.classList.remove('hidden');
  try {
    const mod = await import('../data/kana-strokes');
    strokeDataCache = mod.KANA_STROKES || {};
  } finally {
    if (loadingEl) loadingEl.classList.add('hidden');
  }
  return strokeDataCache;
}

function getCurrentKanaItem() {
  return kanaList[activeKanaIndex] || null;
}

function getCurrentChar() {
  const item = getCurrentKanaItem();
  if (!item) return 'あ';
  return activeStrokeScript === 'katakana' ? item.k : item.h;
}

/**
 * Resolves single characters (Basic + Dakuten/Handakuten) as well as
 * 2-character Yoon combinations (e.g. きゃ = き + small ゃ) with exact transforms.
 */
function resolveStrokes(data, text) {
  if (data[text]) {
    return data[text].map((s) => ({
      d: s.d,
      n: s.n || null,
      tx: 0,
      ty: 0,
      scale: 1,
    }));
  }

  const chars = Array.from(text);
  if (chars.length === 2) {
    const firstKey = chars[0];
    const secondKey = SMALL_YOON_MAP[chars[1]] || chars[1];
    const firstStrokes = data[firstKey] || [];
    const secondStrokes = data[secondKey] || [];

    const combined = [
      ...firstStrokes.map((s) => ({
        d: s.d,
        n: s.n || null,
        tx: -4,
        ty: 10,
        scale: 0.66,
      })),
      ...secondStrokes.map((s) => ({
        d: s.d,
        n: s.n || null,
        tx: 52,
        ty: 44,
        scale: 0.48,
      })),
    ];

    return combined;
  }

  return [];
}

function createSvgEl(tag, attrs = {}) {
  const el = document.createElementNS(SVG_NS, tag);
  Object.entries(attrs).forEach(([k, v]) => el.setAttribute(k, String(v)));
  return el;
}

function updateModalHeader(totalStrokes) {
  const item = getCurrentKanaItem();
  if (!item) return;

  const char = getCurrentChar();
  const metaEl = document.getElementById('stroke-modal-meta');
  const titleChar = document.getElementById('stroke-title-char');
  const titleRomaji = document.getElementById('stroke-title-romaji');
  const tabH = document.getElementById('stroke-tab-h');
  const tabK = document.getElementById('stroke-tab-k');

  if (metaEl) metaEl.textContent = `BARIS ${item.row.toUpperCase()} • ${totalStrokes} GORESAN`;
  if (titleChar) titleChar.textContent = char;
  if (titleRomaji) titleRomaji.textContent = item.r;
  if (tabH) tabH.textContent = item.h;
  if (tabK) tabK.textContent = item.k;

  document.querySelectorAll('.stroke-script-tab').forEach((btn) => {
    const active = btn.getAttribute('data-stroke-script') === activeStrokeScript;
    btn.setAttribute('aria-selected', active ? 'true' : 'false');
    btn.className = active ? MODAL_SCRIPT_ACTIVE : MODAL_SCRIPT_INACTIVE;
  });
}

function updateStepLabel(step, total) {
  const el = document.getElementById('stroke-step-label');
  if (!el) return;
  if (total === 0) {
    el.textContent = 'Data goresan tidak tersedia';
  } else if (traceMode) {
    el.textContent = `Mode Latihan Tulis • ${total} Goresan`;
  } else {
    el.textContent = `Goresan ${Math.min(step, total)} dari ${total}`;
  }
}

function buildStrokeSvg(strokes) {
  const svg = document.getElementById('stroke-svg');
  if (!svg) return { strokePaths: [], numberGroups: [], tipDot: null };
  svg.innerHTML = '';

  const isComposite = strokes.some((s) => s.scale !== 1);
  const ghostWidth = isComposite ? '5.6' : '5.2';
  const drawWidth = isComposite ? '6.0' : '5.6';

  // 1. Faint ghost guide strokes
  const ghostGroup = createSvgEl('g', {
    fill: 'none',
    stroke: traceMode ? '#E4BDBB' : '#EFE1DF',
    'stroke-linecap': 'round',
    'stroke-linejoin': 'round',
  });
  strokes.forEach((s) => {
    const attrs = {
      d: s.d,
      'stroke-width': ghostWidth,
    };
    if (s.scale !== 1 || s.tx !== 0 || s.ty !== 0) {
      attrs.transform = `translate(${s.tx} ${s.ty}) scale(${s.scale})`;
    }
    ghostGroup.appendChild(createSvgEl('path', attrs));
  });
  svg.appendChild(ghostGroup);

  // 2. Active/completed strokes
  const drawGroup = createSvgEl('g', {
    fill: 'none',
    'stroke-linecap': 'round',
    'stroke-linejoin': 'round',
  });
  const strokePaths = strokes.map((s) => {
    const attrs = {
      d: s.d,
      stroke: '#271716',
      'stroke-width': drawWidth,
    };
    if (s.scale !== 1 || s.tx !== 0 || s.ty !== 0) {
      attrs.transform = `translate(${s.tx} ${s.ty}) scale(${s.scale})`;
    }
    const p = createSvgEl('path', attrs);
    drawGroup.appendChild(p);
    return p;
  });
  svg.appendChild(drawGroup);

  // 3. Brush tip dot (hidden unless animating)
  const tipDot = createSvgEl('circle', {
    r: isComposite ? '3.1' : '3.6',
    fill: '#C81E2B',
    stroke: '#FFFFFF',
    'stroke-width': '1.2',
    visibility: 'hidden',
  });
  svg.appendChild(tipDot);

  // 4. Numbered stroke badges
  const numbersLayer = createSvgEl('g', { id: 'stroke-numbers-layer' });
  const badgeRadius = isComposite ? 4.4 : 5.5;
  const badgeFontSize = isComposite ? 5.6 : 6.8;

  const numberGroups = strokes.map((s, idx) => {
    const g = createSvgEl('g', { opacity: showStrokeNumbers ? '1' : '0' });
    let rawX = 12;
    let rawY = 16;

    if (Array.isArray(s.n) && s.n.length === 2) {
      rawX = s.n[0];
      rawY = s.n[1];
    } else {
      try {
        const pt = strokePaths[idx].getPointAtLength(0);
        rawX = pt.x;
        rawY = pt.y;
      } catch {
        // Fallback coordinates
      }
    }

    const mappedX = rawX * s.scale + s.tx;
    const mappedY = (rawY - 3) * s.scale + s.ty;

    const cx = Math.max(7, Math.min(102, mappedX));
    const cy = Math.max(7, Math.min(102, mappedY));

    g.appendChild(
      createSvgEl('circle', {
        cx: cx.toFixed(1),
        cy: cy.toFixed(1),
        r: String(badgeRadius),
        fill: '#C81E2B',
        stroke: '#FFFFFF',
        'stroke-width': '1',
      })
    );
    const label = createSvgEl('text', {
      x: cx.toFixed(1),
      y: (cy + badgeFontSize * 0.36).toFixed(1),
      'text-anchor': 'middle',
      fill: '#FFFFFF',
      'font-size': String(badgeFontSize),
      'font-weight': '700',
      'font-family': 'Plus Jakarta Sans, sans-serif',
    });
    label.textContent = String(idx + 1);
    g.appendChild(label);
    numbersLayer.appendChild(g);
    return g;
  });
  svg.appendChild(numbersLayer);

  return { strokePaths, numberGroups, tipDot };
}

async function renderStrokes({ animate = true, targetStep = null } = {}) {
  stopAnimation();
  const data = await loadStrokeData();
  const char = getCurrentChar();
  const strokes = resolveStrokes(data, char);

  updateModalHeader(strokes.length);

  const { strokePaths, numberGroups, tipDot } = buildStrokeSvg(strokes);
  if (strokes.length === 0) {
    updateStepLabel(0, 0);
    return;
  }

  const lengths = strokePaths.map((p) => {
    try {
      return Math.max(1, p.getTotalLength());
    } catch {
      return 60;
    }
  });

  // In trace mode, show only ghost guide + optional numbers so user can draw freely
  if (traceMode) {
    strokePaths.forEach((p) => p.setAttribute('visibility', 'hidden'));
    if (tipDot) tipDot.setAttribute('visibility', 'hidden');
    numberGroups.forEach((g) => g.setAttribute('opacity', showStrokeNumbers ? '0.85' : '0'));
    updateStepLabel(strokes.length, strokes.length);
    return;
  }

  // Static step view (when user clicks Prev / Next step)
  if (!animate && targetStep !== null) {
    currentStep = Math.max(1, Math.min(targetStep, strokes.length));
    strokePaths.forEach((p, idx) => {
      if (idx < currentStep - 1) {
        p.style.strokeDasharray = 'none';
        p.style.strokeDashoffset = '0';
        p.setAttribute('stroke', '#271716');
        p.setAttribute('visibility', 'visible');
      } else if (idx === currentStep - 1) {
        p.style.strokeDasharray = 'none';
        p.style.strokeDashoffset = '0';
        p.setAttribute('stroke', '#C81E2B');
        p.setAttribute('visibility', 'visible');
      } else {
        p.setAttribute('visibility', 'hidden');
      }
    });
    numberGroups.forEach((g, idx) => {
      g.setAttribute('opacity', showStrokeNumbers && idx < currentStep ? '1' : '0');
    });
    if (tipDot) tipDot.setAttribute('visibility', 'hidden');
    updateStepLabel(currentStep, strokes.length);
    return;
  }

  // Full animated stroke-by-stroke playback
  const myRun = animRunId;
  strokePaths.forEach((p, idx) => {
    p.style.strokeDasharray = `${lengths[idx]}`;
    p.style.strokeDashoffset = `${lengths[idx]}`;
    p.setAttribute('stroke', '#C81E2B');
    p.setAttribute('visibility', 'visible');
  });
  numberGroups.forEach((g) => g.setAttribute('opacity', '0'));

  const msPerUnit = slowMode ? 12 : 6.2;
  const pauseBetweenMs = slowMode ? 320 : 170;

  let strokeIdx = 0;
  let phase = 'draw';
  let phaseStart = performance.now();

  function tick(now) {
    if (myRun !== animRunId) return;

    const totalLen = lengths[strokeIdx];
    const s = strokes[strokeIdx];
    const drawDuration = Math.max(slowMode ? 480 : 250, Math.min(slowMode ? 1500 : 800, totalLen * msPerUnit));
    const elapsed = now - phaseStart;

    if (phase === 'draw') {
      currentStep = strokeIdx + 1;
      updateStepLabel(currentStep, strokes.length);
      if (showStrokeNumbers && numberGroups[strokeIdx]) {
        numberGroups[strokeIdx].setAttribute('opacity', '1');
      }

      const progress = Math.min(1, elapsed / drawDuration);
      const eased = progress < 0.5
        ? 2 * progress * progress
        : 1 - Math.pow(-2 * progress + 2, 2) / 2;

      const drawn = totalLen * eased;
      strokePaths[strokeIdx].style.strokeDashoffset = `${Math.max(0, totalLen - drawn)}`;

      if (tipDot) {
        try {
          const pt = strokePaths[strokeIdx].getPointAtLength(drawn);
          const mappedX = pt.x * s.scale + s.tx;
          const mappedY = pt.y * s.scale + s.ty;
          tipDot.setAttribute('cx', mappedX.toFixed(1));
          tipDot.setAttribute('cy', mappedY.toFixed(1));
          tipDot.setAttribute('visibility', 'visible');
        } catch {
          tipDot.setAttribute('visibility', 'hidden');
        }
      }

      if (progress >= 1) {
        strokePaths[strokeIdx].style.strokeDasharray = 'none';
        strokePaths[strokeIdx].style.strokeDashoffset = '0';
        strokePaths[strokeIdx].setAttribute('stroke', '#271716');
        if (tipDot) tipDot.setAttribute('visibility', 'hidden');

        if (strokeIdx + 1 >= strokes.length) {
          animFrameId = null;
          return;
        }
        phase = 'pause';
        phaseStart = now;
      }
    } else if (phase === 'pause') {
      if (elapsed >= pauseBetweenMs) {
        strokeIdx += 1;
        phase = 'draw';
        phaseStart = now;
      }
    }

    animFrameId = requestAnimationFrame(tick);
  }

  animFrameId = requestAnimationFrame(tick);
}

// --- Interactive Practice Tracing Canvas ---
function resizeTraceCanvas() {
  const canvas = document.getElementById('stroke-trace-canvas');
  if (!canvas) return;
  const rect = canvas.getBoundingClientRect();
  const dpr = Math.min(window.devicePixelRatio || 1, 2);
  canvas.width = Math.max(1, Math.round(rect.width * dpr));
  canvas.height = Math.max(1, Math.round(rect.height * dpr));
  const ctx = canvas.getContext('2d');
  if (ctx) {
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    ctx.lineCap = 'round';
    ctx.lineJoin = 'round';
    ctx.strokeStyle = '#C81E2B';
    ctx.lineWidth = 10;
  }
}

function clearTraceCanvas() {
  const canvas = document.getElementById('stroke-trace-canvas');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  if (ctx) {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
  }
}

function setTraceMode(enabled, { shouldRender = true } = {}) {
  traceMode = Boolean(enabled);
  const canvas = document.getElementById('stroke-trace-canvas');
  const toggleBtn = document.querySelector('[data-stroke-toggle-trace]');
  const traceLabel = document.getElementById('stroke-trace-label');
  const clearBtn = document.getElementById('stroke-clear-btn');

  if (canvas) {
    canvas.classList.toggle('hidden', !traceMode);
    if (traceMode) {
      resizeTraceCanvas();
      clearTraceCanvas();
    }
  }
  if (clearBtn) {
    clearBtn.classList.toggle('hidden', !traceMode);
  }
  if (toggleBtn) {
    toggleBtn.setAttribute('aria-pressed', traceMode ? 'true' : 'false');
    toggleBtn.className = traceMode
      ? 'inline-flex items-center justify-center gap-1 px-3 py-2 min-h-[38px] rounded-full border border-light-primary bg-light-surface-container text-light-primary font-label text-label-md transition-colors touch-manipulation'
      : 'inline-flex items-center justify-center gap-1 px-3 py-2 min-h-[38px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:text-light-primary font-label text-label-md transition-colors touch-manipulation';
  }
  if (traceLabel) {
    traceLabel.textContent = traceMode ? 'Mode Animasi' : 'Coba Tulis';
  }

  if (shouldRender) {
    renderStrokes({ animate: !traceMode });
  }
}

function navigateKana(delta) {
  if (kanaList.length === 0) return;
  activeKanaIndex = (activeKanaIndex + delta + kanaList.length) % kanaList.length;
  clearTraceCanvas();
  // Always auto-play the stroke animation when moving to Next / Previous character
  if (traceMode) {
    setTraceMode(false, { shouldRender: false });
  }
  renderStrokes({ animate: true });
}

function initTraceCanvasListeners() {
  const canvas = document.getElementById('stroke-trace-canvas');
  if (!canvas) return;

  function getPos(e) {
    const rect = canvas.getBoundingClientRect();
    return { x: e.clientX - rect.left, y: e.clientY - rect.top };
  }

  canvas.addEventListener('pointerdown', (e) => {
    if (!traceMode) return;
    isDrawing = true;
    canvas.setPointerCapture(e.pointerId);
    lastPoint = getPos(e);
    const ctx = canvas.getContext('2d');
    if (ctx) {
      ctx.beginPath();
      ctx.arc(lastPoint.x, lastPoint.y, ctx.lineWidth / 2, 0, Math.PI * 2);
      ctx.fillStyle = '#C81E2B';
      ctx.fill();
    }
  });

  canvas.addEventListener('pointermove', (e) => {
    if (!isDrawing || !traceMode || !lastPoint) return;
    const pt = getPos(e);
    const ctx = canvas.getContext('2d');
    if (ctx) {
      ctx.beginPath();
      ctx.moveTo(lastPoint.x, lastPoint.y);
      ctx.lineTo(pt.x, pt.y);
      ctx.stroke();
    }
    lastPoint = pt;
  });

  const endDraw = () => {
    isDrawing = false;
    lastPoint = null;
  };
  canvas.addEventListener('pointerup', endDraw);
  canvas.addEventListener('pointercancel', endDraw);
}

// --- Modal Open/Close & Chart Switcher ---
function openStrokeModal(index) {
  const modal = document.getElementById('stroke-modal');
  if (!modal || kanaList.length === 0) return;

  activeKanaIndex = ((index % kanaList.length) + kanaList.length) % kanaList.length;

  const chart = document.getElementById('kana-chart');
  const currentChartMode = chart?.dataset?.mode || 'hiragana';
  activeStrokeScript = currentChartMode === 'katakana' ? 'katakana' : 'hiragana';

  modal.classList.remove('hidden');
  document.body.classList.add('overflow-hidden');

  if (traceMode) {
    setTraceMode(false, { shouldRender: false });
  }
  renderStrokes({ animate: true });
}

function closeStrokeModal() {
  stopAnimation();
  const modal = document.getElementById('stroke-modal');
  if (modal) modal.classList.add('hidden');
  document.body.classList.remove('overflow-hidden');
}

export function setChartMode(mode) {
  const chart = document.getElementById('kana-chart');
  if (!chart) return;

  chart.dataset.mode = mode;

  document.querySelectorAll('.chart-tab').forEach((tab) => {
    const active = tab.getAttribute('data-chart-mode') === mode;
    tab.setAttribute('aria-selected', active ? 'true' : 'false');
    tab.className = active ? ACTIVE_TAB_CLASS : INACTIVE_TAB_CLASS;
  });
}

export function initHiraganaKatakanaPage() {
  kanaList = Array.from(document.querySelectorAll('[data-open-stroke]')).map((btn) => ({
    h: btn.dataset.kanaH || 'あ',
    k: btn.dataset.kanaK || 'ア',
    r: btn.dataset.kanaR || 'a',
    row: btn.dataset.kanaRow || 'a',
    idx: Number(btn.dataset.kanaIdx || 0),
  }));

  initTraceCanvasListeners();

  document.addEventListener('click', (event) => {
    const tab = event.target.closest('.chart-tab[data-chart-mode]');
    if (tab) {
      const mode = tab.getAttribute('data-chart-mode');
      if (mode) setChartMode(mode);
      return;
    }

    const tile = event.target.closest('[data-open-stroke]');
    if (tile) {
      openStrokeModal(Number(tile.dataset.kanaIdx || 0));
      return;
    }

    if (event.target.closest('[data-close-stroke-modal]') || event.target.id === 'stroke-modal') {
      closeStrokeModal();
      return;
    }

    const scriptTab = event.target.closest('.stroke-script-tab[data-stroke-script]');
    if (scriptTab) {
      activeStrokeScript = scriptTab.getAttribute('data-stroke-script') || 'hiragana';
      clearTraceCanvas();
      if (traceMode) {
        setTraceMode(false, { shouldRender: false });
      }
      renderStrokes({ animate: true });
      return;
    }

    if (event.target.closest('[data-stroke-replay]')) {
      if (traceMode) setTraceMode(false, { shouldRender: false });
      renderStrokes({ animate: true });
      return;
    }

    if (event.target.closest('[data-stroke-prev-step]')) {
      if (traceMode) setTraceMode(false, { shouldRender: false });
      renderStrokes({ animate: false, targetStep: Math.max(1, currentStep - 1) });
      return;
    }

    if (event.target.closest('[data-stroke-next-step]')) {
      if (traceMode) setTraceMode(false, { shouldRender: false });
      renderStrokes({ animate: false, targetStep: currentStep + 1 });
      return;
    }

    const numToggle = event.target.closest('[data-stroke-toggle-numbers]');
    if (numToggle) {
      showStrokeNumbers = !showStrokeNumbers;
      numToggle.setAttribute('aria-pressed', showStrokeNumbers ? 'true' : 'false');
      numToggle.className = showStrokeNumbers
        ? 'inline-flex items-center gap-1 px-2.5 py-1 rounded-full border border-light-outline-variant bg-light-surface-container-low text-light-primary font-label text-[11px] hover:border-light-primary transition-colors touch-manipulation'
        : 'inline-flex items-center gap-1 px-2.5 py-1 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface-variant font-label text-[11px] hover:border-light-primary transition-colors touch-manipulation';
      renderStrokes({ animate: false, targetStep: currentStep || 99 });
      return;
    }

    if (event.target.closest('[data-stroke-toggle-speed]')) {
      slowMode = !slowMode;
      const lbl = document.getElementById('stroke-speed-label');
      if (lbl) lbl.textContent = slowMode ? 'Lambat' : 'Normal';
      if (!traceMode) renderStrokes({ animate: true });
      return;
    }

    if (event.target.closest('[data-stroke-toggle-trace]')) {
      setTraceMode(!traceMode);
      return;
    }

    if (event.target.closest('[data-stroke-clear-canvas]')) {
      clearTraceCanvas();
      return;
    }

    if (event.target.closest('[data-stroke-prev-char]')) {
      navigateKana(-1);
      return;
    }

    if (event.target.closest('[data-stroke-next-char]')) {
      navigateKana(1);
    }
  });

  window.addEventListener('resize', () => {
    if (traceMode) resizeTraceCanvas();
  });

  document.addEventListener('keydown', (event) => {
    const modal = document.getElementById('stroke-modal');
    if (!modal || modal.classList.contains('hidden')) return;

    const tag = (event.target?.tagName || '').toLowerCase();
    if (event.key === 'Escape') {
      closeStrokeModal();
    } else if (event.key === 'ArrowLeft') {
      navigateKana(-1);
    } else if (event.key === 'ArrowRight') {
      navigateKana(1);
    } else if (event.code === 'Space' && tag !== 'button' && tag !== 'a') {
      event.preventDefault();
      if (traceMode) setTraceMode(false, { shouldRender: false });
      renderStrokes({ animate: true });
    }
  });

  window.setChartMode = setChartMode;
}
