@extends('layouts.app')

@section('page_id', 'kanji-hafalan')
@section('title', 'Latihan Hafalan Kanji JLPT N5–N1 (Romaji & Arti Indonesia) — Nihongo Drill')
@section('meta_description', 'Latihan kuis hafalan 2.387 Kanji JLPT N5 hingga N1 dengan jawaban romaji, animasi arti bahasa Indonesia, dan filter tingkat kesulitan goresan (Mudah, Menengah, Sulit).')
@section('meta_keywords', 'hafalan kanji, kuis kanji romaji, latihan kanji jlpt n5, latihan kanji n4, arti kanji bahasa indonesia, kuis onyomi kunyomi, belajar kanji online')
@section('canonical', route('kanji.hafalan'))

@push('structured_data')
  <script type="application/ld+json">
    {!! json_encode([
      '@context' => 'https://schema.org',
      '@graph' => [
        [
          '@type' => 'BreadcrumbList',
          '@id' => route('kanji.hafalan') . '#breadcrumb',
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
              'name' => 'Modul Kanji',
              'item' => route('kanji.index'),
            ],
            [
              '@type' => 'ListItem',
              'position' => 3,
              'name' => 'Modul Hafalan Kanji',
              'item' => route('kanji.hafalan'),
            ],
          ],
        ],
        [
          '@type' => 'LearningResource',
          '@id' => route('kanji.hafalan') . '#resource',
          'name' => 'Modul Hafalan Kanji JLPT N5–N1 — Nihongo Drill',
          'description' => 'Latihan interaktif menghafal 2.387 Kanji JLPT N5 sampai N1 dengan filter tingkat kesulitan goresan (Mudah 1–6, Menengah 7–12, Sulit 13+) dan 3 mode kuis.',
          'url' => route('kanji.hafalan'),
          'learningResourceType' => 'Quiz',
          'educationalLevel' => 'JLPT N5–N1',
          'inLanguage' => ['id', 'ja'],
          'provider' => ['@id' => url('/') . '#organization'],
        ],
        [
          '@type' => 'FAQPage',
          '@id' => route('kanji.hafalan') . '#faq',
          'mainEntity' => [
            [
              '@type' => 'Question',
              'name' => 'Bagaimana cara memilih tingkat kesulitan di Modul Hafalan Kanji?',
              'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Anda dapat menggabungkan kategori level JLPT (N5, N4, N3, N2, N1, atau Semua) dengan tingkat kesulitan goresan: Mudah (1–6 goresan), Menengah (7–12 goresan), atau Sulit (13+ goresan).',
              ],
            ],
            [
              '@type' => 'Question',
              'name' => 'Mode latihan apa saja yang tersedia di Modul Hafalan Kanji?',
              'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Mode utama adalah Tebak Romaji (Kanji ke bacaan Romaji dengan animasi arti bahasa Indonesia saat benar), serta tersedia mode Tebak Arti dan Tebak Kanji.',
              ],
            ],
          ],
        ],
      ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
  </script>
@endpush

@section('header_actions')
  <a href="{{ route('kanji.index') }}" title="Kembali ke Daftar Kanji N5–N1" aria-label="Kembali ke Daftar Kanji" class="inline-flex items-center justify-center gap-gutter-xs px-3 sm:px-gutter-md py-gutter-sm min-h-[40px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:text-light-primary active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-all duration-state-change ease-state-change whitespace-nowrap touch-manipulation">
    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
    <span class="font-label text-label-lg" data-design-text-token="label-lg">Daftar Kanji</span>
  </a>
@endsection

