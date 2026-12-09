@extends('layouts.app')

@php
  $levelCountFormatted = number_format($initialPayload['total'] ?? 0, 0, ',', '.');
  $totalFormatted = number_format($totalKanjiCount ?? 0, 0, ',', '.');
  $seoPageTitle = ! empty($hasExplicitLevel)
    ? "Daftar Kanji JLPT {$activeLevel} Lengkap ({$levelCountFormatted} Huruf) + Romaji & Goresan — Nihongo Drill"
    : "Daftar & Animasi Goresan {$totalFormatted} Kanji JLPT N5–N1 + Romaji — Nihongo Drill";
  $seoPageDesc = ! empty($hasExplicitLevel)
    ? "Pelajari {$levelCountFormatted} Kanji JLPT {$activeLevel} lengkap dengan arti bahasa Indonesia, onyomi, kunyomi, romaji, filter tingkat kesulitan goresan, dan animasi cara menulis."
    : "Pelajari {$totalFormatted} Kanji bahasa Jepang JLPT N5, N4, N3, N2, hingga N1 lengkap dengan arti Indonesia, romaji, animasi urutan goresan, filter termudah ke tersulit, dan latihan tulis.";
  $seoCanonicalUrl = ! empty($hasExplicitLevel)
    ? route('kanji.index', ['level' => $activeLevel])
    : route('kanji.index');
@endphp

@section('page_id', 'kanji')
@section('title', $seoPageTitle)
@section('meta_description', $seoPageDesc)
@section('meta_keywords', 'daftar kanji, kanji jlpt n5, kanji n4, kanji n3, kanji n2, kanji n1, kanji romaji, urutan goresan kanji, animasi stroke order kanji, belajar kanji bahasa jepang')
@section('canonical', $seoCanonicalUrl)

