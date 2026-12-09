@extends('layouts.app')

@php
  $catLabels = \App\Models\Kotoba::CATEGORY_LABELS;
  $catIcons = \App\Models\Kotoba::CATEGORY_ICONS;
  $catJp = \App\Models\Kotoba::CATEGORY_JP;
  $allCatKeys = array_merge(['semua'], \App\Models\Kotoba::PRIMARY_CATEGORIES, \App\Models\Kotoba::EXTRA_CATEGORIES);
  $catLabel = $catLabels[$activeCat] ?? 'Semua SSW';
  $catIcon = $catIcons[$activeCat] ?? 'apps';
  $catCountFmt = number_format($initialPayload['total'] ?? 0, 0, ',', '.');
  $totalFmt = number_format($totalKotobaCount ?? 0, 0, ',', '.');
  $isExtraActive = in_array($activeCat, \App\Models\Kotoba::EXTRA_CATEGORIES, true);

  $seoTitle = ! empty($hasExplicitCat)
    ? "Daftar Kotoba SSW {$catLabel} ({$catCountFmt} Kosakata) + Romaji & Contoh — Nihongo Drill"
    : "Daftar & Latihan Kotoba SSW Lengkap ({$totalFmt} Kosakata) — Nihongo Drill";
  $seoDesc = ! empty($hasExplicitCat)
    ? "Pelajari {$catCountFmt} kosakata (Kotoba) bahasa Jepang bidang SSW {$catLabel} lengkap dengan bacaan Hiragana, Romaji, arti Indonesia, dan contoh kalimat kerja."
    : "Hafalan {$totalFmt} kosakata (Kotoba) bahasa Jepang penting untuk semua bidang SSW (Kaigo, Restoran, Konstruksi, Pabrik, Pertanian, Perhotelan, Kebersihan, Perikanan) beserta romaji dan contoh kalimat.";
  $seoCanonical = ! empty($hasExplicitCat)
    ? route('kotoba.index', ['cat' => $activeCat])
    : route('kotoba.index');
@endphp

@section('page_id', 'kotoba')
@section('title', $seoTitle)
@section('meta_description', $seoDesc)
@section('meta_keywords', 'kotoba ssw, kosakata bahasa jepang ssw, kotoba kaigo, kotoba restoran jepang, kotoba konstruksi, kotoba pabrik, tokutei ginou, daftar kotoba romaji')
@section('canonical', $seoCanonical)

