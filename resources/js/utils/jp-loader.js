let overlayTimer = null;
let safetyTimer = null;

function escapeHtml(value) {
  return String(value ?? '')
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#39;');
}

/**
 * Renders the Japanese Enso Brush + Sakura Orbit + Hanko Seal inline loader HTML.
 */
export function renderJpLoaderHtml({
  glyph = '日',
  label = 'Memuat...',
  sublabel = '読み込み中',
  size = 'md',
} = {}) {
  const boxClass = size === 'sm' ? 'w-12 h-12' : size === 'lg' ? 'w-20 h-20' : 'w-16 h-16';
  const sealClass =
    size === 'sm' ? 'w-6 h-6 text-[13px]' : size === 'lg' ? 'w-10 h-10 text-[20px]' : 'w-8 h-8 text-[16px]';

  return `
    <div class="flex flex-col items-center justify-center gap-2.5 text-center select-none" role="status" aria-live="polite">
      <div class="relative ${boxClass} flex items-center justify-center">
        <svg class="absolute inset-0 w-full h-full jp-enso-ring" viewBox="0 0 88 88" fill="none" aria-hidden="true">
          <circle cx="44" cy="44" r="35" stroke="#FADCD9" stroke-width="4" stroke-dasharray="180 40" stroke-linecap="round" />
          <circle class="jp-enso-stroke" cx="44" cy="44" r="35" stroke="#C81E2B" stroke-width="4.5" stroke-linecap="round" />
        </svg>
        <svg class="absolute inset-0 w-full h-full jp-sakura-orbit" viewBox="0 0 88 88" fill="none" aria-hidden="true">
          <path d="M44 4 C46.5 7, 46.5 11, 44 13 C41.5 11, 41.5 7, 44 4 Z" fill="#FFB3AE" />
          <path d="M78 58 C75 59.5, 72 58.5, 71 56 C73.5 54.5, 76.5 55.5, 78 58 Z" fill="#E4BDBB" />
          <path d="M12 52 C14.5 50.5, 17.5 51.5, 18.5 54 C16 55.5, 13 54.5, 12 52 Z" fill="#C81E2B" opacity="0.6" />
        </svg>
        <span lang="ja" class="jp-hanko-loader relative z-10 inline-flex items-center justify-center ${sealClass} rounded-full bg-light-primary text-light-on-primary font-headline font-bold leading-none shadow-sm" aria-hidden="true">
          ${escapeHtml(glyph)}
        </span>
      </div>
      <div class="flex flex-col items-center gap-0.5">
        <span class="font-label text-[13px] sm:text-label-lg text-light-on-surface">${escapeHtml(label)}</span>
        ${sublabel ? `<span lang="ja" class="font-mono text-[10px] tracking-widest text-light-primary/80">${escapeHtml(sublabel)}</span>` : ''}
      </div>
    </div>
  `;
}

/**
 * Renders Japanese Washi shimmer skeleton cards + centered Enso banner for Kanji grids.
 */
export function renderJpKanjiLoadingGrid({ level = 'N5', count = 8 } = {}) {
  const banner = `
    <div class="col-span-full py-5 px-4 rounded-lg border border-light-outline-variant bg-light-surface/90 bg-jp-seigaiha flex items-center justify-center">
      ${renderJpLoaderHtml({
        glyph: '漢',
        label: `Memuat Daftar Kanji ${level}...`,
        sublabel: '漢字を読み込み中',
        size: 'sm',
      })}
    </div>
  `;

  const skeletons = Array.from({ length: count })
    .map(
      () => `
        <div class="jp-skeleton-card p-3 sm:p-gutter-md rounded-lg border border-light-outline-variant/80 h-[116px] flex flex-col justify-between" aria-hidden="true">
          <div class="flex items-start justify-between gap-2">
            <div class="w-9 h-9 rounded-md bg-light-surface-container-highest/70"></div>
            <div class="w-16 h-4 rounded-full bg-light-surface-container-highest/60"></div>
          </div>
          <div class="w-3/4 h-4 rounded-full bg-light-surface-container-highest/65"></div>
          <div class="w-1/2 h-3 rounded-full bg-light-surface-container-highest/50"></div>
        </div>
      `
    )
    .join('');

  return banner + skeletons;
}

