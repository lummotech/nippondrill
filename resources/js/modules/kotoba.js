import { renderJpKotobaLoadingGrid } from '../utils/jp-loader';
import {
  canPlayJapaneseVoice,
  isSlowVoice,
  prefetchJapaneseAudio,
  speakJapanese,
  toggleVoiceSpeed,
} from '../utils/jp-voice';

const PAGE_BATCH = 24;
const EXTRA_CATS = ['pertanian', 'perhotelan', 'kebersihan', 'perikanan'];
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

const CAT_ICONS = {
  semua: 'apps',
  harian: 'forum',
  kaigo: 'elderly',
  restoran: 'restaurant',
  konstruksi: 'construction',
  pabrik: 'precision_manufacturing',
  pertanian: 'agriculture',
  perhotelan: 'hotel',
  kebersihan: 'cleaning_services',
  perikanan: 'set_meal',
};

const TAB_ACTIVE_CLASSES = [
  'bg-light-primary',
  'text-light-on-primary',
  'border-light-primary',
  'shadow-sm',
  'ring-2',
  'ring-light-primary/20',
];
const TAB_INACTIVE_CLASSES = [
  'bg-light-surface',
  'text-light-on-surface',
  'border-light-outline-variant',
  'hover:border-light-primary/60',
  'hover:bg-light-surface-container-low/70',
  'hover:-translate-y-0.5',
];

const ICON_ACTIVE_CLASSES = ['bg-white/20', 'text-white'];
const ICON_INACTIVE_CLASSES = [
  'bg-light-surface-container',
  'text-light-primary',
  'group-hover:bg-light-primary/10',
];

function escapeHtml(value) {
  return String(value ?? '')
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#39;');
}

function formatNumber(n) {
  return new Intl.NumberFormat('id-ID').format(Number(n) || 0);
}

function buildKotobaCard(item, animate = false) {
  const animClass = animate ? ' animate-kana-in' : '';
  const canSpeakWord = canPlayJapaneseVoice(Boolean(item.audioUrl));
  const speakBtn = canSpeakWord
    ? `<button type="button" data-speak-jp="${escapeHtml(item.reading || item.word)}" data-audio-url="${escapeHtml(item.audioUrl || '')}" title="Dengarkan pengucapan bahasa Jepang (suara natural)" aria-label="Dengarkan pengucapan ${escapeHtml(item.word)}" class="kotoba-speak-btn inline-flex items-center justify-center w-9 h-9 rounded-full border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant hover:border-light-primary hover:text-light-primary active:scale-[0.95] transition-all shrink-0 touch-manipulation"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">volume_up</span></button>`
    : '';

  const canSpeakExample = canPlayJapaneseVoice(Boolean(item.exampleAudioUrl));
  const exampleSpeakBtn = canSpeakExample
    ? `<button type="button" data-speak-jp="${escapeHtml(item.example)}" data-audio-url="${escapeHtml(item.exampleAudioUrl || '')}" title="Dengarkan contoh kalimat" aria-label="Dengarkan contoh kalimat untuk ${escapeHtml(item.word)}" class="kotoba-speak-btn inline-flex items-center justify-center w-7 h-7 rounded-full border border-light-outline-variant/80 bg-light-surface text-light-on-surface-variant hover:border-light-primary hover:text-light-primary active:scale-[0.95] transition-all shrink-0 mt-0.5 touch-manipulation"><span class="material-symbols-outlined text-[15px]" aria-hidden="true">volume_up</span></button>`
    : '';

  const exampleBlock = item.example
    ? `
      <div class="pt-2.5 border-t border-light-outline-variant/70 flex items-start justify-between gap-2">
        <div class="flex flex-col gap-0.5 min-w-0">
          <p lang="ja" class="font-body text-[13px] leading-5 text-light-on-surface-variant text-pretty">${escapeHtml(item.example)}</p>
          ${item.exampleId ? `<p class="font-body text-[12px] leading-4 text-light-outline text-pretty">${escapeHtml(item.exampleId)}</p>` : ''}
        </div>
        ${exampleSpeakBtn}
      </div>
    `
    : '';

  return `
    <article class="jp-card p-3.5 sm:p-4 lg:p-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface shadow-sm flex flex-col justify-between gap-2.5 sm:gap-3${animClass}">
      <div class="flex flex-col gap-1.5">
        <div class="flex items-start justify-between gap-2">
          <span class="font-mono text-[11px] sm:text-mono-sm leading-snug text-light-on-surface-variant break-words min-w-0" data-design-text-token="mono-sm">
            <span lang="ja">${escapeHtml(item.reading)}</span> • ${escapeHtml(item.romaji)}
          </span>
          <span class="font-mono text-[10.5px] sm:text-[11px] px-2.5 py-0.5 rounded-full bg-light-surface-container text-light-primary border border-light-outline-variant/60 shrink-0 whitespace-nowrap">
            ${escapeHtml(item.catLabel)}
          </span>
        </div>

        <div class="flex items-center justify-between gap-2">
          <h4 lang="ja" class="font-headline text-[22px] leading-7 sm:text-headline-md text-light-primary break-words min-w-0" data-design-text-token="headline-md">${escapeHtml(item.word)}</h4>
          ${speakBtn}
        </div>

        <p class="font-title text-[15px] leading-snug sm:text-title-md text-light-on-surface text-pretty" data-design-text-token="title-md">${escapeHtml(item.meaning)}</p>
      </div>
      ${exampleBlock}
    </article>
  `;
}

