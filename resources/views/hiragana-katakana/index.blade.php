@extends('layouts.app')

@section('page_id', 'hiragana-katakana')
@section('title', 'Daftar & Latihan Hiragana Katakana Lengkap (46 Huruf) — Nihongo Drill')
@section('meta_description', 'Pelajari daftar lengkap 46 huruf Hiragana dan 46 huruf Katakana beserta romaji. Dilengkapi Modul Mengingat per baris dan Modul Baca Kata Dasar untuk pemula.')
@section('meta_keywords', 'hiragana katakana, daftar huruf hiragana, daftar huruf katakana, belajar hiragana pemula, latihan membaca hiragana katakana, huruf jepang dasar, romaji jepang')
@section('canonical', route('hiragana-katakana.index'))

@push('structured_data')
  <script type="application/ld+json">
    {!! json_encode([
      '@context' => 'https://schema.org',
      '@graph' => [
        [
          '@type' => 'BreadcrumbList',
          '@id' => route('hiragana-katakana.index') . '#breadcrumb',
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
          ],
        ],
        [
          '@type' => 'Course',
          '@id' => route('hiragana-katakana.index') . '#course',
          'name' => 'Hiragana & Katakana (あ・ア) — Nihongo Drill',
          'description' => 'Pelajari daftar lengkap 46 huruf Hiragana dan 46 huruf Katakana beserta romaji, latihan Modul Mengingat per baris, dan Modul Baca Kata Dasar untuk pemula.',
          'url' => route('hiragana-katakana.index'),
          'educationalLevel' => 'Pemula',
          'inLanguage' => ['id', 'ja'],
          'provider' => ['@id' => url('/') . '#organization'],
          'hasPart' => [
            [
              '@type' => 'LearningResource',
              'name' => 'Modul Mengingat Hiragana & Katakana',
              'description' => 'Pilih baris huruf tertentu seperti a, Ka, Sa, atau Ta, lalu acak soalnya di halaman latihan khusus.',
              'url' => route('hiragana-katakana.mengingat'),
            ],
            [
              '@type' => 'LearningResource',
              'name' => 'Modul Baca Kata Dasar',
              'description' => 'Latih kemampuan membaca kata-kata singkat dari Hiragana atau Katakana setelah hafal huruf dasar.',
              'url' => route('hiragana-katakana.baca-kata'),
            ],
          ],
        ],
        [
          '@type' => 'FAQPage',
          '@id' => route('hiragana-katakana.index') . '#faq',
          'mainEntity' => [
            [
              '@type' => 'Question',
              'name' => 'Apa perbedaan huruf Hiragana dan Katakana dalam bahasa Jepang?',
              'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Hiragana digunakan untuk menulis kata asli bahasa Jepang, partikel, dan akhiran tata bahasa, sedangkan Katakana digunakan untuk kata serapan asing (gairaigo), nama negara/orang asing, dan penekanan bunyi.',
              ],
            ],
            [
              '@type' => 'Question',
              'name' => 'Berapa jumlah huruf dasar Hiragana dan Katakana?',
              'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Masing-masing memiliki 46 huruf dasar (gojuon) yang terbagi ke dalam 10 baris bunyi, mulai dari baris a (あ/ア) hingga Wa/N (わ・を・ん / ワ・ヲ・ン).',
              ],
            ],
            [
              '@type' => 'Question',
              'name' => 'Bagaimana cara cepat menghafal Hiragana dan Katakana untuk pemula?',
              'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Hafalkan bertahap 2 sampai 4 baris terlebih dahulu menggunakan Modul Mengingat acak per baris, lalu biasakan membaca gabungan huruf melalui Modul Baca Kata Dasar.',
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
        <span class="text-light-primary" aria-current="page">Hiragana &amp; Katakana</span>
      </nav>
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <div class="flex items-start sm:items-center gap-3 sm:gap-gutter-md min-w-0">
          <span lang="ja" class="jp-hanko inline-flex items-center justify-center w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-light-primary text-light-on-primary font-headline text-title-md sm:text-title-lg shrink-0" aria-hidden="true">あ</span>
          <div class="flex flex-col gap-gutter-xs min-w-0">
            <h1 id="page-heading" class="font-display text-[22px] leading-[30px] xs:text-headline-lg-mobile md:text-headline-lg text-light-on-surface" data-design-text-token="headline-lg">
              Hiragana &amp; Katakana
            </h1>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
              Pelajari daftar huruf lengkap, latih ingatan per baris, atau coba baca kata singkat.
            </p>
          </div>
        </div>
        <span class="font-mono text-mono-sm px-3 sm:px-gutter-md py-gutter-xs rounded-full bg-light-surface border border-light-outline-variant text-light-primary self-start sm:self-center shrink-0 whitespace-nowrap" data-design-text-token="mono-sm">
          Dasar (46) • Lanjutan (58)
        </span>
      </div>
    </div>
  </section>

  <!-- Main Single-Column Content -->
  <div class="max-w-[1200px] w-full mx-auto px-gutter-md sm:px-page-margin lg:px-gutter-xl py-gutter-lg sm:py-gutter-xl flex flex-col gap-gutter-xl">

    <!-- Dedicated Practice Modules Entry Cards -->
    <section aria-label="Pilih latihan Hiragana dan Katakana" class="grid grid-cols-1 md:grid-cols-2 items-stretch gap-gutter-md sm:gap-gutter-lg">

      <!-- 1. Modul Mengingat -->
      <article aria-labelledby="mengingat-cta-heading" class="jp-card h-full p-gutter-md sm:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm flex flex-col justify-between gap-gutter-md sm:gap-gutter-lg">
        <div class="flex items-start gap-3 sm:gap-gutter-md min-w-0">
          <span class="jp-card-icon inline-flex items-center justify-center w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-light-surface-container text-light-primary shrink-0" aria-hidden="true">
            <span class="material-symbols-outlined text-title-md sm:text-title-lg">psychology</span>
          </span>
          <div class="flex flex-col gap-gutter-xs min-w-0">
            <h2 id="mengingat-cta-heading" class="font-headline text-[20px] leading-[28px] sm:text-headline-md text-light-on-surface" data-design-text-token="headline-md">
              Modul Mengingat
            </h2>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
              Pilih baris huruf tertentu seperti a, Ka, Sa, atau Ta, lalu acak soalnya di halaman latihan khusus.
            </p>
          </div>
        </div>

        <div class="flex items-center justify-end">
          <a href="{{ route('hiragana-katakana.mengingat') }}" title="Buka Modul Mengingat Hiragana & Katakana" aria-label="Buka Modul Mengingat huruf Hiragana dan Katakana per baris" class="jp-btn w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary touch-manipulation">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">shuffle</span>
            <span class="font-label text-label-lg" data-design-text-token="label-lg">Buka Modul Mengingat</span>
            <span class="jp-btn-arrow material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
          </a>
        </div>
      </article>

      <!-- 2. Modul Baca Kata Dasar -->
      <article aria-labelledby="baca-kata-cta-heading" class="jp-card h-full p-gutter-md sm:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm flex flex-col justify-between gap-gutter-md sm:gap-gutter-lg">
        <div class="flex items-start gap-3 sm:gap-gutter-md min-w-0">
          <span class="jp-card-icon inline-flex items-center justify-center w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-light-surface-container text-light-primary shrink-0" aria-hidden="true">
            <span class="material-symbols-outlined text-title-md sm:text-title-lg">spellcheck</span>
          </span>
          <div class="flex flex-col gap-gutter-xs min-w-0">
            <h2 id="baca-kata-cta-heading" class="font-headline text-[20px] leading-[28px] sm:text-headline-md text-light-on-surface" data-design-text-token="headline-md">
              Modul Baca Kata Dasar
            </h2>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
              Latih kemampuan membaca kata-kata singkat dari Hiragana atau Katakana setelah hafal huruf dasar.
            </p>
          </div>
        </div>

        <div class="flex items-center justify-end">
          <a href="{{ route('hiragana-katakana.baca-kata') }}" title="Buka Modul Baca Kata Dasar Hiragana & Katakana" aria-label="Buka Modul Baca Kata Dasar Hiragana dan Katakana" class="jp-btn w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary touch-manipulation">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu_book</span>
            <span class="font-label text-label-lg" data-design-text-token="label-lg">Buka Baca Kata Dasar</span>
            <span class="jp-btn-arrow material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
          </a>
        </div>
      </article>

    </section>

    <!-- Daftar Huruf Hiragana & Katakana (SSR untuk SEO + Instan Switch via CSS/JS) -->
    <section aria-labelledby="chart-heading" class="flex flex-col gap-gutter-md sm:gap-gutter-lg">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs min-w-0">
          <h2 id="chart-heading" class="font-headline text-[20px] leading-[28px] sm:text-headline-md text-light-on-surface" data-design-text-token="headline-md">
            Daftar Huruf
          </h2>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
            Tampilkan huruf Hiragana, Katakana, atau keduanya. Ketuk huruf mana saja untuk melihat urutan goresan (cara menulisnya).
          </p>
        </div>

        <!-- Script Switcher -->
        <div role="tablist" aria-label="Pilih aksara" class="grid grid-cols-3 sm:inline-flex items-center gap-gutter-xs p-gutter-xs rounded-full bg-light-surface-container-low border border-light-outline-variant w-full sm:w-auto shrink-0">
          <button type="button" role="tab" data-chart-mode="hiragana" aria-selected="true" class="chart-tab inline-flex items-center justify-center px-3 sm:px-gutter-md py-2 sm:py-gutter-xs min-h-[40px] sm:min-h-[34px] rounded-full bg-light-primary text-light-on-primary transition-colors duration-state-change ease-state-change touch-manipulation">
            <span class="font-label text-label-md" data-design-text-token="label-md">Hiragana</span>
          </button>
          <button type="button" role="tab" data-chart-mode="katakana" aria-selected="false" class="chart-tab inline-flex items-center justify-center px-3 sm:px-gutter-md py-2 sm:py-gutter-xs min-h-[40px] sm:min-h-[34px] rounded-full text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change ease-state-change touch-manipulation">
            <span class="font-label text-label-md" data-design-text-token="label-md">Katakana</span>
          </button>
          <button type="button" role="tab" data-chart-mode="both" aria-selected="false" class="chart-tab inline-flex items-center justify-center px-3 sm:px-gutter-md py-2 sm:py-gutter-xs min-h-[40px] sm:min-h-[34px] rounded-full text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change ease-state-change touch-manipulation">
            <span class="font-label text-label-md" data-design-text-token="label-md">Keduanya</span>
          </button>
        </div>
      </div>

      <!-- Character Chart Container (Basic + Dakuten/Handakuten + Yoon all follow the same script mode!) -->
      @php
        $flatIndex = 0;
      @endphp
      <div id="kana-chart" data-mode="hiragana" class="group flex flex-col gap-gutter-xl">

        <!-- 1. Huruf Dasar (Gojuon) -->
        <div class="flex flex-col gap-gutter-sm sm:gap-gutter-md">
          <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-light-outline-variant">
            <div class="flex flex-col gap-0.5">
              <h3 class="font-headline text-[18px] leading-6 sm:text-title-lg text-light-on-surface">Huruf Dasar (Gojuon)</h3>
              <p class="font-body text-[13px] text-light-on-surface-variant">46 huruf pokok Hiragana &amp; Katakana dari baris a hingga Wa/N.</p>
            </div>
            <span class="font-mono text-[11px] sm:text-mono-sm px-2.5 py-0.5 rounded-full bg-light-surface-container-low border border-light-outline-variant text-light-primary">46 Huruf</span>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-sm sm:gap-gutter-md">
            @foreach ($kanaRows as $row)
              <article class="flex flex-col gap-gutter-xs sm:gap-gutter-sm p-3 sm:p-gutter-md rounded-lg border border-light-outline-variant bg-light-surface shadow-sm">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <h4 class="font-label text-label-md text-light-primary" data-design-text-token="label-md">Baris {{ $row['label'] }}</h4>
                  <span class="font-mono text-mono-sm text-light-on-surface-variant" data-design-text-token="mono-sm">{{ count($row['items']) }} Huruf</span>
                </div>
                <div class="grid grid-cols-5 gap-1.5 sm:gap-gutter-sm">
                  @foreach ($row['items'] as $item)
                    <button
                      type="button"
                      data-open-stroke
                      data-kana-h="{{ $item['h'] }}"
                      data-kana-k="{{ $item['k'] }}"
                      data-kana-r="{{ $item['r'] }}"
                      data-kana-row="{{ $row['label'] }}"
                      data-kana-idx="{{ $flatIndex }}"
                      title="Lihat cara menulis {{ $item['h'] }} / {{ $item['k'] }} ({{ $item['r'] }})"
                      aria-label="Lihat urutan goresan huruf {{ $item['h'] }} atau {{ $item['k'] }} dibaca {{ $item['r'] }}"
                      class="jp-kana-tile cursor-pointer flex flex-col items-center justify-center p-1.5 sm:p-gutter-sm min-h-[64px] sm:min-h-[76px] rounded-md border border-light-outline-variant bg-light-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary touch-manipulation"
                    >
                      <div lang="ja" class="jp-kana-glyph flex flex-col sm:flex-row items-center justify-center sm:gap-1 font-headline text-light-on-surface">
                        <span class="group-data-[mode=katakana]:hidden group-data-[mode=both]:text-[18px] group-data-[mode=both]:leading-6 sm:group-data-[mode=both]:text-[20px] text-[20px] leading-7 sm:text-headline-md" data-design-text-token="headline-md">{{ $item['h'] }}</span>
                        <span class="hidden sm:group-data-[mode=both]:inline text-light-outline font-body text-body-md" aria-hidden="true">/</span>
                        <span class="hidden group-data-[mode=katakana]:inline group-data-[mode=both]:inline group-data-[mode=both]:text-[15px] group-data-[mode=both]:leading-5 group-data-[mode=both]:text-light-on-surface-variant sm:group-data-[mode=both]:text-[20px] sm:group-data-[mode=both]:leading-7 sm:group-data-[mode=both]:text-light-on-surface text-[20px] leading-7 sm:text-headline-md" data-design-text-token="headline-md">{{ $item['k'] }}</span>
                      </div>
                      <span class="font-mono text-[11px] leading-4 sm:text-mono-sm text-light-primary mt-0.5" data-design-text-token="mono-sm">{{ $item['r'] }}</span>
                    </button>
                    @php $flatIndex++; @endphp
                  @endforeach
                </div>
              </article>
            @endforeach
          </div>
        </div>

        <!-- 2. Aksara Lanjutan: Dakuten & Handakuten -->
        <div id="aksara-lanjutan" class="flex flex-col gap-gutter-sm sm:gap-gutter-md">
          <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-light-outline-variant">
            <div class="flex flex-col gap-0.5">
              <h3 class="font-headline text-[18px] leading-6 sm:text-title-lg text-light-on-surface">
                Hiragana &amp; Katakana Lanjutan — Dakuten (<span lang="ja">゛</span>) &amp; Handakuten (<span lang="ja">゜</span>)
              </h3>
              <p class="font-body text-[13px] text-light-on-surface-variant">
                Perubahan bunyi dengan tanda tenten (<span lang="ja">゛</span>) dan maru (<span lang="ja">゜</span>): baris Ga, Za, Da, Ba, dan Pa.
              </p>
            </div>
            <span class="font-mono text-[11px] sm:text-mono-sm px-2.5 py-0.5 rounded-full bg-light-surface-container-low border border-light-outline-variant text-light-primary">25 Huruf</span>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-sm sm:gap-gutter-md">
            @foreach ($dakutenRows as $row)
              <article class="flex flex-col gap-gutter-xs sm:gap-gutter-sm p-3 sm:p-gutter-md rounded-lg border border-light-outline-variant bg-light-surface shadow-sm {{ $loop->last ? 'lg:col-span-2' : '' }}">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <h4 class="font-label text-label-md text-light-primary" data-design-text-token="label-md">Baris {{ $row['label'] }}</h4>
                  <span class="font-mono text-mono-sm text-light-on-surface-variant" data-design-text-token="mono-sm">{{ count($row['items']) }} Huruf</span>
                </div>
                <div class="grid grid-cols-5 gap-1.5 sm:gap-gutter-sm">
                  @foreach ($row['items'] as $item)
                    <button
                      type="button"
                      data-open-stroke
                      data-kana-h="{{ $item['h'] }}"
                      data-kana-k="{{ $item['k'] }}"
                      data-kana-r="{{ $item['r'] }}"
                      data-kana-row="{{ $row['label'] }}"
                      data-kana-idx="{{ $flatIndex }}"
                      title="Lihat cara menulis {{ $item['h'] }} / {{ $item['k'] }} ({{ $item['r'] }})"
                      aria-label="Lihat urutan goresan huruf {{ $item['h'] }} atau {{ $item['k'] }} dibaca {{ $item['r'] }}"
                      class="jp-kana-tile cursor-pointer flex flex-col items-center justify-center p-1.5 sm:p-gutter-sm min-h-[64px] sm:min-h-[76px] rounded-md border border-light-outline-variant bg-light-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary touch-manipulation"
                    >
                      <div lang="ja" class="jp-kana-glyph flex flex-col sm:flex-row items-center justify-center sm:gap-1 font-headline text-light-on-surface">
                        <span class="group-data-[mode=katakana]:hidden group-data-[mode=both]:text-[18px] group-data-[mode=both]:leading-6 sm:group-data-[mode=both]:text-[20px] text-[20px] leading-7 sm:text-headline-md" data-design-text-token="headline-md">{{ $item['h'] }}</span>
                        <span class="hidden sm:group-data-[mode=both]:inline text-light-outline font-body text-body-md" aria-hidden="true">/</span>
                        <span class="hidden group-data-[mode=katakana]:inline group-data-[mode=both]:inline group-data-[mode=both]:text-[15px] group-data-[mode=both]:leading-5 group-data-[mode=both]:text-light-on-surface-variant sm:group-data-[mode=both]:text-[20px] sm:group-data-[mode=both]:leading-7 sm:group-data-[mode=both]:text-light-on-surface text-[20px] leading-7 sm:text-headline-md" data-design-text-token="headline-md">{{ $item['k'] }}</span>
                      </div>
                      <span class="font-mono text-[11px] leading-4 sm:text-mono-sm text-light-primary mt-0.5" data-design-text-token="mono-sm">{{ $item['r'] }}</span>
                    </button>
                    @php $flatIndex++; @endphp
                  @endforeach
                </div>
              </article>
            @endforeach
          </div>
        </div>

        <!-- 3. Aksara Lanjutan: Yoon (Bunyi Gabungan) -->
        <div id="aksara-yoon" class="flex flex-col gap-gutter-sm sm:gap-gutter-md">
          <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-light-outline-variant">
            <div class="flex flex-col gap-0.5">
              <h3 class="font-headline text-[18px] leading-6 sm:text-title-lg text-light-on-surface">
                Hiragana &amp; Katakana Lanjutan — Yoon / Bunyi Gabungan (<span lang="ja">拗音</span>)
              </h3>
              <p class="font-body text-[13px] text-light-on-surface-variant">
                Gabungan huruf konsonan dengan <span lang="ja">ゃ・ゅ・ょ</span> (<span lang="ja">ャ・ュ・ョ</span>) kecil seperti Kya, Sha, Cha hingga Pya.
              </p>
            </div>
            <span class="font-mono text-[11px] sm:text-mono-sm px-2.5 py-0.5 rounded-full bg-light-surface-container-low border border-light-outline-variant text-light-primary">33 Kombinasi</span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-sm sm:gap-gutter-md">
            @foreach ($yoonRows as $row)
              <article class="flex flex-col gap-gutter-xs sm:gap-gutter-sm p-3 sm:p-gutter-md rounded-lg border border-light-outline-variant bg-light-surface shadow-sm">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <h4 class="font-label text-label-md text-light-primary" data-design-text-token="label-md">Baris {{ $row['label'] }}</h4>
                  <span class="font-mono text-mono-sm text-light-on-surface-variant" data-design-text-token="mono-sm">{{ count($row['items']) }} Bunyi</span>
                </div>
                <div class="grid grid-cols-3 gap-1.5 sm:gap-gutter-sm">
                  @foreach ($row['items'] as $item)
                    <button
                      type="button"
                      data-open-stroke
                      data-kana-h="{{ $item['h'] }}"
                      data-kana-k="{{ $item['k'] }}"
                      data-kana-r="{{ $item['r'] }}"
                      data-kana-row="{{ $row['label'] }}"
                      data-kana-idx="{{ $flatIndex }}"
                      title="Lihat cara menulis {{ $item['h'] }} / {{ $item['k'] }} ({{ $item['r'] }})"
                      aria-label="Lihat urutan goresan gabungan {{ $item['h'] }} atau {{ $item['k'] }} dibaca {{ $item['r'] }}"
                      class="jp-kana-tile cursor-pointer flex flex-col items-center justify-center p-1.5 sm:p-gutter-sm min-h-[64px] sm:min-h-[76px] rounded-md border border-light-outline-variant bg-light-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary touch-manipulation"
                    >
                      <div lang="ja" class="jp-kana-glyph flex flex-col items-center justify-center font-headline text-light-on-surface">
                        <span class="group-data-[mode=katakana]:hidden group-data-[mode=both]:text-[16px] group-data-[mode=both]:leading-5 text-[18px] leading-6 sm:text-[20px] sm:leading-7 break-keep">{{ $item['h'] }}</span>
                        <span class="hidden group-data-[mode=katakana]:inline group-data-[mode=both]:inline group-data-[mode=both]:text-[14px] group-data-[mode=both]:leading-5 group-data-[mode=both]:text-light-on-surface-variant text-[18px] leading-6 sm:text-[20px] sm:leading-7 break-keep">{{ $item['k'] }}</span>
                      </div>
                      <span class="font-mono text-[11px] leading-4 sm:text-mono-sm text-light-primary mt-0.5" data-design-text-token="mono-sm">{{ $item['r'] }}</span>
                    </button>
                    @php $flatIndex++; @endphp
                  @endforeach
                </div>
              </article>
            @endforeach
          </div>
        </div>

      </div>
    </section>

    <!-- SEO Guide & FAQ -->
    <section aria-labelledby="kana-guide-heading" class="pt-gutter-lg border-t border-light-outline-variant flex flex-col gap-gutter-md">
      <h2 id="kana-guide-heading" class="font-headline text-[20px] leading-[28px] sm:text-headline-md text-light-on-surface">
        Panduan Singkat Belajar Hiragana &amp; Katakana
      </h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
        <details class="group rounded-lg border border-light-outline-variant bg-light-surface-container-low/60 p-gutter-md" open>
          <summary class="list-none cursor-pointer flex items-center justify-between gap-2 font-title text-title-md text-light-on-surface">
            <span>Perbedaan Hiragana &amp; Katakana</span>
            <span class="material-symbols-outlined text-[20px] text-light-primary group-open:rotate-180 transition-transform shrink-0" aria-hidden="true">expand_more</span>
          </summary>
          <p class="mt-2 font-body text-body-md text-light-on-surface-variant text-pretty">
            <strong>Hiragana</strong> dipakai untuk kata asli bahasa Jepang, partikel, dan akhiran tata bahasa. <strong>Katakana</strong> dipakai untuk kata serapan asing (<span lang="ja">外来語</span>), nama luar negeri, dan bunyi efek.
          </p>
        </details>

        <details class="group rounded-lg border border-light-outline-variant bg-light-surface-container-low/60 p-gutter-md" open>
          <summary class="list-none cursor-pointer flex items-center justify-between gap-2 font-title text-title-md text-light-on-surface">
            <span>46 Huruf Dasar (Gojuon)</span>
            <span class="material-symbols-outlined text-[20px] text-light-primary group-open:rotate-180 transition-transform shrink-0" aria-hidden="true">expand_more</span>
          </summary>
          <p class="mt-2 font-body text-body-md text-light-on-surface-variant text-pretty">
            Masing-masing aksara terdiri dari 46 huruf dasar yang dikelompokkan dalam 10 baris bunyi: vokal <span class="font-mono">a–o</span> hingga <span class="font-mono">wa, wo, n</span>.
          </p>
        </details>

        <details class="group rounded-lg border border-light-outline-variant bg-light-surface-container-low/60 p-gutter-md" open>
          <summary class="list-none cursor-pointer flex items-center justify-between gap-2 font-title text-title-md text-light-on-surface">
            <span>Cara Cepat Menghafalnya</span>
            <span class="material-symbols-outlined text-[20px] text-light-primary group-open:rotate-180 transition-transform shrink-0" aria-hidden="true">expand_more</span>
          </summary>
          <p class="mt-2 font-body text-body-md text-light-on-surface-variant text-pretty">
            Pilih 2–4 baris dulu di <a href="{{ route('hiragana-katakana.mengingat') }}" class="text-light-primary font-label hover:underline">Modul Mengingat</a> sampai hafal di luar kepala, lalu latih kelancaran di <a href="{{ route('hiragana-katakana.baca-kata') }}" class="text-light-primary font-label hover:underline">Modul Baca Kata Dasar</a>.
          </p>
        </details>
      </div>
    </section>

  </div>
@endsection

@push('modals')
  <!-- Interactive Japanese Stroke Order & Practice Modal -->
  <div
    id="stroke-modal"
    class="hidden fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-gutter-md bg-light-inverse-surface/45 backdrop-blur-[2px]"
    role="dialog"
    aria-modal="true"
    aria-labelledby="stroke-modal-title"
  >
    <div class="w-full max-w-[460px] max-h-[92dvh] overflow-y-auto rounded-lg border border-light-outline-variant bg-light-surface shadow-xl p-4 sm:p-gutter-lg flex flex-col gap-3.5 sm:gap-gutter-md">

      <!-- Modal Header -->
      <div class="flex items-start justify-between gap-3">
        <div class="flex flex-col gap-0.5 min-w-0">
          <span id="stroke-modal-meta" class="font-mono text-[11px] sm:text-mono-sm text-light-primary uppercase">BARIS A • 3 GORESAN</span>
          <h3 id="stroke-modal-title" class="font-headline text-[22px] leading-7 sm:text-headline-md text-light-on-surface flex items-center gap-2">
            <span id="stroke-title-char" lang="ja" class="text-light-primary">あ</span>
            <span class="text-light-outline font-body text-body-md">—</span>
            <span id="stroke-title-romaji" class="font-mono text-title-lg">a</span>
          </h3>
        </div>

        <button
          type="button"
          data-close-stroke-modal
          aria-label="Tutup panduan goresan"
          class="inline-flex items-center justify-center w-9 h-9 rounded-full border border-light-outline-variant text-light-on-surface-variant hover:text-light-primary hover:border-light-primary transition-colors shrink-0 touch-manipulation"
        >
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
      </div>

      <!-- Script Switcher (Hiragana / Katakana) -->
      <div role="tablist" aria-label="Pilih aksara goresan" class="grid grid-cols-2 gap-1.5 p-1 rounded-full bg-light-surface-container-low border border-light-outline-variant">
        <button
          type="button"
          role="tab"
          data-stroke-script="hiragana"
          aria-selected="true"
          class="stroke-script-tab inline-flex items-center justify-center gap-1.5 px-3 py-1.5 min-h-[36px] rounded-full bg-light-primary text-light-on-primary font-label text-label-md transition-colors touch-manipulation"
        >
          <span id="stroke-tab-h" lang="ja" class="font-headline text-[15px]">あ</span>
          <span>Hiragana</span>
        </button>
        <button
          type="button"
          role="tab"
          data-stroke-script="katakana"
          aria-selected="false"
          class="stroke-script-tab inline-flex items-center justify-center gap-1.5 px-3 py-1.5 min-h-[36px] rounded-full text-light-on-surface-variant hover:text-light-primary font-label text-label-md transition-colors touch-manipulation"
        >
          <span id="stroke-tab-k" lang="ja" class="font-headline text-[15px]">ア</span>
          <span>Katakana</span>
        </button>
      </div>

      <!-- Genkouyoushi Writing Practice Square -->
      <div class="relative mx-auto w-full max-w-[250px] sm:max-w-[268px] aspect-square rounded-lg border-2 border-light-outline-variant bg-[#FFFCFB] shadow-inner overflow-hidden select-none">
        <!-- Traditional Dashed Crosshair Grid -->
        <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 109 109" aria-hidden="true">
          <line x1="54.5" y1="0" x2="54.5" y2="109" stroke="#E4BDBB" stroke-width="0.7" stroke-dasharray="3 3"/>
          <line x1="0" y1="54.5" x2="109" y2="54.5" stroke="#E4BDBB" stroke-width="0.7" stroke-dasharray="3 3"/>
          <rect x="6" y="6" width="97" height="97" rx="4" fill="none" stroke="#F5E6E5" stroke-width="0.7"/>
        </svg>

        <!-- Animated Stroke Order SVG -->
        <svg id="stroke-svg" class="relative z-10 w-full h-full" viewBox="0 0 109 109" role="img" aria-label="Animasi urutan goresan huruf"></svg>

        <!-- Optional Interactive Tracing Canvas -->
        <canvas
          id="stroke-trace-canvas"
          class="hidden absolute inset-0 z-20 w-full h-full cursor-crosshair touch-none"
          aria-label="Kanvas latihan menulis huruf"
        ></canvas>

        <!-- Loading indicator on first dynamic import -->
        <div id="stroke-loading" class="hidden absolute inset-0 z-30 bg-light-surface/92 backdrop-blur-[2px] flex items-center justify-center p-3">
          <x-jp-loader size="sm" glyph="あ" label="Memuat goresan..." sublabel="書き順を読み込み中" />
        </div>
      </div>

      <!-- Step Counter & Controls -->
      <div class="flex flex-col gap-2.5">
        <div class="flex items-center justify-between gap-2 px-1">
          <span id="stroke-step-label" class="font-mono text-[12px] text-light-on-surface-variant">Goresan 1 dari 3</span>
          <div class="flex items-center gap-1.5">
            <button
              type="button"
              data-stroke-toggle-numbers
              aria-pressed="true"
              class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full border border-light-outline-variant bg-light-surface-container-low text-light-primary font-label text-[11px] hover:border-light-primary transition-colors touch-manipulation"
            >
              <span>Nomor</span>
            </button>
            <button
              type="button"
              data-stroke-toggle-speed
              class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface-variant font-label text-[11px] hover:border-light-primary hover:text-light-primary transition-colors touch-manipulation"
            >
              <span id="stroke-speed-label">Normal</span>
            </button>
          </div>
        </div>

        <!-- Primary Playback & Step Controls -->
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div class="inline-flex items-center gap-1.5">
            <button
              type="button"
              data-stroke-prev-step
              title="Goresan sebelumnya"
              aria-label="Goresan sebelumnya"
              class="inline-flex items-center justify-center w-9 h-9 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:text-light-primary transition-colors touch-manipulation"
            >
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">skip_previous</span>
            </button>
            <button
              type="button"
              data-stroke-replay
              class="jp-btn inline-flex items-center justify-center gap-1 px-3.5 py-2 min-h-[38px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] font-label text-label-md touch-manipulation"
            >
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">replay</span>
              <span>Putar</span>
            </button>
            <button
              type="button"
              data-stroke-next-step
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
              data-stroke-toggle-trace
              aria-pressed="false"
              class="inline-flex items-center justify-center gap-1 px-3 py-2 min-h-[38px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:text-light-primary font-label text-label-md transition-colors touch-manipulation"
            >
              <span class="material-symbols-outlined text-[17px]" aria-hidden="true">draw</span>
              <span id="stroke-trace-label">Coba Tulis</span>
            </button>
            <button
              type="button"
              id="stroke-clear-btn"
              data-stroke-clear-canvas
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
          data-stroke-prev-char
          class="inline-flex items-center gap-1 px-3 py-2 min-h-[38px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:text-light-primary font-label text-label-md transition-colors touch-manipulation"
        >
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span>
          <span>Sebelumnya</span>
        </button>
        <button
          type="button"
          data-stroke-next-char
          class="inline-flex items-center gap-1 px-3 py-2 min-h-[38px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:text-light-primary font-label text-label-md transition-colors touch-manipulation"
        >
          <span>Berikutnya</span>
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span>
        </button>
      </div>

    </div>
  </div>
@endpush
