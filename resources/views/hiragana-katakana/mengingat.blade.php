@extends('layouts.app')

@section('page_id', 'hiragana-katakana-mengingat')
@section('title', 'Latihan Mengingat Hiragana & Katakana Acak per Baris — Nihongo Drill')
@section('meta_description', 'Latihan kuis acak 46 huruf Hiragana & Katakana per baris (a, Ka, Sa, Ta hingga Wa/N). Pilih aksara Hiragana, Katakana, atau campur untuk hafalan cepat.')
@section('meta_keywords', 'latihan mengingat hiragana, latihan katakana acak, kuis hiragana katakana, hafalan huruf jepang per baris, tes romaji hiragana katakana')
@section('canonical', route('hiragana-katakana.mengingat'))

@push('structured_data')
  <script type="application/ld+json">
    {!! json_encode([
      '@context' => 'https://schema.org',
      '@graph' => [
        [
          '@type' => 'BreadcrumbList',
          '@id' => route('hiragana-katakana.mengingat') . '#breadcrumb',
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
              'name' => 'Modul Mengingat',
              'item' => route('hiragana-katakana.mengingat'),
            ],
          ],
        ],
        [
          '@type' => 'LearningResource',
          '@id' => route('hiragana-katakana.mengingat') . '#resource',
          'name' => 'Modul Mengingat Hiragana & Katakana — Nihongo Drill',
          'description' => 'Latihan acak pilihan ganda romaji untuk mengingat huruf Hiragana dan Katakana per baris (a, Ka, Sa, Ta, Na, Ha, Ma, Ya, Ra, Wa/N).',
          'url' => route('hiragana-katakana.mengingat'),
          'learningResourceType' => 'Quiz',
          'educationalLevel' => 'Pemula',
          'inLanguage' => ['id', 'ja'],
          'provider' => ['@id' => url('/') . '#organization'],
        ],
        [
          '@type' => 'FAQPage',
          '@id' => route('hiragana-katakana.mengingat') . '#faq',
          'mainEntity' => [
            [
              '@type' => 'Question',
              'name' => 'Bagaimana cara berlatih mengingat Hiragana & Katakana per baris?',
              'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Buka panel Pilih Baris & Aksara, centang 2 hingga 4 baris yang ingin dilatih (misalnya a, Ka, Sa, Ta), pilih aksara Hiragana, Katakana, atau Campur, lalu tebak bacaan romaji tiap huruf yang muncul acak.',
              ],
            ],
            [
              '@type' => 'Question',
              'name' => 'Apa langkah selanjutnya setelah hafal 46 huruf Hiragana dan Katakana?',
              'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Setelah lancar mengenali huruf satu per satu, lanjutkan ke Modul Baca Kata Dasar untuk melatih kecepatan membaca gabungan beberapa suku kata menjadi kata utuh.',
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

@php
  $defaultSelected = ['a', 'ka', 'sa', 'ta'];
@endphp

@section('content')
  <!-- Compact Ergonomic Title & Score Band -->
  <section aria-labelledby="page-heading" class="border-b border-light-outline-variant bg-jp-seigaiha">
    <div class="max-w-[1200px] mx-auto px-gutter-md sm:px-page-margin lg:px-gutter-xl py-2.5 sm:py-gutter-lg flex flex-wrap items-center justify-between gap-2 sm:gap-gutter-md">
      <div class="flex items-center gap-2.5 sm:gap-gutter-md min-w-0">
        <span class="jp-hanko inline-flex items-center justify-center w-9 h-9 sm:w-12 sm:h-12 rounded-full bg-light-primary text-light-on-primary shrink-0" aria-hidden="true">
          <span class="material-symbols-outlined text-[20px] sm:text-title-lg">psychology</span>
        </span>
        <div class="flex flex-col gap-0.5 sm:gap-gutter-xs min-w-0">
          <h1 id="page-heading" class="font-display text-[18px] leading-[24px] sm:text-headline-lg-mobile md:text-headline-lg text-light-on-surface truncate" data-design-text-token="headline-lg">
            Modul Mengingat
          </h1>
          <p class="hidden sm:block font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
            Centang baris huruf yang ingin diingat, lalu acak soalnya secara khusus.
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

  <!-- Focused Practice Workspace (Mobile: Game Front-and-Center, Desktop: 2-Column Split) -->
  <div id="mengingat-workspace" data-correct-sound="{{ asset('sounds/correct.mp3') }}" data-wrong-sound="{{ asset('sounds/wrong.mp3') }}" class="max-w-[1200px] w-full mx-auto px-3 xs:px-gutter-md sm:px-page-margin lg:px-gutter-xl py-3 sm:py-gutter-lg lg:py-gutter-xl grid grid-cols-1 lg:grid-cols-12 items-start gap-3 sm:gap-gutter-lg lg:gap-gutter-xl">

    <!-- Filter Panel (Default minimized on mobile/tablet so game fits in 1 screen; expanded on desktop) -->
    <section id="filter-panel" aria-labelledby="filter-heading" class="lg:col-span-5 flex flex-col gap-3 sm:gap-gutter-md lg:gap-gutter-lg px-3.5 py-2.5 sm:p-gutter-md lg:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change">
      <div class="flex items-center justify-between gap-2 sm:gap-gutter-sm">
        <div class="flex flex-col gap-0.5 min-w-0">
          <h2 id="filter-heading" class="font-headline text-[15px] leading-[22px] sm:text-title-lg lg:text-headline-md text-light-on-surface truncate" data-design-text-token="headline-md">
            Pilih Baris &amp; Aksara
          </h2>
          <p id="filter-subtitle" class="hidden lg:block font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
            Hanya baris yang dicentang akan masuk ke acakan.
          </p>
          <p id="filter-compact-summary" class="lg:hidden font-mono text-[11px] sm:text-mono-sm text-light-primary truncate" data-design-text-token="mono-sm">
            Hiragana • 4 Baris (a, Ka, Sa, Ta)
          </p>
        </div>

        <button
          type="button"
          data-toggle-filter
          aria-expanded="false"
          aria-controls="filter-body"
          title="Sembunyikan atau tampilkan pengaturan huruf dan aksara"
          class="inline-flex items-center justify-center gap-1 px-3 py-1.5 min-h-[36px] sm:min-h-[38px] rounded-full border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant hover:border-light-primary hover:text-light-primary active:scale-[0.98] transition-all duration-state-change ease-state-change shrink-0 whitespace-nowrap touch-manipulation"
        >
          <span id="filter-toggle-label" class="font-label text-label-md" data-design-text-token="label-md">Atur</span>
          <span id="filter-toggle-icon" class="material-symbols-outlined text-[18px] rotate-180 lg:rotate-0 transition-transform duration-state-change ease-state-change" aria-hidden="true">expand_less</span>
        </button>
      </div>

      <div id="filter-body" class="hidden lg:flex flex-col gap-3 sm:gap-gutter-md pt-1 lg:pt-0">

        <!-- Category Tabs: Dasar / Dakuten & Handakuten / Yoon -->
        <div role="tablist" aria-label="Kategori huruf" class="grid grid-cols-3 gap-1 p-1 rounded-full bg-light-surface-container-low border border-light-outline-variant">
          <button
            type="button"
            role="tab"
            data-kana-group-tab="basic"
            aria-selected="true"
            class="kana-group-tab inline-flex items-center justify-center gap-1 px-2 py-1.5 min-h-[36px] rounded-full bg-light-primary text-light-on-primary font-label text-[12px] transition-colors touch-manipulation"
          >
            <span>Dasar</span>
            <span id="group-count-basic" class="font-mono text-[10px] opacity-90">(4)</span>
          </button>
          <button
            type="button"
            role="tab"
            data-kana-group-tab="dakuten"
            aria-selected="false"
            class="kana-group-tab inline-flex items-center justify-center gap-1 px-2 py-1.5 min-h-[36px] rounded-full text-light-on-surface-variant hover:text-light-primary font-label text-[12px] transition-colors touch-manipulation"
          >
            <span>Dakuten</span>
            <span id="group-count-dakuten" class="font-mono text-[10px] opacity-80">(0)</span>
          </button>
          <button
            type="button"
            role="tab"
            data-kana-group-tab="yoon"
            aria-selected="false"
            class="kana-group-tab inline-flex items-center justify-center gap-1 px-2 py-1.5 min-h-[36px] rounded-full text-light-on-surface-variant hover:text-light-primary font-label text-[12px] transition-colors touch-manipulation"
          >
            <span>Yoon</span>
            <span id="group-count-yoon" class="font-mono text-[10px] opacity-80">(0)</span>
          </button>
        </div>

        <!-- Per-Group & Global Quick Actions -->
        <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-light-outline-variant">
          <div class="flex items-center gap-3">
            <button type="button" data-select-active-group="all" class="font-label text-label-md text-light-primary hover:underline py-0.5 touch-manipulation">Pilih Grup Ini</button>
            <button type="button" data-select-active-group="none" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary py-0.5 touch-manipulation">Kosongkan</button>
          </div>
          <div class="flex items-center gap-2.5 text-[11px] font-mono">
            <button type="button" data-select-rows="all" class="text-light-on-surface-variant hover:text-light-primary hover:underline py-0.5 touch-manipulation">Semua (26)</button>
            <span class="text-light-outline-variant" aria-hidden="true">|</span>
            <button type="button" data-select-rows="none" class="text-light-on-surface-variant hover:text-light-error py-0.5 touch-manipulation">Reset</button>
          </div>
        </div>

        <!-- Group Panel 1: Huruf Dasar (Gojuon) -->
        <div data-kana-group-panel="basic" class="grid grid-cols-2 sm:grid-cols-5 lg:grid-cols-2 gap-2 sm:gap-gutter-sm">
          @foreach ($kanaRows as $row)
            @php
              $isChecked = in_array($row['id'], $defaultSelected, true);
              $preview = $row['items'][0]['h'] . '・' . $row['items'][0]['k'];
            @endphp
            <label class="flex items-center gap-2 sm:gap-gutter-sm px-2.5 sm:px-gutter-sm py-2 sm:py-gutter-sm min-h-[42px] sm:min-h-[40px] rounded border border-light-outline-variant bg-light-surface hover:border-light-primary has-[:checked]:border-light-primary has-[:checked]:bg-light-surface-container-low cursor-pointer transition-colors duration-state-change ease-state-change touch-manipulation">
              <input
                type="checkbox"
                value="{{ $row['id'] }}"
                data-row-checkbox="{{ $row['id'] }}"
                data-row-group="basic"
                @checked($isChecked)
                class="rounded-sm border-light-outline text-light-primary focus:ring-light-primary shrink-0"
              >
              <span class="font-label text-label-md text-light-on-surface truncate" data-design-text-token="label-md">{{ $row['label'] }}</span>
              <span lang="ja" class="font-mono text-[11px] sm:text-mono-sm text-light-on-surface-variant ml-auto shrink-0 sm:hidden lg:inline" data-design-text-token="mono-sm">{{ $preview }}</span>
            </label>
          @endforeach
        </div>

        <!-- Group Panel 2: Dakuten & Handakuten (Ga, Za, Da, Ba, Pa) -->
        <div data-kana-group-panel="dakuten" class="hidden grid grid-cols-2 sm:grid-cols-5 lg:grid-cols-2 gap-2 sm:gap-gutter-sm">
          @foreach ($dakutenRows as $row)
            @php
              $preview = $row['items'][0]['h'] . '・' . $row['items'][0]['k'];
            @endphp
            <label class="flex items-center gap-2 sm:gap-gutter-sm px-2.5 sm:px-gutter-sm py-2 sm:py-gutter-sm min-h-[42px] sm:min-h-[40px] rounded border border-light-outline-variant bg-light-surface hover:border-light-primary has-[:checked]:border-light-primary has-[:checked]:bg-light-surface-container-low cursor-pointer transition-colors duration-state-change ease-state-change touch-manipulation">
              <input
                type="checkbox"
                value="{{ $row['id'] }}"
                data-row-checkbox="{{ $row['id'] }}"
                data-row-group="dakuten"
                class="rounded-sm border-light-outline text-light-primary focus:ring-light-primary shrink-0"
              >
              <span class="font-label text-label-md text-light-on-surface truncate" data-design-text-token="label-md">{{ $row['label'] }}</span>
              <span lang="ja" class="font-mono text-[11px] sm:text-mono-sm text-light-on-surface-variant ml-auto shrink-0 sm:hidden lg:inline" data-design-text-token="mono-sm">{{ $preview }}</span>
            </label>
          @endforeach
        </div>

        <!-- Group Panel 3: Yoon / Bunyi Gabungan (Kya..Pya) -->
        <div data-kana-group-panel="yoon" class="hidden grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-2 gap-2 sm:gap-gutter-sm">
          @foreach ($yoonRows as $row)
            @php
              $preview = $row['items'][0]['h'];
            @endphp
            <label class="flex items-center gap-2 sm:gap-gutter-sm px-2.5 sm:px-gutter-sm py-2 sm:py-gutter-sm min-h-[42px] sm:min-h-[40px] rounded border border-light-outline-variant bg-light-surface hover:border-light-primary has-[:checked]:border-light-primary has-[:checked]:bg-light-surface-container-low cursor-pointer transition-colors duration-state-change ease-state-change touch-manipulation">
              <input
                type="checkbox"
                value="{{ $row['id'] }}"
                data-row-checkbox="{{ $row['id'] }}"
                data-row-group="yoon"
                class="rounded-sm border-light-outline text-light-primary focus:ring-light-primary shrink-0"
              >
              <span class="font-label text-label-md text-light-on-surface truncate" data-design-text-token="label-md">{{ $row['label'] }}</span>
              <span lang="ja" class="font-mono text-[11px] sm:text-mono-sm text-light-on-surface-variant ml-auto shrink-0 sm:hidden lg:inline" data-design-text-token="mono-sm">{{ $preview }}</span>
            </label>
          @endforeach
        </div>

        <!-- Script choice for Mengingat -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 sm:gap-gutter-sm pt-3 sm:pt-gutter-md border-t border-light-outline-variant">
          <span class="font-label text-label-md text-light-on-surface shrink-0" data-design-text-token="label-md">Aksara Soal:</span>
          <div role="radiogroup" aria-label="Pilih aksara soal" class="grid grid-cols-3 sm:inline-flex items-center gap-1.5 sm:gap-gutter-xs w-full sm:w-auto">
            <button type="button" role="radio" aria-checked="true" data-quiz-script="hiragana" class="quiz-script-btn inline-flex items-center justify-center px-2 sm:px-gutter-md py-2 sm:py-gutter-xs min-h-[40px] sm:min-h-[34px] rounded-full bg-light-primary text-light-on-primary transition-colors duration-state-change ease-state-change whitespace-nowrap touch-manipulation">
              <span class="font-label text-label-md" data-design-text-token="label-md">あ Hiragana</span>
            </button>
            <button type="button" role="radio" aria-checked="false" data-quiz-script="katakana" class="quiz-script-btn inline-flex items-center justify-center px-2 sm:px-gutter-md py-2 sm:py-gutter-xs min-h-[40px] sm:min-h-[34px] rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low/70 transition-colors duration-state-change ease-state-change whitespace-nowrap touch-manipulation">
              <span class="font-label text-label-md" data-design-text-token="label-md">ア Katakana</span>
            </button>
            <button type="button" role="radio" aria-checked="false" data-quiz-script="both" class="quiz-script-btn inline-flex items-center justify-center px-2 sm:px-gutter-md py-2 sm:py-gutter-xs min-h-[40px] sm:min-h-[34px] rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low/70 transition-colors duration-state-change ease-state-change whitespace-nowrap touch-manipulation">
              <span class="font-label text-label-md" data-design-text-token="label-md">Campur</span>
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- Quiz Game Panel (Ergonomic thumb-friendly layout on mobile; 7-col or centered focus on desktop) -->
    <section id="quiz-panel" aria-labelledby="quiz-heading" class="lg:col-span-7 flex flex-col gap-3 sm:gap-gutter-lg p-3.5 sm:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change">
      <div class="flex items-center justify-between gap-2 sm:gap-gutter-sm">
        <div class="flex flex-col gap-0.5 min-w-0">
          <h2 id="quiz-heading" class="font-headline text-[18px] leading-[24px] sm:text-headline-md text-light-on-surface" data-design-text-token="headline-md">
            Latihan Acak
          </h2>
          <span id="pool-summary" class="font-mono text-[11px] sm:text-mono-sm text-light-primary truncate" data-design-text-token="mono-sm">20 Huruf • Baris: a, Ka, Sa, Ta</span>
        </div>

        <button type="button" data-next-question class="jp-btn inline-flex items-center justify-center gap-1.5 px-3.5 sm:px-gutter-lg py-2 sm:py-gutter-sm min-h-[38px] sm:min-h-[40px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary shrink-0 whitespace-nowrap touch-manipulation">
          <span class="material-symbols-outlined text-[18px] sm:text-title-md" aria-hidden="true">shuffle</span>
          <span class="font-label text-label-md sm:text-label-lg" data-design-text-token="label-lg">Acak<span class="hidden xs:inline"> Soal</span></span>
        </button>
      </div>

      <!-- Kana Display Stage -->
      <div id="quiz-stage" class="relative overflow-hidden py-6 sm:py-gutter-xl px-gutter-md sm:px-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col items-center justify-center text-center gap-gutter-sm min-h-[152px] sm:min-h-[200px] transition-colors duration-state-change ease-state-change">
        <span id="quiz-char" lang="ja" class="font-display text-[64px] leading-[72px] sm:text-[72px] sm:leading-[80px] text-light-primary select-none" data-design-text-token="display-lg">あ</span>
        <div class="absolute inset-x-0 bottom-0 h-1 bg-transparent overflow-hidden" aria-hidden="true">
          <div id="quiz-progress-bar" class="hidden h-full w-full bg-success"></div>
        </div>
      </div>

      <!-- Feedback positioned ABOVE answer buttons so mobile thumbs never block it -->
      <p id="quiz-feedback" aria-live="polite" class="font-body text-[13px] leading-[20px] sm:text-body-md text-light-on-surface-variant text-center min-h-[20px] sm:min-h-[24px]" data-design-text-token="body-md">
        Pilih bacaan romaji yang tepat!
      </p>

      <!-- Large Thumb-Friendly Answer Grid -->
      <div id="quiz-options" class="grid grid-cols-2 gap-2.5 sm:gap-gutter-md">
        <button type="button" data-option-choice="a" class="shuffle-opt-btn jp-opt-btn relative inline-flex items-center justify-center px-gutter-md py-3.5 sm:py-gutter-md min-h-[54px] sm:min-h-[52px] rounded-lg sm:rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:bg-light-surface-container-low hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.97] transition-all duration-state-change ease-state-change touch-manipulation">
          <span class="font-label text-[16px] leading-6 sm:text-label-lg" data-design-text-token="label-lg">a</span>
        </button>
        <button type="button" data-option-choice="ka" class="shuffle-opt-btn jp-opt-btn relative inline-flex items-center justify-center px-gutter-md py-3.5 sm:py-gutter-md min-h-[54px] sm:min-h-[52px] rounded-lg sm:rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:bg-light-surface-container-low hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.97] transition-all duration-state-change ease-state-change touch-manipulation">
          <span class="font-label text-[16px] leading-6 sm:text-label-lg" data-design-text-token="label-lg">ka</span>
        </button>
        <button type="button" data-option-choice="sa" class="shuffle-opt-btn jp-opt-btn relative inline-flex items-center justify-center px-gutter-md py-3.5 sm:py-gutter-md min-h-[54px] sm:min-h-[52px] rounded-lg sm:rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:bg-light-surface-container-low hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.97] transition-all duration-state-change ease-state-change touch-manipulation">
          <span class="font-label text-[16px] leading-6 sm:text-label-lg" data-design-text-token="label-lg">sa</span>
        </button>
        <button type="button" data-option-choice="ta" class="shuffle-opt-btn jp-opt-btn relative inline-flex items-center justify-center px-gutter-md py-3.5 sm:py-gutter-md min-h-[54px] sm:min-h-[52px] rounded-lg sm:rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:bg-light-surface-container-low hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.97] transition-all duration-state-change ease-state-change touch-manipulation">
          <span class="font-label text-[16px] leading-6 sm:text-label-lg" data-design-text-token="label-lg">ta</span>
        </button>
      </div>

      <p class="hidden md:block font-mono text-[11px] text-light-outline text-center">
        Pintasan keyboard: tombol <kbd class="px-1.5 py-0.5 rounded bg-light-surface-container-low border border-light-outline-variant text-light-on-surface-variant">1</kbd>–<kbd class="px-1.5 py-0.5 rounded bg-light-surface-container-low border border-light-outline-variant text-light-on-surface-variant">4</kbd> untuk menjawab • <kbd class="px-1.5 py-0.5 rounded bg-light-surface-container-low border border-light-outline-variant text-light-on-surface-variant">Spasi</kbd> untuk acak soal
      </p>
    </section>

  </div>

  <!-- Compact Collapsible SEO Guide & Internal Links (does not disturb 1-screen mobile game) -->
  <section aria-labelledby="mengingat-seo-heading" class="max-w-[1200px] w-full mx-auto px-3 xs:px-gutter-md sm:px-page-margin lg:px-gutter-xl pb-gutter-xl">
    <details class="group rounded-lg border border-light-outline-variant bg-light-surface-container-low/60 px-gutter-md py-3">
      <summary class="list-none cursor-pointer flex items-center justify-between gap-2">
        <h2 id="mengingat-seo-heading" class="font-title text-[14px] sm:text-title-md text-light-on-surface">
          Panduan Latihan Mengingat Hiragana &amp; Katakana
        </h2>
        <span class="material-symbols-outlined text-[20px] text-light-primary group-open:rotate-180 transition-transform shrink-0" aria-hidden="true">expand_more</span>
      </summary>
      <div class="pt-3 mt-3 border-t border-light-outline-variant flex flex-col gap-3 font-body text-body-md text-light-on-surface-variant">
        <p class="text-pretty">
          <strong>Modul Mengingat</strong> membantu Anda menghafal 46 huruf <strong>Hiragana</strong> dan 46 huruf <strong>Katakana</strong> secara bertahap lewat kuis acak per baris (<span class="font-mono">a, Ka, Sa, Ta, Na, Ha, Ma, Ya, Ra, Wa/N</span>). Centang beberapa baris terlebih dahulu hingga mencapai streak beruntun tanpa salah, lalu tambahkan baris berikutnya secara bertahap.
        </p>
        <div class="flex flex-wrap items-center gap-gutter-md pt-1">
          <a href="{{ route('hiragana-katakana.index') }}" class="font-label text-label-md text-light-primary hover:underline">Lihat Daftar Lengkap 46 Huruf →</a>
          <a href="{{ route('hiragana-katakana.baca-kata') }}" class="font-label text-label-md text-light-primary hover:underline">Lanjut ke Modul Baca Kata Dasar →</a>
        </div>
      </div>
    </details>
  </section>
@endsection
