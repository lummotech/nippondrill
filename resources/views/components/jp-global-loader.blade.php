<!-- Top Vermilion Navigation Progress Ribbon -->
<div
  id="jp-nav-progress"
  aria-hidden="true"
  class="hidden fixed inset-x-0 top-0 z-[70] h-[3px] bg-light-surface-container overflow-hidden pointer-events-none"
>
  <div class="jp-nav-ribbon-bar h-full w-full bg-gradient-to-r from-transparent via-light-primary to-transparent"></div>
</div>

<!-- Global Japanese Enso & Sakura Loading Overlay -->
<div
  id="jp-global-loader"
  aria-hidden="true"
  class="hidden fixed inset-0 z-[65] flex items-center justify-center p-gutter-md bg-light-surface/75 backdrop-blur-[3px] transition-opacity duration-200"
>
  <div class="px-7 py-6 rounded-xl border border-light-outline-variant bg-light-surface/95 bg-jp-seigaiha shadow-xl">
    <x-jp-loader size="lg" glyph="日" label="Memuat halaman..." sublabel="読み込み中 • Tunggu sebentar" />
  </div>
</div>
