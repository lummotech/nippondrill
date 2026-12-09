<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  @php
    $seoVal = fn (string $section, string $default): string => html_entity_decode(trim($__env->yieldContent($section, $default)), ENT_QUOTES, 'UTF-8');
    $seoTitle = $seoVal('title', 'Nihongo Drill — Latihan Bahasa Jepang Online Pemula hingga JLPT N1');
    $seoDescription = $seoVal('meta_description', 'Latihan bahasa Jepang online dari pemula hingga JLPT N1: Hiragana, Katakana, Kanji, Kotoba SSW, serta soal Moji Goi, Bunpou, Dokkai, dan Choukai.');
    $seoKeywords = $seoVal('meta_keywords', 'latihan bahasa jepang, belajar bahasa jepang, hiragana katakana, hafalan kanji, kotoba ssw, latihan soal jlpt, jlpt n5, jlpt n4, jlpt n3, jlpt n2, jlpt n1, bunpou, dokkai, choukai, moji goi');
    $seoRobots = $seoVal('meta_robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1');
    $seoCanonical = $seoVal('canonical', url()->current());
    $seoOgType = $seoVal('og_type', 'website');
    $seoOgImage = $seoVal('og_image', asset('images/og-nihongo-drill.png'));
    $seoOgImageAlt = $seoVal('og_image_alt', 'Nihongo Drill — Platform Latihan Bahasa Jepang Online Pemula hingga JLPT N1');
  @endphp

  <title>{{ $seoTitle }}</title>
  <meta name="description" content="{{ $seoDescription }}">
  <meta name="keywords" content="{{ $seoKeywords }}">
  <meta name="robots" content="{{ $seoRobots }}">
  <meta name="author" content="Nihongo Drill">
  <meta name="theme-color" content="#C81E2B">

  <link rel="canonical" href="{{ $seoCanonical }}">
  <link rel="alternate" hreflang="id" href="{{ $seoCanonical }}">
  <link rel="alternate" hreflang="x-default" href="{{ $seoCanonical }}">

  <!-- Open Graph / Social Preview -->
  <meta property="og:type" content="{{ $seoOgType }}">
  <meta property="og:locale" content="id_ID">
  <meta property="og:site_name" content="Nihongo Drill">
  <meta property="og:title" content="{{ $seoTitle }}">
  <meta property="og:description" content="{{ $seoDescription }}">
  <meta property="og:url" content="{{ $seoCanonical }}">
  <meta property="og:image" content="{{ $seoOgImage }}">
  <meta property="og:image:type" content="image/png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="{{ $seoOgImageAlt }}">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="{{ $seoTitle }}">
  <meta name="twitter:description" content="{{ $seoDescription }}">
  <meta name="twitter:image" content="{{ $seoOgImage }}">
  <meta name="twitter:image:alt" content="{{ $seoOgImageAlt }}">

  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

  <!-- Font Preconnect for Faster Rendering (Core Web Vitals) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <!-- Base Structured Data (JSON-LD) -->
  <script type="application/ld+json">
    {!! json_encode([
      '@context' => 'https://schema.org',
      '@graph' => [
        [
          '@type' => 'WebSite',
          '@id' => url('/') . '#website',
          'url' => url('/'),
          'name' => 'Nihongo Drill',
          'alternateName' => '日本語練習 Nihongo Drill',
          'description' => $seoDescription,
          'inLanguage' => 'id-ID',
          'publisher' => ['@id' => url('/') . '#organization'],
        ],
        [
          '@type' => 'EducationalOrganization',
          '@id' => url('/') . '#organization',
          'name' => 'Nihongo Drill',
          'url' => url('/'),
          'logo' => [
            '@type' => 'ImageObject',
            'url' => asset('images/og-nihongo-drill.png'),
            'width' => 1200,
            'height' => 630,
          ],
        ],
      ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
  </script>
  @stack('structured_data')

  <!-- Fonts (Subsetted Material Symbols ~9KB instead of ~400KB full variable font) -->
  <link rel="dns-prefetch" href="https://fonts.googleapis.com">
  <link rel="dns-prefetch" href="https://fonts.gstatic.com">
  <link href="https://fonts.googleapis.com/css2?family=M+PLUS+Rounded+1c:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=add,admin_panel_settings,agriculture,apps,arrow_back,arrow_forward,auto_stories,backspace,category,check_circle,chevron_left,chevron_right,cleaning_services,close,cloud_upload,code,construction,delete,description,dictionary,download,draw,edit,edit_note,elderly,error,expand_less,expand_more,extension,format_align_left,format_list_bulleted,forum,gesture,graphic_eq,headphones,home,hotel,ink_eraser,label,lightbulb,local_fire_department,login,logout,menu,menu_book,open_in_new,pause,person,play_circle,precision_manufacturing,progress_activity,psychology,quiz,replay,restart_alt,restaurant,search,set_meal,shuffle,skip_next,skip_previous,sort,speed,spellcheck,translate,undo,upload_file,verified,visibility,visibility_off,volume_off,volume_up,warning,waving_hand&display=swap" rel="stylesheet">

  <!-- Compiled & Minified Assets via Vite -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @stack('styles')
</head>
<body data-page="@yield('page_id', '')" class="bg-jp-shippo text-light-on-surface antialiased selection:bg-light-secondary-container selection:text-light-on-secondary-container">
  <a href="#top" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:px-gutter-md focus:py-gutter-sm focus:rounded-full focus:bg-light-primary focus:text-light-on-primary focus:font-label focus:text-label-lg">
    Langsung ke konten utama
  </a>

  <div class="min-h-dvh flex flex-col bg-jp-shippo overflow-x-clip">

    <!-- Top Navigation -->
    <header class="sticky top-0 z-30 bg-light-surface/95 backdrop-blur-sm border-b border-light-outline-variant">
      <nav aria-label="Navigasi Utama" class="max-w-[1200px] mx-auto px-gutter-md sm:px-page-margin lg:px-gutter-xl h-14 sm:h-16 flex items-center justify-between gap-gutter-md">
        <a href="{{ route('home') }}" aria-label="Beranda Nihongo Drill — Latihan Bahasa Jepang" class="flex items-center gap-gutter-sm min-w-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary rounded-full">
          <span class="jp-hanko inline-flex items-center justify-center w-8 h-8 sm:w-9 sm:h-9 shrink-0 rounded-full bg-light-primary text-light-on-primary font-headline text-title-md sm:text-title-lg" aria-hidden="true">日</span>
          <div class="flex flex-col min-w-0">
            <span class="font-headline text-[15px] leading-5 sm:text-title-md text-light-on-surface truncate" data-design-text-token="title-md">Nihongo Drill</span>
            <span class="font-mono text-[11px] leading-4 sm:text-mono-sm text-light-on-surface-variant hidden xs:inline sm:inline truncate" data-design-text-token="mono-sm" lang="ja">日本語練習</span>
          </div>
        </a>

        <div class="flex items-center gap-gutter-sm shrink-0">
          @hasSection('header_actions')
            @yield('header_actions')
          @else
            @if (auth()->check() && auth()->user()->is_admin)
              <a href="{{ route('admin.basic-words.index') }}" class="jp-btn inline-flex items-center justify-center gap-1.5 px-gutter-md sm:px-gutter-lg py-gutter-sm min-h-[40px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary whitespace-nowrap touch-manipulation">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">admin_panel_settings</span>
                <span class="font-label text-label-lg" data-design-text-token="label-lg">Admin</span>
              </a>
            @else
              <!-- COMPONENT: button-primary -->
              <a data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ route('login') }}" title="Login khusus Developer Admin" class="jp-btn inline-flex items-center justify-center gap-gutter-sm px-gutter-md sm:px-gutter-lg py-gutter-sm min-h-[40px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary whitespace-nowrap touch-manipulation">
                <span class="font-label text-label-lg" data-design-text-token="label-lg">Login</span>
              </a>
            @endif
          @endif
        </div>
      </nav>
    </header>

    <!-- Main Content -->
    <main id="top" class="flex-1">
      @yield('content')
    </main>

    <!-- Minimal Footer -->
    <footer class="border-t border-light-outline-variant bg-light-surface">
      <div class="max-w-[1200px] mx-auto px-gutter-md sm:px-page-margin lg:px-gutter-xl py-gutter-md sm:py-gutter-lg flex flex-col sm:flex-row items-center justify-between gap-gutter-sm text-center sm:text-left">
        <div class="flex items-center justify-center sm:justify-start gap-gutter-sm">
          <span class="inline-flex items-center justify-center w-7 h-7 shrink-0 rounded-full bg-light-primary text-light-on-primary font-headline text-label-lg" aria-hidden="true">日</span>
          <span class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Nihongo Drill — Latihan Bahasa Jepang</span>
        </div>
        <nav aria-label="Navigasi Footer" class="flex flex-wrap items-center justify-center gap-x-gutter-md gap-y-1.5">
          <a href="{{ route('home') }}" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary transition-colors">Beranda</a>
          <a href="{{ route('hiragana-katakana.index') }}" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary transition-colors">Hiragana &amp; Katakana</a>
          <a href="{{ route('hiragana-katakana.mengingat') }}" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary transition-colors">Mengingat</a>
          <a href="{{ route('hiragana-katakana.baca-kata') }}" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary transition-colors">Baca Kata</a>
          <a href="{{ route('kanji.index') }}" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary transition-colors">Kanji</a>
          <a href="{{ route('kanji.hafalan') }}" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary transition-colors">Hafalan Kanji</a>
          <a href="{{ route('kanji.menulis') }}" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary transition-colors">Menulis Kanji</a>
          <a href="{{ route('kotoba.index') }}" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary transition-colors">Kotoba SSW</a>
          <a href="{{ route('kotoba.susun-kata') }}" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary transition-colors">Susun Kata</a>
        </nav>
      </div>
    </footer>

  </div>

  @stack('modals')
  <x-jp-global-loader />
  @stack('scripts')
</body>
</html>
