@extends('layouts.app')

@section('page_id', 'kanji-menulis')
@section('title', 'Latihan Menulis Kanji JLPT N5–N1 (Koreksi Urutan Goresan) — Nihongo Drill')
@section('meta_description', 'Latihan menulis 2.387 Kanji bahasa Jepang JLPT N5 hingga N1 goresan demi goresan dengan panduan jiplak, uji ingatan, koreksi arah goresan otomatis, dan filter tingkat kesulitan.')
@section('meta_keywords', 'latihan menulis kanji, cara menulis kanji, urutan goresan kanji, kakijun kanji, latihan tulis kanji n5 n4 n3 n2 n1, kanvas kanji online, nihongo drill')
@section('canonical', route('kanji.menulis'))

@push('structured_data')
  <script type="application/ld+json">
    {!! json_encode([
      '@context' => 'https://schema.org',
      '@graph' => [
        [
          '@type' => 'BreadcrumbList',
          '@id' => route('kanji.menulis') . '#breadcrumb',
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
              'name' => 'Modul Latihan Menulis',
              'item' => route('kanji.menulis'),
            ],
          ],
        ],
        [
          '@type' => 'LearningResource',
          '@id' => route('kanji.menulis') . '#resource',
          'name' => 'Modul Latihan Menulis Kanji JLPT N5–N1 — Nihongo Drill',
          'description' => 'Latihan menulis Kanji interaktif dengan koreksi urutan dan arah goresan (kakijun) otomatis, mode jiplak, mode uji ingatan, dan mode tulis bebas.',
          'url' => route('kanji.menulis'),
          'learningResourceType' => 'Interactive Practice',
          'educationalLevel' => 'JLPT N5–N1',
          'inLanguage' => ['id', 'ja'],
          'provider' => ['@id' => url('/') . '#organization'],
        ],
        [
          '@type' => 'FAQPage',
          '@id' => route('kanji.menulis') . '#faq',
          'mainEntity' => [
            [
              '@type' => 'Question',
              'name' => 'Bagaimana cara kerja koreksi goresan di Modul Latihan Menulis Kanji?',
              'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Setiap goresan yang Anda tarik di kotak genkouyoushi diperiksa posisi awal, arah, dan bentuknya berdasarkan urutan goresan asli KanjiVG. Jika salah dua kali, animasi petunjuk otomatis membantu menunjukkan arah yang benar.',
              ],
            ],
            [
              '@type' => 'Question',
              'name' => 'Apakah bisa latihan menulis Kanji tanpa garis bantu?',
              'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Ya, tersedia 3 mode menulis: Panduan Jiplak (dengan garis bantu), Uji Ingatan (tanpa garis bantu, hanya menampilkan arti dan romaji), serta Tulis Bebas untuk coretan santai.',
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
    $guideLabels = [
      'trace' => 'Panduan Jiplak',
      'memory' => 'Uji Ingatan',
      'free' => 'Tulis Bebas',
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
        <span class="text-light-primary" aria-current="page">Latihan Menulis</span>
      </nav>

      <div class="flex flex-wrap items-center justify-between gap-2 sm:gap-gutter-md">
        <div class="flex items-center gap-2.5 sm:gap-gutter-md min-w-0">
          <span class="jp-hanko inline-flex items-center justify-center w-9 h-9 sm:w-12 sm:h-12 rounded-full bg-light-primary text-light-on-primary shrink-0" aria-hidden="true">
            <span class="material-symbols-outlined text-[20px] sm:text-title-lg">draw</span>
          </span>
          <div class="flex flex-col gap-0.5 sm:gap-gutter-xs min-w-0">
            <h1 id="page-heading" class="font-display text-[17px] leading-[22px] xs:text-[18px] xs:leading-[24px] sm:text-headline-lg-mobile md:text-headline-lg text-light-on-surface truncate" data-design-text-token="headline-lg">
              Modul Latihan Menulis Kanji
            </h1>
            <p class="hidden sm:block font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
              Tulis kanji goresan demi goresan dengan koreksi arah otomatis, mode jiplak, atau uji ingatan.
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

  <!-- Interactive Kanji Writing Workspace -->
  <div
    id="kanji-menulis-workspace"
    data-batch-url="{{ route('kanji.menulis.batch') }}"
    data-correct-sound="{{ asset('sounds/correct.mp3') }}"
    data-wrong-sound="{{ asset('sounds/wrong.mp3') }}"
    data-initial-level="{{ $level }}"
    data-initial-difficulty="{{ $difficulty }}"
    data-initial-guide="{{ $guideMode }}"
    class="max-w-[1200px] w-full mx-auto px-3 xs:px-gutter-md sm:px-page-margin lg:px-gutter-xl py-3 sm:py-gutter-lg lg:py-gutter-xl grid grid-cols-1 lg:grid-cols-12 items-start gap-3 sm:gap-gutter-lg lg:gap-gutter-xl"
  >

    <!-- Left Settings Panel (Auto-minimized on mobile/tablet so canvas fits 1 screen) -->
    <section id="write-filter-panel" aria-labelledby="write-filter-heading" class="lg:col-span-4 flex flex-col gap-3 sm:gap-gutter-md px-3.5 py-2.5 sm:p-gutter-md lg:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change">
      <div class="flex items-center justify-between gap-2 sm:gap-gutter-sm">
        <div class="flex flex-col gap-0.5 min-w-0">
          <h2 id="write-filter-heading" class="font-headline text-[15px] leading-[22px] sm:text-title-lg lg:text-headline-md text-light-on-surface truncate" data-design-text-token="headline-md">
            Pengaturan Menulis
          </h2>
          <p id="write-filter-subtitle" class="hidden lg:block font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
            Pilih level JLPT, kesulitan goresan, dan gaya panduan menulis.
          </p>
          <p id="write-filter-compact-summary" class="lg:hidden font-mono text-[11px] sm:text-mono-sm text-light-primary truncate" data-design-text-token="mono-sm">
            {{ $level === 'all' ? 'N5–N1' : $level }} • {{ $diffLabels[$difficulty] }} • {{ $guideLabels[$guideMode] }}
          </p>
        </div>

        <button
          type="button"
          data-toggle-write-filter
          aria-expanded="false"
          aria-controls="write-filter-body"
          title="Sembunyikan atau tampilkan pengaturan menulis"
          class="inline-flex items-center justify-center gap-1 px-3 py-1.5 min-h-[36px] sm:min-h-[38px] rounded-full border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant hover:border-light-primary hover:text-light-primary active:scale-[0.98] transition-all duration-state-change ease-state-change shrink-0 whitespace-nowrap touch-manipulation"
        >
          <span id="write-filter-toggle-label" class="font-label text-label-md" data-design-text-token="label-md">Atur</span>
          <span id="write-filter-toggle-icon" class="material-symbols-outlined text-[18px] rotate-180 lg:rotate-0 transition-transform duration-state-change ease-state-change" aria-hidden="true">expand_less</span>
        </button>
      </div>

      <div id="write-filter-body" class="hidden lg:flex flex-col gap-3 sm:gap-gutter-md pt-1 lg:pt-0">
        <!-- 1. JLPT Level -->
        <div class="flex flex-col gap-2 pt-2 border-t border-light-outline-variant">
          <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Kategori Level JLPT:</span>
          <div role="radiogroup" aria-label="Pilih level JLPT untuk latihan menulis" class="grid grid-cols-3 gap-1.5">
            @foreach ($levelLabels as $lvlKey => $lvlText)
              @php $isSel = $lvlKey === $level; @endphp
              <button
                type="button"
                role="radio"
                aria-checked="{{ $isSel ? 'true' : 'false' }}"
                data-write-level="{{ $lvlKey }}"
                class="write-level-btn inline-flex items-center justify-center px-2 py-2 min-h-[38px] rounded-full transition-colors duration-state-change ease-state-change whitespace-nowrap touch-manipulation {{ $isSel ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface border border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low/70' }}"
              >
                <span class="font-label text-label-md">{{ $lvlText }}</span>
              </button>
            @endforeach
          </div>
        </div>

        <!-- 2. Difficulty (Stroke Count) -->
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
                data-write-difficulty="{{ $diffKey }}"
                class="write-diff-btn inline-flex items-center justify-center px-2 py-2 min-h-[38px] rounded-full transition-colors duration-state-change ease-state-change whitespace-nowrap touch-manipulation {{ $isSel ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface border border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low/70' }}"
              >
                <span class="font-label text-[11px] xs:text-[12px]">{{ $diffText }}</span>
              </button>
            @endforeach
          </div>
        </div>

        <!-- 3. Guide Mode -->
        <div class="flex flex-col gap-2 pt-2 border-t border-light-outline-variant">
          <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Mode Menulis:</span>
          <div role="radiogroup" aria-label="Pilih mode panduan menulis kanji" class="grid grid-cols-3 gap-1.5">
            @foreach ([
              'trace' => 'Jiplak',
              'memory' => 'Ingatan',
              'free' => 'Bebas',
            ] as $gKey => $gText)
              @php $isSel = $gKey === $guideMode; @endphp
              <button
                type="button"
                role="radio"
                aria-checked="{{ $isSel ? 'true' : 'false' }}"
                data-write-guide="{{ $gKey }}"
                class="write-guide-btn inline-flex items-center justify-center px-1.5 xs:px-2 py-2 min-h-[38px] rounded-full transition-colors duration-state-change ease-state-change whitespace-nowrap touch-manipulation {{ $isSel ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface border border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low/70' }}"
              >
                <span class="font-label text-[11px] xs:text-[12px]">{{ $gText }}</span>
              </button>
            @endforeach
          </div>
          <p id="write-guide-desc" class="font-body text-[12px] text-light-on-surface-variant text-pretty">
            Garis bayangan &amp; titik nomor goresan aktif untuk melatih urutan yang benar.
          </p>
        </div>

        <!-- 4. Auto-Advance Toggle -->
        <div class="flex items-center justify-between gap-2 pt-2.5 border-t border-light-outline-variant">
          <div class="flex flex-col">
            <span class="font-label text-label-md text-light-on-surface">Auto-Lanjut</span>
            <span class="font-body text-[12px] text-light-on-surface-variant">Pindah kanji otomatis setelah selesai ditulis</span>
          </div>
          <button
            type="button"
            data-toggle-auto-next
            aria-pressed="true"
            class="inline-flex items-center justify-center px-3 py-1.5 min-h-[34px] rounded-full border border-light-primary bg-light-surface-container text-light-primary hover:bg-light-surface-container-high active:scale-[0.97] font-label text-[12px] transition-all touch-manipulation shrink-0"
          >
            <span id="auto-next-label">Aktif</span>
          </button>
        </div>

        <!-- Quick Tips -->
        <div class="p-3 rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-1">
          <span class="font-label text-label-md text-light-primary">Penilaian Stempel Hanko</span>
          <p class="font-body text-[12px] leading-5 text-light-on-surface-variant text-pretty">
            <strong class="text-success">優</strong> Sempurna (≥88%) • <strong class="text-light-primary">良</strong> Bagus (≥72%) • <strong class="text-warning">可</strong> Cukup. Ikuti arah panah merah dari titik bernomor.
          </p>
        </div>
      </div>
    </section>

    <!-- Right Interactive Canvas Panel -->
    <section id="write-quiz-panel" aria-labelledby="write-prompt-meaning" class="lg:col-span-8 flex flex-col gap-3 sm:gap-gutter-md p-3.5 sm:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm transition-all duration-state-change ease-state-change">
      <!-- Prompt Header -->
      <div class="flex items-start sm:items-center justify-between gap-2 sm:gap-gutter-sm">
        <div class="flex flex-col gap-0.5 min-w-0">
          <div class="flex items-center gap-2 flex-wrap">
            <span id="write-meta-badge" class="font-mono text-[11px] px-2.5 py-0.5 rounded-full bg-light-surface-container text-light-primary border border-light-outline-variant whitespace-nowrap">
              {{ $firstItem ? $firstItem['level'] . ' • Goresan 1 / ' . $firstItem['stroke_count'] : 'N5' }}
            </span>
            <span id="write-pool-summary" class="font-mono text-[11px] text-light-on-surface-variant truncate">
              {{ number_format($initialBatch['total'], 0, ',', '.') }} Kanji
            </span>
          </div>
          <h2 id="write-prompt-meaning" class="font-headline text-[19px] leading-[26px] sm:text-headline-md text-light-on-surface truncate">
            {{ $firstItem ? $firstItem['meaning'] : 'Latihan Menulis Kanji' }}
          </h2>
          <span id="write-prompt-reading" class="font-mono text-[12px] sm:text-mono-sm text-light-primary truncate">
            @if ($firstItem)
              {{ $firstItem['on_romaji'] ? 'On: ' . $firstItem['on_romaji'] : '' }}{{ ($firstItem['on_romaji'] && $firstItem['kun_romaji']) ? ' • ' : '' }}{{ $firstItem['kun_romaji'] ? 'Kun: ' . $firstItem['kun_romaji'] : '' }}
            @endif
          </span>
        </div>

        <button type="button" data-write-next class="jp-btn inline-flex items-center justify-center gap-1.5 px-3.5 sm:px-gutter-lg py-2 sm:py-gutter-sm min-h-[38px] sm:min-h-[40px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary shrink-0 whitespace-nowrap touch-manipulation">
          <span class="material-symbols-outlined text-[18px] sm:text-title-md" aria-hidden="true">shuffle</span>
          <span class="font-label text-label-md sm:text-label-lg">Acak<span class="hidden xs:inline"> Kanji</span></span>
        </button>
      </div>

      <!-- Interactive Genkouyoushi Writing Board -->
      <div id="write-board-wrap" class="relative mx-auto w-full max-w-[264px] xs:max-w-[292px] sm:max-w-[320px] aspect-square rounded-lg border-2 border-light-outline-variant bg-[#FFFCFB] shadow-inner overflow-hidden select-none transition-colors duration-state-change ease-state-change">
        <!-- Dashed Genkouyoushi Grid -->
        <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 109 109" aria-hidden="true">
          <line x1="54.5" y1="0" x2="54.5" y2="109" stroke="#E4BDBB" stroke-width="0.7" stroke-dasharray="3 3"/>
          <line x1="0" y1="54.5" x2="109" y2="54.5" stroke="#E4BDBB" stroke-width="0.7" stroke-dasharray="3 3"/>
          <rect x="5.5" y="5.5" width="98" height="98" rx="4" fill="none" stroke="#F5E6E5" stroke-width="0.7"/>
        </svg>

        <!-- SVG Layer: Ghost Guide + Completed Ink Strokes + Active Start Dot + Animated Hint -->
        <svg id="write-guide-svg" class="absolute inset-0 z-10 w-full h-full pointer-events-none" viewBox="0 0 109 109" role="img" aria-label="Papan latihan menulis kanji"></svg>

        <!-- High-DPI Pointer Drawing Canvas -->
        <canvas
          id="write-canvas"
          class="absolute inset-0 z-20 w-full h-full cursor-crosshair touch-none"
          aria-label="Kanvas goresan tangan untuk menulis kanji"
        ></canvas>

        <!-- Japanese Enso Loader Overlay -->
        <div id="write-stage-loader" class="hidden absolute inset-0 z-30 bg-light-surface/92 backdrop-blur-[2px] flex items-center justify-center p-4">
          <x-jp-loader size="sm" glyph="筆" label="Menyiapkan latihan tulis..." sublabel="書き取りを準備中" />
        </div>

        <!-- Auto-Advance Progress Bar -->
        <div class="absolute inset-x-0 bottom-0 z-30 h-1.5 bg-transparent overflow-hidden pointer-events-none" aria-hidden="true">
          <div id="write-progress-bar" class="hidden h-full w-full bg-success"></div>
        </div>
      </div>

      <!-- Visual Stroke Progress Strip -->
      <div id="write-stroke-dots" class="mx-auto flex items-center justify-center gap-1 flex-wrap max-w-[320px]" aria-hidden="true"></div>

      <!-- Animated Completion Card with Hanko Stamp & Accuracy Score -->
      <div
        id="write-meaning-reveal"
        aria-live="polite"
        class="hidden mx-auto w-full max-w-[440px] px-3.5 py-2.5 rounded-lg bg-success/5 border border-success/40 shadow-sm flex items-center justify-between gap-3 text-left"
      >
        <div class="flex items-center gap-3 min-w-0">
          <span id="write-reveal-char" lang="ja" class="font-headline text-[34px] leading-none text-success shrink-0">日</span>
          <div class="flex flex-col min-w-0">
            <div class="flex items-center gap-1.5 flex-wrap">
              <span class="font-mono text-[10px] uppercase tracking-wider text-success">Selesai Ditulis!</span>
              <span id="write-reveal-accuracy" class="font-mono text-[10px] px-1.5 py-0.5 rounded-full bg-light-surface border border-success/30 text-success tabular-nums">Akurasi 95%</span>
            </div>
            <span id="write-reveal-meaning" class="font-headline text-[16px] leading-5 text-light-on-surface truncate">Matahari / Hari</span>
            <span id="write-reveal-reading" lang="ja" class="font-mono text-[11px] text-light-on-surface-variant truncate">On: ニチ (nichi) • Kun: ひ (hi)</span>
          </div>
        </div>
        <!-- Hanko Grade Seal (優 / 良 / 可) -->
        <span
          id="write-reveal-stamp"
          lang="ja"
          title="Nilai penulisan"
          class="inline-flex items-center justify-center w-11 h-11 rounded-full border-2 border-success bg-success/10 text-success font-headline text-[22px] leading-none font-bold shrink-0 -rotate-6 select-none"
        >優</span>
      </div>

      <!-- Live Feedback Message -->
      <p id="write-feedback" aria-live="polite" class="font-body text-[13px] leading-[20px] sm:text-body-md text-light-on-surface-variant text-center min-h-[20px] sm:min-h-[24px]">
        Tarik goresan ke-1 dimulai dari titik merah bernomor.
      </p>

      <!-- Writing Action Controls -->
      <div class="flex flex-wrap items-center justify-center gap-2">
        <button
          type="button"
          id="write-hint-btn"
          data-write-hint
          class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 min-h-[40px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low active:scale-[0.98] font-label text-label-md transition-all touch-manipulation"
        >
          <span class="material-symbols-outlined text-[18px] text-light-primary" aria-hidden="true">lightbulb</span>
          <span>Petunjuk</span>
        </button>

        <button
          type="button"
          id="write-demo-btn"
          data-write-demo
          class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 min-h-[40px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low active:scale-[0.98] font-label text-label-md transition-all touch-manipulation"
        >
          <span class="material-symbols-outlined text-[18px] text-light-primary" aria-hidden="true">play_circle</span>
          <span id="write-demo-label">Lihat Animasi</span>
        </button>

        <!-- Freehand-Only Controls: Undo 1 Stroke + Toggle Ghost Guide -->
        <button
          type="button"
          id="write-free-undo-btn"
          data-write-free-undo
          class="hidden inline-flex items-center justify-center gap-1.5 px-3.5 py-2 min-h-[40px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low active:scale-[0.98] font-label text-label-md transition-all touch-manipulation"
        >
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">undo</span>
          <span>Urungkan</span>
        </button>

        <button
          type="button"
          id="write-free-ghost-btn"
          data-write-free-ghost
          aria-pressed="true"
          class="hidden inline-flex items-center justify-center gap-1.5 px-3.5 py-2 min-h-[40px] rounded-full border border-light-primary bg-light-surface-container text-light-primary hover:bg-light-surface-container-high active:scale-[0.98] font-label text-label-md transition-all touch-manipulation"
        >
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
          <span id="write-free-ghost-label">Bayangan</span>
        </button>

        <button
          type="button"
          data-write-reset
          class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 min-h-[40px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:border-light-error hover:text-light-error hover:bg-light-error-container/30 active:scale-[0.98] font-label text-label-md transition-all touch-manipulation"
        >
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">ink_eraser</span>
          <span id="write-reset-label">Ulangi</span>
        </button>

        <button
          type="button"
          id="write-free-done-btn"
          data-write-free-done
          class="hidden jp-btn inline-flex items-center justify-center gap-1.5 px-4 py-2 min-h-[40px] rounded-full bg-success text-white hover:opacity-95 active:scale-[0.98] font-label text-label-md touch-manipulation"
        >
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>
          <span>Selesai &amp; Lanjut</span>
        </button>
      </div>

      <p class="hidden md:block font-mono text-[11px] text-light-outline text-center">
        Pintasan keyboard: <kbd class="px-1.5 py-0.5 rounded bg-light-surface-container-low border border-light-outline-variant text-light-on-surface-variant">H</kbd> petunjuk goresan • <kbd class="px-1.5 py-0.5 rounded bg-light-surface-container-low border border-light-outline-variant text-light-on-surface-variant">R</kbd> ulangi • <kbd class="px-1.5 py-0.5 rounded bg-light-surface-container-low border border-light-outline-variant text-light-on-surface-variant">Spasi</kbd> acak kanji
      </p>
    </section>

  </div>

  <!-- Compact Collapsible SEO Guide -->
  <section aria-labelledby="kanji-menulis-seo-heading" class="max-w-[1200px] w-full mx-auto px-3 xs:px-gutter-md sm:px-page-margin lg:px-gutter-xl pb-gutter-xl">
    <details class="group rounded-lg border border-light-outline-variant bg-light-surface-container-low/60 px-gutter-md py-3">
      <summary class="list-none cursor-pointer flex items-center justify-between gap-2">
        <h2 id="kanji-menulis-seo-heading" class="font-title text-[14px] sm:text-title-md text-light-on-surface">
          Panduan Latihan Menulis Kanji (Kakijun) JLPT N5–N1
        </h2>
        <span class="material-symbols-outlined text-[20px] text-light-primary group-open:rotate-180 transition-transform shrink-0" aria-hidden="true">expand_more</span>
      </summary>
      <div class="pt-3 mt-3 border-t border-light-outline-variant flex flex-col gap-3 font-body text-body-md text-light-on-surface-variant">
        <p class="text-pretty">
          <strong>Modul Latihan Menulis Kanji</strong> membantu Anda melatih ingatan motorik sekaligus urutan goresan (<em>kakijun</em>) yang benar dari level N5 hingga N1. Mulai dengan mode <strong>Jiplak</strong> pada kesulitan <strong>Mudah (1–6 Goresan)</strong>, lalu tantang diri Anda dengan mode <strong>Ingatan</strong> tanpa garis bantu.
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
          <a href="{{ route('kanji.index') }}" class="font-label text-label-md text-light-primary hover:underline">Buka Daftar Lengkap 2.387 Kanji →</a>
          <a href="{{ route('kanji.hafalan') }}" class="font-label text-label-md text-light-primary hover:underline">Latih Tebak Romaji di Modul Hafalan Kanji →</a>
        </div>
      </div>
    </details>
  </section>

  <script type="application/json" id="kanji-menulis-initial-batch">@json($initialBatch)</script>
@endsection