@section('content')
  @php
    $levelLabels = [
      'N5' => 'N5',
      'N4' => 'N4',
      'N3' => 'N3',
      'N2' => 'N2',
      'N1' => 'N1',
      'all' => 'Semua',
    ];
    $diffLabels = [
      'all' => 'Semua Kesulitan',
      'easy' => 'Mudah (1–6)',
      'medium' => 'Menengah (7–12)',
      'hard' => 'Sulit (13+)',
    ];
    $modeLabels = [
      'reading' => 'Tebak Romaji',
      'meaning' => 'Tebak Arti',
      'kanji' => 'Tebak Kanji',
    ];
    $firstItem = $initialBatch['items'][0] ?? null;
  @endphp

  <!-- Compact Ergonomic Title & Score Band -->
  <section aria-labelledby="page-heading" class="border-b border-light-outline-variant bg-jp-seigaiha">
    <div class="max-w-[1200px] mx-auto px-3 xs:px-gutter-md sm:px-page-margin lg:px-gutter-xl py-2.5 sm:py-gutter-lg flex flex-col gap-1.5 sm:gap-2.5">
      <nav aria-label="Breadcrumb" class="hidden sm:flex items-center gap-1.5 font-mono text-mono-sm text-light-on-surface-variant">
        <a href="{{ route('home') }}" class="hover:text-light-primary transition-colors">Beranda</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('kanji.index') }}" class="hover:text-light-primary transition-colors">Kanji</a>
        <span aria-hidden="true">/</span>
        <span class="text-light-primary" aria-current="page">Hafalan Kanji</span>
      </nav>

      <div class="flex flex-wrap items-center justify-between gap-2 sm:gap-gutter-md">
        <div class="flex items-center gap-2.5 sm:gap-gutter-md min-w-0">
          <span class="jp-hanko inline-flex items-center justify-center w-9 h-9 sm:w-12 sm:h-12 rounded-full bg-light-primary text-light-on-primary shrink-0" aria-hidden="true">
            <span class="material-symbols-outlined text-[20px] sm:text-title-lg">psychology</span>
          </span>
          <div class="flex flex-col gap-0.5 sm:gap-gutter-xs min-w-0">
            <h1 id="page-heading" class="font-display text-[17px] leading-[22px] xs:text-[18px] xs:leading-[24px] sm:text-headline-lg-mobile md:text-headline-lg text-light-on-surface truncate" data-design-text-token="headline-lg">
              Modul Hafalan Kanji
            </h1>
            <p class="hidden sm:block font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
              Tebak bacaan romaji kanji sesuai tingkat kesulitan dan pelajari artinya dalam bahasa Indonesia secara langsung.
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

  <!-- Focused Kanji Drill Workspace -->
  <div
    id="kanji-hafalan-workspace"
    data-batch-url="{{ route('kanji.hafalan.batch') }}"
    data-correct-sound="{{ asset('sounds/correct.mp3') }}"
    data-wrong-sound="{{ asset('sounds/wrong.mp3') }}"
    data-initial-level="{{ $level }}"
    data-initial-difficulty="{{ $difficulty }}"
    data-initial-mode="{{ $mode }}"
    class="max-w-[1200px] w-full mx-auto px-3 xs:px-gutter-md sm:px-page-margin lg:px-gutter-xl py-3 sm:py-gutter-lg lg:py-gutter-xl grid grid-cols-1 lg:grid-cols-12 items-start gap-3 sm:gap-gutter-lg lg:gap-gutter-xl"
  >

    <!-- Settings Panel (Minimized by default on mobile/tablet; 4-col sidebar on desktop) -->
    <section id="kanji-filter-panel" aria-labelledby="kanji-filter-heading" class="lg:col-span-4 flex flex-col gap-3 sm:gap-gutter-md px-3.5 py-2.5 sm:p-gutter-md lg:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change">
      <div class="flex items-center justify-between gap-2 sm:gap-gutter-sm">
        <div class="flex flex-col gap-0.5 min-w-0">
          <h2 id="kanji-filter-heading" class="font-headline text-[15px] leading-[22px] sm:text-title-lg lg:text-headline-md text-light-on-surface truncate" data-design-text-token="headline-md">
            Pengaturan Latihan
          </h2>
          <p id="kanji-filter-subtitle" class="hidden lg:block font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
            Atur level JLPT, tingkat kesulitan goresan, dan mode kuis.
          </p>
          <p id="kanji-filter-compact-summary" class="lg:hidden font-mono text-[11px] sm:text-mono-sm text-light-primary truncate" data-design-text-token="mono-sm">
            {{ $level === 'all' ? 'Semua Level' : $level }} • {{ $diffLabels[$difficulty] }} • {{ $modeLabels[$mode] }}
          </p>
        </div>

        <button
          type="button"
          data-toggle-kanji-filter
          aria-expanded="false"
          aria-controls="kanji-filter-body"
          title="Sembunyikan atau tampilkan pengaturan latihan"
          class="inline-flex items-center justify-center gap-1 px-3 py-1.5 min-h-[36px] sm:min-h-[38px] rounded-full border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant hover:border-light-primary hover:text-light-primary active:scale-[0.98] transition-all duration-state-change ease-state-change shrink-0 whitespace-nowrap touch-manipulation"
        >
          <span id="kanji-filter-toggle-label" class="font-label text-label-md" data-design-text-token="label-md">Atur</span>
          <span id="kanji-filter-toggle-icon" class="material-symbols-outlined text-[18px] rotate-180 lg:rotate-0 transition-transform duration-state-change ease-state-change" aria-hidden="true">expand_less</span>
        </button>
      </div>

      <div id="kanji-filter-body" class="hidden lg:flex flex-col gap-3 sm:gap-gutter-md pt-1 lg:pt-0">
        <!-- 1. JLPT Level Selector -->
        <div class="flex flex-col gap-2 pt-2 border-t border-light-outline-variant">
          <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Kategori Level JLPT:</span>
          <div role="radiogroup" aria-label="Pilih level JLPT kanji" class="grid grid-cols-3 gap-1.5">
            @foreach ($levelLabels as $lvlKey => $lvlText)
              @php $isSel = $lvlKey === $level; @endphp
              <button
                type="button"
                role="radio"
                aria-checked="{{ $isSel ? 'true' : 'false' }}"
                data-drill-level="{{ $lvlKey }}"
                class="drill-level-btn inline-flex items-center justify-center gap-1 px-2 py-2 min-h-[38px] rounded-full transition-colors duration-state-change ease-state-change whitespace-nowrap touch-manipulation {{ $isSel ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface border border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low/70' }}"
              >
                <span class="font-label text-label-md">{{ $lvlText }}</span>
              </button>
            @endforeach
          </div>
        </div>

        <!-- 2. Difficulty (Stroke Complexity) Selector -->
        <div class="flex flex-col gap-2 pt-2 border-t border-light-outline-variant">
          <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Tingkat Kesulitan (Goresan):</span>
          <div role="radiogroup" aria-label="Pilih tingkat kesulitan goresan kanji" class="grid grid-cols-2 gap-1.5">
            @foreach ([
              'all' => 'Semua',
              'easy' => 'Mudah (1–6)',
              'medium' => 'Menengah (7–12)',
              'hard' => 'Sulit (13+)',
            ] as $diffKey => $diffText)
              @php $isSel = $diffKey === $difficulty; @endphp
              <button
                type="button"
                role="radio"
                aria-checked="{{ $isSel ? 'true' : 'false' }}"
                data-drill-difficulty="{{ $diffKey }}"
                class="drill-diff-btn inline-flex items-center justify-center px-2 py-2 min-h-[38px] rounded-full transition-colors duration-state-change ease-state-change whitespace-nowrap touch-manipulation {{ $isSel ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface border border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low/70' }}"
              >
                <span class="font-label text-[11px] xs:text-[12px]">{{ $diffText }}</span>
              </button>
            @endforeach
          </div>
        </div>

        <!-- 3. Quiz Mode Selector -->
        <div class="flex flex-col gap-2 pt-2 border-t border-light-outline-variant">
          <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Mode Latihan:</span>
          <div role="radiogroup" aria-label="Pilih mode kuis hafalan kanji" class="grid grid-cols-3 gap-1.5">
            @foreach ($modeLabels as $modeKey => $modeText)
              @php $isSel = $modeKey === $mode; @endphp
              <button
                type="button"
                role="radio"
                aria-checked="{{ $isSel ? 'true' : 'false' }}"
                data-drill-mode="{{ $modeKey }}"
                class="drill-mode-btn inline-flex items-center justify-center px-1.5 xs:px-2 py-2 min-h-[38px] rounded-full transition-colors duration-state-change ease-state-change whitespace-nowrap touch-manipulation {{ $isSel ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface border border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low/70' }}"
              >
                <span class="font-label text-[11px] xs:text-[12px]">{{ $modeText }}</span>
              </button>
            @endforeach
          </div>
        </div>

        <!-- 4. Kana Aid Toggle -->
        <div class="flex items-center justify-between gap-2 pt-2.5 border-t border-light-outline-variant">
          <div class="flex flex-col">
            <span class="font-label text-label-md text-light-on-surface">Bantuan Kana</span>
            <span class="font-body text-[12px] text-light-on-surface-variant">Tampilkan Katakana/Hiragana di pilihan romaji</span>
          </div>
          <button
            type="button"
            data-toggle-kana
            aria-pressed="false"
            class="inline-flex items-center justify-center px-3 py-1.5 min-h-[34px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:border-light-primary hover:text-light-primary active:scale-[0.97] font-label text-[12px] transition-all touch-manipulation shrink-0"
          >
            <span id="kana-toggle-label">Mati</span>
          </button>
        </div>
      </div>
    </section>

    <!-- Right Column (8 cols, or centered focus when minimized): Area Hafalan Kanji -->
    <section id="kanji-quiz-panel" aria-labelledby="kanji-quiz-heading" class="lg:col-span-8 flex flex-col gap-3 sm:gap-gutter-lg p-3.5 sm:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change">
      <div class="flex items-center justify-between gap-2 sm:gap-gutter-sm">
        <div class="flex flex-col gap-0.5 min-w-0">
          <h2 id="kanji-quiz-heading" class="font-headline text-[18px] leading-[24px] sm:text-headline-md text-light-on-surface" data-design-text-token="headline-md">
            {{ $mode === 'reading' ? 'Tebak Bacaan Romaji' : ($mode === 'kanji' ? 'Pilih Kanji yang Tepat' : 'Tebak Arti Kanji') }}
          </h2>
          <span id="kanji-pool-summary" class="font-mono text-[11px] sm:text-mono-sm text-light-primary truncate" data-design-text-token="mono-sm">
            {{ number_format($initialBatch['total'], 0, ',', '.') }} Kanji {{ $level === 'all' ? 'N5–N1' : $level }} • {{ $diffLabels[$difficulty] }}
          </span>
        </div>

        <button type="button" data-next-kanji class="jp-btn inline-flex items-center justify-center gap-1.5 px-3.5 sm:px-gutter-lg py-2 sm:py-gutter-sm min-h-[38px] sm:min-h-[40px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary shrink-0 whitespace-nowrap touch-manipulation">
          <span class="material-symbols-outlined text-[18px] sm:text-title-md" aria-hidden="true">shuffle</span>
          <span class="font-label text-label-md sm:text-label-lg" data-design-text-token="label-lg">Acak<span class="hidden xs:inline"> Kanji</span></span>
        </button>
      </div>

      <!-- Kanji Prompt Stage -->
      <div id="kanji-stage" class="relative overflow-hidden py-4 sm:py-gutter-xl px-3 sm:px-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col items-center justify-center text-center gap-2 sm:gap-gutter-sm min-h-[156px] sm:min-h-[224px] transition-colors duration-state-change ease-state-change">
        <span id="kanji-display" lang="{{ $mode === 'kanji' ? 'id' : 'ja' }}" class="{{ $mode === 'kanji' ? 'font-display text-[22px] leading-[30px] xs:text-[26px] xs:leading-[34px] sm:text-[34px] sm:leading-[44px]' : 'font-display text-[52px] leading-[60px] xs:text-[60px] xs:leading-[68px] sm:text-[82px] sm:leading-[90px]' }} text-light-primary select-none">
          @if ($firstItem)
            {{ $mode === 'kanji' ? $firstItem['meaning'] : $firstItem['k'] }}
          @else
            漢
          @endif
        </span>
        <span id="kanji-prompt-sub" class="{{ $mode === 'kanji' ? '' : 'hidden' }} font-mono text-[12px] sm:text-mono-sm text-light-on-surface-variant">
          @if ($firstItem && $mode === 'kanji')
            {{ $firstItem['on_romaji'] ?: $firstItem['kun_romaji'] }}
          @endif
        </span>
        <span id="kanji-meta-badge" class="font-mono text-[11px] sm:text-mono-sm px-3 sm:px-gutter-md py-gutter-xs rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface-variant" data-design-text-token="mono-sm">
          @if ($firstItem)
            {{ $firstItem['level'] }}{{ ! empty($firstItem['strokes']) ? ' • ' . $firstItem['strokes'] . ' Goresan' : '' }}
          @else
            N5
          @endif
        </span>

        <!-- Animated Indonesian Meaning Reveal (shown immediately on correct answer) -->
        <div
          id="kanji-meaning-reveal"
          aria-live="polite"
          class="hidden w-full max-w-[380px] px-4 py-2.5 rounded-lg bg-light-surface border border-success/40 shadow-sm flex flex-col items-center gap-0.5"
        >
          <span class="inline-flex items-center gap-1 font-mono text-[10px] uppercase tracking-wider text-success">
            <span class="material-symbols-outlined text-[13px]" aria-hidden="true">translate</span>
            <span>Arti Bahasa Indonesia</span>
          </span>
          <span id="kanji-meaning-reveal-text" class="font-headline text-[18px] leading-6 sm:text-title-lg text-light-on-surface"></span>
          <span id="kanji-meaning-reveal-reading" lang="ja" class="font-mono text-[11px] text-light-on-surface-variant"></span>
        </div>

        <div id="kanji-stage-loader" class="hidden absolute inset-0 z-20 bg-light-surface/92 backdrop-blur-[2px] flex items-center justify-center p-4">
          <x-jp-loader size="sm" glyph="漢" label="Menyiapkan soal kanji..." sublabel="問題を準備中" />
        </div>

        <div class="absolute inset-x-0 bottom-0 h-1 bg-transparent overflow-hidden" aria-hidden="true">
          <div id="kanji-progress-bar" class="hidden h-full w-full bg-success"></div>
        </div>
      </div>

      <!-- Feedback ABOVE answer buttons so thumbs never block meaning/reading on mobile -->
      <p id="kanji-feedback" aria-live="polite" class="font-body text-[13px] leading-[20px] sm:text-body-md text-light-on-surface-variant text-center min-h-[22px] sm:min-h-[24px]" data-design-text-token="body-md">
        Pilih bacaan romaji yang tepat untuk kanji di atas!
      </p>

      <!-- Thumb-Friendly 2x2 Answer Grid -->
      <div id="kanji-options" class="grid grid-cols-2 gap-2 xs:gap-2.5 sm:gap-gutter-md">
        @if ($firstItem)
          @foreach ($firstItem['options'] as $optIdx => $opt)
            <button
              type="button"
              data-kanji-choice="{{ $opt['value'] }}"
              data-option-index="{{ $optIdx + 1 }}"
              class="kanji-opt-btn jp-opt-btn relative inline-flex flex-col items-center justify-center px-2.5 sm:px-gutter-md py-2.5 sm:py-gutter-md min-h-[54px] sm:min-h-[60px] rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:bg-light-surface-container-low hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.97] transition-all duration-state-change ease-state-change text-center touch-manipulation"
            >
              <span class="hidden md:inline-flex items-center justify-center w-5 h-5 rounded-full bg-light-surface-container-low border border-light-outline-variant font-mono text-[11px] text-light-on-surface-variant absolute left-3" aria-hidden="true">{{ $optIdx + 1 }}</span>
              <span class="{{ $mode === 'kanji' ? 'font-headline text-[28px] leading-8' : 'font-label text-[14px] xs:text-[15px] leading-snug sm:text-label-lg text-balance' }}" @if ($mode === 'kanji') lang="ja" @endif>{{ $opt['label'] }}</span>
            </button>
          @endforeach
        @endif
      </div>

      <p class="hidden md:block font-mono text-[11px] text-light-outline text-center">
        Pintasan keyboard: tombol <kbd class="px-1.5 py-0.5 rounded bg-light-surface-container-low border border-light-outline-variant text-light-on-surface-variant">1</kbd>–<kbd class="px-1.5 py-0.5 rounded bg-light-surface-container-low border border-light-outline-variant text-light-on-surface-variant">4</kbd> untuk menjawab • <kbd class="px-1.5 py-0.5 rounded bg-light-surface-container-low border border-light-outline-variant text-light-on-surface-variant">Spasi</kbd> untuk acak kanji
      </p>
    </section>

  </div>

  <!-- Compact Collapsible SEO Guide -->
  <section aria-labelledby="kanji-hafalan-seo-heading" class="max-w-[1200px] w-full mx-auto px-3 xs:px-gutter-md sm:px-page-margin lg:px-gutter-xl pb-gutter-xl">
    <details class="group rounded-lg border border-light-outline-variant bg-light-surface-container-low/60 px-gutter-md py-3">
      <summary class="list-none cursor-pointer flex items-center justify-between gap-2">
        <h2 id="kanji-hafalan-seo-heading" class="font-title text-[14px] sm:text-title-md text-light-on-surface">
          Tips Efektif Menghafal Kanji JLPT N5–N1 Berdasarkan Kesulitan
        </h2>
        <span class="material-symbols-outlined text-[20px] text-light-primary group-open:rotate-180 transition-transform shrink-0" aria-hidden="true">expand_more</span>
      </summary>
      <div class="pt-3 mt-3 border-t border-light-outline-variant flex flex-col gap-3 font-body text-body-md text-light-on-surface-variant">
        <p class="text-pretty">
          Mulai latihan dari kategori <strong>N5 + Mudah (1–6 Goresan)</strong> dengan mode <strong>Tebak Romaji</strong> agar cepat terbiasa membaca Kanji sekaligus mengingat arti bahasa Indonesianya setiap kali menjawab benar. Setelah streak stabil, naikkan ke <strong>Menengah (7–12)</strong> dan <strong>Sulit (13+)</strong> atau pindah ke level N4 hingga N1.
        </p>

        @if (! empty($sampleKanjis))
          <ul class="grid grid-cols-2 sm:grid-cols-4 gap-2">
            @foreach ($sampleKanjis as $sk)
              <li class="px-2.5 py-2 rounded-md border border-light-outline-variant bg-light-surface flex flex-col">
                <div class="flex items-baseline justify-between gap-1">
                  <span lang="ja" class="font-headline text-title-md text-light-primary">{{ $sk['k'] }}</span>
                  <span class="font-mono text-[10px] text-light-outline">{{ $sk['level'] }} • {{ $sk['strokes'] }} grs</span>
                </div>
                <span class="font-mono text-[11px] text-light-on-surface truncate">{{ $sk['romaji'] }}</span>
                <span class="font-body text-[12px] text-light-on-surface-variant truncate">{{ $sk['meaning'] }}</span>
              </li>
            @endforeach
          </ul>
        @endif

        <div class="flex flex-wrap items-center gap-gutter-md pt-1">
          <a href="{{ route('kanji.index') }}" class="font-label text-label-md text-light-primary hover:underline">Lihat Daftar &amp; Animasi Goresan 2.387 Kanji →</a>
          <a href="{{ route('kanji.menulis') }}" class="font-label text-label-md text-light-primary hover:underline">Latih Goresan di Modul Latihan Menulis →</a>
          <a href="{{ route('hiragana-katakana.index') }}" class="font-label text-label-md text-light-primary hover:underline">Ulangi Hiragana &amp; Katakana →</a>
        </div>
      </div>
    </details>
  </section>

  <script type="application/json" id="kanji-hafalan-initial-batch">@json($initialBatch)</script>
@endsection