/**
 * Renders Japanese Washi shimmer skeleton cards + centered Enso banner for Kotoba grids.
 */
export function renderJpKotobaLoadingGrid({ label = 'Semua SSW', count = 6 } = {}) {
  const banner = `
    <div class="col-span-full py-5 px-4 rounded-lg border border-light-outline-variant bg-light-surface/90 bg-jp-seigaiha flex items-center justify-center">
      ${renderJpLoaderHtml({
        glyph: '言',
        label: `Memuat Kotoba ${label}...`,
        sublabel: '言葉を読み込み中',
        size: 'sm',
      })}
    </div>
  `;

  const skeletons = Array.from({ length: count })
    .map(
      () => `
        <div class="jp-skeleton-card p-gutter-md rounded-lg border border-light-outline-variant/80 h-[156px] flex flex-col justify-between" aria-hidden="true">
          <div class="flex items-center justify-between gap-2">
            <div class="w-28 h-3.5 rounded-full bg-light-surface-container-highest/60"></div>
            <div class="w-16 h-5 rounded-full bg-light-surface-container-highest/70"></div>
          </div>
          <div class="w-24 h-7 rounded-md bg-light-surface-container-highest/70"></div>
          <div class="w-2/3 h-4 rounded-full bg-light-surface-container-highest/60"></div>
          <div class="w-full h-3.5 rounded-full bg-light-surface-container-highest/45"></div>
        </div>
      `
    )
    .join('');

  return banner + skeletons;
}

export function showGlobalLoader({
  label = 'Memuat halaman...',
  glyph = '日',
  immediateOverlay = false,
} = {}) {
  const ribbon = document.getElementById('jp-nav-progress');
  const overlay = document.getElementById('jp-global-loader');

  if (ribbon) ribbon.classList.remove('hidden');

  if (overlay) {
    const labelEl = overlay.querySelector('[data-jp-loader-label]');
    const glyphEl = overlay.querySelector('.jp-hanko-loader');
    if (labelEl) labelEl.textContent = label;
    if (glyphEl) glyphEl.textContent = glyph;

    if (overlayTimer) clearTimeout(overlayTimer);
    if (immediateOverlay) {
      overlay.classList.remove('hidden');
      overlay.setAttribute('aria-hidden', 'false');
    } else {
      // Anti-flicker delay: only show full overlay if load takes > 180ms
      overlayTimer = setTimeout(() => {
        overlay.classList.remove('hidden');
        overlay.setAttribute('aria-hidden', 'false');
      }, 180);
    }
  }

  // Failsafe auto-hide after 12s so user is never trapped on canceled/download requests
  if (safetyTimer) clearTimeout(safetyTimer);
  safetyTimer = setTimeout(() => {
    hideGlobalLoader();
  }, 12000);
}

export function hideGlobalLoader() {
  if (overlayTimer) {
    clearTimeout(overlayTimer);
    overlayTimer = null;
  }
  if (safetyTimer) {
    clearTimeout(safetyTimer);
    safetyTimer = null;
  }

  const ribbon = document.getElementById('jp-nav-progress');
  const overlay = document.getElementById('jp-global-loader');
  if (ribbon) ribbon.classList.add('hidden');
  if (overlay) {
    overlay.classList.add('hidden');
    overlay.setAttribute('aria-hidden', 'true');
  }
}