@push('structured_data')
  <script type="application/ld+json">
    {!! json_encode([
      '@context' => 'https://schema.org',
      '@graph' => [
        [
          '@type' => 'BreadcrumbList',
          '@id' => $seoCanonicalUrl . '#breadcrumb',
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
              'name' => ! empty($hasExplicitLevel) ? "Kanji {$activeLevel}" : 'Modul Kanji',
              'item' => $seoCanonicalUrl,
            ],
          ],
        ],
        [
          '@type' => 'Course',
          '@id' => $seoCanonicalUrl . '#course',
          'name' => ! empty($hasExplicitLevel) ? "Daftar Kanji JLPT {$activeLevel} (漢字) — Nihongo Drill" : 'Modul Kanji JLPT N5–N1 (漢字) — Nihongo Drill',
          'description' => $seoPageDesc,
          'url' => $seoCanonicalUrl,
          'educationalLevel' => ! empty($hasExplicitLevel) ? "JLPT {$activeLevel}" : 'JLPT N5–N1',
          'inLanguage' => ['id', 'ja'],
          'provider' => ['@id' => url('/') . '#organization'],
          'hasPart' => [
            [
              '@type' => 'LearningResource',
              'name' => 'Modul Hafalan Kanji (Tebak Romaji & Arti Indonesia)',
              'description' => 'Latihan interaktif menghafal Kanji JLPT N5–N1 dengan pilihan tingkat kesulitan goresan (Mudah, Menengah, Sulit), jawaban romaji, dan animasi arti Indonesia.',
              'url' => route('kanji.hafalan'),
            ],
            [
              '@type' => 'LearningResource',
              'name' => 'Modul Latihan Menulis Kanji (Koreksi Urutan Goresan)',
              'description' => 'Latihan menulis Kanji JLPT N5–N1 goresan demi goresan dengan koreksi urutan dan arah otomatis, mode jiplak, uji ingatan, serta tulis bebas.',
              'url' => route('kanji.menulis'),
            ],
          ],
        ],
        [
          '@type' => 'FAQPage',
          '@id' => $seoCanonicalUrl . '#faq',
          'mainEntity' => [
            [
              '@type' => 'Question',
              'name' => 'Apa perbedaan bacaan Onyomi dan Kunyomi pada huruf Kanji?',
              'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Onyomi (音読み) adalah cara baca serapan Tionghoa yang umum dipakai pada gabungan dua kanji atau lebih (jukugo), sedangkan Kunyomi (訓読み) adalah cara baca asli bahasa Jepang yang sering muncul saat kanji berdiri sendiri atau diikuti okurigana.',
              ],
            ],
            [
              '@type' => 'Question',
              'name' => 'Apakah tersedia animasi cara menulis dan urutan goresan Kanji?',
              'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Ya, setiap kartu Kanji dari N5 hingga N1 bisa diklik untuk melihat animasi urutan goresan asli (stroke order) langkah demi langkah beserta kanvas latihan tulis langsung di layar.',
              ],
            ],
            [
              '@type' => 'Question',
              'name' => 'Bagaimana cara belajar Kanji dari yang termudah hingga tersulit?',
              'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Gunakan filter Kesulitan Goresan (Mudah 1–6, Menengah 7–12, Sulit 13+) serta opsi pengurutan Termudah ke Tersulit agar hafalan dimulai dari Kanji bergoresan sedikit sebelum naik ke Kanji kompleks.',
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
        <span class="text-light-primary" aria-current="page">Kanji</span>
      </nav>

      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <div class="flex items-start sm:items-center gap-3 sm:gap-gutter-md min-w-0">
          <span lang="ja" class="jp-hanko inline-flex items-center justify-center w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-light-primary text-light-on-primary font-headline text-title-md sm:text-title-lg shrink-0" aria-hidden="true">漢</span>
          <div class="flex flex-col gap-gutter-xs min-w-0">
            <h1 id="page-heading" class="font-display text-[22px] leading-[30px] xs:text-headline-lg-mobile md:text-headline-lg text-light-on-surface" data-design-text-token="headline-lg">
              Modul Kanji
            </h1>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
              Hafalan kanji lengkap yang dipecah menjadi 5 kategori level dari N5 hingga N1 beserta animasi urutan goresan.
            </p>
          </div>
        </div>
        <span class="font-mono text-mono-sm px-3 sm:px-gutter-md py-gutter-xs rounded-full bg-light-surface border border-light-outline-variant text-light-primary self-start sm:self-center shrink-0 whitespace-nowrap" data-design-text-token="mono-sm">
          {{ number_format($totalKanjiCount, 0, ',', '.') }} Kanji • N5–N1
        </span>
      </div>
    </div>
  </section>

  <!-- Main Content -->
  <div
    id="kanji-page-app"
    data-list-url="{{ route('kanji.list') }}"
    data-stroke-url="{{ route('kanji.stroke') }}"
    data-active-level="{{ $activeLevel }}"
    class="max-w-[1200px] w-full mx-auto px-gutter-md sm:px-page-margin lg:px-gutter-xl py-gutter-lg sm:py-gutter-xl flex flex-col gap-gutter-xl"
  >

    <!-- Dedicated Kanji Practice Sub-Modules (Hafalan & Latihan Menulis) -->
    <section aria-label="Pilihan Modul Latihan Kanji" class="grid grid-cols-1 md:grid-cols-2 items-stretch gap-gutter-md sm:gap-gutter-lg">
      <!-- Sub-Module 1: Hafalan Kanji -->
      <article class="jp-card h-full p-gutter-md sm:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm flex flex-col justify-between gap-gutter-md sm:gap-gutter-lg">
        <div class="flex items-start gap-3 sm:gap-gutter-md min-w-0">
          <span class="jp-card-icon inline-flex items-center justify-center w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-light-surface-container text-light-primary shrink-0" aria-hidden="true">
            <span class="material-symbols-outlined text-title-md sm:text-title-lg">psychology</span>
          </span>
          <div class="flex flex-col gap-gutter-xs min-w-0">
            <h2 id="hafalan-cta-heading" class="font-headline text-[18px] leading-[26px] sm:text-headline-md text-light-on-surface" data-design-text-token="headline-md">
              Modul Hafalan Kanji
            </h2>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
              Latih tebak bacaan romaji &amp; arti bahasa Indonesia dari N5 hingga N1 sesuai tingkat kesulitan.
            </p>
          </div>
        </div>

        <div class="flex items-center justify-end">
          <a id="cta-kanji-hafalan" data-base-href="{{ route('kanji.hafalan') }}" href="{{ route('kanji.hafalan', $activeLevel === 'N5' ? [] : ['level' => $activeLevel]) }}" title="Buka Modul Hafalan Kanji N5–N1" aria-label="Buka halaman latihan Hafalan Kanji N5 hingga N1" class="jp-btn w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary touch-manipulation">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit_note</span>
            <span class="font-label text-label-lg" data-design-text-token="label-lg">Buka Hafalan Kanji</span>
            <span class="jp-btn-arrow material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
          </a>
        </div>
      </article>

      <!-- Sub-Module 2: Latihan Menulis Kanji -->
      <article class="jp-card h-full p-gutter-md sm:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm flex flex-col justify-between gap-gutter-md sm:gap-gutter-lg">
        <div class="flex items-start gap-3 sm:gap-gutter-md min-w-0">
          <span class="jp-card-icon inline-flex items-center justify-center w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-light-surface-container text-light-primary shrink-0" aria-hidden="true">
            <span class="material-symbols-outlined text-title-md sm:text-title-lg">draw</span>
          </span>
          <div class="flex flex-col gap-gutter-xs min-w-0">
            <h2 id="menulis-cta-heading" class="font-headline text-[18px] leading-[26px] sm:text-headline-md text-light-on-surface" data-design-text-token="headline-md">
              Modul Latihan Menulis
            </h2>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
              Latih menulis kanji goresan demi goresan dengan koreksi arah otomatis, mode jiplak, atau uji ingatan.
            </p>
          </div>
        </div>

        <div class="flex items-center justify-end">
          <a id="cta-kanji-menulis" data-base-href="{{ route('kanji.menulis') }}" href="{{ route('kanji.menulis', $activeLevel === 'N5' ? [] : ['level' => $activeLevel]) }}" title="Buka Modul Latihan Menulis Kanji N5–N1" aria-label="Buka halaman Latihan Menulis Kanji N5 hingga N1" class="jp-btn w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary touch-manipulation">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">gesture</span>
            <span class="font-label text-label-lg" data-design-text-token="label-lg">Mulai Latihan Menulis</span>
            <span class="jp-btn-arrow material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
          </a>
        </div>
      </article>
    </section>

    <!-- 5 Category Switcher (N5, N4, N3, N2, N1) -->
    <section aria-labelledby="category-heading" class="flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-md pb-gutter-md sm:pb-gutter-lg border-b border-light-outline-variant">
      <div class="flex flex-col gap-gutter-xs min-w-0">
        <h2 id="category-heading" class="font-headline text-[20px] leading-[28px] sm:text-headline-md text-light-on-surface" data-design-text-token="headline-md">
          Kategori Level Kanji
        </h2>
        <p id="category-desc" class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
          {{ $initialPayload['desc'] }}
        </p>
      </div>

      <nav role="tablist" aria-label="Pilih kategori Kanji N5 sampai N1" class="grid grid-cols-5 sm:inline-flex items-center gap-1 sm:gap-gutter-xs p-1 sm:p-gutter-xs rounded-full bg-light-surface-container-low border border-light-outline-variant w-full sm:w-auto shrink-0">
        @foreach (['N5', 'N4', 'N3', 'N2', 'N1'] as $lvl)
          @php
            $isActive = $lvl === $activeLevel;
            $lvlHref = $lvl === 'N5' ? route('kanji.index') : route('kanji.index', ['level' => $lvl]);
          @endphp
          <a
            href="{{ $lvlHref }}"
            role="tab"
            data-kanji-level="{{ $lvl }}"
            aria-selected="{{ $isActive ? 'true' : 'false' }}"
            class="kanji-tab inline-flex items-center justify-center gap-1 px-1 xs:px-2 sm:px-3.5 py-2 sm:py-gutter-sm min-h-[40px] rounded-full transition-colors duration-state-change ease-state-change touch-manipulation {{ $isActive ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface-variant hover:text-light-primary hover:bg-light-surface' }}"
          >
            <span class="font-label text-[13px] sm:text-label-lg" data-design-text-token="label-lg">{{ $lvl }}</span>
            <span class="hidden sm:inline font-mono text-[11px] opacity-80">{{ number_format($levelCounts[$lvl] ?? 0, 0, ',', '.') }}</span>
          </a>
        @endforeach
      </nav>
    </section>

    <!-- Full-Width Daftar Kanji for Active Category -->
    <section aria-labelledby="kanji-list-heading" class="flex flex-col gap-gutter-md">
      <div class="flex flex-col gap-3">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div class="flex flex-col gap-1">
            <div class="flex items-center gap-2.5 flex-wrap">
              <h3 id="kanji-list-heading" class="font-title text-title-lg text-light-on-surface" data-design-text-token="title-lg">
                Daftar Kanji {{ $activeLevel }}
              </h3>
              <span id="kanji-count-badge" class="font-mono text-mono-sm px-2.5 py-gutter-xs rounded-full bg-light-surface-container text-light-primary border border-light-outline-variant" data-design-text-token="mono-sm">
                {{ number_format($initialPayload['total'], 0, ',', '.') }} Kanji
              </span>
            </div>
            <p class="inline-flex items-center gap-1.5 font-body text-[13px] text-light-on-surface-variant">
              <span class="material-symbols-outlined text-[16px] text-light-primary shrink-0" aria-hidden="true">draw</span>
              <span>Klik kartu kanji mana saja untuk melihat animasi urutan goresan &amp; latihan tulis.</span>
            </p>
          </div>

          <!-- Quick Search inside Active Level -->
          <div class="relative w-full sm:w-[270px] shrink-0">
            <span class="material-symbols-outlined text-[18px] text-light-outline absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
            <input
              id="kanji-search-input"
              type="search"
              placeholder="Cari kanji, arti, kana, atau romaji..."
              aria-label="Cari kanji pada level aktif"
              class="w-full min-h-[40px] pl-9 pr-3 py-2 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-light-primary font-body text-body-md"
            >
          </div>
        </div>

        <!-- Learning Method Controls: Difficulty Filter Pills + Easy-to-Hard Sort -->
        <div class="p-2.5 sm:p-3 rounded-lg border border-light-outline-variant bg-light-surface-container-low/70 flex flex-col lg:flex-row lg:items-center justify-between gap-2.5">
          <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-1.5" role="group" aria-label="Filter tingkat kesulitan goresan kanji">
            <span class="font-mono text-[11px] uppercase tracking-wider text-light-outline mr-1 hidden sm:inline">Kesulitan:</span>
            @php
              $difficultyOptions = [
                'all' => 'Semua',
                'easy' => 'Mudah (1–6)',
                'medium' => 'Menengah (7–12)',
                'hard' => 'Sulit (13+)',
              ];
            @endphp
            @foreach ($difficultyOptions as $diffKey => $diffLabel)
              <button
                type="button"
                data-kanji-difficulty="{{ $diffKey }}"
                aria-pressed="{{ $diffKey === 'all' ? 'true' : 'false' }}"
                class="kanji-diff-btn inline-flex items-center justify-center px-2.5 sm:px-3 py-1.5 min-h-[36px] sm:min-h-[34px] rounded-full border font-label text-[11px] xs:text-[12px] transition-colors touch-manipulation {{ $diffKey === 'all' ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-light-surface text-light-on-surface-variant border-light-outline-variant hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low/70' }}"
              >
                {{ $diffLabel }}
              </button>
            @endforeach
          </div>

          <div class="flex items-center gap-2 shrink-0">
            <label for="kanji-sort-select" class="inline-flex items-center gap-1 font-label text-[12px] text-light-on-surface-variant whitespace-nowrap">
              <span class="material-symbols-outlined text-[16px] text-light-primary" aria-hidden="true">sort</span>
              <span>Urutkan:</span>
            </label>
            <select
              id="kanji-sort-select"
              aria-label="Urutkan kanji berdasarkan tingkat kesulitan"
              class="flex-1 lg:flex-none min-h-[38px] sm:min-h-[36px] pl-3 pr-8 py-1.5 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface font-label text-[12px] focus:border-light-primary focus:ring-light-primary cursor-pointer"
            >
              <option value="default">Rekomendasi Kurikulum</option>
              <option value="easiest">Termudah → Tersulit (Goresan ↑)</option>
              <option value="hardest">Tersulit → Termudah (Goresan ↓)</option>
            </select>
          </div>
        </div>
      </div>

      <!-- SSR Initial Kanji Grid (Indexed by Google, updated dynamically on level/search switch) -->
      @php
        $ssrInitialLimit = 120;
        $ssrItems = array_slice($initialPayload['items'], 0, $ssrInitialLimit);
      @endphp
      <div id="kanji-grid" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-2.5 sm:gap-gutter-md">
        @forelse ($ssrItems as $idx => $item)
          <button
            type="button"
            data-open-kanji-stroke
            data-kanji-idx="{{ $idx }}"
            title="Klik untuk melihat animasi urutan goresan {{ $item['k'] }} ({{ $item['meaning'] }})"
            class="jp-kana-tile group text-left p-2.5 xs:p-3 sm:p-gutter-md rounded-lg border border-light-outline-variant bg-light-surface shadow-sm flex flex-col gap-1.5 sm:gap-gutter-xs cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary touch-manipulation"
          >
            <div class="w-full flex items-start justify-between gap-1.5 sm:gap-2">
              <span lang="ja" class="jp-kana-glyph font-headline text-[26px] leading-[32px] xs:text-[30px] xs:leading-[36px] sm:text-headline-lg-mobile md:text-headline-lg text-light-primary shrink-0" data-design-text-token="headline-lg">{{ $item['k'] }}</span>
              <div class="flex flex-col items-end min-w-0 text-right">
                <span lang="ja" class="font-mono text-[11px] sm:text-mono-sm text-light-on-surface-variant truncate max-w-full" data-design-text-token="mono-sm">{{ $item['on'] }}</span>
                @if (! empty($item['on_romaji']))
                  <span class="font-mono text-[10px] leading-3.5 text-light-outline truncate max-w-full">{{ $item['on_romaji'] }}</span>
                @endif
              </div>
            </div>
            <span class="font-title text-[14px] leading-5 sm:text-title-md text-light-on-surface line-clamp-2" data-design-text-token="title-md">{{ $item['meaning'] }}</span>
            <div class="w-full mt-auto pt-1 border-t border-light-outline-variant/40 flex items-end justify-between gap-1.5">
              <div class="flex flex-col min-w-0">
                <span lang="ja" class="font-mono text-[11px] sm:text-mono-sm text-light-on-surface-variant truncate" data-design-text-token="mono-sm">Kun: {{ $item['kun'] }}</span>
                @if (! empty($item['kun_romaji']))
                  <span class="font-mono text-[10px] leading-3.5 text-light-outline truncate">{{ $item['kun_romaji'] }}</span>
                @endif
              </div>
              <span class="inline-flex items-center gap-0.5 font-mono text-[10px] text-light-outline group-hover:text-light-primary transition-colors shrink-0 mb-0.5">
                @if (! empty($item['strokes']))
                  <span>{{ $item['strokes'] }} grs</span>
                @endif
                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">draw</span>
              </span>
            </div>
          </button>
        @empty
          <p class="col-span-full py-10 text-center font-body text-body-md text-light-on-surface-variant">
            Belum ada data kanji pada level {{ $activeLevel }}.
          </p>
        @endforelse
      </div>

      <!-- Progressive Load More Controls for large levels (N3/N2/N1) -->
      <div id="kanji-load-more-wrap" class="{{ count($initialPayload['items']) > $ssrInitialLimit ? '' : 'hidden' }} pt-2 flex flex-wrap items-center justify-center gap-2.5">
        <button
          type="button"
          id="kanji-load-more-btn"
          class="jp-btn inline-flex items-center justify-center gap-1.5 px-5 py-2.5 min-h-[42px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] font-label text-label-lg touch-manipulation"
        >
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">expand_more</span>
          <span id="kanji-load-more-text">Tampilkan lebih banyak</span>
        </button>
        <button
          type="button"
          id="kanji-show-all-btn"
          class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 min-h-[42px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary font-label text-label-lg transition-all duration-state-change ease-state-change touch-manipulation"
        >
          Tampilkan Semua
        </button>
      </div>
    </section>

    <!-- SEO Guide & FAQ -->
    <section aria-labelledby="kanji-guide-heading" class="pt-gutter-lg border-t border-light-outline-variant flex flex-col gap-gutter-md">
      <h2 id="kanji-guide-heading" class="font-headline text-[20px] leading-[28px] sm:text-headline-md text-light-on-surface">
        Panduan Singkat Belajar Kanji JLPT N5–N1
      </h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
        <details class="group rounded-lg border border-light-outline-variant bg-light-surface-container-low/60 p-gutter-md" open>
          <summary class="list-none cursor-pointer flex items-center justify-between gap-2 font-title text-title-md text-light-on-surface">
            <span>Perbedaan Onyomi &amp; Kunyomi</span>
            <span class="material-symbols-outlined text-[20px] text-light-primary group-open:rotate-180 transition-transform shrink-0" aria-hidden="true">expand_more</span>
          </summary>
          <p class="mt-2 font-body text-body-md text-light-on-surface-variant text-pretty">
            <strong>Onyomi</strong> (<span lang="ja">音読み</span>, ditulis dengan Katakana) umumnya dipakai pada kata gabungan dua kanji atau lebih, sedangkan <strong>Kunyomi</strong> (<span lang="ja">訓読み</span>, ditulis dengan Hiragana) sering muncul saat kanji berdiri sendiri atau diikuti akhiran Hiragana.
          </p>
        </details>

        <details class="group rounded-lg border border-light-outline-variant bg-light-surface-container-low/60 p-gutter-md" open>
          <summary class="list-none cursor-pointer flex items-center justify-between gap-2 font-title text-title-md text-light-on-surface">
            <span>Tips Menghafal Urutan Goresan (Kakijun)</span>
            <span class="material-symbols-outlined text-[20px] text-light-primary group-open:rotate-180 transition-transform shrink-0" aria-hidden="true">expand_more</span>
          </summary>
          <p class="mt-2 font-body text-body-md text-light-on-surface-variant text-pretty">
            Klik kartu kanji untuk menonton animasi urutan goresannya dari atas ke bawah dan kiri ke kanan, lalu aktifkan mode <strong>Coba Tulis</strong> agar ingatan visual dan motorik tangan lebih kuat. Sebelum belajar kanji, pastikan sudah lancar <a href="{{ route('hiragana-katakana.index') }}" class="text-light-primary font-label hover:underline">Hiragana &amp; Katakana</a>.
          </p>
        </details>
      </div>
    </section>

  </div>

  <script type="application/json" id="kanji-initial-payload">@json($initialPayload)</script>
@endsection

@push('modals')
  <!-- Kanji Stroke Order & Interactive Tracing Modal -->
  <div
    id="kanji-stroke-modal"
    class="hidden fixed inset-0 z-50 flex items-center justify-center p-gutter-md bg-light-inverse-surface/45 backdrop-blur-[2px]"
    role="dialog"
    aria-modal="true"
    aria-labelledby="kanji-stroke-title"
  >
    <div class="w-full max-w-[460px] max-h-[94dvh] overflow-y-auto rounded-lg border border-light-outline-variant bg-light-surface p-3.5 sm:p-gutter-lg shadow-xl flex flex-col gap-2.5 sm:gap-3.5">

      <!-- Modal Header -->
      <div class="flex items-start justify-between gap-gutter-sm">
        <div class="flex flex-col gap-0.5 min-w-0">
          <span id="kanji-stroke-meta" class="font-mono text-[11px] uppercase tracking-wider text-light-primary">LEVEL N5 • 4 GORESAN</span>
          <h2 id="kanji-stroke-title" class="flex items-baseline gap-2.5 min-w-0">
            <span id="kanji-stroke-char" lang="ja" class="font-headline text-[34px] leading-none text-light-primary shrink-0">日</span>
            <span id="kanji-stroke-meaning" class="font-title text-title-lg text-light-on-surface truncate">Matahari / Hari</span>
          </h2>
        </div>
        <button
          type="button"
          data-close-kanji-stroke
          aria-label="Tutup panduan goresan kanji"
          class="inline-flex items-center justify-center w-9 h-9 rounded-full border border-light-outline-variant text-light-on-surface-variant hover:text-light-primary hover:border-light-primary shrink-0 transition-colors touch-manipulation"
        >
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
        </button>
      </div>

      <!-- Onyomi & Kunyomi Compact Reading Strip -->
      <div class="grid grid-cols-2 gap-2 p-2.5 rounded-md bg-light-surface-container-low border border-light-outline-variant/80">
        <div class="flex flex-col gap-0.5 min-w-0">
          <span class="font-mono text-[10px] uppercase tracking-wider text-light-outline">Onyomi (音読み)</span>
          <span id="kanji-stroke-on" lang="ja" class="font-mono text-[12px] text-light-on-surface truncate">ニチ・ジツ</span>
          <span id="kanji-stroke-on-romaji" class="font-mono text-[11px] text-light-primary truncate">nichi · jitsu</span>
        </div>
        <div class="flex flex-col gap-0.5 min-w-0 border-l border-light-outline-variant/70 pl-2.5">
          <span class="font-mono text-[10px] uppercase tracking-wider text-light-outline">Kunyomi (訓読み)</span>
          <span id="kanji-stroke-kun" lang="ja" class="font-mono text-[12px] text-light-on-surface truncate">ひ・-び・-か</span>
          <span id="kanji-stroke-kun-romaji" class="font-mono text-[11px] text-light-primary truncate">hi · -bi · -ka</span>
        </div>
      </div>

      <!-- Genkouyoushi Writing Practice Square -->
      <div class="relative mx-auto w-full max-w-[216px] xs:max-w-[244px] sm:max-w-[268px] aspect-square rounded-lg border-2 border-light-outline-variant bg-[#FFFCFB] shadow-inner overflow-hidden select-none">
        <!-- Traditional Dashed Crosshair Grid -->
        <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 109 109" aria-hidden="true">
          <line x1="54.5" y1="0" x2="54.5" y2="109" stroke="#E4BDBB" stroke-width="0.7" stroke-dasharray="3 3"/>
          <line x1="0" y1="54.5" x2="109" y2="54.5" stroke="#E4BDBB" stroke-width="0.7" stroke-dasharray="3 3"/>
          <rect x="6" y="6" width="97" height="97" rx="4" fill="none" stroke="#F5E6E5" stroke-width="0.7"/>
        </svg>

        <!-- Animated Stroke Order SVG -->
        <svg id="kanji-stroke-svg" class="relative z-10 w-full h-full" viewBox="0 0 109 109" role="img" aria-label="Animasi urutan goresan kanji"></svg>

        <!-- Optional Interactive Tracing Canvas -->
        <canvas
          id="kanji-stroke-canvas"
          class="hidden absolute inset-0 z-20 w-full h-full cursor-crosshair touch-none"
          aria-label="Kanvas latihan menulis kanji"
        ></canvas>

        <!-- Loading Indicator -->
        <div id="kanji-stroke-loading" class="hidden absolute inset-0 z-30 bg-light-surface/92 backdrop-blur-[2px] flex items-center justify-center p-3">
          <x-jp-loader size="sm" glyph="漢" label="Memuat goresan..." sublabel="筆順を読み込み中" />
        </div>
      </div>

      <!-- Step Counter & Controls -->
      <div class="flex flex-col gap-2.5">
        <div class="flex items-center justify-between gap-2 px-1">
          <span id="kanji-stroke-step-label" class="font-mono text-[12px] text-light-on-surface-variant">Goresan 1 dari 4</span>
          <div class="flex items-center gap-1.5">
            <button
              type="button"
              data-kanji-stroke-toggle-numbers
              aria-pressed="true"
              class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full border border-light-outline-variant bg-light-surface-container-low text-light-primary font-label text-[11px] hover:border-light-primary transition-colors touch-manipulation"
            >
              <span>Nomor</span>
            </button>
            <button
              type="button"
              data-kanji-stroke-toggle-speed
              class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface-variant font-label text-[11px] hover:border-light-primary hover:text-light-primary transition-colors touch-manipulation"
            >
              <span id="kanji-stroke-speed-label">Normal</span>
            </button>
          </div>
        </div>

        <!-- Primary Playback & Step Controls -->
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div class="inline-flex items-center gap-1.5">
            <button
              type="button"
              data-kanji-stroke-prev-step
              title="Goresan sebelumnya"
              aria-label="Goresan sebelumnya"
              class="inline-flex items-center justify-center w-9 h-9 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:text-light-primary transition-colors touch-manipulation"
            >
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">skip_previous</span>
            </button>
            <button
              type="button"
              data-kanji-stroke-replay
              class="jp-btn inline-flex items-center justify-center gap-1 px-3.5 py-2 min-h-[38px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] font-label text-label-md touch-manipulation"
            >
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">replay</span>
              <span>Putar</span>
            </button>
            <button
              type="button"
              data-kanji-stroke-next-step
              title="Goresan berikutnya"
              aria-label="Goresan berikutnya"
              class="inline-flex items-center justify-center w-9 h-9 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:text-light-primary transition-colors touch-manipulation"
            >
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">skip_next</span>
            </button>
          </div>

          <div class="inline-flex items-center gap-1.5">
            <button
              type="button"
              data-kanji-stroke-toggle-trace
              aria-pressed="false"
              class="inline-flex items-center justify-center gap-1 px-3 py-2 min-h-[38px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:text-light-primary font-label text-label-md transition-colors touch-manipulation"
            >
              <span class="material-symbols-outlined text-[17px]" aria-hidden="true">draw</span>
              <span id="kanji-stroke-trace-label">Coba Tulis</span>
            </button>
            <button
              type="button"
              id="kanji-stroke-clear-btn"
              data-kanji-stroke-clear-canvas
              title="Hapus coretan"
              aria-label="Hapus coretan"
              class="hidden inline-flex items-center justify-center w-9 h-9 rounded-full border border-light-outline-variant bg-light-surface text-light-error hover:bg-light-error-container transition-colors touch-manipulation"
            >
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">ink_eraser</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Prev / Next Character Footer -->
      <div class="flex items-center justify-between gap-2 pt-3 border-t border-light-outline-variant">
        <button
          type="button"
          data-kanji-stroke-prev-char
          class="inline-flex items-center gap-1 px-3 py-2 min-h-[38px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:text-light-primary font-label text-label-md transition-colors touch-manipulation"
        >
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span>
          <span>Sebelumnya</span>
        </button>
        <span id="kanji-stroke-pos" class="font-mono text-[11px] text-light-on-surface-variant tabular-nums">1 / 79</span>
        <button
          type="button"
          data-kanji-stroke-next-char
          class="inline-flex items-center gap-1 px-3 py-2 min-h-[38px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:text-light-primary font-label text-label-md transition-colors touch-manipulation"
        >
          <span>Berikutnya</span>
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span>
        </button>
      </div>

    </div>
  </div>
@endpush
