@extends('layouts.app')

@section('page_id', 'home')
@section('title', 'Nihongo Drill — Latihan Bahasa Jepang Online Pemula hingga JLPT N1')
@section('meta_description', 'Latihan bahasa Jepang online dari pemula hingga JLPT N1: Hiragana & Katakana, Kanji, Kotoba SSW, serta latihan soal Moji Goi, Bunpou, Dokkai & Choukai.')
@section('canonical', route('home'))

@push('structured_data')
  <script type="application/ld+json">
    {!! json_encode([
      '@context' => 'https://schema.org',
      '@graph' => [
        [
          '@type' => 'WebPage',
          '@id' => route('home') . '#webpage',
          'url' => route('home'),
          'name' => 'Nihongo Drill — Latihan Bahasa Jepang Online Pemula hingga JLPT N1',
          'description' => 'Latihan bahasa Jepang online dari pemula hingga JLPT N1: Hiragana & Katakana, Kanji, Kotoba SSW, Moji & Goi, Bunpou, Dokkai, dan Choukai.',
          'inLanguage' => 'id-ID',
          'isPartOf' => ['@id' => url('/') . '#website'],
          'mainEntity' => ['@id' => route('home') . '#modules'],
        ],
        [
          '@type' => 'ItemList',
          '@id' => route('home') . '#modules',
          'name' => 'Daftar Modul Latihan Bahasa Jepang',
          'numberOfItems' => 7,
          'itemListElement' => [
            [
              '@type' => 'ListItem',
              'position' => 1,
              'item' => [
                '@type' => 'Course',
                'name' => 'Hiragana & Katakana (あ・ア)',
                'description' => 'Hafalan dan latihan mengingat huruf dasar Jepang hingga lancar untuk pemula.',
                'url' => url('/hiragana-katakana'),
                'educationalLevel' => 'Pemula',
                'inLanguage' => ['id', 'ja'],
                'provider' => ['@id' => url('/') . '#organization'],
              ],
            ],
            [
              '@type' => 'ListItem',
              'position' => 2,
              'item' => [
                '@type' => 'Course',
                'name' => 'Kanji (漢字)',
                'description' => 'Hafalan bentuk, arti, serta cara baca onyomi dan kunyomi kanji level N5 hingga N1.',
                'url' => route('kanji.index'),
                'educationalLevel' => 'JLPT N5–N1',
                'inLanguage' => ['id', 'ja'],
                'provider' => ['@id' => url('/') . '#organization'],
              ],
            ],
            [
              '@type' => 'ListItem',
              'position' => 3,
              'item' => [
                '@type' => 'Course',
                'name' => 'Kotoba (言葉)',
                'description' => 'Hafalan kosakata harian bahasa Jepang dan SSW beserta arti dan contoh penggunaannya.',
                'url' => route('kotoba.index'),
                'educationalLevel' => 'Semua SSW',
                'inLanguage' => ['id', 'ja'],
                'provider' => ['@id' => url('/') . '#organization'],
              ],
            ],
            [
              '@type' => 'ListItem',
              'position' => 4,
              'item' => [
                '@type' => 'Course',
                'name' => 'Moji & Goi (文字・語彙)',
                'description' => 'Latihan soal bacaan kanji dan pemilihan kosakata sesuai konteks ujian JLPT N5–N1.',
                'educationalLevel' => 'JLPT N5–N1',
                'inLanguage' => ['id', 'ja'],
                'provider' => ['@id' => url('/') . '#organization'],
              ],
            ],
            [
              '@type' => 'ListItem',
              'position' => 5,
              'item' => [
                '@type' => 'Course',
                'name' => 'Bunpou (文法)',
                'description' => 'Latihan partikel, susunan kalimat, dan pola tata bahasa ujian JLPT N5–N1.',
                'educationalLevel' => 'JLPT N5–N1',
                'inLanguage' => ['id', 'ja'],
                'provider' => ['@id' => url('/') . '#organization'],
              ],
            ],
            [
              '@type' => 'ListItem',
              'position' => 6,
              'item' => [
                '@type' => 'Course',
                'name' => 'Dokkai (読解)',
                'description' => 'Latihan memahami teks pendek hingga bacaan panjang khas ujian JLPT N5–N1.',
                'educationalLevel' => 'JLPT N5–N1',
                'inLanguage' => ['id', 'ja'],
                'provider' => ['@id' => url('/') . '#organization'],
              ],
            ],
            [
              '@type' => 'ListItem',
              'position' => 7,
              'item' => [
                '@type' => 'Course',
                'name' => 'Choukai (聴解)',
                'description' => 'Latihan mendengar percakapan audio bahasa Jepang dan menjawab pertanyaan ujian JLPT N5–N1.',
                'educationalLevel' => 'JLPT N5–N1',
                'inLanguage' => ['id', 'ja'],
                'provider' => ['@id' => url('/') . '#organization'],
              ],
            ],
          ],
        ],
        [
          '@type' => 'FAQPage',
          '@id' => route('home') . '#faq',
          'mainEntity' => [
            [
              '@type' => 'Question',
              'name' => 'Apakah latihan bahasa Jepang di Nihongo Drill bisa diakses gratis tanpa login?',
              'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Ya, seluruh modul latihan di Nihongo Drill dapat langsung digunakan secara gratis tanpa perlu mendaftar atau login.',
              ],
            ],
            [
              '@type' => 'Question',
              'name' => 'Mulai dari modul mana jika baru pertama kali belajar bahasa Jepang?',
              'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Pemula disarankan memulai dari modul Hiragana & Katakana untuk menghafal 46 huruf dasar, lalu lanjut ke Modul Mengingat per baris dan Modul Baca Kata Dasar sebelum masuk ke Kanji, Kotoba, dan soal JLPT.',
              ],
            ],
            [
              '@type' => 'Question',
              'name' => 'Level apa saja yang didukung di Nihongo Drill?',
              'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Nihongo Drill dirancang bertahap mulai dari level Pemula (Hiragana & Katakana), Kotoba untuk persiapan kerja SSW (Tokutei Ginou), hingga modul persiapan ujian JLPT N5, N4, N3, N2, dan N1.',
              ],
            ],
          ],
        ],
      ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
  </script>
@endpush

@section('content')
  <!-- Simple Friendly Hero -->
  <section aria-labelledby="hero-heading" class="border-b border-light-outline-variant bg-jp-seigaiha-hero">
    <div class="relative z-10 max-w-[1200px] mx-auto px-gutter-md sm:px-page-margin lg:px-gutter-xl py-gutter-lg sm:py-gutter-xl lg:py-section flex flex-col items-center text-center gap-gutter-sm sm:gap-gutter-md">
      <div class="inline-flex items-center justify-center flex-wrap gap-1.5 sm:gap-gutter-sm px-3 sm:px-gutter-md py-1.5 sm:py-gutter-xs rounded-full bg-light-surface border border-light-outline-variant shadow-sm max-w-full">
        <span class="material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">waving_hand</span>
        <span class="font-label text-label-md text-light-primary" data-design-text-token="label-md">Halo! Yuk latihan bahasa Jepang hari ini</span>
      </div>

      <h1 id="hero-heading" class="font-display text-[26px] leading-[34px] xs:text-display-lg-mobile md:text-display-lg text-light-on-surface text-balance max-w-[720px]" data-design-text-token="display-lg">
        Pilih Modul &amp; Mulai Latihan Bahasa Jepang
      </h1>
      <p class="font-body text-body-md sm:text-body-lg text-light-on-surface-variant text-pretty max-w-[60ch]" data-design-text-token="body-lg">
        Latihan bahasa Jepang online santai dari pemula (Hiragana, Katakana, Kanji, Kotoba SSW) hingga persiapan ujian JLPT N5–N1, langsung tanpa ribet.
      </p>
    </div>
  </section>

  <!-- Level Filter & Core Practice Modules -->
  <section id="modul-latihan" aria-labelledby="modul-latihan-heading" class="max-w-[1200px] mx-auto px-gutter-md sm:px-page-margin lg:px-gutter-xl py-gutter-xl sm:py-section flex flex-col gap-gutter-lg sm:gap-gutter-xl">

    <!-- Section Header + Level Tabs -->
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-gutter-md lg:gap-gutter-lg">
      <div class="flex flex-col gap-gutter-xs">
        <h2 id="modul-latihan-heading" class="font-headline text-[22px] leading-[30px] xs:text-headline-lg-mobile md:text-headline-lg text-light-on-surface" data-design-text-token="headline-lg">
          Pilih Modul Latihan
        </h2>
        <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
          Saring berdasarkan level atau langsung buka materi yang ingin Anda latih hari ini.
        </p>
      </div>

      <!-- COMPONENT: tabs-horizontal -->
      <div data-component-id="tabs-horizontal" data-component-type="tabs" data-component-variant="horizontal" class="empty:hidden"></div>
    </div>

    <!-- 2 Separated Module Groups: Modul Dasar (Hafalan) & Modul Persiapan Ujian (Latihan Ujian) -->
    @php
      $statuses = $moduleStatuses ?? [];
      $hafalanCards = [
        [
          'slug' => 'hiragana-katakana',
          'levels' => 'semua,pemula',
          'icon' => 'translate',
          'jp' => 'あ・ア',
          'title' => 'Hiragana & Katakana',
          'badge' => 'Pemula',
          'badge_dynamic' => false,
          'desc' => 'Hafalan dan latihan mengingat huruf dasar Jepang hingga lancar.',
          'href' => route('hiragana-katakana.index'),
          'aria' => 'Mulai latihan modul Hiragana & Katakana untuk Pemula',
          'title_attr' => 'Mulai Latihan Hiragana & Katakana',
          'extra_class' => '',
        ],
        [
          'slug' => 'kanji',
          'levels' => 'semua,pemula,N5,N4,N3,N2,N1',
          'icon' => 'edit_note',
          'jp' => '漢字',
          'title' => 'Kanji',
          'badge' => 'N5–N1',
          'badge_dynamic' => true,
          'desc' => 'Hafalan bentuk, arti, serta cara baca onyomi dan kunyomi kanji.',
          'href' => route('kanji.index'),
          'aria' => 'Mulai latihan modul Kanji level N5 sampai N1',
          'title_attr' => 'Mulai Latihan Kanji N5–N1',
          'extra_class' => '',
        ],
        [
          'slug' => 'kotoba',
          'levels' => 'semua,pemula,N5,N4,N3,N2,N1',
          'icon' => 'dictionary',
          'jp' => '言葉',
          'title' => 'Kotoba',
          'badge' => 'Semua SSW',
          'badge_dynamic' => false,
          'desc' => 'Hafalan kosakata harian dan 9 bidang SSW beserta bacaan, romaji, dan contoh kalimat.',
          'href' => route('kotoba.index'),
          'aria' => 'Mulai latihan modul Kotoba semua SSW',
          'title_attr' => 'Mulai Latihan Kotoba SSW',
          'extra_class' => 'sm:col-span-2 lg:col-span-1',
        ],
      ];

      $ujianCards = [
        [
          'slug' => 'moji-goi',
          'levels' => 'semua,N5,N4,N3,N2,N1',
          'icon' => 'menu_book',
          'jp' => '文字・語彙',
          'title' => 'Moji & Goi',
          'badge' => 'N5–N1',
          'desc' => 'Latihan soal bacaan kanji dan pemilihan kosakata sesuai konteks ujian.',
          'modal' => 'Moji & Goi',
          'aria' => 'Mulai latihan soal Moji & Goi JLPT level N5 sampai N1',
          'title_attr' => 'Mulai Latihan Moji & Goi JLPT N5–N1',
        ],
        [
          'slug' => 'bunpou',
          'levels' => 'semua,N5,N4,N3,N2,N1',
          'icon' => 'extension',
          'jp' => '文法',
          'title' => 'Bunpou',
          'badge' => 'N5–N1',
          'desc' => 'Latihan partikel, susunan kalimat, dan pola tata bahasa ujian.',
          'modal' => 'Bunpou',
          'aria' => 'Mulai latihan soal Bunpou JLPT level N5 sampai N1',
          'title_attr' => 'Mulai Latihan Bunpou JLPT N5–N1',
        ],
        [
          'slug' => 'dokkai',
          'levels' => 'semua,N5,N4,N3,N2,N1',
          'icon' => 'auto_stories',
          'jp' => '読解',
          'title' => 'Dokkai',
          'badge' => 'N5–N1',
          'desc' => 'Latihan memahami teks pendek hingga bacaan panjang khas JLPT.',
          'modal' => 'Dokkai',
          'aria' => 'Mulai latihan soal Dokkai JLPT level N5 sampai N1',
          'title_attr' => 'Mulai Latihan Dokkai JLPT N5–N1',
        ],
        [
          'slug' => 'choukai',
          'levels' => 'semua,N5,N4,N3,N2,N1',
          'icon' => 'headphones',
          'jp' => '聴解',
          'title' => 'Choukai',
          'badge' => 'N5–N1',
          'desc' => 'Latihan mendengar percakapan audio dan menjawab pertanyaan ujian.',
          'modal' => 'Choukai',
          'aria' => 'Mulai latihan soal Choukai JLPT level N5 sampai N1',
          'title_attr' => 'Mulai Latihan Choukai JLPT N5–N1',
        ],
      ];
    @endphp

    <div class="flex flex-col gap-gutter-xl sm:gap-section">

      <!-- Group 1: Modul Dasar (Hafalan) -->
      <section id="group-dasar" aria-labelledby="hafalan-heading" class="flex flex-col gap-gutter-md sm:gap-gutter-lg">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
          <div class="flex flex-col gap-gutter-xs min-w-0">
            <h3 id="hafalan-heading" class="font-headline text-[20px] leading-[28px] sm:text-headline-md text-light-on-surface" data-design-text-token="headline-md">
              Modul Hafalan
            </h3>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
              Fokus hafalan huruf, kanji, dan kosakata dasar sebelum masuk ke soal ujian.
            </p>
          </div>
          <span class="font-mono text-mono-sm px-3 sm:px-gutter-md py-gutter-xs rounded-full bg-light-surface-container-low border border-light-outline-variant text-light-primary self-start sm:self-center shrink-0 whitespace-nowrap" data-design-text-token="mono-sm">
            3 Modul Hafalan
          </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 items-stretch gap-gutter-md sm:gap-gutter-lg">
          @foreach ($hafalanCards as $card)
            @php
              $isMaint = ($statuses[$card['slug']] ?? 'active') === 'maintenance';
            @endphp
            <article
              data-module-card=""
              data-levels="{{ $card['levels'] }}"
              data-component-id="card-action"
              data-component-type="card"
              data-component-variant="action"
              class="{{ $card['extra_class'] }} h-full flex flex-col justify-between gap-gutter-md md:gap-gutter-lg p-gutter-md md:p-gutter-lg rounded-lg border {{ $isMaint ? 'border-dashed border-warning/50 bg-light-surface-container-low/80 opacity-90' : 'jp-card border-light-outline-variant bg-light-surface shadow-sm' }}"
            >
              <header class="flex items-start justify-between gap-gutter-sm md:gap-gutter-md">
                <div class="flex items-center gap-3 md:gap-gutter-md min-w-0">
                  <span class="inline-flex items-center justify-center w-10 h-10 md:w-11 md:h-11 rounded-full shrink-0 {{ $isMaint ? 'bg-warning/10 text-warning' : 'jp-card-icon bg-light-surface-container text-light-primary' }}" aria-hidden="true">
                    <span class="material-symbols-outlined text-title-md md:text-title-lg">{{ $card['icon'] }}</span>
                  </span>
                  <div class="flex flex-col gap-0.5 min-w-0">
                    <span lang="ja" class="font-headline text-[20px] leading-[28px] md:text-headline-md break-keep {{ $isMaint ? 'text-light-on-surface-variant' : 'text-light-primary' }}" data-design-text-token="headline-md">{{ $card['jp'] }}</span>
                    <h4 class="font-title text-[15px] leading-[22px] sm:text-title-md text-light-on-surface" data-design-text-token="title-md">{{ $card['title'] }}</h4>
                  </div>
                </div>
                @if ($isMaint)
                  <span class="inline-flex items-center justify-center gap-1 px-2.5 sm:px-gutter-sm py-gutter-xs rounded-full bg-warning/10 text-warning border border-warning/40 shrink-0 whitespace-nowrap">
                    <span class="material-symbols-outlined text-[14px]" aria-hidden="true">construction</span>
                    <span class="font-mono text-mono-sm">Maintenance</span>
                  </span>
                @else
                  <span data-component-id="badge-numeric" data-component-type="badge" data-component-variant="numeric" class="inline-flex items-center justify-center px-2.5 sm:px-gutter-sm py-gutter-xs rounded-full bg-light-surface-container text-light-primary border border-light-outline-variant shrink-0 whitespace-nowrap">
                    <span class="font-mono text-mono-sm {{ $card['badge_dynamic'] ? 'level-badge-text' : '' }}" data-design-text-token="mono-sm">{{ $card['badge'] }}</span>
                  </span>
                @endif
              </header>

              <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                {{ $isMaint ? 'Modul ini sedang dalam pemeliharaan dan sementara belum dapat diakses.' : $card['desc'] }}
              </p>

              <footer class="flex items-center justify-end pt-gutter-xs sm:pt-gutter-sm">
                @if ($isMaint)
                  <button type="button" disabled aria-disabled="true" class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-gutter-sm min-h-[44px] sm:min-h-[40px] rounded-full bg-light-surface-dim text-warning border border-warning/40 cursor-not-allowed select-none">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">construction</span>
                    <span class="font-label text-label-lg" data-design-text-token="label-lg">Maintenance</span>
                  </button>
                @elseif (isset($card['href']))
                  <a href="{{ $card['href'] }}" title="{{ $card['title_attr'] }}" aria-label="{{ $card['aria'] }}" class="jp-btn w-full sm:w-auto inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-gutter-sm min-h-[44px] sm:min-h-[40px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary touch-manipulation">
                    <span class="font-label text-label-lg" data-design-text-token="label-lg">Mulai Latihan</span>
                    <span class="jp-btn-arrow material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                  </a>
                @else
                  <button type="button" data-launch-module="{{ $card['modal'] }}" title="{{ $card['title_attr'] }}" aria-label="{{ $card['aria'] }}" class="jp-btn w-full sm:w-auto inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-gutter-sm min-h-[44px] sm:min-h-[40px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary touch-manipulation">
                    <span class="font-label text-label-lg" data-design-text-token="label-lg">Mulai Latihan</span>
                    <span class="jp-btn-arrow material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                  </button>
                @endif
              </footer>
            </article>
          @endforeach
        </div>
      </section>

      <!-- Group 2: Modul Persiapan Ujian -->
      <section id="group-ujian" aria-labelledby="ujian-heading" class="flex flex-col gap-gutter-md sm:gap-gutter-lg">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
          <div class="flex flex-col gap-gutter-xs min-w-0">
            <h3 id="ujian-heading" class="font-headline text-[20px] leading-[28px] sm:text-headline-md text-light-on-surface" data-design-text-token="headline-md">
              Modul Persiapan Ujian
            </h3>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
              Latihan soal terstruktur untuk menghadapi ujian JLPT sesuai level targetmu.
            </p>
          </div>
          <span class="font-mono text-mono-sm px-3 sm:px-gutter-md py-gutter-xs rounded-full bg-light-surface-container-low border border-light-outline-variant text-light-primary self-start sm:self-center shrink-0 whitespace-nowrap" data-design-text-token="mono-sm">
            4 Modul Ujian
          </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 items-stretch gap-gutter-md sm:gap-gutter-lg">
          @foreach ($ujianCards as $card)
            @php
              $isMaint = ($statuses[$card['slug']] ?? 'active') === 'maintenance';
            @endphp
            <article
              data-module-card=""
              data-levels="{{ $card['levels'] }}"
              data-component-id="card-action"
              data-component-type="card"
              data-component-variant="action"
              class="h-full flex flex-col justify-between gap-gutter-md md:gap-gutter-lg p-gutter-md md:p-gutter-lg rounded-lg border {{ $isMaint ? 'border-dashed border-warning/50 bg-light-surface-container-low/80 opacity-90' : 'jp-card border-light-outline-variant bg-light-surface shadow-sm' }}"
            >
              <header class="flex items-start justify-between gap-gutter-sm md:gap-gutter-md">
                <div class="flex items-center gap-3 md:gap-gutter-md min-w-0">
                  <span class="inline-flex items-center justify-center w-10 h-10 md:w-11 md:h-11 rounded-full shrink-0 {{ $isMaint ? 'bg-warning/10 text-warning' : 'jp-card-icon bg-light-surface-container text-light-primary' }}" aria-hidden="true">
                    <span class="material-symbols-outlined text-title-md md:text-title-lg">{{ $card['icon'] }}</span>
                  </span>
                  <div class="flex flex-col gap-0.5 min-w-0">
                    <span lang="ja" class="font-headline text-[20px] leading-[28px] md:text-headline-md break-keep {{ $isMaint ? 'text-light-on-surface-variant' : 'text-light-primary' }}" data-design-text-token="headline-md">{{ $card['jp'] }}</span>
                    <h4 class="font-title text-title-md md:text-title-lg text-light-on-surface" data-design-text-token="title-lg">{{ $card['title'] }}</h4>
                  </div>
                </div>
                @if ($isMaint)
                  <span class="inline-flex items-center justify-center gap-1 px-2.5 sm:px-gutter-sm py-gutter-xs rounded-full bg-warning/10 text-warning border border-warning/40 shrink-0 whitespace-nowrap">
                    <span class="material-symbols-outlined text-[14px]" aria-hidden="true">construction</span>
                    <span class="font-mono text-mono-sm">Maintenance</span>
                  </span>
                @else
                  <span data-component-id="badge-numeric" data-component-type="badge" data-component-variant="numeric" class="inline-flex items-center justify-center px-2.5 sm:px-gutter-sm py-gutter-xs rounded-full bg-light-surface-container text-light-primary border border-light-outline-variant shrink-0 whitespace-nowrap">
                    <span class="font-mono text-mono-sm level-badge-text" data-design-text-token="mono-sm">{{ $card['badge'] }}</span>
                  </span>
                @endif
              </header>

              <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                {{ $isMaint ? 'Modul ini sedang dalam pemeliharaan dan sementara belum dapat diakses.' : $card['desc'] }}
              </p>

              <footer class="flex items-center justify-end pt-gutter-xs sm:pt-gutter-sm">
                @if ($isMaint)
                  <button type="button" disabled aria-disabled="true" class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-gutter-sm min-h-[44px] sm:min-h-[40px] rounded-full bg-light-surface-dim text-warning border border-warning/40 cursor-not-allowed select-none">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">construction</span>
                    <span class="font-label text-label-lg" data-design-text-token="label-lg">Maintenance</span>
                  </button>
                @else
                  <button type="button" data-launch-module="{{ $card['modal'] }}" title="{{ $card['title_attr'] }}" aria-label="{{ $card['aria'] }}" class="jp-btn w-full sm:w-auto inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-gutter-sm min-h-[44px] sm:min-h-[40px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary touch-manipulation">
                    <span class="font-label text-label-lg" data-design-text-token="label-lg">Mulai Latihan</span>
                    <span class="jp-btn-arrow material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                  </button>
                @endif
              </footer>
            </article>
          @endforeach
        </div>
      </section>

    </div>
  </section>

  <!-- SEO-Friendly Compact FAQ Section -->
  <section aria-labelledby="home-faq-heading" class="border-t border-light-outline-variant bg-jp-seigaiha">
    <div class="max-w-[1200px] mx-auto px-gutter-md sm:px-page-margin lg:px-gutter-xl py-gutter-xl sm:py-section flex flex-col gap-gutter-md sm:gap-gutter-lg">
      <div class="flex flex-col gap-gutter-xs max-w-[68ch]">
        <h2 id="home-faq-heading" class="font-headline text-[20px] leading-[28px] sm:text-headline-md text-light-on-surface">
          Pertanyaan Umum tentang Latihan Bahasa Jepang di Nihongo Drill
        </h2>
        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
          Panduan singkat memulai latihan huruf dasar, kosakata SSW, hingga persiapan ujian JLPT N5–N1.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
        <details class="group rounded-lg border border-light-outline-variant bg-light-surface p-gutter-md open:border-light-primary/60 transition-colors" open>
          <summary class="list-none cursor-pointer flex items-center justify-between gap-2 font-title text-title-md text-light-on-surface">
            <span>Apakah bisa latihan gratis tanpa login?</span>
            <span class="material-symbols-outlined text-[20px] text-light-primary group-open:rotate-180 transition-transform shrink-0" aria-hidden="true">expand_more</span>
          </summary>
          <p class="mt-2 font-body text-body-md text-light-on-surface-variant text-pretty">
            Ya, seluruh modul latihan di Nihongo Drill dapat langsung digunakan secara gratis tanpa perlu mendaftar atau login.
          </p>
        </details>

        <details class="group rounded-lg border border-light-outline-variant bg-light-surface p-gutter-md open:border-light-primary/60 transition-colors" open>
          <summary class="list-none cursor-pointer flex items-center justify-between gap-2 font-title text-title-md text-light-on-surface">
            <span>Pemula sebaiknya mulai dari modul mana?</span>
            <span class="material-symbols-outlined text-[20px] text-light-primary group-open:rotate-180 transition-transform shrink-0" aria-hidden="true">expand_more</span>
          </summary>
          <p class="mt-2 font-body text-body-md text-light-on-surface-variant text-pretty">
            Mulai dari <a href="{{ route('hiragana-katakana.index') }}" class="text-light-primary font-label hover:underline">Hiragana &amp; Katakana</a>, latih hafalan per baris di <a href="{{ route('hiragana-katakana.mengingat') }}" class="text-light-primary font-label hover:underline">Modul Mengingat</a>, praktik membaca di <a href="{{ route('hiragana-katakana.baca-kata') }}" class="text-light-primary font-label hover:underline">Baca Kata Dasar</a>, lalu lanjutkan ke <a href="{{ route('kanji.index') }}" class="text-light-primary font-label hover:underline">Modul Kanji N5–N1</a>.
          </p>
        </details>

        <details class="group rounded-lg border border-light-outline-variant bg-light-surface p-gutter-md open:border-light-primary/60 transition-colors" open>
          <summary class="list-none cursor-pointer flex items-center justify-between gap-2 font-title text-title-md text-light-on-surface">
            <span>Level ujian apa saja yang tersedia?</span>
            <span class="material-symbols-outlined text-[20px] text-light-primary group-open:rotate-180 transition-transform shrink-0" aria-hidden="true">expand_more</span>
          </summary>
          <p class="mt-2 font-body text-body-md text-light-on-surface-variant text-pretty">
            Nihongo Drill disusun bertahap dari level Pemula, kosakata kerja SSW (Tokutei Ginou), hingga modul persiapan ujian JLPT N5, N4, N3, N2, dan N1.
          </p>
        </details>
      </div>
    </div>
  </section>
@endsection

@push('modals')
  <!-- Lightweight Launch Confirmation Modal -->
  <div id="launch-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-gutter-md bg-light-inverse-surface/40 backdrop-blur-[2px]" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div class="w-full max-w-[440px] max-h-[90dvh] overflow-y-auto rounded-lg border border-light-outline-variant bg-light-surface p-gutter-md sm:p-gutter-lg shadow-xl flex flex-col gap-gutter-md">
      <div class="flex items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs min-w-0">
          <span id="modal-meta" class="font-mono text-mono-sm text-light-primary break-words" data-design-text-token="mono-sm">LATIHAN SANTAI</span>
          <h3 id="modal-title" class="font-headline text-[20px] leading-[28px] sm:text-headline-md text-light-on-surface" data-design-text-token="headline-md">Mulai Modul</h3>
        </div>
        <button type="button" data-close-modal aria-label="Tutup dialog" class="inline-flex items-center justify-center w-10 h-10 shrink-0 rounded-full border border-light-outline-variant text-light-on-surface-variant hover:text-light-primary hover:border-light-primary transition-colors touch-manipulation">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
        </button>
      </div>
      <p id="modal-desc" class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
        Sesi latihan siap dimulai sesuai pengaturan level dan mode yang Anda pilih.
      </p>
      <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
        <button type="button" data-close-modal class="w-full sm:w-auto inline-flex items-center justify-center px-gutter-lg py-gutter-sm min-h-[44px] sm:min-h-[40px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:text-light-primary hover:bg-light-surface-container-low active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-all duration-state-change ease-state-change touch-manipulation">
          <span class="font-label text-label-lg" data-design-text-token="label-lg">Tutup</span>
        </button>
        <a href="{{ route('kanji.index') }}" class="jp-btn w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-gutter-lg py-gutter-sm min-h-[44px] sm:min-h-[40px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary touch-manipulation">
          <span class="font-label text-label-lg" data-design-text-token="label-lg">Coba Modul Kanji</span>
          <span class="jp-btn-arrow material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
        </a>
      </div>
    </div>
  </div>
@endpush
