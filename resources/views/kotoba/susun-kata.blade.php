@extends('layouts.app')

@section('page_id', 'kotoba-susun-kata')
@section('title', 'Latihan Menyusun Kata & Kalimat Bahasa Jepang (SSW) — Nihongo Drill')
@section('meta_description', 'Latihan interaktif menyusun huruf Kana menjadi kosakata Jepang (Kotoba) dan menyusun frasa menjadi kalimat kerja SSW lengkap dengan audio penutur Neural alami.')
@section('meta_keywords', 'latihan menyusun kata bahasa jepang, susun kalimat jepang, susun kana kotoba, latihan kotoba ssw, tokutei ginou, nihongo drill')
@section('canonical', route('kotoba.susun-kata'))

@push('structured_data')
  <script type="application/ld+json">
    {!! json_encode([
      '@context' => 'https://schema.org',
      '@graph' => [
        [
          '@type' => 'BreadcrumbList',
          '@id' => route('kotoba.susun-kata') . '#breadcrumb',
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
              'name' => 'Latihan Menyusun Kata',
              'item' => route('kotoba.susun-kata'),
            ],
          ],
        ],
        [
          '@type' => 'LearningResource',
          '@id' => route('kotoba.susun-kata') . '#resource',
          'name' => 'Latihan Menyusun Kata & Kalimat Jepang — Nihongo Drill',
          'description' => 'Latihan interaktif menyusun kepingan mora Kana menjadi kosakata Jepang dan menyusun potongan frasa menjadi kalimat bahasa Jepang yang tepat sesuai bidang SSW.',
          'url' => route('kotoba.susun-kata'),
          'learningResourceType' => 'Exercise',
          'educationalLevel' => 'SSW / Tokutei Ginou',
          'inLanguage' => ['id', 'ja'],
          'provider' => ['@id' => url('/') . '#organization'],
        ],
        [
          '@type' => 'FAQPage',
          '@id' => route('kotoba.susun-kata') . '#faq',
          'mainEntity' => [
            [
              '@type' => 'Question',
              'name' => 'Apa perbedaan mode Susun Kata dan Susun Kalimat?',
              'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Mode Susun Kata melatih menyusun kepingan huruf Kana (mora) dari arti bahasa Indonesia menjadi kosakata Jepang yang tepat, sedangkan mode Susun Kalimat melatih menyusun potongan frasa menjadi kalimat bahasa Jepang yang utuh.',
              ],
            ],
            [
              '@type' => 'Question',
              'name' => 'Apakah tersedia tingkat kesulitan dan keping pengecoh?',
              'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Ya, tersedia level Mudah (tanpa pengecoh), Menengah (+2 keping pengecoh), dan Sulit (+3 keping pengecoh tanpa petunjuk Kanji sebelum dijawab).',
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
      'kana' => 'Susun Kata (Kana)',
      'kalimat' => 'Susun Kalimat',
    ];
    $diffLabels = [
      'easy' => 'Mudah',
      'medium' => 'Menengah',
      'hard' => 'Sulit',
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
        <span class="text-light-primary" aria-current="page">Menyusun Kata</span>
      </nav>

      <div class="flex flex-wrap items-center justify-between gap-2 sm:gap-gutter-md">
        <div class="flex items-center gap-2.5 sm:gap-gutter-md min-w-0">
          <span class="jp-hanko inline-flex items-center justify-center w-9 h-9 sm:w-12 sm:h-12 rounded-full bg-light-primary text-light-on-primary shrink-0" aria-hidden="true">
            <span class="material-symbols-outlined text-[20px] sm:text-title-lg">extension</span>
          </span>
          <div class="flex flex-col gap-0.5 sm:gap-gutter-xs min-w-0">
            <h1 id="page-heading" class="font-display text-[17px] leading-[22px] xs:text-[18px] xs:leading-[24px] sm:text-headline-lg-mobile md:text-headline-lg text-light-on-surface truncate" data-design-text-token="headline-lg">
              Latihan Menyusun Kata
            </h1>
            <p class="hidden sm:block font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
              Rangkai kepingan huruf Kana menjadi kosakata Jepang atau susun frasa menjadi kalimat kerja SSW yang tepat.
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

  <!-- Focused Word-Arranging Workspace -->
  <div
    id="kotoba-susun-workspace"
    data-batch-url="{{ route('kotoba.susun-kata.batch') }}"
    data-correct-sound="{{ asset('sounds/correct.mp3') }}"
    data-wrong-sound="{{ asset('sounds/wrong.mp3') }}"
    data-initial-cat="{{ $category }}"
    data-initial-mode="{{ $mode }}"
    data-initial-difficulty="{{ $difficulty }}"
    class="max-w-[1200px] w-full mx-auto px-3 xs:px-gutter-md sm:px-page-margin lg:px-gutter-xl py-3 sm:py-gutter-lg lg:py-gutter-xl grid grid-cols-1 lg:grid-cols-12 items-start gap-3 sm:gap-gutter-lg lg:gap-gutter-xl"
  >

    <!-- Left Settings Panel (Auto-minimized < 1024px) -->
    <section id="susun-filter-panel" aria-labelledby="susun-filter-heading" class="lg:col-span-4 flex flex-col gap-3 sm:gap-gutter-md px-3.5 py-2.5 sm:p-gutter-md lg:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change">
      <div class="flex items-center justify-between gap-2 sm:gap-gutter-sm">
        <div class="flex flex-col gap-0.5 min-w-0">
          <h2 id="susun-filter-heading" class="font-headline text-[15px] leading-[22px] sm:text-title-lg lg:text-headline-md text-light-on-surface truncate" data-design-text-token="headline-md">
            Pengaturan Latihan
          </h2>
          <p id="susun-filter-subtitle" class="hidden lg:block font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
            Pilih mode susun, tingkat kesulitan, dan bidang SSW.
          </p>
          <p id="susun-filter-compact-summary" class="lg:hidden font-mono text-[11px] sm:text-mono-sm text-light-primary truncate" data-design-text-token="mono-sm">
            {{ $modeLabels[$mode] }} • {{ $diffLabels[$difficulty] }} • {{ $catLabels[$category] ?? 'Semua SSW' }}
          </p>
        </div>

        <button
          type="button"
          data-toggle-susun-filter
          aria-expanded="false"
          aria-controls="susun-filter-body"
          title="Sembunyikan atau tampilkan pengaturan latihan"
          class="inline-flex items-center justify-center gap-1 px-3 py-1.5 min-h-[36px] sm:min-h-[38px] rounded-full border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant hover:border-light-primary hover:text-light-primary active:scale-[0.98] transition-all duration-state-change ease-state-change shrink-0 whitespace-nowrap touch-manipulation"
        >
          <span id="susun-filter-toggle-label" class="font-label text-label-md" data-design-text-token="label-md">Atur</span>
          <span id="susun-filter-toggle-icon" class="material-symbols-outlined text-[18px] rotate-180 lg:rotate-0 transition-transform duration-state-change ease-state-change" aria-hidden="true">expand_less</span>
        </button>
      </div>

      <div id="susun-filter-body" class="hidden lg:flex flex-col gap-3 sm:gap-gutter-md pt-1 lg:pt-0">
        <!-- 1. Puzzle Mode -->
        <div class="flex flex-col gap-2 pt-2 border-t border-light-outline-variant">
          <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Mode Susun:</span>
          <div role="radiogroup" aria-label="Pilih mode menyusun" class="grid grid-cols-2 gap-1.5">
            @foreach ($modeLabels as $modeKey => $modeText)
              @php $isSel = $modeKey === $mode; @endphp
              <button
                type="button"
                role="radio"
                aria-checked="{{ $isSel ? 'true' : 'false' }}"
                data-susun-mode="{{ $modeKey }}"
                class="susun-mode-btn inline-flex items-center justify-center gap-1.5 px-2.5 py-2 min-h-[40px] rounded-xl border transition-all duration-state-change ease-state-change text-center leading-tight touch-manipulation {{ $isSel ? 'bg-light-primary text-light-on-primary border-light-primary shadow-sm' : 'bg-light-surface border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low/70' }}"
              >
                <span class="material-symbols-outlined text-[16px] shrink-0" aria-hidden="true">{{ $modeKey === 'kalimat' ? 'format_align_left' : 'spellcheck' }}</span>
                <span class="font-label text-[12px]">{{ $modeText }}</span>
              </button>
            @endforeach
          </div>
        </div>

        <!-- 2. Difficulty -->
        <div class="flex flex-col gap-2 pt-2 border-t border-light-outline-variant">
          <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Tingkat Kesulitan:</span>
          <div role="radiogroup" aria-label="Pilih tingkat kesulitan" class="grid grid-cols-3 gap-1.5">
            @foreach ($diffLabels as $diffKey => $diffText)
              @php $isSel = $diffKey === $difficulty; @endphp
              <button
                type="button"
                role="radio"
                aria-checked="{{ $isSel ? 'true' : 'false' }}"
                data-susun-diff="{{ $diffKey }}"
                class="susun-diff-btn inline-flex items-center justify-center px-2 py-2 min-h-[38px] rounded-xl border transition-all duration-state-change ease-state-change text-center leading-tight touch-manipulation {{ $isSel ? 'bg-light-primary text-light-on-primary border-light-primary shadow-sm' : 'bg-light-surface border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low/70' }}"
              >
                <span class="font-label text-[12px]">{{ $diffText }}</span>
              </button>
            @endforeach
          </div>
          <p id="susun-diff-hint" class="font-body text-[11.5px] leading-4 text-light-on-surface-variant">
            @if ($mode === 'kalimat')
              @if ($difficulty === 'easy')
                Kalimat pendek (≤16 huruf, 3–4 keping) • petunjuk kata fokus aktif.
              @elseif ($difficulty === 'hard')
                Kalimat panjang &amp; kompleks (27+ huruf, 5–8 keping) • tanpa petunjuk kata fokus.
              @else
                Kalimat menengah (17–26 huruf, 4–6 keping) • petunjuk kata fokus aktif.
              @endif
            @else
              @if ($difficulty === 'easy')
                2–3 mora pendek • tanpa keping pengecoh • petunjuk Kanji aktif.
              @elseif ($difficulty === 'hard')
                6–9 mora panjang • +3 pengecoh mirip bunyi • tanpa petunjuk Kanji.
              @else
                4–5 mora menengah • +2 keping pengecoh • petunjuk Kanji aktif.
              @endif
            @endif
          </p>
        </div>

        <!-- 3. SSW Category -->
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
                data-susun-cat="{{ $catKey }}"
                class="susun-cat-btn {{ $isAll ? 'sm:col-span-3 lg:col-span-1 ' : '' }}inline-flex items-center justify-between gap-1.5 px-2.5 py-2 min-h-[40px] rounded-xl border transition-all duration-state-change ease-state-change touch-manipulation {{ $isSel ? 'bg-light-primary text-light-on-primary border-light-primary shadow-sm' : 'bg-light-surface border-light-outline-variant text-light-on-surface hover:border-light-primary hover:bg-light-surface-container-low/70' }}"
              >
                <span class="inline-flex items-center gap-1.5 min-w-0">
                  <span class="susun-cat-icon material-symbols-outlined text-[16px] shrink-0 {{ $isSel ? 'text-white' : 'text-light-primary' }}" aria-hidden="true">{{ $catIcons[$catKey] ?? 'category' }}</span>
                  <span class="font-label text-[12px] leading-tight truncate">{{ $catText }}</span>
                </span>
                <span class="susun-cat-count font-mono text-[10px] px-1.5 py-0.5 rounded-full shrink-0 {{ $isSel ? 'bg-white/20 text-white' : 'bg-light-surface-container-low text-light-on-surface-variant' }}">{{ number_format($cnt, 0, ',', '.') }}</span>
              </button>
            @endforeach
          </div>
        </div>

        <!-- 4. Voice Speed Toggle -->
        <div class="flex items-center justify-between gap-2 pt-2.5 border-t border-light-outline-variant">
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
    </section>

    <!-- Right Puzzle Area -->
    <section id="susun-quiz-panel" aria-labelledby="susun-quiz-heading" class="lg:col-span-8 flex flex-col gap-3.5 sm:gap-gutter-lg p-3.5 sm:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change">
      <div class="flex items-center justify-between gap-2 sm:gap-gutter-sm">
        <div class="flex flex-col gap-0.5 min-w-0">
          <h2 id="susun-quiz-heading" class="font-headline text-[18px] leading-[24px] sm:text-headline-md text-light-on-surface" data-design-text-token="headline-md">
            {{ $mode === 'kalimat' ? 'Susun Frasa Menjadi Kalimat' : 'Susun Huruf Kana Menjadi Kata' }}
          </h2>
          <span id="susun-pool-summary" class="font-mono text-[11px] sm:text-mono-sm text-light-primary truncate" data-design-text-token="mono-sm">
            {{ number_format($initialBatch['total'], 0, ',', '.') }} Kosakata • {{ $catLabels[$category] ?? 'Semua SSW' }} • {{ $diffLabels[$difficulty] }}
          </span>
        </div>

        <button type="button" data-next-susun class="jp-btn inline-flex items-center justify-center gap-1.5 px-3.5 sm:px-gutter-lg py-2 sm:py-gutter-sm min-h-[38px] sm:min-h-[40px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary shrink-0 whitespace-nowrap touch-manipulation">
          <span class="material-symbols-outlined text-[18px] sm:text-title-md" aria-hidden="true">shuffle</span>
          <span class="font-label text-label-md sm:text-label-lg" data-design-text-token="label-lg">Acak<span class="hidden xs:inline"> Soal</span></span>
        </button>
      </div>

      <!-- Prompt Stage -->
      <div id="susun-stage" class="relative overflow-hidden py-5 sm:py-gutter-lg px-3.5 sm:px-gutter-lg rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-col items-center justify-center text-center gap-2 sm:gap-2.5 min-h-[156px] sm:min-h-[196px] transition-colors duration-state-change ease-state-change">
        <button
          type="button"
          id="susun-speak-current"
          data-speak-current
          title="Dengarkan pengucapan bahasa Jepang (suara natural)"
          aria-label="Dengarkan pengucapan soal ini"
          class="absolute top-2.5 right-2.5 z-10 inline-flex items-center justify-center w-9 h-9 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:border-light-primary hover:text-light-primary active:scale-[0.95] transition-all touch-manipulation"
        >
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">volume_up</span>
        </button>

        <div class="flex items-center justify-center gap-1.5 flex-wrap pr-8 pl-8">
          <span id="susun-meta-badge" class="font-mono text-[11px] px-2.5 py-0.5 rounded-full bg-light-surface border border-light-outline-variant text-light-primary">
            {{ $firstItem ? $firstItem['catLabel'] : 'Harian' }}
          </span>
          <span id="susun-prompt-hint" lang="ja" class="{{ $difficulty === 'hard' ? 'hidden ' : '' }}font-mono text-[11px] px-2.5 py-0.5 rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface-variant">
            @if ($firstItem)
              {{ $mode === 'kalimat' ? ($firstItem['word'] . ' • ' . $firstItem['romaji']) : ('Kanji: ' . $firstItem['word']) }}
            @endif
          </span>
        </div>

        <p id="susun-prompt-meaning" class="font-display text-[20px] leading-[28px] xs:text-[23px] xs:leading-[32px] sm:text-[28px] sm:leading-[38px] text-light-on-surface text-balance max-w-[600px] px-2">
          @if ($firstItem)
            {{ $mode === 'kalimat' ? $firstItem['exampleId'] : $firstItem['meaning'] }}
          @else
            Memuat soal menyusun kata...
          @endif
        </p>

        <!-- Animated Celebration Reveal Card -->
        <div
          id="susun-meaning-reveal"
          aria-live="polite"
          class="hidden w-full max-w-[480px] px-4 py-2.5 rounded-lg bg-light-surface border border-success/40 shadow-sm flex flex-col items-center gap-0.5"
        >
          <span class="inline-flex items-center gap-1 font-mono text-[10px] uppercase tracking-wider text-success">
            <span class="material-symbols-outlined text-[13px]" aria-hidden="true">verified</span>
            <span>Susunan Tepat!</span>
          </span>
          <span id="susun-reveal-jp" lang="ja" class="font-headline text-[19px] leading-6 sm:text-title-lg text-light-primary"></span>
          <span id="susun-reveal-reading" class="font-mono text-[11.5px] text-light-on-surface-variant"></span>
          <div id="susun-reveal-example-row" class="hidden flex items-center justify-center gap-1.5 mt-1 pt-1 border-t border-light-outline-variant/60 w-full">
            <span id="susun-reveal-example" lang="ja" class="font-body text-[12px] text-light-on-surface-variant text-pretty"></span>
            <button
              type="button"
              id="susun-speak-example"
              data-speak-example
              title="Dengarkan contoh kalimat"
              aria-label="Dengarkan contoh kalimat"
              class="inline-flex items-center justify-center w-6 h-6 rounded-full border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant hover:border-light-primary hover:text-light-primary shrink-0 transition-all touch-manipulation"
            >
              <span class="material-symbols-outlined text-[14px]" aria-hidden="true">volume_up</span>
            </button>
          </div>
        </div>

        <!-- Japanese Enso Loader -->
        <div id="susun-stage-loader" class="hidden absolute inset-0 z-20 bg-light-surface/92 backdrop-blur-[2px] flex items-center justify-center p-4">
          <x-jp-loader size="sm" glyph="組" label="Menyiapkan susunan kata..." sublabel="言葉を準備中" />
        </div>

        <div class="absolute inset-x-0 bottom-0 h-1 bg-transparent overflow-hidden" aria-hidden="true">
          <div id="susun-progress-bar" class="hidden h-full w-full bg-success"></div>
        </div>
      </div>

      <!-- Interactive Answer Tray -->
      <div class="flex flex-col gap-1.5">
        <div class="flex items-center justify-between gap-2">
          <span class="font-label text-[12px] sm:text-label-md text-light-on-surface-variant">
            Susunan Jawabanmu:
          </span>
          <span id="susun-slot-counter" class="font-mono text-[11px] text-light-on-surface-variant tabular-nums">
            0 / {{ $firstItem ? count($firstItem['answerTokens']) : 0 }} keping
          </span>
        </div>
        <div
          id="susun-answer-tray"
          aria-live="polite"
          aria-label="Area susunan jawaban"
          class="min-h-[68px] sm:min-h-[78px] p-2.5 sm:p-3.5 rounded-xl border-2 border-dashed border-light-outline-variant bg-light-surface-container-low/50 flex flex-wrap items-center justify-center gap-2 transition-colors duration-state-change"
        >
          <span class="font-body text-[13px] text-light-outline select-none">Ketuk keping di bawah untuk menyusun jawaban...</span>
        </div>
      </div>

      <!-- Feedback ABOVE Controls & Tile Bank -->
      <p id="susun-feedback" aria-live="polite" class="font-body text-[13px] leading-[20px] sm:text-body-md text-light-on-surface-variant text-center min-h-[22px] sm:min-h-[24px]" data-design-text-token="body-md">
        {{ $mode === 'kalimat' ? 'Ketuk potongan frasa secara berurutan untuk membentuk kalimat Jepang!' : 'Ketuk keping huruf Kana sesuai urutan untuk membentuk kosakata di atas!' }}
      </p>

      <!-- Shuffled Tactile Tile Bank -->
      <div
        id="susun-tile-bank"
        role="group"
        aria-label="Pilihan keping kata"
        class="flex flex-wrap items-center justify-center gap-2 sm:gap-2.5 min-h-[60px] py-1"
      ></div>

      <!-- Ergonomic Action Bar -->
      <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-light-outline-variant">
        <div class="flex items-center gap-1.5 sm:gap-2 flex-wrap">
          <button
            type="button"
            id="btn-susun-backspace"
            data-susun-backspace
            disabled
            class="inline-flex items-center justify-center gap-1 px-3 py-2 min-h-[40px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low active:scale-[0.98] disabled:opacity-45 disabled:pointer-events-none font-label text-[12px] sm:text-label-md transition-all touch-manipulation"
          >
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">backspace</span>
            <span>Hapus</span>
          </button>
          <button
            type="button"
            id="btn-susun-clear"
            data-susun-clear
            disabled
            class="inline-flex items-center justify-center gap-1 px-3 py-2 min-h-[40px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:border-light-error hover:text-light-error hover:bg-light-error-container/30 active:scale-[0.98] disabled:opacity-45 disabled:pointer-events-none font-label text-[12px] sm:text-label-md transition-all touch-manipulation"
          >
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">restart_alt</span>
            <span>Reset</span>
          </button>
          <button
            type="button"
            id="btn-susun-hint"
            data-susun-hint
            class="inline-flex items-center justify-center gap-1 px-3 py-2 min-h-[40px] rounded-full border border-warning/40 bg-warning/5 text-warning hover:border-warning hover:bg-warning/15 active:scale-[0.98] disabled:opacity-45 disabled:pointer-events-none font-label text-[12px] sm:text-label-md transition-all touch-manipulation"
          >
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">lightbulb</span>
            <span>Petunjuk</span>
          </button>
        </div>

        <button
          type="button"
          id="btn-susun-check"
          data-susun-check
          disabled
          class="jp-btn w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-5 py-2.5 min-h-[42px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary disabled:opacity-45 disabled:pointer-events-none font-label text-label-lg touch-manipulation"
        >
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>
          <span id="susun-check-label">Periksa Jawaban</span>
        </button>
      </div>

      <p class="hidden md:block font-mono text-[11px] text-light-outline text-center">
        Pintasan keyboard: <kbd class="px-1.5 py-0.5 rounded bg-light-surface-container-low border border-light-outline-variant text-light-on-surface-variant">Backspace</kbd> hapus 1 keping • <kbd class="px-1.5 py-0.5 rounded bg-light-surface-container-low border border-light-outline-variant text-light-on-surface-variant">Enter</kbd> periksa / lanjut • <kbd class="px-1.5 py-0.5 rounded bg-light-surface-container-low border border-light-outline-variant text-light-on-surface-variant">→</kbd> acak soal
      </p>
    </section>

  </div>

  <!-- Compact Collapsible SEO Guide -->
  <section aria-labelledby="kotoba-susun-seo-heading" class="max-w-[1200px] w-full mx-auto px-3 xs:px-gutter-md sm:px-page-margin lg:px-gutter-xl pb-gutter-xl">
    <details class="group rounded-lg border border-light-outline-variant bg-light-surface-container-low/60 px-gutter-md py-3">
      <summary class="list-none cursor-pointer flex items-center justify-between gap-2">
        <h2 id="kotoba-susun-seo-heading" class="font-title text-[14px] sm:text-title-md text-light-on-surface">
          Tips Cepat Latihan Menyusun Kata &amp; Kalimat Jepang
        </h2>
        <span class="material-symbols-outlined text-[20px] text-light-primary group-open:rotate-180 transition-transform shrink-0" aria-hidden="true">expand_more</span>
      </summary>
      <div class="pt-3 mt-3 border-t border-light-outline-variant flex flex-col gap-3 font-body text-body-md text-light-on-surface-variant">
        <p class="text-pretty">
          Latihan menyusun kata melatih ingatan aktif (<em>active recall</em>) jauh lebih kuat dibanding sekadar pilihan ganda. Mulai dari mode <strong>Susun Kata (Kana)</strong> level <strong>Mudah</strong> untuk mengingat panjang bunyi dan huruf kecil (<em>っ / ゃ / ゅ / ょ</em>), lalu naik ke <strong>Susun Kalimat</strong> untuk membiasakan struktur partikel dan predikat bahasa Jepang di akhir kalimat.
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
          <a href="{{ route('kotoba.latihan') }}" class="font-label text-label-md text-light-primary hover:underline">Buka Kuis Pilihan Ganda Kotoba →</a>
        </div>
      </div>
    </details>
  </section>

  <script type="application/json" id="kotoba-susun-initial-batch">@json($initialBatch)</script>
@endsection