export function initKotobaPage() {
  const app = document.getElementById('kotoba-page-app');
  if (!app) return;

  const listUrl = app.dataset.listUrl || '/kotoba/list';
  const descEl = document.getElementById('kotoba-cat-desc');
  const descIconEl = document.getElementById('kotoba-active-desc-icon');
  const descTagEl = document.getElementById('kotoba-active-desc-tag');
  const headingEl = document.getElementById('kotoba-list-heading');
  const countBadgeEl = document.getElementById('kotoba-count-badge');
  const gridEl = document.getElementById('kotoba-grid');
  const searchInput = document.getElementById('kotoba-search-input');
  const searchClearBtn = document.getElementById('kotoba-search-clear');
  const loadMoreWrap = document.getElementById('kotoba-load-more-wrap');
  const loadMoreBtn = document.getElementById('kotoba-load-more-btn');
  const loadMoreText = document.getElementById('kotoba-load-more-text');
  const tabs = Array.from(document.querySelectorAll('.kotoba-tab[data-kotoba-cat]'));
  const extraTabs = Array.from(document.querySelectorAll('.kotoba-tab[data-extra-cat="true"]'));

  // Cache page-1 payloads per category (only 60 items each — lightweight)
  const firstPageCache = new Map();
  let activeCat = (app.dataset.activeCat || 'semua').toLowerCase();
  let activeQuery = '';
  let currentPage = 1;
  let currentTotal = 0;
  let renderedCount = 0;
  let hasMore = false;
  let isLoadingMore = false;
  let extraCatsExpanded = EXTRA_CATS.includes(activeCat);
  let requestSeq = 0;
  let searchDebounceTimer = null;

  function syncVoiceSpeedButtons() {
    const slow = isSlowVoice();
    document.querySelectorAll('[data-toggle-voice-speed]').forEach((btn) => {
      btn.setAttribute('aria-pressed', slow ? 'true' : 'false');
      btn.classList.toggle('border-light-primary', slow);
      btn.classList.toggle('bg-light-surface-container', slow);
      btn.classList.toggle('text-light-primary', slow);
      btn.classList.toggle('border-light-outline-variant', !slow);
      btn.classList.toggle('bg-light-surface', !slow);
      btn.classList.toggle('text-light-on-surface-variant', !slow);
      const lbl = btn.querySelector('[data-voice-speed-label]');
      if (lbl) lbl.textContent = slow ? '0.78×' : '1.0×';
    });
  }

  syncVoiceSpeedButtons();

  // Hide speaker buttons only if neither MP3 audio nor SpeechSynthesis is available
  document.querySelectorAll('.kotoba-speak-btn').forEach((el) => {
    const hasAudio = Boolean((el.getAttribute('data-audio-url') || '').trim());
    if (!canPlayJapaneseVoice(hasAudio)) {
      el.classList.add('hidden');
    }
  });

    // Hydrate initial SSR page-1 payload (24 items; subsequent pages load 36 items via offset)
    const initialScript = document.getElementById('kotoba-initial-payload');
    if (initialScript) {
      try {
        const payload = JSON.parse(initialScript.textContent || '{}');
        if (payload?.category && Array.isArray(payload.items)) {
          activeCat = String(payload.category).toLowerCase();
          firstPageCache.set(activeCat, payload);
          currentPage = Number(payload.page || 1);
          currentTotal = Number(payload.total || payload.items.length);
          renderedCount = payload.items.length;
          hasMore = Boolean(payload.hasMore);
        }
      } catch {
        // Ignore malformed payload
      }
    }

  function updateLoadMoreControls() {
    if (!loadMoreWrap) return;
    const remaining = Math.max(0, currentTotal - renderedCount);
    if (!hasMore || remaining <= 0) {
      loadMoreWrap.classList.add('hidden');
      return;
    }
    loadMoreWrap.classList.remove('hidden');
    if (loadMoreBtn) loadMoreBtn.disabled = isLoadingMore;
    if (loadMoreText) {
      if (isLoadingMore) {
        loadMoreText.textContent = 'Memuat kosakata berikutnya...';
      } else {
        const nextStep = Math.min(PAGE_BATCH, remaining);
        loadMoreText.textContent = `Tampilkan ${formatNumber(nextStep)} lagi (${formatNumber(remaining)} tersisa)`;
      }
    }
  }

  function syncSearchClearButton() {
    if (!searchClearBtn || !searchInput) return;
    searchClearBtn.classList.toggle('hidden', searchInput.value.trim() === '');
  }

  function setExtraCatsOpen(open) {
    extraCatsExpanded = Boolean(open);
    const btn = document.getElementById('btn-selengkapnya');
    const label = document.getElementById('selengkapnya-label');
    const icon = document.getElementById('selengkapnya-icon');

    extraTabs.forEach((el) => {
      if (extraCatsExpanded) {
        el.classList.remove('hidden', 'md:flex');
        el.classList.add('flex');
      } else {
        el.classList.remove('flex');
        el.classList.add('hidden', 'md:flex');
      }
    });

    if (btn) btn.setAttribute('aria-expanded', extraCatsExpanded ? 'true' : 'false');
    if (label) {
      label.textContent = extraCatsExpanded
        ? 'Sembunyikan 4 Bidang Tambahan'
        : 'Lihat 4 Bidang Lainnya (Pertanian, Perhotelan, ...)';
    }
    if (icon) icon.textContent = extraCatsExpanded ? 'expand_less' : 'expand_more';
  }

  function updateTabStyles(cat) {
    tabs.forEach((tab) => {
      const isSel = tab.dataset.kotobaCat === cat;
      tab.setAttribute('aria-selected', isSel ? 'true' : 'false');

      const iconWrap = tab.querySelector('.kotoba-tab-icon');
      const labelEl = tab.querySelector('.kotoba-tab-label');
      const metaEl = tab.querySelector('.kotoba-tab-meta');

      if (isSel) {
        tab.classList.remove(...TAB_INACTIVE_CLASSES);
        tab.classList.add(...TAB_ACTIVE_CLASSES);
        if (iconWrap) {
          iconWrap.classList.remove(...ICON_INACTIVE_CLASSES);
          iconWrap.classList.add(...ICON_ACTIVE_CLASSES);
        }
        if (labelEl) {
          labelEl.classList.remove('text-light-on-surface');
          labelEl.classList.add('text-white');
        }
        if (metaEl) {
          metaEl.classList.remove('text-light-on-surface-variant');
          metaEl.classList.add('text-white/85');
        }
      } else {
        tab.classList.remove(...TAB_ACTIVE_CLASSES);
        tab.classList.add(...TAB_INACTIVE_CLASSES);
        if (iconWrap) {
          iconWrap.classList.remove(...ICON_ACTIVE_CLASSES);
          iconWrap.classList.add(...ICON_INACTIVE_CLASSES);
        }
        if (labelEl) {
          labelEl.classList.remove('text-white');
          labelEl.classList.add('text-light-on-surface');
        }
        if (metaEl) {
          metaEl.classList.remove('text-white/85');
          metaEl.classList.add('text-light-on-surface-variant');
        }
      }
    });

    if (descIconEl) descIconEl.textContent = CAT_ICONS[cat] || 'apps';
    if (descTagEl) descTagEl.textContent = `${CAT_LABELS[cat] || 'Semua SSW'}:`;

    if (EXTRA_CATS.includes(cat)) {
      setExtraCatsOpen(true);
    }
  }

  function syncUrl(cat) {
    try {
      const url = new URL(window.location.href);
      if (cat === 'semua') {
        url.searchParams.delete('cat');
      } else {
        url.searchParams.set('cat', cat);
      }
      window.history.replaceState(null, '', url.toString());
    } catch {
      // Ignore history API issues
    }

    const cta = document.getElementById('cta-kotoba-latihan');
    const ctaLabel = document.getElementById('cta-kotoba-latihan-label');
    if (cta) {
      const base = cta.dataset.baseHref || '/kotoba/latihan';
      cta.setAttribute('href', cat === 'semua' ? base : `${base}?cat=${encodeURIComponent(cat)}`);
    }
    if (ctaLabel) {
      ctaLabel.textContent =
        cat === 'semua' ? 'Mulai Latihan Hafalan' : `Hafalan ${CAT_LABELS[cat] || 'Kotoba'}`;
    }

    const ctaSusun = document.getElementById('cta-kotoba-susun');
    const ctaSusunLabel = document.getElementById('cta-kotoba-susun-label');
    if (ctaSusun) {
      const base = ctaSusun.dataset.baseHref || '/kotoba/susun-kata';
      ctaSusun.setAttribute('href', cat === 'semua' ? base : `${base}?cat=${encodeURIComponent(cat)}`);
    }
    if (ctaSusunLabel) {
      ctaSusunLabel.textContent =
        cat === 'semua' ? 'Mulai Menyusun Kata' : `Susun Kata ${CAT_LABELS[cat] || 'Kotoba'}`;
    }
  }

  function renderPageOnePayload(payload, { animateCards = true } = {}) {
    if (!payload || !gridEl) return;

    const items = Array.isArray(payload.items) ? payload.items : [];
    currentPage = Number(payload.page || 1);
    currentTotal = Number(payload.total || items.length);
    renderedCount = items.length;
    hasMore = Boolean(payload.hasMore);

    if (descEl && payload.desc) {
      descEl.textContent = payload.desc;
    }
    if (headingEl) {
      const lbl = CAT_LABELS[activeCat] || 'Semua SSW';
      headingEl.textContent = `Daftar Kosakata ${lbl}`;
    }
    if (countBadgeEl) {
      countBadgeEl.textContent = activeQuery
        ? `${formatNumber(currentTotal)} Hasil`
        : `${formatNumber(currentTotal)} Kosakata`;
    }

    if (items.length === 0) {
      gridEl.innerHTML = activeQuery
        ? `<p class="col-span-full py-10 text-center font-body text-body-md text-light-on-surface-variant">Tidak ditemukan kosakata yang cocok dengan "<strong>${escapeHtml(activeQuery)}</strong>".</p>`
        : `<p class="col-span-full py-10 text-center font-body text-body-md text-light-on-surface-variant">Belum ada kosakata untuk kategori ini.</p>`;
      updateLoadMoreControls();
      return;
    }

    gridEl.innerHTML = items.map((it) => buildKotobaCard(it, animateCards)).join('');
    updateLoadMoreControls();
  }

  async function fetchKotobaPage(cat, q, page, perPage = PAGE_BATCH) {
    const params = new URLSearchParams({
      cat,
      page: String(page),
      per_page: String(perPage),
    });
    if (q) params.set('q', q);

    const response = await fetch(`${listUrl}?${params.toString()}`, {
      headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    });
    if (!response.ok) throw new Error(`HTTP ${response.status}`);
    return response.json();
  }

  async function loadFirstPage({ showLoader = true, animateCards = true } = {}) {
    const seq = ++requestSeq;
    isLoadingMore = false;

    if (!activeQuery && firstPageCache.has(activeCat)) {
      renderPageOnePayload(firstPageCache.get(activeCat), { animateCards });
      return;
    }

    if (headingEl) headingEl.textContent = `Daftar Kosakata ${CAT_LABELS[activeCat] || 'Semua SSW'}`;
    if (countBadgeEl) countBadgeEl.textContent = activeQuery ? 'Mencari...' : 'Memuat...';
    if (loadMoreWrap) loadMoreWrap.classList.add('hidden');
    if (showLoader && gridEl) {
      gridEl.innerHTML = renderJpKotobaLoadingGrid({
        label: activeQuery ? `"${activeQuery}"` : CAT_LABELS[activeCat],
        count: 6,
      });
    }

    try {
      const payload = await fetchKotobaPage(activeCat, activeQuery, 1);
      if (seq !== requestSeq) return;
      if (!activeQuery && payload?.category && Array.isArray(payload.items)) {
        firstPageCache.set(activeCat, payload);
      }
      renderPageOnePayload(payload, { animateCards });
    } catch {
      if (seq !== requestSeq) return;
      if (countBadgeEl) countBadgeEl.textContent = 'Gagal memuat';
      if (gridEl) {
        gridEl.innerHTML =
          '<p class="col-span-full py-10 text-center font-body text-body-md text-light-error">Gagal memuat daftar kosakata. Silakan coba lagi.</p>';
      }
    }
  }

  async function loadNextPage() {
    if (!gridEl || !hasMore || isLoadingMore) return;
    const seq = requestSeq;
    isLoadingMore = true;
    updateLoadMoreControls();

    try {
      const nextPage = currentPage + 1;
      const payload = await fetchKotobaPage(activeCat, activeQuery, nextPage, PAGE_BATCH);
      if (seq !== requestSeq) return;

      const items = Array.isArray(payload.items) ? payload.items : [];
      if (items.length > 0) {
        gridEl.insertAdjacentHTML('beforeend', items.map((it) => buildKotobaCard(it, false)).join(''));
        renderedCount += items.length;
      }
      currentPage = Number(payload.page || nextPage);
      currentTotal = Number(payload.total || currentTotal);
      hasMore = Boolean(payload.hasMore);
    } catch {
      // Keep button enabled for retry
    } finally {
      if (seq === requestSeq) {
        isLoadingMore = false;
        updateLoadMoreControls();
      }
    }
  }

  async function selectKotobaCat(cat) {
    const normalized = String(cat || 'semua').toLowerCase();
    if (!CAT_LABELS[normalized]) return;

    activeCat = normalized;
    app.dataset.activeCat = normalized;
    updateTabStyles(normalized);
    syncUrl(normalized);

    if (searchInput && searchInput.value !== '') {
      searchInput.value = '';
      activeQuery = '';
      syncSearchClearButton();
    }

    await loadFirstPage({ showLoader: true, animateCards: true });
  }

  // Event Listeners
  tabs.forEach((tab) => {
    tab.addEventListener('click', (event) => {
      if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) {
        return;
      }
      event.preventDefault();
      const targetCat = tab.dataset.kotobaCat;
      if (targetCat && targetCat !== activeCat) {
        selectKotobaCat(targetCat);
      }
    });
  });

  // Predictive hover/touch prefetch so uncached page-2+ cards play instantaneously on click
  if (gridEl) {
    gridEl.addEventListener(
      'pointerenter',
      (event) => {
        const card = event.target?.closest?.('article.jp-card');
        if (!card) return;
        const wordSpeakBtn = card.querySelector('[data-speak-jp][data-audio-url]');
        if (wordSpeakBtn) {
          prefetchJapaneseAudio(wordSpeakBtn.getAttribute('data-audio-url'));
        }
      },
      true
    );

    gridEl.addEventListener(
      'pointerdown',
      (event) => {
        const speakBtn = event.target?.closest?.('[data-speak-jp][data-audio-url]');
        if (speakBtn) {
          prefetchJapaneseAudio(speakBtn.getAttribute('data-audio-url'));
        }
      },
      { passive: true }
    );
  }

  document.addEventListener('click', (event) => {
    if (event.target.closest('[data-toggle-extra-cats]')) {
      setExtraCatsOpen(!extraCatsExpanded);
      return;
    }

    if (event.target.closest('[data-toggle-voice-speed]')) {
      toggleVoiceSpeed();
      syncVoiceSpeedButtons();
      return;
    }

    const speakBtn = event.target.closest('[data-speak-jp]');
    if (speakBtn) {
      speakJapanese({
        audioUrl: speakBtn.getAttribute('data-audio-url') || '',
        text: speakBtn.getAttribute('data-speak-jp') || '',
        buttonEl: speakBtn,
      });
    }
  });

  if (searchInput) {
    searchInput.addEventListener('input', () => {
      syncSearchClearButton();
      const nextQ = searchInput.value.trim();
      if (searchDebounceTimer) clearTimeout(searchDebounceTimer);
      searchDebounceTimer = setTimeout(() => {
        if (nextQ === activeQuery) return;
        activeQuery = nextQ;
        loadFirstPage({ showLoader: true, animateCards: false });
      }, 220);
    });
  }

  if (searchClearBtn && searchInput) {
    searchClearBtn.addEventListener('click', () => {
      if (searchDebounceTimer) clearTimeout(searchDebounceTimer);
      searchInput.value = '';
      activeQuery = '';
      syncSearchClearButton();
      loadFirstPage({ showLoader: false, animateCards: false });
      searchInput.focus();
    });
  }

  if (loadMoreBtn) {
    loadMoreBtn.addEventListener('click', () => loadNextPage());
  }

  updateLoadMoreControls();
  window.selectKotobaCat = selectKotobaCat;
}
