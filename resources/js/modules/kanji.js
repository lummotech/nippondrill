import { renderJpKanjiLoadingGrid } from '../utils/jp-loader';

const SVG_NS = 'http://www.w3.org/2000/svg';
const VALID_LEVELS = ['N5', 'N4', 'N3', 'N2', 'N1'];
const PAGE_BATCH = 120;

const ACTIVE_TAB_CLASSES = ['bg-light-primary', 'text-light-on-primary'];
const INACTIVE_TAB_CLASSES = [
  'text-light-on-surface-variant',
  'hover:text-light-primary',
  'hover:bg-light-surface',
];

const ACTIVE_DIFF_CLASSES = ['bg-light-primary', 'text-light-on-primary', 'border-light-primary'];
const INACTIVE_DIFF_CLASSES = [
  'bg-light-surface',
  'text-light-on-surface-variant',
  'border-light-outline-variant',
  'hover:border-light-primary',
  'hover:text-light-primary',
  'hover:bg-light-surface-container-low/70',
];

function escapeHtml(value) {
  return String(value ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

function formatNumber(n) {
  return new Intl.NumberFormat('id-ID').format(Number(n) || 0);
}

function createSvgEl(tag, attrs = {}) {
  const el = document.createElementNS(SVG_NS, tag);
  Object.entries(attrs).forEach(([k, v]) => el.setAttribute(k, String(v)));
  return el;
}

function buildKanjiCard(item, idx, animate = false) {
  const on = item.on || '—';
  const kun = item.kun || '—';
  const onRomaji = item.on_romaji
    ? `<span class="font-mono text-[10px] leading-3.5 text-light-outline truncate max-w-full">${escapeHtml(item.on_romaji)}</span>`
    : '';
  const kunRomaji = item.kun_romaji
    ? `<span class="font-mono text-[10px] leading-3.5 text-light-outline truncate">${escapeHtml(item.kun_romaji)}</span>`
    : '';
  const strokesBadge = item.strokes
    ? `<span>${escapeHtml(item.strokes)} grs</span>`
    : '';
  const animClass = animate ? ' animate-kana-in' : '';
  return `
    <button
      type="button"
      data-open-kanji-stroke
      data-kanji-idx="${idx}"
      title="Klik untuk melihat animasi urutan goresan ${escapeHtml(item.k)} (${escapeHtml(item.meaning)})"
      class="jp-kana-tile group text-left p-2.5 xs:p-3 sm:p-gutter-md rounded-lg border border-light-outline-variant bg-light-surface shadow-sm flex flex-col gap-1.5 sm:gap-gutter-xs cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary touch-manipulation${animClass}"
    >
      <div class="w-full flex items-start justify-between gap-1.5 sm:gap-2">
        <span lang="ja" class="jp-kana-glyph font-headline text-[26px] leading-[32px] xs:text-[30px] xs:leading-[36px] sm:text-headline-lg-mobile md:text-headline-lg text-light-primary shrink-0" data-design-text-token="headline-lg">${escapeHtml(item.k)}</span>
        <div class="flex flex-col items-end min-w-0 text-right">
          <span lang="ja" class="font-mono text-[11px] sm:text-mono-sm text-light-on-surface-variant truncate max-w-full" data-design-text-token="mono-sm">${escapeHtml(on)}</span>
          ${onRomaji}
        </div>
      </div>
      <span class="font-title text-[14px] leading-5 sm:text-title-md text-light-on-surface line-clamp-2" data-design-text-token="title-md">${escapeHtml(item.meaning)}</span>
      <div class="w-full mt-auto pt-1 border-t border-light-outline-variant/40 flex items-end justify-between gap-1.5">
        <div class="flex flex-col min-w-0">
          <span lang="ja" class="font-mono text-[11px] sm:text-mono-sm text-light-on-surface-variant truncate" data-design-text-token="mono-sm">Kun: ${escapeHtml(kun)}</span>
          ${kunRomaji}
        </div>
        <span class="inline-flex items-center gap-0.5 font-mono text-[10px] text-light-outline group-hover:text-light-primary transition-colors shrink-0 mb-0.5">
          ${strokesBadge}
          <span class="material-symbols-outlined text-[14px]" aria-hidden="true">draw</span>
        </span>
      </div>
    </button>
  `;
}

export function initKanjiPage() {
  const app = document.getElementById('kanji-page-app');
  if (!app) return;

  const listUrl = app.dataset.listUrl || '/kanji/list';
  const strokeUrl = app.dataset.strokeUrl || '/kanji/stroke';

  const descEl = document.getElementById('category-desc');
  const headingEl = document.getElementById('kanji-list-heading');
  const countBadgeEl = document.getElementById('kanji-count-badge');
  const gridEl = document.getElementById('kanji-grid');
  const searchInput = document.getElementById('kanji-search-input');
  const sortSelect = document.getElementById('kanji-sort-select');
  const diffButtons = Array.from(document.querySelectorAll('.kanji-diff-btn[data-kanji-difficulty]'));
  const loadMoreWrap = document.getElementById('kanji-load-more-wrap');
  const loadMoreBtn = document.getElementById('kanji-load-more-btn');
  const loadMoreText = document.getElementById('kanji-load-more-text');
  const showAllBtn = document.getElementById('kanji-show-all-btn');
  const tabs = Array.from(document.querySelectorAll('.kanji-tab[data-kanji-level]'));

  const levelCache = new Map();
  const strokeCache = new Map();

  let activeLevel = (app.dataset.activeLevel || 'N5').toUpperCase();
  if (!VALID_LEVELS.includes(activeLevel)) activeLevel = 'N5';
  let activeDifficulty = 'all';
  let activeSort = 'default';
  let requestSeq = 0;
  let currentFilteredItems = [];
  let renderedCount = PAGE_BATCH;

  // --- Stroke Modal State ---
  let activeModalIndex = 0;
  let showStrokeNumbers = true;
  let slowMode = false;
  let traceMode = false;
  let currentStep = 0;
  let animFrameId = null;
  let animRunId = 0;
  let isDrawing = false;
  let lastPoint = null;

  // Hydrate initial SSR level into cache
  const initialScript = document.getElementById('kanji-initial-payload');
  if (initialScript) {
    try {
      const payload = JSON.parse(initialScript.textContent || '{}');
      if (payload?.level && Array.isArray(payload.items)) {
        const lvl = String(payload.level).toUpperCase();
        levelCache.set(lvl, payload);
        activeLevel = lvl;
        currentFilteredItems = payload.items;
        renderedCount = Math.min(PAGE_BATCH, payload.items.length);
      }
    } catch {
      // Ignore malformed initial payload
    }
  }

  function updateLoadMoreControls() {
    if (!loadMoreWrap) return;
    const remaining = currentFilteredItems.length - renderedCount;
    if (remaining <= 0) {
      loadMoreWrap.classList.add('hidden');
      return;
    }
    loadMoreWrap.classList.remove('hidden');
    if (loadMoreText) {
      const nextStep = Math.min(PAGE_BATCH, remaining);
      loadMoreText.textContent = `Tampilkan ${formatNumber(nextStep)} lagi (${formatNumber(remaining)} tersisa)`;
    }
  }

  function updateTabStyles(level) {
    tabs.forEach((btn) => {
      const isSelected = btn.dataset.kanjiLevel === level;
      btn.setAttribute('aria-selected', isSelected ? 'true' : 'false');
      if (isSelected) {
        btn.classList.remove(...INACTIVE_TAB_CLASSES);
        btn.classList.add(...ACTIVE_TAB_CLASSES);
      } else {
        btn.classList.remove(...ACTIVE_TAB_CLASSES);
        btn.classList.add(...INACTIVE_TAB_CLASSES);
      }
    });
  }

  function updateDifficultyStyles(diff) {
    diffButtons.forEach((btn) => {
      const isSelected = btn.dataset.kanjiDifficulty === diff;
      btn.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
      if (isSelected) {
        btn.classList.remove(...INACTIVE_DIFF_CLASSES);
        btn.classList.add(...ACTIVE_DIFF_CLASSES);
      } else {
        btn.classList.remove(...ACTIVE_DIFF_CLASSES);
        btn.classList.add(...INACTIVE_DIFF_CLASSES);
      }
    });
  }

  function matchesDifficulty(item, diff) {
    if (diff === 'all') return true;
    const sc = Number(item.strokes || 0);
    if (sc <= 0) return false;
    if (diff === 'easy') return sc <= 6;
    if (diff === 'medium') return sc >= 7 && sc <= 12;
    if (diff === 'hard') return sc >= 13;
    return true;
  }

  function renderActiveLevel({ resetLimit = true, animateCards = true } = {}) {
    const payload = levelCache.get(activeLevel);
    if (!payload || !gridEl) return;

    const query = (searchInput?.value || '').trim().toLowerCase();
    const cleanQuery = query.replace(/[.\-\s]/g, '');
    const allItems = Array.isArray(payload.items) ? payload.items : [];

    let filtered = allItems.filter((item) => {
      if (!matchesDifficulty(item, activeDifficulty)) return false;
      if (!query) return true;

      const onR = (item.on_romaji || '').toLowerCase();
      const kunR = (item.kun_romaji || '').toLowerCase();
      const haystack = `${item.k || ''} ${item.meaning || ''} ${item.on || ''} ${item.kun || ''} ${onR} ${kunR}`.toLowerCase();
      if (haystack.includes(query)) return true;
      if (cleanQuery.length > 0) {
        const cleanRomaji = `${onR} ${kunR}`.replace(/[.\-·\s]/g, '');
        return cleanRomaji.includes(cleanQuery);
      }
      return false;
    });

    if (activeSort === 'easiest') {
      filtered = [...filtered].sort((a, b) => (Number(a.strokes) || 99) - (Number(b.strokes) || 99));
    } else if (activeSort === 'hardest') {
      filtered = [...filtered].sort((a, b) => (Number(b.strokes) || 0) - (Number(a.strokes) || 0));
    }

    currentFilteredItems = filtered;
    if (resetLimit) {
      renderedCount = Math.min(PAGE_BATCH, filtered.length);
    }

    if (descEl && payload.desc) {
      descEl.textContent = payload.desc;
    }
    if (headingEl) {
      headingEl.textContent = `Daftar Kanji ${activeLevel}`;
    }
    if (countBadgeEl) {
      const isFiltered = query !== '' || activeDifficulty !== 'all';
      countBadgeEl.textContent = isFiltered
        ? `${formatNumber(filtered.length)} / ${formatNumber(allItems.length)} Kanji`
        : `${formatNumber(allItems.length)} Kanji`;
    }

    if (filtered.length === 0) {
      gridEl.innerHTML = query
        ? `<p class="col-span-full py-10 text-center font-body text-body-md text-light-on-surface-variant">Tidak ditemukan kanji yang cocok dengan "<strong>${escapeHtml(query)}</strong>" pada filter level ${escapeHtml(activeLevel)} ini.</p>`
        : `<p class="col-span-full py-10 text-center font-body text-body-md text-light-on-surface-variant">Tidak ada kanji dengan kategori kesulitan ini pada level ${escapeHtml(activeLevel)}.</p>`;
      updateLoadMoreControls();
      return;
    }

    const slice = filtered.slice(0, renderedCount);
    const shouldAnimate = animateCards && slice.length <= PAGE_BATCH;
    gridEl.innerHTML = slice.map((item, idx) => buildKanjiCard(item, idx, shouldAnimate)).join('');
    updateLoadMoreControls();
  }

  function appendMoreKanji(showAll = false) {
    if (!gridEl) return;
    const prevCount = renderedCount;
    const nextCount = showAll
      ? currentFilteredItems.length
      : Math.min(currentFilteredItems.length, renderedCount + PAGE_BATCH);

    if (nextCount <= prevCount) return;

    const fragmentHtml = currentFilteredItems
      .slice(prevCount, nextCount)
      .map((item, offset) => buildKanjiCard(item, prevCount + offset, false))
      .join('');

    gridEl.insertAdjacentHTML('beforeend', fragmentHtml);
    renderedCount = nextCount;
    updateLoadMoreControls();
  }

  function syncUrl(level) {
    try {
      const url = new URL(window.location.href);
      if (level === 'N5') {
        url.searchParams.delete('level');
      } else {
        url.searchParams.set('level', level);
      }
      window.history.replaceState(null, '', url.toString());
    } catch {
      // Ignore history API issues
    }

    // Carry selected JLPT level into Hafalan & Menulis CTA links seamlessly
    ['cta-kanji-hafalan', 'cta-kanji-menulis'].forEach((id) => {
      const link = document.getElementById(id);
      if (!link) return;
      const base = link.dataset.baseHref || link.getAttribute('href') || '';
      if (!base) return;
      link.setAttribute('href', level === 'N5' ? base : `${base}?level=${encodeURIComponent(level)}`);
    });
  }

  async function selectKanjiLevel(level) {
    const normalized = String(level || '').toUpperCase();
    if (!VALID_LEVELS.includes(normalized)) return;

    activeLevel = normalized;
    app.dataset.activeLevel = normalized;
    updateTabStyles(normalized);
    syncUrl(normalized);

    if (searchInput && searchInput.value !== '') {
      searchInput.value = '';
    }

    if (levelCache.has(normalized)) {
      renderActiveLevel({ resetLimit: true, animateCards: true });
      return;
    }

    const currentSeq = ++requestSeq;
    if (headingEl) headingEl.textContent = `Daftar Kanji ${normalized}`;
    if (countBadgeEl) countBadgeEl.textContent = 'Memuat...';
    if (loadMoreWrap) loadMoreWrap.classList.add('hidden');
    if (gridEl) {
      gridEl.innerHTML = renderJpKanjiLoadingGrid({ level: normalized, count: 8 });
    }

    try {
      const response = await fetch(`${listUrl}?level=${encodeURIComponent(normalized)}`, {
        headers: {
          Accept: 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
        },
      });

      if (!response.ok) {
        throw new Error(`HTTP ${response.status}`);
      }

      const payload = await response.json();
      if (payload?.level && Array.isArray(payload.items)) {
        levelCache.set(normalized, payload);
      }

      if (currentSeq !== requestSeq) return;
      renderActiveLevel({ resetLimit: true, animateCards: true });
    } catch {
      if (currentSeq !== requestSeq) return;
      if (countBadgeEl) countBadgeEl.textContent = 'Gagal memuat';
      if (gridEl) {
        gridEl.innerHTML =
          '<p class="col-span-full py-10 text-center font-body text-body-md text-light-error">Gagal memuat daftar kanji. Silakan coba klik kategori lagi.</p>';
      }
    }
  }

  // =========================================================================
  // Kanji Stroke Order Modal + Tracing Canvas
  // =========================================================================

  function stopAnimation() {
    animRunId += 1;
    if (animFrameId) {
      cancelAnimationFrame(animFrameId);
      animFrameId = null;
    }
  }

  function getCurrentModalKanji() {
    return currentFilteredItems[activeModalIndex] || null;
  }

  async function fetchKanjiStrokes(char) {
    if (strokeCache.has(char)) {
      return strokeCache.get(char);
    }

    const loadingEl = document.getElementById('kanji-stroke-loading');
    if (loadingEl) loadingEl.classList.remove('hidden');

    try {
      const response = await fetch(`${strokeUrl}?char=${encodeURIComponent(char)}`, {
        headers: {
          Accept: 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
        },
      });
      if (!response.ok) {
        strokeCache.set(char, []);
        return [];
      }
      const data = await response.json();
      const strokes = Array.isArray(data?.strokes) ? data.strokes : [];
      strokeCache.set(char, strokes);
      return strokes;
    } catch {
      return [];
    } finally {
      if (loadingEl) loadingEl.classList.add('hidden');
    }
  }

  function updateModalHeader(totalStrokes) {
    const item = getCurrentModalKanji();
    if (!item) return;

    const metaEl = document.getElementById('kanji-stroke-meta');
    const charEl = document.getElementById('kanji-stroke-char');
    const meaningEl = document.getElementById('kanji-stroke-meaning');
    const onEl = document.getElementById('kanji-stroke-on');
    const onRomajiEl = document.getElementById('kanji-stroke-on-romaji');
    const kunEl = document.getElementById('kanji-stroke-kun');
    const kunRomajiEl = document.getElementById('kanji-stroke-kun-romaji');
    const posEl = document.getElementById('kanji-stroke-pos');

    const strokeLabel = totalStrokes > 0 ? `${totalStrokes} GORESAN` : 'GORESAN';
    if (metaEl) metaEl.textContent = `LEVEL ${item.level || activeLevel} • ${strokeLabel}`;
    if (charEl) charEl.textContent = item.k;
    if (meaningEl) meaningEl.textContent = item.meaning;
    if (onEl) onEl.textContent = item.on || '—';
    if (onRomajiEl) {
      onRomajiEl.textContent = item.on_romaji || '—';
      onRomajiEl.classList.toggle('hidden', !item.on_romaji);
    }
    if (kunEl) kunEl.textContent = item.kun || '—';
    if (kunRomajiEl) {
      kunRomajiEl.textContent = item.kun_romaji || '—';
      kunRomajiEl.classList.toggle('hidden', !item.kun_romaji);
    }
    if (posEl) posEl.textContent = `${formatNumber(activeModalIndex + 1)} / ${formatNumber(currentFilteredItems.length)}`;
  }

  function updateStepLabel(step, total) {
    const el = document.getElementById('kanji-stroke-step-label');
    if (!el) return;
    if (total === 0) {
      el.textContent = 'Data goresan belum tersedia';
    } else if (traceMode) {
      el.textContent = `Mode Latihan Tulis • ${total} Goresan`;
    } else {
      el.textContent = `Goresan ${Math.min(step, total)} dari ${total}`;
    }
  }

  function buildKanjiStrokeSvg(strokes) {
    const svg = document.getElementById('kanji-stroke-svg');
    if (!svg) return { strokePaths: [], numberGroups: [], tipDot: null };
    svg.innerHTML = '';

    const count = strokes.length;
    // Adaptive stroke width & badge size so complex 15-29 stroke Kanji stay sharp and legible
    let ghostWidth = '4.8';
    let drawWidth = '5.2';
    let badgeRadius = 4.9;
    let badgeFontSize = 6.2;
    let tipRadius = '3.4';

    if (count >= 14) {
      ghostWidth = '3.1';
      drawWidth = '3.4';
      badgeRadius = 3.5;
      badgeFontSize = 4.5;
      tipRadius = '2.5';
    } else if (count >= 7) {
      ghostWidth = '3.8';
      drawWidth = '4.2';
      badgeRadius = 4.1;
      badgeFontSize = 5.2;
      tipRadius = '2.9';
    }

    // 1. Faint ghost guide strokes
    const ghostGroup = createSvgEl('g', {
      fill: 'none',
      stroke: traceMode ? '#E4BDBB' : '#EFE1DF',
      'stroke-linecap': 'round',
      'stroke-linejoin': 'round',
    });
    strokes.forEach((s) => {
      ghostGroup.appendChild(
        createSvgEl('path', {
          d: s.d,
          'stroke-width': ghostWidth,
        })
      );
    });
    svg.appendChild(ghostGroup);

    // 2. Active/completed strokes
    const drawGroup = createSvgEl('g', {
      fill: 'none',
      'stroke-linecap': 'round',
      'stroke-linejoin': 'round',
    });
    const strokePaths = strokes.map((s) => {
      const p = createSvgEl('path', {
        d: s.d,
        stroke: '#271716',
        'stroke-width': drawWidth,
      });
      drawGroup.appendChild(p);
      return p;
    });
    svg.appendChild(drawGroup);

    // 3. Brush tip dot
    const tipDot = createSvgEl('circle', {
      r: tipRadius,
      fill: '#C81E2B',
      stroke: '#FFFFFF',
      'stroke-width': '1.1',
      visibility: 'hidden',
    });
    svg.appendChild(tipDot);

    // 4. Numbered stroke badges
    const numbersLayer = createSvgEl('g', { id: 'kanji-stroke-numbers-layer' });
    const numberGroups = strokes.map((s, idx) => {
      const g = createSvgEl('g', { opacity: showStrokeNumbers ? '1' : '0' });
      let rawX = 12;
      let rawY = 16;

      if (Array.isArray(s.n) && s.n.length === 2) {
        rawX = s.n[0];
        rawY = s.n[1] - 3;
      } else {
        try {
          const pt = strokePaths[idx].getPointAtLength(0);
          rawX = pt.x;
          rawY = pt.y;
        } catch {
          // Fallback
        }
      }

      const cx = Math.max(badgeRadius + 1.5, Math.min(107.5 - badgeRadius, rawX));
      const cy = Math.max(badgeRadius + 1.5, Math.min(107.5 - badgeRadius, rawY));

      g.appendChild(
        createSvgEl('circle', {
          cx: cx.toFixed(1),
          cy: cy.toFixed(1),
          r: String(badgeRadius),
          fill: '#C81E2B',
          stroke: '#FFFFFF',
          'stroke-width': '0.9',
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

  async function renderKanjiStrokes({ animate = true, targetStep = null } = {}) {
    stopAnimation();
    const myRun = animRunId;
    const item = getCurrentModalKanji();
    if (!item) return;

    updateModalHeader(0);
    const strokes = await fetchKanjiStrokes(item.k);
    if (myRun !== animRunId) return;

    updateModalHeader(strokes.length);
    const { strokePaths, numberGroups, tipDot } = buildKanjiStrokeSvg(strokes);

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

    if (traceMode) {
      strokePaths.forEach((p) => p.setAttribute('visibility', 'hidden'));
      if (tipDot) tipDot.setAttribute('visibility', 'hidden');
      numberGroups.forEach((g) => g.setAttribute('opacity', showStrokeNumbers ? '0.85' : '0'));
      updateStepLabel(strokes.length, strokes.length);
      return;
    }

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
    strokePaths.forEach((p, idx) => {
      p.style.strokeDasharray = `${lengths[idx]}`;
      p.style.strokeDashoffset = `${lengths[idx]}`;
      p.setAttribute('stroke', '#C81E2B');
      p.setAttribute('visibility', 'visible');
    });
    numberGroups.forEach((g) => g.setAttribute('opacity', '0'));

    const isComplex = strokes.length >= 12;
    const msPerUnit = slowMode ? 11.5 : isComplex ? 4.8 : 6.0;
    const pauseBetweenMs = slowMode ? 280 : isComplex ? 110 : 155;

    let strokeIdx = 0;
    let phase = 'draw';
    let phaseStart = performance.now();

    function tick(now) {
      if (myRun !== animRunId) return;

      const totalLen = lengths[strokeIdx];
      const minDur = slowMode ? 420 : isComplex ? 180 : 230;
      const maxDur = slowMode ? 1350 : isComplex ? 620 : 760;
      const drawDuration = Math.max(minDur, Math.min(maxDur, totalLen * msPerUnit));
      const elapsed = now - phaseStart;

      if (phase === 'draw') {
        currentStep = strokeIdx + 1;
        updateStepLabel(currentStep, strokes.length);
        if (showStrokeNumbers && numberGroups[strokeIdx]) {
          numberGroups[strokeIdx].setAttribute('opacity', '1');
        }

        const progress = Math.min(1, elapsed / drawDuration);
        const eased =
          progress < 0.5 ? 2 * progress * progress : 1 - Math.pow(-2 * progress + 2, 2) / 2;

        const drawn = totalLen * eased;
        strokePaths[strokeIdx].style.strokeDashoffset = `${Math.max(0, totalLen - drawn)}`;

        if (tipDot) {
          try {
            const pt = strokePaths[strokeIdx].getPointAtLength(drawn);
            tipDot.setAttribute('cx', pt.x.toFixed(1));
            tipDot.setAttribute('cy', pt.y.toFixed(1));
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
    const canvas = document.getElementById('kanji-stroke-canvas');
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
      ctx.lineWidth = 7;
    }
  }

  function clearTraceCanvas() {
    const canvas = document.getElementById('kanji-stroke-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (ctx) {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
    }
  }

  function setTraceMode(enabled, { shouldRender = true } = {}) {
    traceMode = Boolean(enabled);
    const canvas = document.getElementById('kanji-stroke-canvas');
    const toggleBtn = document.querySelector('[data-kanji-stroke-toggle-trace]');
    const traceLabel = document.getElementById('kanji-stroke-trace-label');
    const clearBtn = document.getElementById('kanji-stroke-clear-btn');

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
      renderKanjiStrokes({ animate: !traceMode });
    }
  }

  function initTraceCanvasListeners() {
    const canvas = document.getElementById('kanji-stroke-canvas');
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

  function openStrokeModal(index) {
    const modal = document.getElementById('kanji-stroke-modal');
    if (!modal || currentFilteredItems.length === 0) return;

    activeModalIndex =
      ((index % currentFilteredItems.length) + currentFilteredItems.length) %
      currentFilteredItems.length;

    modal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');

    if (traceMode) {
      setTraceMode(false, { shouldRender: false });
    }
    renderKanjiStrokes({ animate: true });
  }

  function closeStrokeModal() {
    stopAnimation();
    const modal = document.getElementById('kanji-stroke-modal');
    if (modal) modal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
  }

  function navigateKanji(delta) {
    if (currentFilteredItems.length === 0) return;
    activeModalIndex =
      (activeModalIndex + delta + currentFilteredItems.length) % currentFilteredItems.length;
    clearTraceCanvas();
    if (traceMode) {
      setTraceMode(false, { shouldRender: false });
    }
    renderKanjiStrokes({ animate: true });
  }

  // --- Event Listeners ---
  initTraceCanvasListeners();

  tabs.forEach((btn) => {
    btn.addEventListener('click', (event) => {
      // Allow Ctrl/Cmd/Shift/Middle-click to open level URL in a new tab naturally
      if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) {
        return;
      }
      event.preventDefault();
      const targetLevel = btn.dataset.kanjiLevel;
      if (targetLevel && targetLevel !== activeLevel) {
        selectKanjiLevel(targetLevel);
      }
    });
  });

  if (searchInput) {
    searchInput.addEventListener('input', () => {
      renderActiveLevel({ resetLimit: true, animateCards: false });
    });
  }

  if (sortSelect) {
    sortSelect.addEventListener('change', () => {
      activeSort = sortSelect.value || 'default';
      renderActiveLevel({ resetLimit: true, animateCards: false });
    });
  }

  diffButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      const nextDiff = btn.dataset.kanjiDifficulty || 'all';
      if (nextDiff === activeDifficulty) return;
      activeDifficulty = nextDiff;
      updateDifficultyStyles(activeDifficulty);
      renderActiveLevel({ resetLimit: true, animateCards: false });
    });
  });

  if (loadMoreBtn) {
    loadMoreBtn.addEventListener('click', () => appendMoreKanji(false));
  }
  if (showAllBtn) {
    showAllBtn.addEventListener('click', () => appendMoreKanji(true));
  }

  document.addEventListener('click', (event) => {
    const card = event.target.closest('[data-open-kanji-stroke]');
    if (card) {
      openStrokeModal(Number(card.dataset.kanjiIdx || 0));
      return;
    }

    if (
      event.target.closest('[data-close-kanji-stroke]') ||
      event.target.id === 'kanji-stroke-modal'
    ) {
      closeStrokeModal();
      return;
    }

    if (event.target.closest('[data-kanji-stroke-replay]')) {
      if (traceMode) setTraceMode(false, { shouldRender: false });
      renderKanjiStrokes({ animate: true });
      return;
    }

    if (event.target.closest('[data-kanji-stroke-prev-step]')) {
      if (traceMode) setTraceMode(false, { shouldRender: false });
      renderKanjiStrokes({ animate: false, targetStep: Math.max(1, currentStep - 1) });
      return;
    }

    if (event.target.closest('[data-kanji-stroke-next-step]')) {
      if (traceMode) setTraceMode(false, { shouldRender: false });
      renderKanjiStrokes({ animate: false, targetStep: currentStep + 1 });
      return;
    }

    const numToggle = event.target.closest('[data-kanji-stroke-toggle-numbers]');
    if (numToggle) {
      showStrokeNumbers = !showStrokeNumbers;
      numToggle.setAttribute('aria-pressed', showStrokeNumbers ? 'true' : 'false');
      numToggle.className = showStrokeNumbers
        ? 'inline-flex items-center gap-1 px-2.5 py-1 rounded-full border border-light-outline-variant bg-light-surface-container-low text-light-primary font-label text-[11px] hover:border-light-primary transition-colors touch-manipulation'
        : 'inline-flex items-center gap-1 px-2.5 py-1 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface-variant font-label text-[11px] hover:border-light-primary hover:text-light-primary transition-colors touch-manipulation';
      renderKanjiStrokes({ animate: false, targetStep: currentStep || 99 });
      return;
    }

    if (event.target.closest('[data-kanji-stroke-toggle-speed]')) {
      slowMode = !slowMode;
      const lbl = document.getElementById('kanji-stroke-speed-label');
      if (lbl) lbl.textContent = slowMode ? 'Lambat' : 'Normal';
      if (!traceMode) renderKanjiStrokes({ animate: true });
      return;
    }

    if (event.target.closest('[data-kanji-stroke-toggle-trace]')) {
      setTraceMode(!traceMode);
      return;
    }

    if (event.target.closest('[data-kanji-stroke-clear-canvas]')) {
      clearTraceCanvas();
      return;
    }

    if (event.target.closest('[data-kanji-stroke-prev-char]')) {
      navigateKanji(-1);
      return;
    }

    if (event.target.closest('[data-kanji-stroke-next-char]')) {
      navigateKanji(1);
    }
  });

  window.addEventListener('resize', () => {
    if (traceMode) resizeTraceCanvas();
  });

  document.addEventListener('keydown', (event) => {
    const modal = document.getElementById('kanji-stroke-modal');
    if (!modal || modal.classList.contains('hidden')) return;

    const tag = (event.target?.tagName || '').toLowerCase();
    if (event.key === 'Escape') {
      closeStrokeModal();
    } else if (event.key === 'ArrowLeft') {
      navigateKanji(-1);
    } else if (event.key === 'ArrowRight') {
      navigateKanji(1);
    } else if (event.code === 'Space' && tag !== 'button' && tag !== 'a') {
      event.preventDefault();
      if (traceMode) setTraceMode(false, { shouldRender: false });
      renderKanjiStrokes({ animate: true });
    }
  });

  // Expose helper
  window.selectKanjiLevel = selectKanjiLevel;
}