@push('structured_data')
  <script type="application/ld+json">
    {!! json_encode([
      '@context' => 'https://schema.org',
      '@graph' => [
        [
          '@type' => 'BreadcrumbList',
          '@id' => $seoCanonical . '#breadcrumb',
          'itemListElement' => [
            [
              '@type' => 'ListItem',
              'position' => 1,
              'name' => 'Beranda',
              'item' => route('home'),
            ],
            [
              '@type' => 'ListItem',
              'position' => 2,
              'name' => ! empty($hasExplicitCat) ? "Kotoba {$catLabel}" : 'Modul Kotoba',
              'item' => $seoCanonical,
            ],
          ],
        ],
        [
          '@type' => 'Course',
          '@id' => $seoCanonical . '#course',
          'name' => ! empty($hasExplicitCat) ? "Kotoba SSW {$catLabel} (言葉) — Nihongo Drill" : 'Modul Kotoba Semua SSW (言葉) — Nihongo Drill',
          'description' => $seoDesc,
          'url' => $seoCanonical,
          'educationalLevel' => 'SSW / Tokutei Ginou',
          'inLanguage' => ['id', 'ja'],
          'provider' => ['@id' => url('/') . '#organization'],
          'hasPart' => [
            [
              '@type' => 'LearningResource',
              'name' => 'Latihan Kuis Hafalan Kotoba SSW',
              'description' => 'Latihan interaktif menghafal kosakata kerja SSW dengan pilihan bidang, tebak romaji, arti bahasa Indonesia, dan contoh kalimat.',
              'url' => route('kotoba.latihan'),
            ],
            [
              '@type' => 'LearningResource',
              'name' => 'Latihan Menyusun Kata & Kalimat Jepang',
              'description' => 'Latihan aktif menyusun kepingan huruf Kana menjadi kosakata Jepang serta menyusun potongan frasa menjadi kalimat kerja SSW.',
              'url' => route('kotoba.susun-kata'),
            ],
          ],
        ],
        [
          '@type' => 'FAQPage',
          '@id' => $seoCanonical . '#faq',
          'mainEntity' => [
            [
              '@type' => 'Question',
              'name' => 'Bidang SSW (Tokutei Ginou) apa saja yang tersedia di Modul Kotoba?',
              'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Tersedia 9 kategori kosakata kerja Jepang: Harian, Kaigo (perawatan lansia), Restoran/Pengolahan Makanan, Konstruksi, Pabrik/Manufaktur, Pertanian, Perhotelan, Kebersihan Gedung, dan Perikanan.',
              ],
            ],
            [
              '@type' => 'Question',
              'name' => 'Apakah tersedia kuis latihan hafalan Kotoba SSW?',
              'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Ya, Anda dapat membuka halaman Latihan Hafalan Kotoba untuk berlatih tebak Romaji, tebak Arti Indonesia, maupun tebak Kata Jepang per bidang SSW.',
              ],
            ],
          ],
        ],
      ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
  </script>
@endpush

@section('header_actions')
  <a href="{{ route('home') }}" title="Kembali ke Beranda Nihongo Drill" aria-label="Kembali ke Beranda" class="inline-flex items-center justify-center gap-gutter-xs px-3 sm:px-gutter-md py-gutter-sm min-h-[40px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:text-light-primary active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-all duration-state-change ease-state-change whitespace-nowrap touch-manipulation">
    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
    <span class="font-label text-label-lg" data-design-text-token="label-lg">Beranda</span>
  </a>
@endsection

@section('content')
  <!-- Page Title Band -->
  <section aria-labelledby="page-heading" class="border-b border-light-outline-variant bg-jp-seigaiha">
    <div class="max-w-[1200px] mx-auto px-gutter-md sm:px-page-margin lg:px-gutter-xl py-gutter-md sm:py-gutter-lg flex flex-col gap-2.5 sm:gap-3">
      <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-mono text-[11px] sm:text-mono-sm text-light-on-surface-variant">
        <a href="{{ route('home') }}" class="hover:text-light-primary transition-colors">Beranda</a>
        <span aria-hidden="true">/</span>
        <span class="text-light-primary" aria-current="page">Kotoba</span>
      </nav>

      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <div class="flex items-start sm:items-center gap-3 sm:gap-gutter-md min-w-0">
          <span lang="ja" class="jp-hanko inline-flex items-center justify-center w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-light-primary text-light-on-primary font-headline text-title-md sm:text-title-lg shrink-0" aria-hidden="true">言</span>
          <div class="flex flex-col gap-gutter-xs min-w-0">
            <h1 id="page-heading" class="font-display text-[22px] leading-[30px] xs:text-headline-lg-mobile md:text-headline-lg text-light-on-surface" data-design-text-token="headline-lg">
              Modul Kotoba
            </h1>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
              Hafalan kosakata penting untuk semua bidang SSW beserta bacaan, romaji, dan contoh kalimat.
            </p>
          </div>
        </div>
        <span class="font-mono text-mono-sm px-3 sm:px-gutter-md py-gutter-xs rounded-full bg-light-surface border border-light-outline-variant text-light-primary self-start sm:self-center shrink-0 whitespace-nowrap" data-design-text-token="mono-sm">
          {{ $totalFmt }} Kosakata • Semua SSW
        </span>
      </div>
    </div>
  </section>

  <!-- Main Content -->
  <div
    id="kotoba-page-app"
    data-list-url="{{ route('kotoba.list') }}"
    data-active-cat="{{ $activeCat }}"
    class="max-w-[1200px] w-full mx-auto px-3 xs:px-gutter-md sm:px-page-margin lg:px-gutter-xl py-gutter-md sm:py-gutter-xl flex flex-col gap-gutter-lg sm:gap-gutter-xl"
  >

    <!-- Dedicated Kotoba Sub-Module Entry Cards (Hafalan & Menyusun Kata) -->
    <section aria-label="Pilihan Modul Latihan Kotoba" class="grid grid-cols-1 md:grid-cols-2 items-stretch gap-gutter-md sm:gap-gutter-lg">
      <!-- 1. Latihan Hafalan Kotoba -->
      <article aria-labelledby="kotoba-drill-cta-heading" class="jp-card h-full p-gutter-md sm:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm flex flex-col justify-between gap-gutter-md sm:gap-gutter-lg">
        <div class="flex items-start gap-3 sm:gap-gutter-md min-w-0">
          <span class="jp-card-icon inline-flex items-center justify-center w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-light-surface-container text-light-primary shrink-0" aria-hidden="true">
            <span class="material-symbols-outlined text-title-md sm:text-title-lg">quiz</span>
          </span>
          <div class="flex flex-col gap-gutter-xs min-w-0">
            <h2 id="kotoba-drill-cta-heading" class="font-headline text-[18px] leading-[26px] sm:text-headline-md text-light-on-surface" data-design-text-token="headline-md">
              Latihan Hafalan Kotoba
            </h2>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
              Kuis pilihan ganda tebak romaji, arti Indonesia, dan kata Jepang lengkap dengan audio penutur alami.
            </p>
          </div>
        </div>

        <div class="flex items-center justify-end">
          <a
            id="cta-kotoba-latihan"
            data-base-href="{{ route('kotoba.latihan') }}"
            href="{{ route('kotoba.latihan', $activeCat === 'semua' ? [] : ['cat' => $activeCat]) }}"
            title="Buka Latihan Hafalan Kotoba SSW"
            class="jp-btn w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary touch-manipulation"
          >
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">dictionary</span>
            <span id="cta-kotoba-latihan-label" class="font-label text-label-lg" data-design-text-token="label-lg">
              {{ $activeCat === 'semua' ? 'Mulai Latihan Hafalan' : "Hafalan {$catLabel}" }}
            </span>
            <span class="jp-btn-arrow material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
          </a>
        </div>
      </article>

      <!-- 2. Latihan Menyusun Kata & Kalimat -->
      <article aria-labelledby="kotoba-susun-cta-heading" class="jp-card h-full p-gutter-md sm:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm flex flex-col justify-between gap-gutter-md sm:gap-gutter-lg">
        <div class="flex items-start gap-3 sm:gap-gutter-md min-w-0">
          <span class="jp-card-icon inline-flex items-center justify-center w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-light-surface-container text-light-primary shrink-0" aria-hidden="true">
            <span class="material-symbols-outlined text-title-md sm:text-title-lg">extension</span>
          </span>
          <div class="flex flex-col gap-gutter-xs min-w-0">
            <div class="flex items-center gap-2 flex-wrap">
              <h2 id="kotoba-susun-cta-heading" class="font-headline text-[18px] leading-[26px] sm:text-headline-md text-light-on-surface" data-design-text-token="headline-md">
                Latihan Menyusun Kata
              </h2>
              <span class="font-mono text-[10px] uppercase tracking-wider px-2 py-0.5 rounded-full bg-light-surface-container text-light-primary border border-light-outline-variant">
                Kata &amp; Kalimat
              </span>
            </div>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
              Rangkai kepingan huruf Kana menjadi kosakata atau susun frasa menjadi kalimat bahasa Jepang sesuai bidang SSW.
            </p>
          </div>
        </div>

        <div class="flex items-center justify-end">
          <a
            id="cta-kotoba-susun"
            data-base-href="{{ route('kotoba.susun-kata') }}"
            href="{{ route('kotoba.susun-kata', $activeCat === 'semua' ? [] : ['cat' => $activeCat]) }}"
            title="Buka Latihan Menyusun Kata & Kalimat Jepang"
            class="jp-btn w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary touch-manipulation"
          >
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">extension</span>
            <span id="cta-kotoba-susun-label" class="font-label text-label-lg" data-design-text-token="label-lg">
              {{ $activeCat === 'semua' ? 'Mulai Menyusun Kata' : "Susun Kata {$catLabel}" }}
            </span>
            <span class="jp-btn-arrow material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
          </a>
        </div>
      </article>
    </section>

    <!-- SSW Category Switcher (Bento Responsive Grid) -->
    <section aria-labelledby="kotoba-cat-heading" class="flex flex-col gap-3 sm:gap-4 pb-gutter-md sm:pb-gutter-lg border-b border-light-outline-variant">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-1.5 sm:gap-gutter-md">
        <div class="flex items-center gap-2.5 flex-wrap">
          <h2 id="kotoba-cat-heading" class="font-headline text-[19px] leading-[26px] sm:text-headline-md text-light-on-surface" data-design-text-token="headline-md">
            Kategori Bidang SSW
          </h2>
          <span class="font-mono text-[11px] px-2.5 py-0.5 rounded-full bg-light-surface-container-low border border-light-outline-variant text-light-on-surface-variant whitespace-nowrap">
            9 Bidang + Harian
          </span>
        </div>
        <p class="font-body text-[12px] sm:text-[13px] text-light-on-surface-variant">
          Pilih bidang kerja untuk memfilter daftar kosakata &amp; latihan.
        </p>
      </div>

      <!-- Unified Responsive Category Grid: 2 cols mobile, 3 cols sm, 5x2 symmetrical grid md+ -->
      <nav
        id="kotoba-cat-grid"
        role="tablist"
        aria-label="Filter kategori kosakata SSW"
        class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2 sm:gap-2.5 lg:gap-3"
      >
        @foreach ($allCatKeys as $catKey)
          @php
            $isSel = $catKey === $activeCat;
            $isExtra = in_array($catKey, \App\Models\Kotoba::EXTRA_CATEGORIES, true);
            $catHref = $catKey === 'semua' ? route('kotoba.index') : route('kotoba.index', ['cat' => $catKey]);
            $visClass = $isExtra ? ($isExtraActive ? 'flex' : 'hidden md:flex') : 'flex';
            $itemCount = $catCounts[$catKey] ?? 0;
          @endphp
          <a
            href="{{ $catHref }}"
            role="tab"
            data-kotoba-cat="{{ $catKey }}"
            @if ($isExtra) data-extra-cat="true" @endif
            aria-selected="{{ $isSel ? 'true' : 'false' }}"
            class="kotoba-tab group {{ $visClass }} items-center gap-2 sm:gap-2.5 px-2.5 py-2.5 md:px-2 lg:px-3 lg:py-3 min-h-[54px] sm:min-h-[60px] rounded-xl border transition-all duration-state-change ease-state-change touch-manipulation {{ $isSel ? 'bg-light-primary text-light-on-primary border-light-primary shadow-sm ring-2 ring-light-primary/20' : 'bg-light-surface text-light-on-surface border-light-outline-variant hover:border-light-primary/60 hover:bg-light-surface-container-low/70 hover:-translate-y-0.5' }}"
          >
            <span
              class="kotoba-tab-icon inline-flex items-center justify-center w-8 h-8 md:w-7 md:h-7 lg:w-9 lg:h-9 rounded-lg shrink-0 transition-colors {{ $isSel ? 'bg-white/20 text-white' : 'bg-light-surface-container text-light-primary group-hover:bg-light-primary/10' }}"
              aria-hidden="true"
            >
              <span class="material-symbols-outlined text-[18px] md:text-[17px] lg:text-[20px]">{{ $catIcons[$catKey] ?? 'category' }}</span>
            </span>
            <span class="flex flex-col min-w-0 text-left leading-tight gap-0.5">
              <span class="kotoba-tab-label font-label text-[13px] md:text-[12.5px] lg:text-[13.5px] truncate {{ $isSel ? 'text-white' : 'text-light-on-surface' }}">
                {{ $catLabels[$catKey] ?? ucfirst($catKey) }}
              </span>
              <span class="kotoba-tab-meta font-mono text-[10px] lg:text-[11px] truncate {{ $isSel ? 'text-white/85' : 'text-light-on-surface-variant' }}">
                <span lang="ja">{{ $catJp[$catKey] ?? '' }}</span> • {{ number_format($itemCount, 0, ',', '.') }}
              </span>
            </span>
          </a>
        @endforeach
      </nav>

      <!-- Mobile/Small-Tablet Toggle for 4 Extra SSW Categories (auto-hidden on md+ where all 10 show in 5x2) -->
      <button
        type="button"
        id="btn-selengkapnya"
        data-toggle-extra-cats
        aria-expanded="{{ $isExtraActive ? 'true' : 'false' }}"
        aria-controls="kotoba-cat-grid"
        class="md:hidden w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 min-h-[42px] rounded-xl border border-dashed border-light-outline-variant bg-light-surface-container-low/60 text-light-primary hover:border-light-primary hover:bg-light-surface-container-low active:scale-[0.99] transition-all duration-state-change ease-state-change touch-manipulation"
      >
        <span id="selengkapnya-label" class="font-label text-label-md">
          {{ $isExtraActive ? 'Sembunyikan 4 Bidang Tambahan' : 'Lihat 4 Bidang Lainnya (Pertanian, Perhotelan, ...)' }}
        </span>
        <span id="selengkapnya-icon" class="material-symbols-outlined text-[18px] shrink-0" aria-hidden="true">{{ $isExtraActive ? 'expand_less' : 'expand_more' }}</span>
      </button>

      <!-- Active Category Context Description Bar -->
      <div class="rounded-xl border border-light-outline-variant/80 bg-light-surface-container-low/70 px-3.5 py-2.5 sm:px-4 sm:py-3 flex items-start sm:items-center gap-2.5 sm:gap-3">
        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-light-surface border border-light-outline-variant text-light-primary shrink-0 mt-0.5 sm:mt-0" aria-hidden="true">
          <span id="kotoba-active-desc-icon" class="material-symbols-outlined text-[16px]">{{ $catIcon }}</span>
        </span>
        <p class="font-body text-[13px] leading-5 sm:text-body-md text-light-on-surface-variant text-pretty min-w-0">
          <strong id="kotoba-active-desc-tag" class="font-label text-light-on-surface">{{ $catLabel }}:</strong>
          <span id="kotoba-cat-desc">{{ $initialPayload['desc'] }}</span>
        </p>
      </div>
    </section>

    <!-- Daftar Kosakata Grid -->
    <section aria-labelledby="kotoba-list-heading" class="flex flex-col gap-3.5 sm:gap-gutter-md">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-2 sm:gap-2.5 flex-wrap">
          <h3 id="kotoba-list-heading" class="font-title text-[18px] leading-6 sm:text-title-lg text-light-on-surface" data-design-text-token="title-lg">
            Daftar Kosakata {{ $activeCat === 'semua' ? 'Semua SSW' : $catLabel }}
          </h3>
          <span id="kotoba-count-badge" class="font-mono text-[11px] sm:text-mono-sm px-2.5 py-gutter-xs rounded-full bg-light-surface-container text-light-primary border border-light-outline-variant whitespace-nowrap" data-design-text-token="mono-sm">
            {{ $catCountFmt }} Kosakata
          </span>
        </div>

        <!-- Voice Speed Toggle + Quick Search (16px on mobile to prevent iOS Safari zoom) -->
        <div class="flex items-center gap-2 w-full sm:w-auto">
          <button
            type="button"
            data-toggle-voice-speed
            aria-pressed="false"
            title="Ubah kecepatan suara bahasa Jepang (Normal 1.0x / Pelan 0.78x)"
            class="inline-flex items-center justify-center gap-1 px-3 py-2 min-h-[42px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:border-light-primary hover:text-light-primary active:scale-[0.98] transition-colors shrink-0 whitespace-nowrap touch-manipulation"
          >
            <span class="material-symbols-outlined text-[17px]" aria-hidden="true">speed</span>
            <span data-voice-speed-label class="font-mono text-[12px]">1.0×</span>
          </button>

          <div class="relative flex-1 sm:w-[270px] lg:w-[300px] min-w-0">
            <span class="material-symbols-outlined text-[18px] text-light-outline absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
            <input
              id="kotoba-search-input"
              type="search"
              placeholder="Cari kata, romaji, atau arti..."
              aria-label="Cari kosakata pada kategori aktif"
              class="w-full min-h-[42px] pl-10 pr-9 py-2 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-light-primary font-body text-[16px] sm:text-body-md"
            >
            <button
              type="button"
              id="kotoba-search-clear"
              aria-label="Hapus pencarian"
              title="Hapus pencarian"
              class="hidden absolute right-2 top-1/2 -translate-y-1/2 inline-flex items-center justify-center w-7 h-7 rounded-full text-light-outline hover:text-light-primary hover:bg-light-surface-container-low transition-colors touch-manipulation"
            >
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">close</span>
            </button>
          </div>
        </div>
      </div>

      @php
        $ssrLimit = 24;
        $ssrItems = array_slice($initialPayload['items'], 0, $ssrLimit);
      @endphp
      <div id="kotoba-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 lg:gap-gutter-md">
        @forelse ($ssrItems as $item)
          <article class="jp-card p-3.5 sm:p-4 lg:p-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface shadow-sm flex flex-col justify-between gap-2.5 sm:gap-3">
            <div class="flex flex-col gap-1.5">
              <div class="flex items-start justify-between gap-2">
                <span class="font-mono text-[11px] sm:text-mono-sm leading-snug text-light-on-surface-variant break-words min-w-0" data-design-text-token="mono-sm">
                  <span lang="ja">{{ $item['reading'] }}</span> • {{ $item['romaji'] }}
                </span>
                <span class="font-mono text-[10.5px] sm:text-[11px] px-2.5 py-0.5 rounded-full bg-light-surface-container text-light-primary border border-light-outline-variant/60 shrink-0 whitespace-nowrap">
                  {{ $item['catLabel'] }}
                </span>
              </div>

              <div class="flex items-center justify-between gap-2">
                <h4 lang="ja" class="font-headline text-[22px] leading-7 sm:text-headline-md text-light-primary break-words min-w-0" data-design-text-token="headline-md">
                  {{ $item['word'] }}
                </h4>
                <button
                  type="button"
                  data-speak-jp="{{ $item['reading'] ?: $item['word'] }}"
                  data-audio-url="{{ $item['audioUrl'] ?? '' }}"
                  title="Dengarkan pengucapan bahasa Jepang (suara natural)"
                  aria-label="Dengarkan pengucapan {{ $item['word'] }}"
                  class="kotoba-speak-btn inline-flex items-center justify-center w-9 h-9 rounded-full border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant hover:border-light-primary hover:text-light-primary active:scale-[0.95] transition-all shrink-0 touch-manipulation"
                >
                  <span class="material-symbols-outlined text-[18px]" aria-hidden="true">volume_up</span>
                </button>
              </div>

              <p class="font-title text-[15px] leading-snug sm:text-title-md text-light-on-surface text-pretty" data-design-text-token="title-md">
                {{ $item['meaning'] }}
              </p>
            </div>

            @if (! empty($item['example']))
              <div class="pt-2.5 border-t border-light-outline-variant/70 flex items-start justify-between gap-2">
                <div class="flex flex-col gap-0.5 min-w-0">
                  <p lang="ja" class="font-body text-[13px] leading-5 text-light-on-surface-variant text-pretty">
                    {{ $item['example'] }}
                  </p>
                  @if (! empty($item['exampleId']))
                    <p class="font-body text-[12px] leading-4 text-light-outline text-pretty">
                      {{ $item['exampleId'] }}
                    </p>
                  @endif
                </div>
                <button
                  type="button"
                  data-speak-jp="{{ $item['example'] }}"
                  data-audio-url="{{ $item['exampleAudioUrl'] ?? '' }}"
                  title="Dengarkan contoh kalimat"
                  aria-label="Dengarkan contoh kalimat untuk {{ $item['word'] }}"
                  class="kotoba-speak-btn inline-flex items-center justify-center w-7 h-7 rounded-full border border-light-outline-variant/80 bg-light-surface text-light-on-surface-variant hover:border-light-primary hover:text-light-primary active:scale-[0.95] transition-all shrink-0 mt-0.5 touch-manipulation"
                >
                  <span class="material-symbols-outlined text-[15px]" aria-hidden="true">volume_up</span>
                </button>
              </div>
            @endif
          </article>
        @empty
          <p class="col-span-full py-10 text-center font-body text-body-md text-light-on-surface-variant">
            Belum ada kosakata untuk kategori ini.
          </p>
        @endforelse
      </div>

      <!-- Progressive Server-Side Load More for 30,000+ SSW Kotoba -->
      @php
        $hasMoreInitial = ! empty($initialPayload['hasMore']);
        $remainingInitial = max(0, ($initialPayload['total'] ?? 0) - count($ssrItems));
      @endphp
      <div id="kotoba-load-more-wrap" class="{{ $hasMoreInitial ? '' : 'hidden' }} pt-2 flex flex-wrap items-center justify-center gap-2.5">
        <button
          type="button"
          id="kotoba-load-more-btn"
          class="jp-btn inline-flex items-center justify-center gap-1.5 px-5 py-2.5 min-h-[42px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] disabled:opacity-60 font-label text-label-lg touch-manipulation"
        >
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">expand_more</span>
          <span id="kotoba-load-more-text">Tampilkan {{ min(24, $remainingInitial) }} lagi ({{ number_format($remainingInitial, 0, ',', '.') }} tersisa)</span>
        </button>
      </div>
    </section>

    <!-- SEO Guide & FAQ -->
    <section aria-labelledby="kotoba-guide-heading" class="pt-gutter-lg border-t border-light-outline-variant flex flex-col gap-gutter-md">
      <h2 id="kotoba-guide-heading" class="font-headline text-[20px] leading-[28px] sm:text-headline-md text-light-on-surface">
        Panduan Singkat Hafalan Kotoba SSW (Tokutei Ginou)
      </h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
        <details class="group rounded-lg border border-light-outline-variant bg-light-surface-container-low/60 p-gutter-md" open>
          <summary class="list-none cursor-pointer flex items-center justify-between gap-2 font-title text-title-md text-light-on-surface">
            <span>Fokus Sesuai Bidang Kerja SSW</span>
            <span class="material-symbols-outlined text-[20px] text-light-primary group-open:rotate-180 transition-transform shrink-0" aria-hidden="true">expand_more</span>
          </summary>
          <p class="mt-2 font-body text-body-md text-light-on-surface-variant text-pretty">
            Kuasai terlebih dahulu kategori <strong>Harian</strong> (seperti <em>Hō-Ren-Sō</em>: laporan, kontak, konsultasi), lalu pilih bidang kerja targetmu seperti <strong>Kaigo</strong>, <strong>Restoran</strong>, <strong>Konstruksi</strong>, atau <strong>Pabrik</strong> dan klik tombol speaker untuk melatih pelafalan.
          </p>
        </details>

        <details class="group rounded-lg border border-light-outline-variant bg-light-surface-container-low/60 p-gutter-md" open>
          <summary class="list-none cursor-pointer flex items-center justify-between gap-2 font-title text-title-md text-light-on-surface">
            <span>Uji Hafalan Lewat Kuis Interaktif</span>
            <span class="material-symbols-outlined text-[20px] text-light-primary group-open:rotate-180 transition-transform shrink-0" aria-hidden="true">expand_more</span>
          </summary>
          <p class="mt-2 font-body text-body-md text-light-on-surface-variant text-pretty">
            Setelah membaca daftar kosakata dan contoh kalimat, lanjutkan ke <a href="{{ route('kotoba.latihan') }}" class="text-light-primary font-label hover:underline">Latihan Hafalan Kotoba</a> serta perkuat bacaan huruf di <a href="{{ route('kanji.index') }}" class="text-light-primary font-label hover:underline">Modul Kanji N5–N1</a>.
          </p>
        </details>
      </div>
    </section>

  </div>

  <script type="application/json" id="kotoba-initial-payload">@json($initialPayload)</script>
@endsection
