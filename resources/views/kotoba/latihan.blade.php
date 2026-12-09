@extends('layouts.app')

@section('page_id', 'kotoba-latihan')
@section('title', 'Latihan Kuis Hafalan Kotoba SSW (Romaji & Arti) — Nihongo Drill')
@section('meta_description', 'Latihan kuis hafalan kosakata (Kotoba) bahasa Jepang untuk 9 bidang SSW (Kaigo, Restoran, Konstruksi, Pabrik, Pertanian, Perhotelan, Kebersihan, Perikanan) dengan jawaban romaji dan contoh kalimat.')
@section('meta_keywords', 'kuis kotoba ssw, latihan kosakata ssw, hafalan kotoba kaigo, latihan bahasa jepang tokutei ginou, tebak romaji kotoba, nihongo drill')
@section('canonical', route('kotoba.latihan'))

@push('structured_data')
  <script type="application/ld+json">
    {!! json_encode([
      '@context' => 'https://schema.org',
      '@graph' => [
        [
          '@type' => 'BreadcrumbList',
          '@id' => route('kotoba.latihan') . '#breadcrumb',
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
              'name' => 'Modul Kotoba',
              'item' => route('kotoba.index'),
            ],
            [
              '@type' => 'ListItem',
              'position' => 3,
              'name' => 'Latihan Hafalan Kotoba',
              'item' => route('kotoba.latihan'),
            ],
          ],
        ],
        [
          '@type' => 'LearningResource',
          '@id' => route('kotoba.latihan') . '#resource',
          'name' => 'Latihan Hafalan Kotoba SSW — Nihongo Drill',
          'description' => 'Kuis interaktif kosakata bahasa Jepang SSW (Tokutei Ginou) dengan mode Tebak Romaji, Tebak Arti Indonesia, dan Tebak Kata Jepang.',
          'url' => route('kotoba.latihan'),
          'learningResourceType' => 'Quiz',
          'educationalLevel' => 'SSW / Tokutei Ginou',
          'inLanguage' => ['id', 'ja'],
          'provider' => ['@id' => url('/') . '#organization'],
        ],
        [
          '@type' => 'FAQPage',
          '@id' => route('kotoba.latihan') . '#faq',
          'mainEntity' => [
            [
              '@type' => 'Question',
              'name' => 'Bagaimana cara berlatih kosakata SSW sesuai bidang kerja saya?',
              'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Buka Pengaturan Latihan lalu pilih bidang SSW Anda (Kaigo, Restoran, Konstruksi, Pabrik, Pertanian, Perhotelan, Kebersihan, Perikanan, atau Harian) serta pilih mode Tebak Romaji, Tebak Arti, atau Tebak Kata.',
              ],
            ],
          ],
        ],
      ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
  </script>
@endpush

@section('header_actions')
  <a href="{{ route('kotoba.index') }}" title="Kembali ke Daftar Kosakata SSW" aria-label="Kembali ke Daftar Kotoba" class="inline-flex items-center justify-center gap-gutter-xs px-3 sm:px-gutter-md py-gutter-sm min-h-[40px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:text-light-primary active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-all duration-state-change ease-state-change whitespace-nowrap touch-manipulation">
    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
    <span class="font-label text-label-lg" data-design-text-token="label-lg">Daftar Kotoba</span>
  </a>
@endsection

@section('content')
  @php
    $catLabels = \App\Models\Kotoba::CATEGORY_LABELS;
    $catIcons = \App\Models\Kotoba::CATEGORY_ICONS;
    $modeLabels = [
      'romaji' => 'Tebak Romaji',
      'meaning' => 'Tebak Arti',
      'word' => 'Tebak Kata',
    ];
    $firstItem = $initialBatch['items'][0] ?? null;
  @endphp

  <!-- Compact Ergonomic Title & Score Band -->
  <section aria-labelledby="page-heading" class="border-b border-light-outline-variant bg-jp-seigaiha">
    <div class="max-w-[1200px] mx-auto px-3 xs:px-gutter-md sm:px-page-margin lg:px-gutter-xl py-2.5 sm:py-gutter-lg flex flex-col gap-1.5 sm:gap-2.5">
      <nav aria-label="Breadcrumb" class="hidden sm:flex items-center gap-1.5 font-mono text-mono-sm text-light-on-surface-variant">
        <a href="{{ route('home') }}" class="hover:text-light-primary transition-colors">Beranda</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('kotoba.index') }}" class="hover:text-light-primary transition-colors">Kotoba</a>
        <span aria-hidden="true">/</span>
        <span class="text-light-primary" aria-current="page">Latihan Kotoba</span>
      </nav>

      <div class="flex flex-wrap items-center justify-between gap-2 sm:gap-gutter-md">
        <div class="flex items-center gap-2.5 sm:gap-gutter-md min-w-0">
          <span class="jp-hanko inline-flex items-center justify-center w-9 h-9 sm:w-12 sm:h-12 rounded-full bg-light-primary text-light-on-primary shrink-0" aria-hidden="true">
            <span class="material-symbols-outlined text-[20px] sm:text-title-lg">dictionary</span>
          </span>
          <div class="flex flex-col gap-0.5 sm:gap-gutter-xs min-w-0">
            <h1 id="page-heading" class="font-display text-[17px] leading-[22px] xs:text-[18px] xs:leading-[24px] sm:text-headline-lg-mobile md:text-headline-lg text-light-on-surface truncate" data-design-text-token="headline-lg">
              Latihan Hafalan Kotoba
            </h1>
            <p class="hidden sm:block font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
              Latih hafalan kosakata kerja SSW dengan pilihan jawaban romaji, arti Indonesia, dan contoh kalimat.
            </p>
          </div>
        </div>

        <div class="flex items-center gap-1.5 sm:gap-gutter-sm shrink-0">
          <button
            type="button"
            data-toggle-sfx
            aria-pressed="true"
            aria-label="Matikan efek suara"
            title="Efek suara aktif (klik untuk bisukan)"
            class="inline-flex items-center justify-center w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary active:scale-[0.96] transition-all duration-state-change ease-state-change touch-manipulation"
          >
            <span id="sfx-icon" class="material-symbols-outlined text-[18px]" aria-hidden="true">volume_up</span>
          </button>
          <span id="streak-badge" aria-live="polite" class="inline-flex items-center gap-1 font-mono text-[11px] sm:text-mono-sm tabular-nums px-2 sm:px-3 py-1 sm:py-gutter-xs rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface-variant whitespace-nowrap transition-colors duration-state-change ease-state-change" data-design-text-token="mono-sm">
            <span class="material-symbols-outlined text-[14px] sm:text-[15px]" aria-hidden="true">local_fire_department</span>
            <span id="streak-count">0</span> Streak
          </span>
          <span id="score-badge" aria-live="polite" class="font-mono text-[11px] sm:text-mono-sm tabular-nums px-2 sm:px-gutter-md py-1 sm:py-gutter-xs rounded-full bg-light-surface border border-light-outline-variant text-light-primary whitespace-nowrap" data-design-text-token="mono-sm">
            Benar: 0
          </span>
        </div>
      </div>
    </div>
  </section>

  <!-- Focused Kotoba Drill Workspace -->
  <div
    id="kotoba-latihan-workspace"
    data-batch-url="{{ route('kotoba.latihan.batch') }}"
    data-correct-sound="{{ asset('sounds/correct.mp3') }}"
    data-wrong-sound="{{ asset('sounds/wrong.mp3') }}"
    data-initial-cat="{{ $category }}"
    data-initial-mode="{{ $mode }}"
    class="max-w-[1200px] w-full mx-auto px-3 xs:px-gutter-md sm:px-page-margin lg:px-gutter-xl py-3 sm:py-gutter-lg lg:py-gutter-xl grid grid-cols-1 lg:grid-cols-12 items-start gap-3 sm:gap-gutter-lg lg:gap-gutter-xl"
  >

    <!-- Left Settings Panel (Auto-minimized < 1024px) -->
    <section id="kotoba-filter-panel" aria-labelledby="kotoba-filter-heading" class="lg:col-span-4 flex flex-col gap-3 sm:gap-gutter-md px-3.5 py-2.5 sm:p-gutter-md lg:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change">
      <div class="flex items-center justify-between gap-2 sm:gap-gutter-sm">
        <div class="flex flex-col gap-0.5 min-w-0">
          <h2 id="kotoba-filter-heading" class="font-headline text-[15px] leading-[22px] sm:text-title-lg lg:text-headline-md text-light-on-surface truncate" data-design-text-token="headline-md">
            Pengaturan Kotoba
          </h2>
          <p id="kotoba-filter-subtitle" class="hidden lg:block font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
            Pilih bidang kerja SSW dan mode latihan yang diinginkan.
          </p>
          <p id="kotoba-filter-compact-summary" class="lg:hidden font-mono text-[11px] sm:text-mono-sm text-light-primary truncate" data-design-text-token="mono-sm">
            {{ $catLabels[$category] ?? 'Semua SSW' }} • {{ $modeLabels[$mode] }}
          </p>
        </div>

        <button
          type="button"
          data-toggle-kotoba-filter
          aria-expanded="false"
          aria-controls="kotoba-filter-body"
          title="Sembunyikan atau tampilkan pengaturan kotoba"
          class="inline-flex items-center justify-center gap-1 px-3 py-1.5 min-h-[36px] sm:min-h-[38px] rounded-full border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant hover:border-light-primary hover:text-light-primary active:scale-[0.98] transition-all duration-state-change ease-state-change shrink-0 whitespace-nowrap touch-manipulation"
        >
          <span id="kotoba-filter-toggle-label" class="font-label text-label-md" data-design-text-token="label-md">Atur</span>
          <span id="kotoba-filter-toggle-icon" class="material-symbols-outlined text-[18px] rotate-180 lg:rotate-0 transition-transform duration-state-change ease-state-change" aria-hidden="true">expand_less</span>
        </button>
      </div>

      <div id="kotoba-filter-body" class="hidden lg:flex flex-col gap-3 sm:gap-gutter-md pt-1 lg:pt-0">
        <!-- 1. SSW Category (Zero-orphan responsive icon + count grid) -->
        <div class="flex flex-col gap-2 pt-2 border-t border-light-outline-variant">
          <div class="flex items-center justify-between gap-2">
            <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Bidang SSW:</span>
            <span class="font-mono text-[11px] text-light-on-surface-variant">9 Bidang + Harian</span>
          </div>
          <div role="radiogroup" aria-label="Pilih bidang kosakata SSW" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-2 gap-1.5 sm:gap-2">
            @foreach ($catLabels as $catKey => $catText)
              @php
                $isSel = $catKey === $category;
                $isAll = $catKey === 'semua';
                $cnt = $catCounts[$catKey] ?? 0;
              @endphp
              <button
                type="button"
                role="radio"
                aria-checked="{{ $isSel ? 'true' : 'false' }}"
                data-kotoba-drill-cat="{{ $catKey }}"
                class="kotoba-drill-cat-btn {{ $isAll ? 'sm:col-span-3 lg:col-span-1 ' : '' }}inline-flex items-center justify-between gap-1.5 px-2.5 py-2 min-h-[40px] rounded-xl border transition-all duration-state-change ease-state-change touch-manipulation {{ $isSel ? 'bg-light-primary text-light-on-primary border-light-primary shadow-sm' : 'bg-light-surface border-light-outline-variant text-light-on-surface hover:border-light-primary hover:bg-light-surface-container-low/70' }}"
              >
                <span class="inline-flex items-center gap-1.5 min-w-0">
                  <span class="kotoba-drill-cat-icon material-symbols-outlined text-[16px] shrink-0 {{ $isSel ? 'text-white' : 'text-light-primary' }}" aria-hidden="true">{{ $catIcons[$catKey] ?? 'category' }}</span>
                  <span class="font-label text-[12px] leading-tight truncate">{{ $catText }}</span>
                </span>
                <span class="kotoba-drill-cat-count font-mono text-[10px] px-1.5 py-0.5 rounded-full shrink-0 {{ $isSel ? 'bg-white/20 text-white' : 'bg-light-surface-container-low text-light-on-surface-variant' }}">{{ number_format($cnt, 0, ',', '.') }}</span>
              </button>
            @endforeach
          </div>
        </div>

        <!-- 2. Quiz Mode -->
        <div class="flex flex-col gap-2 pt-2 border-t border-light-outline-variant">
          <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Mode Latihan:</span>
          <div role="radiogroup" aria-label="Pilih mode kuis hafalan kotoba" class="grid grid-cols-3 gap-1.5">
            @foreach ($modeLabels as $modeKey => $modeText)
              @php $isSel = $modeKey === $mode; @endphp
              <button
                type="button"
                role="radio"
                aria-checked="{{ $isSel ? 'true' : 'false' }}"
                data-kotoba-drill-mode="{{ $modeKey }}"
                class="kotoba-drill-mode-btn inline-flex items-center justify-center px-1.5 xs:px-2 py-2 min-h-[40px] rounded-xl border transition-all duration-state-change ease-state-change text-center leading-tight touch-manipulation {{ $isSel ? 'bg-light-primary text-light-on-primary border-light-primary shadow-sm' : 'bg-light-surface border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low/70' }}"
              >
                <span class="font-label text-[11px] xs:text-[12px]">{{ $modeText }}</span>
              </button>
            @endforeach
          </div>
        </div>

        <!-- 3. Furigana Aid & Voice Speed -->
        <div class="flex flex-col gap-2.5 pt-2.5 border-t border-light-outline-variant">
          <div class="flex items-center justify-between gap-2">
            <div class="flex flex-col">
              <span class="font-label text-label-md text-light-on-surface">Bantuan Kana</span>
              <span class="font-body text-[12px] text-light-on-surface-variant">Tampilkan furigana di soal / pilihan</span>
            </div>
            <button
              type="button"
              data-toggle-furigana
              aria-pressed="false"
              class="inline-flex items-center justify-center px-3 py-1.5 min-h-[34px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:border-light-primary hover:text-light-primary active:scale-[0.97] font-label text-[12px] transition-all touch-manipulation shrink-0"
            >
              <span id="furigana-toggle-label">Mati</span>
            </button>
          </div>

          <div class="flex items-center justify-between gap-2 pt-2 border-t border-light-outline-variant/60">
            <div class="flex flex-col">
              <span class="font-label text-label-md text-light-on-surface">Kecepatan Suara</span>
              <span class="font-body text-[12px] text-light-on-surface-variant">Atur tempo pengucapan Jepang</span>
            </div>
            <button
              type="button"
              data-toggle-voice-speed
              aria-pressed="false"
              class="inline-flex items-center justify-center gap-1 px-3 py-1.5 min-h-[34px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:border-light-primary hover:text-light-primary active:scale-[0.97] font-mono text-[12px] transition-all touch-manipulation shrink-0"
            >
              <span class="material-symbols-outlined text-[15px]" aria-hidden="true">speed</span>
              <span data-voice-speed-label>Normal</span>
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- Right Drill Area -->
    <section id="kotoba-quiz-panel" aria-labelledby="kotoba-quiz-heading" class="lg:col-span-8 flex flex-col gap-3 sm:gap-gutter-lg p-3.5 sm:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change">
      <div class="flex items-center justify-between gap-2 sm:gap-gutter-sm">
        <div class="flex flex-col gap-0.5 min-w-0">
          <h2 id="kotoba-quiz-heading" class="font-headline text-[18px] leading-[24px] sm:text-headline-md text-light-on-surface" data-design-text-token="headline-md">
            {{ $mode === 'meaning' ? 'Tebak Arti Kotoba' : ($mode === 'word' ? 'Pilih Kata Jepang yang Tepat' : 'Tebak Bacaan Romaji') }}
          </h2>
          <span id="kotoba-pool-summary" class="font-mono text-[11px] sm:text-mono-sm text-light-primary truncate" data-design-text-token="mono-sm">
            {{ number_format($initialBatch['total'], 0, ',', '.') }} Kosakata • {{ $catLabels[$category] ?? 'Semua SSW' }}
          </span>
        </div>

        <button type="button" data-next-kotoba class="jp-btn inline-flex items-center justify-center gap-1.5 px-3.5 sm:px-gutter-lg py-2 sm:py-gutter-sm min-h-[38px] sm:min-h-[40px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary shrink-0 whitespace-nowrap touch-manipulation">
          <span class="material-symbols-outlined text-[18px] sm:text-title-md" aria-hidden="true">shuffle</span>
          <span class="font-label text-label-md sm:text-label-lg" data-design-text-token="label-lg">Acak<span class="hidden xs:inline"> Kata</span></span>
        </button>
      </div>

      <!-- Prompt Stage -->
      <div id="kotoba-stage" class="relative overflow-hidden py-5 sm:py-gutter-xl px-3 sm:px-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col items-center justify-center text-center gap-2 sm:gap-gutter-sm min-h-[164px] sm:min-h-[224px] transition-colors duration-state-change ease-state-change">
        <button
          type="button"
          id="kotoba-speak-current"
          data-speak-current
          title="Dengarkan pengucapan bahasa Jepang"
          aria-label="Dengarkan pengucapan kata ini"
          class="absolute top-2.5 right-2.5 z-10 inline-flex items-center justify-center w-9 h-9 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:border-light-primary hover:text-light-primary active:scale-[0.95] transition-all touch-manipulation"
        >
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">volume_up</span>
        </button>

        <span id="kotoba-prompt-reading" lang="ja" class="hidden font-mono text-[13px] sm:text-body-md text-light-on-surface-variant"></span>
        <span id="kotoba-display" lang="{{ $mode === 'word' ? 'id' : 'ja' }}" class="{{ $mode === 'word' ? 'font-display text-[22px] leading-[30px] xs:text-[26px] xs:leading-[34px] sm:text-[34px] sm:leading-[44px]' : 'font-display text-[36px] leading-[44px] xs:text-[42px] xs:leading-[52px] sm:text-[54px] sm:leading-[64px]' }} text-light-primary select-none break-keep">
          @if ($firstItem)
            {{ $mode === 'word' ? $firstItem['meaning'] : $firstItem['word'] }}
          @else
            挨拶
          @endif
        </span>
        <span id="kotoba-meta-badge" class="font-mono text-[11px] sm:text-mono-sm px-3 sm:px-gutter-md py-gutter-xs rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface-variant" data-design-text-token="mono-sm">
          {{ $firstItem ? $firstItem['catLabel'] : 'Harian' }}
        </span>

        <!-- Animated Indonesian Meaning + Example Reveal -->
        <div
          id="kotoba-meaning-reveal"
          aria-live="polite"
          class="hidden w-full max-w-[440px] px-4 py-2.5 rounded-lg bg-light-surface border border-success/40 shadow-sm flex flex-col items-center gap-0.5"
        >
          <span class="inline-flex items-center gap-1 font-mono text-[10px] uppercase tracking-wider text-success">
            <span class="material-symbols-outlined text-[13px]" aria-hidden="true">translate</span>
            <span>Arti &amp; Contoh Kalimat</span>
          </span>
          <span id="kotoba-reveal-meaning" class="font-headline text-[17px] leading-6 sm:text-title-lg text-light-on-surface"></span>
          <span id="kotoba-reveal-reading" lang="ja" class="font-mono text-[11px] text-light-primary"></span>
          <div class="flex items-center justify-center gap-1.5 mt-0.5 max-w-full">
            <span id="kotoba-reveal-example" lang="ja" class="font-body text-[12px] text-light-on-surface-variant text-pretty"></span>
            <button
              type="button"
              id="kotoba-speak-example"
              data-speak-example
              title="Dengarkan contoh kalimat"
              aria-label="Dengarkan contoh kalimat"
              class="hidden inline-flex items-center justify-center w-6 h-6 rounded-full border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant hover:border-light-primary hover:text-light-primary shrink-0 transition-all touch-manipulation"
            >
              <span class="material-symbols-outlined text-[14px]" aria-hidden="true">volume_up</span>
            </button>
          </div>
        </div>

        <!-- Japanese Enso Loader -->
        <div id="kotoba-stage-loader" class="hidden absolute inset-0 z-20 bg-light-surface/92 backdrop-blur-[2px] flex items-center justify-center p-4">
          <x-jp-loader size="sm" glyph="言" label="Menyiapkan kosakata..." sublabel="言葉を準備中" />
        </div>

        <div class="absolute inset-x-0 bottom-0 h-1 bg-transparent overflow-hidden" aria-hidden="true">
          <div id="kotoba-progress-bar" class="hidden h-full w-full bg-success"></div>
        </div>
      </div>

      <!-- Feedback ABOVE answer buttons -->
      <p id="kotoba-feedback" aria-live="polite" class="font-body text-[13px] leading-[20px] sm:text-body-md text-light-on-surface-variant text-center min-h-[22px] sm:min-h-[24px]" data-design-text-token="body-md">
        Pilih bacaan romaji yang tepat untuk kosakata di atas!
      </p>

      <!-- Thumb-Friendly 2x2 Answer Grid -->
      <div id="kotoba-options" class="grid grid-cols-2 gap-2 xs:gap-2.5 sm:gap-gutter-md">
        @if ($firstItem)
          @foreach ($firstItem['options'] as $optIdx => $opt)
            <button
              type="button"
              data-kotoba-choice="{{ $opt['value'] }}"
              data-option-index="{{ $optIdx + 1 }}"
              class="kotoba-opt-btn jp-opt-btn relative inline-flex flex-col items-center justify-center px-2.5 sm:px-gutter-md md:px-10 py-2.5 sm:py-gutter-md min-h-[54px] sm:min-h-[60px] rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:bg-light-surface-container-low hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.97] transition-all duration-state-change ease-state-change text-center touch-manipulation"
            >
              <span class="hidden md:inline-flex items-center justify-center w-5 h-5 rounded-full bg-light-surface-container-low border border-light-outline-variant font-mono text-[11px] text-light-on-surface-variant absolute left-3" aria-hidden="true">{{ $optIdx + 1 }}</span>
              <span class="{{ $mode === 'word' ? 'font-headline text-[19px] leading-6 sm:text-title-lg' : 'font-label text-[13px] xs:text-[14px] leading-snug sm:text-label-lg text-balance break-words' }}" @if ($mode === 'word') lang="ja" @endif>{{ $opt['label'] }}</span>
            </button>
          @endforeach
        @endif
      </div>

      <p class="hidden md:block font-mono text-[11px] text-light-outline text-center">
        Pintasan keyboard: tombol <kbd class="px-1.5 py-0.5 rounded bg-light-surface-container-low border border-light-outline-variant text-light-on-surface-variant">1</kbd>–<kbd class="px-1.5 py-0.5 rounded bg-light-surface-container-low border border-light-outline-variant text-light-on-surface-variant">4</kbd> untuk menjawab • <kbd class="px-1.5 py-0.5 rounded bg-light-surface-container-low border border-light-outline-variant text-light-on-surface-variant">Spasi</kbd> untuk acak kata
      </p>
    </section>

  </div>

  <!-- Compact Collapsible SEO Guide -->
  <section aria-labelledby="kotoba-latihan-seo-heading" class="max-w-[1200px] w-full mx-auto px-3 xs:px-gutter-md sm:px-page-margin lg:px-gutter-xl pb-gutter-xl">
    <details class="group rounded-lg border border-light-outline-variant bg-light-surface-container-low/60 px-gutter-md py-3">
      <summary class="list-none cursor-pointer flex items-center justify-between gap-2">
        <h2 id="kotoba-latihan-seo-heading" class="font-title text-[14px] sm:text-title-md text-light-on-surface">
          Contoh Kosakata &amp; Tips Hafalan SSW (Tokutei Ginou)
        </h2>
        <span class="material-symbols-outlined text-[20px] text-light-primary group-open:rotate-180 transition-transform shrink-0" aria-hidden="true">expand_more</span>
      </summary>
      <div class="pt-3 mt-3 border-t border-light-outline-variant flex flex-col gap-3 font-body text-body-md text-light-on-surface-variant">
        <p class="text-pretty">
          Latih kosakata kerja Jepang sesuai bidang SSW pilihanmu secara rutin. Setiap jawaban benar menampilkan arti bahasa Indonesia dan contoh penggunaan kalimat asli di tempat kerja Jepang.
        </p>

        @if (! empty($sampleKotobas))
          <ul class="grid grid-cols-2 sm:grid-cols-4 gap-2">
            @foreach ($sampleKotobas as $sk)
              <li class="px-2.5 py-2 rounded-md border border-light-outline-variant bg-light-surface flex flex-col">
                <div class="flex items-baseline justify-between gap-1">
                  <span lang="ja" class="font-headline text-[16px] text-light-primary">{{ $sk['word'] }}</span>
                  <span class="font-mono text-[10px] text-light-outline">{{ $sk['catLabel'] }}</span>
                </div>
                <span class="font-mono text-[11px] text-light-on-surface truncate">{{ $sk['romaji'] }}</span>
                <span class="font-body text-[12px] text-light-on-surface-variant truncate">{{ $sk['meaning'] }}</span>
              </li>
            @endforeach
          </ul>
        @endif

        <div class="flex flex-wrap items-center gap-gutter-md pt-1">
          <a href="{{ route('kotoba.index') }}" class="font-label text-label-md text-light-primary hover:underline">Lihat Daftar Lengkap Kotoba SSW →</a>
          <a href="{{ route('kotoba.susun-kata') }}" class="font-label text-label-md text-light-primary hover:underline">Coba Latihan Menyusun Kata →</a>
          <a href="{{ route('kanji.index') }}" class="font-label text-label-md text-light-primary hover:underline">Pelajari Kanji N5–N1 →</a>
        </div>
      </div>
    </details>
  </section>

  <script type="application/json" id="kotoba-latihan-initial-batch">@json($initialBatch)</script>
@endsection
