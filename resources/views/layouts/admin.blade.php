<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#C81E2B">
  <title>@yield('title', 'Admin Panel — Nihongo Drill')</title>

  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=M+PLUS+Rounded+1c:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=add,admin_panel_settings,agriculture,apps,arrow_back,arrow_forward,auto_stories,backspace,category,check_circle,chevron_left,chevron_right,cleaning_services,close,cloud_upload,code,construction,delete,description,dictionary,download,draw,edit,edit_note,elderly,error,expand_less,expand_more,extension,format_align_left,format_list_bulleted,forum,gesture,graphic_eq,headphones,home,hotel,ink_eraser,label,lightbulb,local_fire_department,login,logout,menu,menu_book,open_in_new,pause,person,play_circle,precision_manufacturing,progress_activity,psychology,quiz,replay,restart_alt,restaurant,search,set_meal,shuffle,skip_next,skip_previous,sort,speed,spellcheck,translate,undo,upload_file,verified,visibility,visibility_off,volume_off,volume_up,warning,waving_hand&display=swap" rel="stylesheet">

  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @stack('styles')
</head>
<body data-page="@yield('page_id', '')" class="bg-jp-shippo text-light-on-surface antialiased selection:bg-light-secondary-container selection:text-light-on-secondary-container">
  @php
    $statuses = $moduleStatuses ?? [];

    $hafalanModules = [
      [
        'slug' => 'hiragana-katakana',
        'name' => 'Hiragana & Katakana',
        'jp' => 'あ・ア',
        'level' => 'Pemula',
        'icon' => 'translate',
        'enabled' => true,
        'route' => route('admin.basic-words.index'),
        'active' => request()->routeIs('admin.basic-words.*'),
      ],
      [
        'slug' => 'kanji',
        'name' => 'Kanji',
        'jp' => '漢字',
        'level' => 'N5–N1',
        'icon' => 'edit_note',
        'enabled' => true,
        'route' => route('admin.kanji.index'),
        'active' => request()->routeIs('admin.kanji.*'),
      ],
      [
        'slug' => 'kotoba',
        'name' => 'Kotoba',
        'jp' => '言葉',
        'level' => 'SSW',
        'icon' => 'dictionary',
        'enabled' => true,
        'route' => route('admin.kotoba.index'),
        'active' => request()->routeIs('admin.kotoba.*'),
      ],
    ];

    $ujianModules = [
      ['slug' => 'moji-goi', 'name' => 'Moji & Goi', 'jp' => '文字・語彙', 'level' => 'N5–N1', 'icon' => 'menu_book', 'enabled' => false],
      ['slug' => 'bunpou', 'name' => 'Bunpou', 'jp' => '文法', 'level' => 'N5–N1', 'icon' => 'extension', 'enabled' => false],
      ['slug' => 'dokkai', 'name' => 'Dokkai', 'jp' => '読解', 'level' => 'N5–N1', 'icon' => 'auto_stories', 'enabled' => false],
      ['slug' => 'choukai', 'name' => 'Choukai', 'jp' => '聴解', 'level' => 'N5–N1', 'icon' => 'headphones', 'enabled' => false],
    ];
  @endphp

  <div class="min-h-dvh flex bg-jp-shippo overflow-x-clip">

    <!-- Mobile Backdrop -->
    <div
      id="admin-sidebar-backdrop"
      data-close-admin-sidebar
      class="hidden fixed inset-0 z-40 bg-light-inverse-surface/40 backdrop-blur-[2px] lg:hidden"
      aria-hidden="true"
    ></div>

    <!-- Side Navigation -->
    <aside
      id="admin-sidebar"
      data-admin-sidebar
      aria-label="Navigasi Admin Modul"
      class="fixed inset-y-0 left-0 z-50 w-[292px] -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-dvh flex flex-col border-r border-light-outline-variant bg-light-surface transition-transform duration-surface-enter ease-surface-enter shrink-0"
    >
      <!-- Brand Header -->
      <div class="h-16 px-4 border-b border-light-outline-variant flex items-center justify-between gap-2 shrink-0">
        <a href="{{ route('admin.basic-words.index') }}" class="flex items-center gap-2.5 min-w-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary rounded-full">
          <span class="inline-flex items-center justify-center w-9 h-9 shrink-0 rounded-full bg-light-primary text-light-on-primary font-headline text-title-lg" aria-hidden="true">日</span>
          <div class="flex flex-col min-w-0">
            <span class="font-headline text-title-md text-light-on-surface truncate">Nihongo Drill</span>
            <span class="font-mono text-[11px] leading-4 text-light-primary truncate">Dev Admin Panel</span>
          </div>
        </a>
        <button
          type="button"
          data-close-admin-sidebar
          aria-label="Tutup menu samping"
          class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-full border border-light-outline-variant text-light-on-surface-variant hover:text-light-primary hover:border-light-primary transition-colors touch-manipulation"
        >
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
      </div>

      <!-- Scrollable Module Groups -->
      <nav aria-label="Daftar Modul Admin" class="flex-1 overflow-y-auto px-3 py-4 flex flex-col gap-5">

        <!-- Group 1: Modul Hafalan -->
        <div class="flex flex-col gap-2">
          <div class="px-2 flex items-center justify-between">
            <span class="font-mono text-[11px] uppercase tracking-wider text-light-outline">Modul Hafalan</span>
            <span class="font-mono text-[10px] text-light-outline">3 Modul</span>
          </div>

          @foreach ($hafalanModules as $mod)
            @php
              $modStatus = $statuses[$mod['slug']] ?? 'active';
              $isMaint = $modStatus === 'maintenance';
              $isCurrent = ! empty($mod['active']);
            @endphp
            <div class="flex flex-col gap-1.5">
              <div class="rounded-md border p-2.5 flex flex-col gap-2 transition-colors {{ $isCurrent ? 'bg-light-surface-container/70 border-light-outline-variant shadow-xs' : 'bg-light-surface border-light-outline-variant/60' }}">
                @if ($mod['enabled'])
                  <a
                    href="{{ $mod['route'] }}"
                    aria-current="{{ $isCurrent ? 'page' : 'false' }}"
                    class="flex items-center gap-2.5 min-w-0 {{ $isCurrent ? 'text-light-primary' : 'text-light-on-surface hover:text-light-primary' }}"
                  >
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full shrink-0 {{ $isCurrent ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container text-light-primary' }}" aria-hidden="true">
                      <span class="material-symbols-outlined text-[18px]">{{ $mod['icon'] }}</span>
                    </span>
                    <div class="flex flex-col min-w-0 flex-1">
                      <span class="font-label text-label-lg truncate">{{ $mod['name'] }}</span>
                      <span lang="ja" class="font-mono text-[11px] leading-4 {{ $isCurrent ? 'text-light-primary/80' : 'text-light-on-surface-variant' }}">{{ $mod['jp'] }} • {{ $mod['level'] }}</span>
                    </div>
                  </a>
                @else
                  <button
                    type="button"
                    disabled
                    aria-disabled="true"
                    title="Halaman admin {{ $mod['name'] }} belum diaktifkan"
                    class="w-full text-left flex items-center gap-2.5 min-w-0 text-light-on-surface-variant opacity-60 cursor-not-allowed select-none"
                  >
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-light-surface-dim text-light-outline shrink-0" aria-hidden="true">
                      <span class="material-symbols-outlined text-[18px]">{{ $mod['icon'] }}</span>
                    </span>
                    <div class="flex flex-col min-w-0 flex-1">
                      <span class="font-label text-label-lg truncate">{{ $mod['name'] }}</span>
                      <span lang="ja" class="font-mono text-[11px] leading-4 text-light-outline">{{ $mod['jp'] }} • {{ $mod['level'] }}</span>
                    </div>
                  </button>
                @endif

                <!-- Status Dropdown (Aktif / Maintenance) -->
                <div class="flex items-center justify-between gap-2 pt-2 border-t border-light-outline-variant/50">
                  <span class="inline-flex items-center gap-1.5 font-mono text-[11px] text-light-on-surface-variant">
                    <span data-status-dot="{{ $mod['slug'] }}" class="w-2 h-2 rounded-full {{ $isMaint ? 'bg-warning' : 'bg-success' }}"></span>
                    Akses User
                  </span>
                  <form method="POST" action="{{ route('admin.modules.status', $mod['slug']) }}" class="shrink-0">
                    @csrf
                    @method('PATCH')
                    <select
                      name="status"
                      data-module-status-select
                      data-module-slug="{{ $mod['slug'] }}"
                      data-status-url="{{ route('admin.modules.status', $mod['slug']) }}"
                      aria-label="Status akses modul {{ $mod['name'] }}"
                      class="text-[11px] leading-4 font-label rounded-full py-1 pl-2.5 pr-7 border cursor-pointer focus:ring-1 focus:ring-light-primary transition-colors {{ $isMaint ? 'bg-warning/10 border-warning/40 text-warning' : 'bg-success/10 border-success/30 text-success' }}"
                    >
                      <option value="active" @selected(! $isMaint)>Aktif</option>
                      <option value="maintenance" @selected($isMaint)>Maintenance</option>
                    </select>
                  </form>
                </div>
              </div>

              @if ($mod['slug'] === 'hiragana-katakana')
                <!-- Sub-menu under Hiragana & Katakana -->
                <div class="ml-4 pl-3 border-l border-light-outline-variant flex flex-col gap-1">
                  <a
                    href="{{ route('admin.basic-words.index') }}"
                    aria-current="{{ request()->routeIs('admin.basic-words.*') ? 'page' : 'false' }}"
                    class="flex items-center gap-2 px-2.5 py-2 rounded-md font-label text-label-md transition-colors {{ request()->routeIs('admin.basic-words.*') ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface-variant hover:text-light-primary hover:bg-light-surface-container-low' }}"
                  >
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">spellcheck</span>
                    <span class="truncate">Baca Kata Dasar</span>
                  </a>
                </div>
              @elseif ($mod['slug'] === 'kanji')
                <!-- Sub-menu under Kanji -->
                <div class="ml-4 pl-3 border-l border-light-outline-variant flex flex-col gap-1">
                  <a
                    href="{{ route('admin.kanji.index') }}"
                    aria-current="{{ request()->routeIs('admin.kanji.*') ? 'page' : 'false' }}"
                    class="flex items-center gap-2 px-2.5 py-2 rounded-md font-label text-label-md transition-colors {{ request()->routeIs('admin.kanji.*') ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface-variant hover:text-light-primary hover:bg-light-surface-container-low' }}"
                  >
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">format_list_bulleted</span>
                    <span class="truncate">Bank Kanji N5–N1</span>
                  </a>
                </div>
              @elseif ($mod['slug'] === 'kotoba')
                <!-- Sub-menu under Kotoba -->
                <div class="ml-4 pl-3 border-l border-light-outline-variant flex flex-col gap-1">
                  <a
                    href="{{ route('admin.kotoba.index') }}"
                    aria-current="{{ request()->routeIs('admin.kotoba.*') ? 'page' : 'false' }}"
                    class="flex items-center gap-2 px-2.5 py-2 rounded-md font-label text-label-md transition-colors {{ request()->routeIs('admin.kotoba.*') ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface-variant hover:text-light-primary hover:bg-light-surface-container-low' }}"
                  >
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">dictionary</span>
                    <span class="truncate">Bank Kotoba SSW</span>
                  </a>
                </div>
              @endif
            </div>
          @endforeach
        </div>

        <!-- Group 2: Modul Persiapan Ujian -->
        <div class="flex flex-col gap-2 pt-3 border-t border-light-outline-variant">
          <div class="px-2 flex items-center justify-between">
            <span class="font-mono text-[11px] uppercase tracking-wider text-light-outline">Persiapan Ujian</span>
            <span class="font-mono text-[10px] text-light-outline">4 Modul</span>
          </div>

          @foreach ($ujianModules as $mod)
            @php
              $modStatus = $statuses[$mod['slug']] ?? 'active';
              $isMaint = $modStatus === 'maintenance';
            @endphp
            <div class="rounded-md border border-light-outline-variant/60 bg-light-surface p-2.5 flex flex-col gap-2">
              <button
                type="button"
                disabled
                aria-disabled="true"
                title="Halaman admin {{ $mod['name'] }} belum diaktifkan"
                class="w-full text-left flex items-center gap-2.5 min-w-0 text-light-on-surface-variant opacity-60 cursor-not-allowed select-none"
              >
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-light-surface-dim text-light-outline shrink-0" aria-hidden="true">
                  <span class="material-symbols-outlined text-[18px]">{{ $mod['icon'] }}</span>
                </span>
                <div class="flex flex-col min-w-0 flex-1">
                  <span class="font-label text-label-lg truncate">{{ $mod['name'] }}</span>
                  <span lang="ja" class="font-mono text-[11px] leading-4 text-light-outline">{{ $mod['jp'] }} • {{ $mod['level'] }}</span>
                </div>
              </button>

              <!-- Status Dropdown (Aktif / Maintenance) -->
              <div class="flex items-center justify-between gap-2 pt-2 border-t border-light-outline-variant/50">
                <span class="inline-flex items-center gap-1.5 font-mono text-[11px] text-light-on-surface-variant">
                  <span data-status-dot="{{ $mod['slug'] }}" class="w-2 h-2 rounded-full {{ $isMaint ? 'bg-warning' : 'bg-success' }}"></span>
                  Akses User
                </span>
                <form method="POST" action="{{ route('admin.modules.status', $mod['slug']) }}" class="shrink-0">
                  @csrf
                  @method('PATCH')
                  <select
                    name="status"
                    data-module-status-select
                    data-module-slug="{{ $mod['slug'] }}"
                    data-status-url="{{ route('admin.modules.status', $mod['slug']) }}"
                    aria-label="Status akses modul {{ $mod['name'] }}"
                    class="text-[11px] leading-4 font-label rounded-full py-1 pl-2.5 pr-7 border cursor-pointer focus:ring-1 focus:ring-light-primary transition-colors {{ $isMaint ? 'bg-warning/10 border-warning/40 text-warning' : 'bg-success/10 border-success/30 text-success' }}"
                  >
                    <option value="active" @selected(! $isMaint)>Aktif</option>
                    <option value="maintenance" @selected($isMaint)>Maintenance</option>
                  </select>
                </form>
              </div>
            </div>
          @endforeach
        </div>
      </nav>

      <!-- Sidebar Footer: Dev Info & Actions -->
      <div class="p-3 border-t border-light-outline-variant bg-light-surface-container-low/60 flex flex-col gap-2 shrink-0">
        <div class="px-2 py-1 flex items-center gap-2 min-w-0">
          <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-light-surface-container text-light-primary shrink-0" aria-hidden="true">
            <span class="material-symbols-outlined text-[16px]">person</span>
          </span>
          <div class="flex flex-col min-w-0">
            <span class="font-label text-label-md text-light-on-surface truncate">{{ auth()->user()->name }}</span>
            <span class="font-mono text-[11px] text-light-on-surface-variant truncate">{{ auth()->user()->email }}</span>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-1.5">
          <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-1 px-2.5 py-2 min-h-[36px] rounded-md border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:text-light-primary transition-colors font-label text-label-md whitespace-nowrap">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">home</span>
            Beranda
          </a>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full inline-flex items-center justify-center gap-1 px-2.5 py-2 min-h-[36px] rounded-md bg-light-surface-container border border-light-outline-variant text-light-primary hover:bg-light-primary hover:text-light-on-primary transition-colors font-label text-label-md whitespace-nowrap">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">logout</span>
              Logout
            </button>
          </form>
        </div>
      </div>
    </aside>

    <!-- Main Right Column -->
    <div class="flex-1 min-w-0 flex flex-col">
      <!-- Top Bar -->
      <header class="sticky top-0 z-30 h-14 sm:h-16 bg-light-surface/95 backdrop-blur-sm border-b border-light-outline-variant px-gutter-md sm:px-gutter-lg flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5 min-w-0">
          <button
            type="button"
            data-open-admin-sidebar
            aria-label="Buka menu modul admin"
            aria-controls="admin-sidebar"
            aria-expanded="false"
            class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:text-light-primary transition-colors shrink-0 touch-manipulation"
          >
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu</span>
          </button>
          <div class="flex flex-col min-w-0">
            <span class="font-headline text-[16px] leading-5 sm:text-title-lg text-light-on-surface truncate">@yield('page_title', 'Dashboard Admin')</span>
            @hasSection('page_subtitle')
              <span class="hidden sm:inline font-body text-[12px] leading-4 text-light-on-surface-variant truncate">@yield('page_subtitle')</span>
            @endif
          </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
          @yield('topbar_actions')
        </div>
      </header>

      <!-- Workspace Content -->
      <main id="top" class="flex-1 w-full">
        @yield('content')
      </main>
    </div>

  </div>

  <!-- Live Toast Notification for Status Updates -->
  <div
    id="admin-status-toast"
    role="status"
    aria-live="polite"
    class="hidden fixed bottom-4 right-4 z-50 max-w-[360px] px-4 py-3 rounded-lg border shadow-lg font-label text-label-md flex items-center gap-2"
  ></div>

  @stack('modals')
  <x-jp-global-loader />
  @stack('scripts')
</body>
</html>
