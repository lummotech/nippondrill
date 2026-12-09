@extends('layouts.app')

@section('page_id', 'hiragana-katakana-baca-kata')
@section('title', 'Latihan Baca Kata Dasar Hiragana & Katakana — Nihongo Drill')
@section('meta_description', 'Latih kelancaran membaca kata dasar Hiragana & Katakana lengkap dengan pilihan romaji dan arti bahasa Indonesia. Ideal untuk pemula setelah hafal huruf.')
@section('meta_keywords', 'latihan baca hiragana, latihan baca katakana, membaca kata bahasa jepang pemula, kuis kata hiragana katakana, belajar baca huruf jepang, romaji kata jepang')
@section('canonical', route('hiragana-katakana.baca-kata'))

@push('structured_data')
  <script type="application/ld+json">
    {!! json_encode([
      '@context' => 'https://schema.org',
      '@graph' => [
        [
          '@type' => 'BreadcrumbList',
          '@id' => route('hiragana-katakana.baca-kata') . '#breadcrumb',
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
              'name' => 'Hiragana & Katakana',
              'item' => route('hiragana-katakana.index'),
            ],
            [
              '@type' => 'ListItem',
              'position' => 3,
              'name' => 'Modul Baca Kata Dasar',
              'item' => route('hiragana-katakana.baca-kata'),
            ],
          ],
        ],
        [
          '@type' => 'LearningResource',
          '@id' => route('hiragana-katakana.baca-kata') . '#resource',
          'name' => 'Modul Baca Kata Dasar Hiragana & Katakana — Nihongo Drill',
          'description' => 'Latihan interaktif membaca kata-kata singkat Hiragana dan Katakana 2 hingga 4 suku kata lengkap dengan pilihan romaji dan arti bahasa Indonesia.',
          'url' => route('hiragana-katakana.baca-kata'),
          'learningResourceType' => 'Quiz',
          'educationalLevel' => 'Pemula',
          'inLanguage' => ['id', 'ja'],
          'provider' => ['@id' => url('/') . '#organization'],
        ],
        [
          '@type' => 'FAQPage',
          '@id' => route('hiragana-katakana.baca-kata') . '#faq',
          'mainEntity' => [
            [
              '@type' => 'Question',
              'name' => 'Bagaimana cara melatih kecepatan membaca kata Hiragana dan Katakana?',
              'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Mulailah dari filter 2 Suku Kata agar mata terbiasa menggabungkan dua huruf Jepang dengan cepat, lalu naik ke 3+ Suku Kata dan mode Campur Hiragana & Katakana.',
              ],
            ],
            [
              '@type' => 'Question',
              'name' => 'Apakah arti bahasa Indonesia ditampilkan di Modul Baca Kata Dasar?',
              'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Ya, setiap kali Anda menjawab benar, arti bahasa Indonesia dari kata Hiragana atau Katakana tersebut langsung ditampilkan sehingga Anda sekaligus menambah kosakata dasar.',
              ],
            ],
          ],
        ],
      ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
  </script>
@endpush

@section('header_actions')
  <a href="{{ route('hiragana-katakana.index') }}" title="Kembali ke Daftar Huruf Hiragana & Katakana" aria-label="Kembali ke Daftar Huruf" class="inline-flex items-center justify-center gap-gutter-xs px-3 sm:px-gutter-md py-gutter-sm min-h-[40px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:text-light-primary active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-all duration-state-change ease-state-change whitespace-nowrap touch-manipulation">
    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
    <span class="font-label text-label-lg" data-design-text-token="label-lg">Daftar Huruf</span>
  </a>
@endsection