export function initGlobalJpLoader() {
  // Always clean up when returning via browser Back/Forward cache (bfcache)
  window.addEventListener('pageshow', () => hideGlobalLoader());
  window.addEventListener('pagehide', () => hideGlobalLoader());

  // Internal link navigation loader (skips AJAX-handled, download, external, or hash links)
  document.addEventListener('click', (event) => {
    if (event.defaultPrevented) return;
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) {
      return;
    }

    const link = event.target.closest('a[href]');
    if (!link) return;
    if (link.hasAttribute('download') || link.hasAttribute('data-no-loader')) return;
    if (link.target && link.target !== '_self') return;

    const rawHref = link.getAttribute('href') || '';
    if (
      rawHref === '' ||
      rawHref.startsWith('#') ||
      rawHref.startsWith('mailto:') ||
      rawHref.startsWith('tel:') ||
      rawHref.startsWith('javascript:')
    ) {
      return;
    }

    let targetUrl;
    try {
      targetUrl = new URL(link.href, window.location.href);
    } catch {
      return;
    }

    // Ignore external domains or same-page hash changes or template file downloads
    if (targetUrl.origin !== window.location.origin) return;
    if (targetUrl.pathname.endsWith('/template')) return;
    if (
      targetUrl.pathname === window.location.pathname &&
      targetUrl.search === window.location.search
    ) {
      return;
    }

    const glyph = targetUrl.pathname.startsWith('/kanji')
      ? '漢'
      : targetUrl.pathname.startsWith('/kotoba/susun-kata')
        ? '組'
        : targetUrl.pathname.startsWith('/kotoba')
          ? '言'
          : targetUrl.pathname.startsWith('/hiragana-katakana')
            ? 'あ'
            : '日';

    showGlobalLoader({
      label: link.dataset.loadingText || 'Memuat halaman...',
      glyph,
      immediateOverlay: false,
    });
  });

  // Lightweight hover/touchstart link prefetching so page navigation feels instant
  const prefetchedPages = new Set();
  function warmLink(event) {
    const link = event.target?.closest?.('a[href]');
    if (!link || link.target === '_blank' || link.hasAttribute('download')) return;
    const raw = link.getAttribute('href') || '';
    if (!raw || raw.startsWith('#') || raw.startsWith('mailto:') || raw.startsWith('javascript:')) return;
    let u;
    try {
      u = new URL(link.href, window.location.href);
    } catch {
      return;
    }
    if (u.origin !== window.location.origin) return;
    if (
      u.pathname.startsWith('/admin') ||
      u.pathname.startsWith('/logout') ||
      u.pathname.startsWith('/kotoba/audio') ||
      u.pathname.endsWith('/template')
    ) {
      return;
    }
    if (u.pathname === window.location.pathname && u.search === window.location.search) return;
    const key = u.pathname + u.search;
    if (prefetchedPages.has(key) || prefetchedPages.size >= 12) return;
    prefetchedPages.add(key);

    const hint = document.createElement('link');
    hint.rel = 'prefetch';
    hint.as = 'document';
    hint.href = u.href;
    document.head.appendChild(hint);
  }
  document.addEventListener('pointerenter', warmLink, true);
  document.addEventListener('touchstart', warmLink, { passive: true, capture: true });

  // Full-page form submission loader (Login, Admin CRUD, Bulk Excel Import, Search filters)
  document.addEventListener('submit', (event) => {
    if (event.defaultPrevented) return;
    const form = event.target.closest('form');
    if (!form || form.hasAttribute('data-no-loader')) return;
    if (form.target && form.target !== '_self') return;

    const isFileUpload = form.enctype === 'multipart/form-data';
    const customLabel =
      form.dataset.loadingText ||
      (isFileUpload ? 'Mengunggah & memproses Excel...' : 'Memproses data...');
    const customGlyph = form.dataset.loadingGlyph || (isFileUpload ? '漢' : '日');

    showGlobalLoader({
      label: customLabel,
      glyph: customGlyph,
      immediateOverlay: isFileUpload,
    });
  });
}