@section('content')
  <!-- Compact Ergonomic Title & Score Band -->
  <section aria-labelledby="page-heading" class="border-b border-light-outline-variant bg-jp-seigaiha">
    <div class="max-w-[1200px] mx-auto px-gutter-md sm:px-page-margin lg:px-gutter-xl py-2.5 sm:py-gutter-lg flex flex-wrap items-center justify-between gap-2 sm:gap-gutter-md">
      <div class="flex items-center gap-2.5 sm:gap-gutter-md min-w-0">
        <span class="jp-hanko inline-flex items-center justify-center w-9 h-9 sm:w-12 sm:h-12 rounded-full bg-light-primary text-light-on-primary shrink-0" aria-hidden="true">
          <span class="material-symbols-outlined text-[20px] sm:text-title-lg">spellcheck</span>
        </span>
        <div class="flex flex-col gap-0.5 sm:gap-gutter-xs min-w-0">
          <h1 id="page-heading" class="font-display text-[18px] leading-[24px] sm:text-headline-lg-mobile md:text-headline-lg text-light-on-surface truncate" data-design-text-token="headline-lg">
            Modul Baca Kata Dasar
          </h1>
          <p class="hidden sm:block font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
            Latih kelancaran membaca kata-kata singkat dari Hiragana atau Katakana.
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
        <span id="streak-badge" aria-live="polite" class="inline-flex items-center gap-1 font-mono text-[11px] sm:text-mono-sm tabular-nums px-2.5 sm:px-3 py-1 sm:py-gutter-xs rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface-variant whitespace-nowrap transition-colors duration-state-change ease-state-change" data-design-text-token="mono-sm">
          <span class="material-symbols-outlined text-[14px] sm:text-[15px]" aria-hidden="true">local_fire_department</span>
          <span id="streak-count">0</span> Streak
        </span>
        <span id="score-badge" aria-live="polite" class="font-mono text-[11px] sm:text-mono-sm tabular-nums px-2.5 sm:px-gutter-md py-1 sm:py-gutter-xs rounded-full bg-light-surface border border-light-outline-variant text-light-primary whitespace-nowrap" data-design-text-token="mono-sm">
          Benar: 0
        </span>
      </div>
    </div>
  </section>

  <!-- Focused Word Reading Workspace -->
  <div
    id="baca-kata-workspace"
    data-batch-url="{{ route('hiragana-katakana.baca-kata.batch') }}"
    data-correct-sound="{{ asset('sounds/correct.mp3') }}"
    data-wrong-sound="{{ asset('sounds/wrong.mp3') }}"
    class="max-w-[1200px] w-full mx-auto px-3 xs:px-gutter-md sm:px-page-margin lg:px-gutter-xl py-3 sm:py-gutter-lg lg:py-gutter-xl grid grid-cols-1 lg:grid-cols-12 items-start gap-3 sm:gap-gutter-lg lg:gap-gutter-xl"
  >

    <!-- Filter Panel (Minimized by default on mobile/tablet; 4-col sidebar on desktop) -->
    <section id="word-filter-panel" aria-labelledby="word-filter-heading" class="lg:col-span-4 flex flex-col gap-3 sm:gap-gutter-md lg:gap-gutter-lg px-3.5 py-2.5 sm:p-gutter-md lg:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change">
      <div class="flex items-center justify-between gap-2 sm:gap-gutter-sm">
        <div class="flex flex-col gap-0.5 min-w-0">
          <h2 id="word-filter-heading" class="font-headline text-[15px] leading-[22px] sm:text-title-lg lg:text-headline-md text-light-on-surface truncate" data-design-text-token="headline-md">
            Pengaturan Kata
          </h2>
          <p id="word-filter-subtitle" class="hidden lg:block font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
            Pilih aksara dan panjang kata yang ingin dibaca.
          </p>
          <p id="word-filter-compact-summary" class="lg:hidden font-mono text-[11px] sm:text-mono-sm text-light-primary truncate" data-design-text-token="mono-sm">
            Hiragana • Semua Panjang
          </p>
        </div>

        <button
          type="button"
          data-toggle-word-filter
          aria-expanded="false"
          aria-controls="word-filter-body"
          title="Sembunyikan atau tampilkan pengaturan kata"
          class="inline-flex items-center justify-center gap-1 px-3 py-1.5 min-h-[36px] sm:min-h-[38px] rounded-full border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant hover:border-light-primary hover:text-light-primary active:scale-[0.98] transition-all duration-state-change ease-state-change shrink-0 whitespace-nowrap touch-manipulation"
        >
          <span id="word-filter-toggle-label" class="font-label text-label-md" data-design-text-token="label-md">Atur</span>
          <span id="word-filter-toggle-icon" class="material-symbols-outlined text-[18px] rotate-180 lg:rotate-0 transition-transform duration-state-change ease-state-change" aria-hidden="true">expand_less</span>
        </button>
      </div>

      <div id="word-filter-body" class="hidden lg:flex flex-col gap-3 sm:gap-gutter-md lg:gap-gutter-lg pt-1 lg:pt-0">
        <!-- Aksara Filter -->
        <div class="flex flex-col gap-2 sm:gap-gutter-sm pt-2 sm:pt-gutter-sm border-t border-light-outline-variant">
          <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Aksara Kata:</span>
          <div role="radiogroup" aria-label="Pilih aksara kata" class="grid grid-cols-3 sm:inline-flex flex-wrap items-center gap-1.5 sm:gap-gutter-xs w-full sm:w-auto">
            <button type="button" role="radio" aria-checked="true" data-word-script="hiragana" class="word-script-btn inline-flex items-center justify-center px-2 sm:px-gutter-md py-2 sm:py-gutter-xs min-h-[40px] sm:min-h-[34px] rounded-full bg-light-primary text-light-on-primary transition-colors duration-state-change ease-state-change whitespace-nowrap touch-manipulation">
              <span class="font-label text-label-md" data-design-text-token="label-md">あ Hiragana</span>
            </button>
            <button type="button" role="radio" aria-checked="false" data-word-script="katakana" class="word-script-btn inline-flex items-center justify-center px-2 sm:px-gutter-md py-2 sm:py-gutter-xs min-h-[40px] sm:min-h-[34px] rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low/70 transition-colors duration-state-change ease-state-change whitespace-nowrap touch-manipulation">
              <span class="font-label text-label-md" data-design-text-token="label-md">ア Katakana</span>
            </button>
            <button type="button" role="radio" aria-checked="false" data-word-script="both" class="word-script-btn inline-flex items-center justify-center px-2 sm:px-gutter-md py-2 sm:py-gutter-xs min-h-[40px] sm:min-h-[34px] rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low/70 transition-colors duration-state-change ease-state-change whitespace-nowrap touch-manipulation">
              <span class="font-label text-label-md" data-design-text-token="label-md">Campur</span>
            </button>
          </div>
        </div>

        <!-- Length Filter -->
        <div class="flex flex-col gap-2 sm:gap-gutter-sm pt-2 sm:pt-gutter-sm border-t border-light-outline-variant">
          <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Panjang Kata:</span>
          <div role="radiogroup" aria-label="Pilih panjang kata" class="grid grid-cols-3 sm:inline-flex flex-wrap items-center gap-1.5 sm:gap-gutter-xs w-full sm:w-auto">
            <button type="button" role="radio" aria-checked="true" data-word-len="all" class="word-len-btn inline-flex items-center justify-center px-2 sm:px-gutter-md py-2 sm:py-gutter-xs min-h-[40px] sm:min-h-[34px] rounded-full bg-light-primary text-light-on-primary transition-colors duration-state-change ease-state-change whitespace-nowrap touch-manipulation">
              <span class="font-label text-label-md" data-design-text-token="label-md">Semua</span>
            </button>
            <button type="button" role="radio" aria-checked="false" data-word-len="short" class="word-len-btn inline-flex items-center justify-center px-2 sm:px-gutter-md py-2 sm:py-gutter-xs min-h-[40px] sm:min-h-[34px] rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low/70 transition-colors duration-state-change ease-state-change whitespace-nowrap touch-manipulation">
              <span class="font-label text-label-md" data-design-text-token="label-md">2 Suku Kata</span>
            </button>
            <button type="button" role="radio" aria-checked="false" data-word-len="medium" class="word-len-btn inline-flex items-center justify-center px-2 sm:px-gutter-md py-2 sm:py-gutter-xs min-h-[40px] sm:min-h-[34px] rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low/70 transition-colors duration-state-change ease-state-change whitespace-nowrap touch-manipulation">
              <span class="font-label text-label-md" data-design-text-token="label-md">3+ Suku Kata</span>
            </button>
          </div>
        </div>

        <!-- Quick Hint Info -->
        <div class="p-3 sm:p-gutter-md rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-gutter-xs">
          <span class="font-label text-label-md text-light-primary" data-design-text-token="label-md">Tips Membaca</span>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
            Baca tiap suku kata dari kiri ke kanan, lalu pilih cara baca romaji yang sesuai. Arti kata akan muncul setelah kamu menjawab.
          </p>
        </div>
      </div>
    </section>

    <!-- Right Column (8 cols, or centered focus when minimized): Area Baca Kata -->
    <section id="word-quiz-panel" aria-labelledby="word-quiz-heading" class="lg:col-span-8 flex flex-col gap-3 sm:gap-gutter-lg p-3.5 sm:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change">
      <div class="flex items-center justify-between gap-2 sm:gap-gutter-sm">
        <div class="flex flex-col gap-0.5 min-w-0">
          <h2 id="word-quiz-heading" class="font-headline text-[18px] leading-[24px] sm:text-headline-md text-light-on-surface" data-design-text-token="headline-md">
            Baca Kata Ini
          </h2>
          <span id="word-pool-summary" class="font-mono text-[11px] sm:text-mono-sm text-light-primary truncate" data-design-text-token="mono-sm">{{ $initialBatch['total'] }} Kata Hiragana • Semua Panjang</span>
        </div>

        <button type="button" data-next-word class="jp-btn inline-flex items-center justify-center gap-1.5 px-3.5 sm:px-gutter-lg py-2 sm:py-gutter-sm min-h-[38px] sm:min-h-[40px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary shrink-0 whitespace-nowrap touch-manipulation">
          <span class="material-symbols-outlined text-[18px] sm:text-title-md" aria-hidden="true">shuffle</span>
          <span class="font-label text-label-md sm:text-label-lg" data-design-text-token="label-lg">Acak<span class="hidden xs:inline"> Kata</span></span>
        </button>
      </div>

      <!-- Word Display Stage -->
      <div id="word-stage" class="relative overflow-hidden py-6 sm:py-gutter-xl px-gutter-md sm:px-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col items-center justify-center text-center gap-gutter-sm min-h-[152px] sm:min-h-[200px] transition-colors duration-state-change ease-state-change">
        <span id="word-display" lang="ja" class="font-display text-[40px] leading-[48px] xs:text-[46px] xs:leading-[56px] sm:text-[54px] sm:leading-[64px] text-light-primary select-none break-keep" data-design-text-token="display-lg">ねこ</span>
        <span id="word-type-badge" class="font-mono text-[11px] sm:text-mono-sm px-3 sm:px-gutter-md py-gutter-xs rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface-variant" data-design-text-token="mono-sm">Hiragana • 2 Suku Kata</span>
        <div id="word-stage-loader" class="hidden absolute inset-0 z-20 bg-light-surface/92 backdrop-blur-[2px] flex items-center justify-center p-4">
          <x-jp-loader size="sm" glyph="あ" label="Menyiapkan kata..." sublabel="言葉を準備中" />
        </div>
        <div class="absolute inset-x-0 bottom-0 h-1 bg-transparent overflow-hidden" aria-hidden="true">
          <div id="word-progress-bar" class="hidden h-full w-full bg-success"></div>
        </div>
      </div>

      <!-- Feedback ABOVE answer buttons so thumbs never block meaning/feedback on mobile -->
      <p id="word-feedback" aria-live="polite" class="font-body text-[13px] leading-[20px] sm:text-body-md text-light-on-surface-variant text-center min-h-[20px] sm:min-h-[24px]" data-design-text-token="body-md">
        Pilih bacaan romaji yang tepat untuk kata di atas!
      </p>

      <!-- Thumb-Friendly 2x2 Answer Grid -->
      <div id="word-options" class="grid grid-cols-2 gap-2.5 sm:gap-gutter-md">
        <button type="button" data-word-choice="neko" class="word-opt-btn jp-opt-btn relative inline-flex items-center justify-center px-gutter-md py-3.5 sm:py-gutter-md min-h-[54px] sm:min-h-[52px] rounded-lg sm:rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:bg-light-surface-container-low hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.97] transition-all duration-state-change ease-state-change touch-manipulation">
          <span class="font-label text-[15px] leading-6 sm:text-label-lg" data-design-text-token="label-lg">neko</span>
        </button>
        <button type="button" data-word-choice="inu" class="word-opt-btn jp-opt-btn relative inline-flex items-center justify-center px-gutter-md py-3.5 sm:py-gutter-md min-h-[54px] sm:min-h-[52px] rounded-lg sm:rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:bg-light-surface-container-low hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.97] transition-all duration-state-change ease-state-change touch-manipulation">
          <span class="font-label text-[15px] leading-6 sm:text-label-lg" data-design-text-token="label-lg">inu</span>
        </button>
        <button type="button" data-word-choice="mizu" class="word-opt-btn jp-opt-btn relative inline-flex items-center justify-center px-gutter-md py-3.5 sm:py-gutter-md min-h-[54px] sm:min-h-[52px] rounded-lg sm:rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:bg-light-surface-container-low hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.97] transition-all duration-state-change ease-state-change touch-manipulation">
          <span class="font-label text-[15px] leading-6 sm:text-label-lg" data-design-text-token="label-lg">mizu</span>
        </button>
        <button type="button" data-word-choice="yama" class="word-opt-btn jp-opt-btn relative inline-flex items-center justify-center px-gutter-md py-3.5 sm:py-gutter-md min-h-[54px] sm:min-h-[52px] rounded-lg sm:rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:bg-light-surface-container-low hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.97] transition-all duration-state-change ease-state-change touch-manipulation">
          <span class="font-label text-[15px] leading-6 sm:text-label-lg" data-design-text-token="label-lg">yama</span>
        </button>
      </div>

      <p class="hidden md:block font-mono text-[11px] text-light-outline text-center">
        Pintasan keyboard: tombol <kbd class="px-1.5 py-0.5 rounded bg-light-surface-container-low border border-light-outline-variant text-light-on-surface-variant">1</kbd>–<kbd class="px-1.5 py-0.5 rounded bg-light-surface-container-low border border-light-outline-variant text-light-on-surface-variant">4</kbd> untuk menjawab • <kbd class="px-1.5 py-0.5 rounded bg-light-surface-container-low border border-light-outline-variant text-light-on-surface-variant">Spasi</kbd> untuk acak kata
      </p>
    </section>

  </div>

  <!-- Compact Collapsible SEO Vocabulary Preview & Guide (keeps 1-screen mobile game uncluttered) -->
  <section aria-labelledby="baca-kata-seo-heading" class="max-w-[1200px] w-full mx-auto px-3 xs:px-gutter-md sm:px-page-margin lg:px-gutter-xl pb-gutter-xl">
    <details class="group rounded-lg border border-light-outline-variant bg-light-surface-container-low/60 px-gutter-md py-3">
      <summary class="list-none cursor-pointer flex items-center justify-between gap-2">
        <h2 id="baca-kata-seo-heading" class="font-title text-[14px] sm:text-title-md text-light-on-surface">
          Panduan &amp; Contoh Kosakata Latihan Baca Kata Dasar
        </h2>
        <span class="material-symbols-outlined text-[20px] text-light-primary group-open:rotate-180 transition-transform shrink-0" aria-hidden="true">expand_more</span>
      </summary>
      <div class="pt-3 mt-3 border-t border-light-outline-variant flex flex-col gap-3 font-body text-body-md text-light-on-surface-variant">
        <p class="text-pretty">
          <strong>Modul Baca Kata Dasar</strong> melatih kelancaran membaca kata bahasa Jepang dalam aksara <strong>Hiragana</strong> maupun <strong>Katakana</strong> dari 2 suku kata hingga 3+ suku kata. Setiap jawaban benar menampilkan arti bahasa Indonesia untuk memperkaya kosakata pemula.
        </p>

        @if (! empty($sampleWords) && count($sampleWords) > 0)
          <ul class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2">
            @foreach ($sampleWords as $sw)
              <li class="px-2.5 py-2 rounded-md border border-light-outline-variant bg-light-surface flex flex-col">
                <span lang="ja" class="font-headline text-title-md text-light-primary">{{ $sw->word }}</span>
                <span class="font-mono text-[11px] text-light-on-surface">{{ $sw->romaji }}</span>
                <span class="font-body text-[12px] text-light-on-surface-variant">{{ $sw->meaning }}</span>
              </li>
            @endforeach
          </ul>
        @endif

        <div class="flex flex-wrap items-center gap-gutter-md pt-1">
          <a href="{{ route('hiragana-katakana.index') }}" class="font-label text-label-md text-light-primary hover:underline">Buka Daftar Lengkap Hiragana &amp; Katakana →</a>
          <a href="{{ route('hiragana-katakana.mengingat') }}" class="font-label text-label-md text-light-primary hover:underline">Ulangi Hafalan di Modul Mengingat →</a>
        </div>
      </div>
    </details>
  </section>

  <script type="application/json" id="baca-kata-initial-batch">@json($initialBatch)</script>
@endsection
