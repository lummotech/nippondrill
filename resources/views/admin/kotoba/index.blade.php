@extends('layouts.admin')

@section('page_id', 'admin-kotoba')
@section('title', 'Admin Bank Kotoba SSW — Nihongo Drill')
@section('page_title', 'Kotoba • Semua SSW')
@section('page_subtitle', 'Kelola kosakata SSW (9 bidang), contoh kalimat & bulk import Excel (.xlsx)')

@section('topbar_actions')
  <a href="{{ route('kotoba.index') }}" title="Buka halaman Modul Kotoba" class="inline-flex items-center justify-center gap-1.5 px-3 sm:px-gutter-md py-2 min-h-[38px] sm:min-h-[40px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:text-light-primary transition-colors whitespace-nowrap touch-manipulation">
    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
    <span class="font-label text-label-md sm:text-label-lg hidden xs:inline">Lihat Modul</span>
  </a>
@endsection

@section('content')
  <div
    id="admin-kotoba-app"
    data-store-url="{{ route('admin.kotoba.store') }}"
    data-update-base-url="{{ url('/admin/kotoba') }}"
    class="max-w-[1120px] w-full mx-auto px-gutter-md sm:px-gutter-lg py-gutter-md sm:py-gutter-lg flex flex-col gap-gutter-md sm:gap-gutter-lg"
  >

    <!-- Action Bar -->
    <div class="p-3.5 sm:p-gutter-md rounded-lg border border-light-outline-variant bg-light-surface shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div class="flex flex-col gap-0.5 min-w-0">
        <span class="font-mono text-[11px] text-light-primary uppercase">Modul Hafalan › Kotoba (Semua SSW)</span>
        <h1 class="font-display text-[20px] leading-[28px] sm:text-headline-md text-light-on-surface">
          Bank Kosakata SSW
        </h1>
      </div>

      <div class="flex flex-wrap items-center gap-2 shrink-0">
        <button
          type="button"
          data-open-kotoba-import
          class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-4 py-2.5 min-h-[42px] rounded-full border border-light-primary bg-light-surface text-light-primary hover:bg-light-surface-container active:scale-[0.98] transition-all whitespace-nowrap touch-manipulation"
        >
          <span class="material-symbols-outlined text-[19px]" aria-hidden="true">upload_file</span>
          <span class="font-label text-label-lg">Bulk Import Excel</span>
        </button>
        <button
          type="button"
          data-open-kotoba-create
          class="jp-btn flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-4 py-2.5 min-h-[42px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] whitespace-nowrap touch-manipulation"
        >
          <span class="material-symbols-outlined text-[19px]" aria-hidden="true">add</span>
          <span class="font-label text-label-lg">Tambah Kotoba</span>
        </button>
      </div>
    </div>

    <!-- Alerts -->
    @if (session('status'))
      <div role="status" class="p-3.5 sm:p-gutter-md rounded-lg bg-success/10 border border-success/30 text-success flex items-start gap-2.5">
        <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
        <div class="flex flex-col gap-1 font-label text-label-md">
          <span>{{ session('status') }}</span>
          @if (session('import_errors') && count(session('import_errors')) > 0)
            <ul class="list-disc list-inside font-body text-body-md text-light-error mt-1 space-y-0.5">
              @foreach (session('import_errors') as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          @endif
        </div>
      </div>
    @endif

    @if ($errors->any())
      <div role="alert" class="p-3.5 sm:p-gutter-md rounded-lg bg-light-error-container border border-light-error/30 text-light-on-error-container flex items-start gap-2.5">
        <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5" aria-hidden="true">error</span>
        <div class="flex flex-col gap-1 font-body text-body-md">
          <span class="font-label text-label-lg">Terjadi kesalahan input:</span>
          <ul class="list-disc list-inside space-y-0.5">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      </div>
    @endif

    <!-- Stats Row -->
    <div class="grid grid-cols-3 gap-2 sm:gap-3">
      <div class="p-2.5 sm:p-3 rounded-lg border border-light-outline-variant bg-light-surface shadow-sm flex flex-col gap-0.5">
        <span class="font-label text-[11px] text-light-on-surface-variant truncate">Total Kotoba</span>
        <span class="font-display text-[18px] xs:text-[20px] sm:text-[22px] leading-6 sm:leading-7 text-light-on-surface tabular-nums">{{ number_format($stats['total']) }}</span>
      </div>
      <div class="p-2.5 sm:p-3 rounded-lg border border-light-outline-variant bg-light-surface shadow-sm flex flex-col gap-0.5">
        <span class="font-label text-[11px] text-success truncate">Aktif di Latihan</span>
        <span class="font-display text-[18px] xs:text-[20px] sm:text-[22px] leading-6 sm:leading-7 text-success tabular-nums">{{ number_format($stats['active']) }}</span>
      </div>
      <div class="p-2.5 sm:p-3 rounded-lg border border-light-outline-variant bg-light-surface shadow-sm flex flex-col gap-0.5">
        <span class="font-label text-[11px] text-light-primary truncate">Bidang SSW</span>
        <span class="font-display text-[18px] xs:text-[20px] sm:text-[22px] leading-6 sm:leading-7 text-light-primary tabular-nums">{{ number_format($stats['categories']) }}</span>
      </div>
    </div>

    <!-- Search & Filter Bar -->
    <form method="GET" action="{{ route('admin.kotoba.index') }}" class="p-3.5 sm:p-gutter-md rounded-lg border border-light-outline-variant bg-light-surface shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5 sm:gap-3 items-end">
      <div class="lg:col-span-5 flex flex-col gap-1">
        <label for="filter-q" class="font-label text-label-md text-light-on-surface-variant">Cari Kata / Bacaan / Romaji / Arti</label>
        <input
          id="filter-q"
          name="q"
          type="search"
          value="{{ $search }}"
          placeholder="Contoh: 挨拶, aisatsu, tekanan darah..."
          class="w-full min-h-[40px] px-3 py-2 rounded-md border border-light-outline-variant bg-light-surface text-light-on-surface focus:border-light-primary focus:ring-light-primary font-body text-body-md"
        >
      </div>

      <div class="lg:col-span-2 flex flex-col gap-1">
        <label for="filter-cat" class="font-label text-label-md text-light-on-surface-variant">Bidang SSW</label>
        <select id="filter-cat" name="category" class="w-full min-h-[40px] px-3 py-2 rounded-md border border-light-outline-variant bg-light-surface text-light-on-surface focus:border-light-primary focus:ring-light-primary font-body text-body-md">
          <option value="all" @selected($category === 'all')>Semua</option>
          @foreach (\App\Models\Kotoba::CATEGORIES as $catKey)
            <option value="{{ $catKey }}" @selected($category === $catKey)>{{ \App\Models\Kotoba::CATEGORY_LABELS[$catKey] }}</option>
          @endforeach
        </select>
      </div>

      <div class="lg:col-span-2 flex flex-col gap-1">
        <label for="filter-status" class="font-label text-label-md text-light-on-surface-variant">Status</label>
        <select id="filter-status" name="status" class="w-full min-h-[40px] px-3 py-2 rounded-md border border-light-outline-variant bg-light-surface text-light-on-surface focus:border-light-primary focus:ring-light-primary font-body text-body-md">
          <option value="all" @selected($status === 'all')>Semua</option>
          <option value="active" @selected($status === 'active')>Aktif</option>
          <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
        </select>
      </div>

      <div class="lg:col-span-3 flex items-center gap-2">
        <button type="submit" class="flex-1 inline-flex items-center justify-center gap-1 px-3 py-2 min-h-[40px] rounded-md bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors font-label text-label-md">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
          Filter
        </button>
        @if ($search !== '' || $category !== 'all' || $status !== 'all')
          <a href="{{ route('admin.kotoba.index') }}" class="inline-flex items-center justify-center px-3 py-2 min-h-[40px] rounded-md border border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary font-label text-label-md">
            Reset
          </a>
        @endif
      </div>
    </form>

    <!-- Data Table -->
    <section class="rounded-lg border border-light-outline-variant bg-light-surface shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-light-surface-container-low border-b border-light-outline-variant text-light-on-surface-variant font-label text-label-md">
              <th class="px-3 sm:px-4 py-3">Kata</th>
              <th class="px-3 sm:px-4 py-3">Bacaan &amp; Romaji</th>
              <th class="px-3 sm:px-4 py-3">Arti</th>
              <th class="px-3 sm:px-4 py-3">Bidang SSW</th>
              <th class="px-3 sm:px-4 py-3">Status</th>
              <th class="px-3 sm:px-4 py-3 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-outline-variant/60 font-body text-body-md">
            @forelse ($kotobas as $item)
              <tr class="hover:bg-light-surface-container-low/60 transition-colors">
                <td class="px-3 sm:px-4 py-2.5 sm:py-3 font-headline text-[18px] text-light-primary whitespace-nowrap" lang="ja">{{ $item->word }}</td>
                <td class="px-3 sm:px-4 py-2.5 sm:py-3 whitespace-nowrap">
                  <div class="flex flex-col">
                    <span lang="ja" class="font-mono text-[12px] text-light-on-surface">{{ $item->reading }}</span>
                    <span class="font-mono text-[11px] text-light-outline">{{ $item->romaji }}</span>
                  </div>
                </td>
                <td class="px-3 sm:px-4 py-2.5 sm:py-3 text-light-on-surface font-medium">{{ $item->meaning }}</td>
                <td class="px-3 sm:px-4 py-2.5 sm:py-3 whitespace-nowrap">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-mono text-[11px] bg-light-surface-container text-light-primary border border-light-outline-variant">
                    {{ \App\Models\Kotoba::CATEGORY_LABELS[$item->category] ?? $item->category }}
                  </span>
                </td>
                <td class="px-3 sm:px-4 py-2.5 sm:py-3 whitespace-nowrap">
                  <form method="POST" action="{{ route('admin.kotoba.toggle', array_merge(['kotoba' => $item->id], request()->only(['q', 'category', 'status', 'page']))) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" title="Klik untuk ubah status" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full font-label text-[12px] border transition-colors {{ $item->is_active ? 'bg-success/10 border-success/30 text-success hover:bg-success/20' : 'bg-light-surface-dim border-light-outline-variant text-light-on-surface-variant hover:border-light-primary' }}">
                      <span class="w-1.5 h-1.5 rounded-full {{ $item->is_active ? 'bg-success' : 'bg-light-outline' }}"></span>
                      {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                    </button>
                  </form>
                </td>
                <td class="px-3 sm:px-4 py-2.5 sm:py-3 whitespace-nowrap text-right">
                  <div class="inline-flex items-center justify-end gap-1.5">
                    <button
                      type="button"
                      data-edit-kotoba="{{ json_encode($item->only(['id', 'word', 'reading', 'romaji', 'meaning', 'category', 'example_jp', 'example_id', 'is_active'])) }}"
                      title="Edit Kotoba"
                      class="inline-flex items-center justify-center gap-1 px-2.5 py-1.5 rounded-md border border-light-outline-variant text-light-on-surface hover:border-light-primary hover:text-light-primary transition-colors font-label text-[12px]"
                    >
                      <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                      Edit
                    </button>
                    <form
                      method="POST"
                      action="{{ route('admin.kotoba.destroy', array_merge(['kotoba' => $item->id], request()->only(['q', 'category', 'status', 'page']))) }}"
                      data-confirm-delete="Hapus Kotoba {{ $item->word }} ({{ $item->meaning }})?"
                    >
                      @csrf
                      @method('DELETE')
                      <button type="submit" title="Hapus Kotoba" class="inline-flex items-center justify-center gap-1 px-2.5 py-1.5 rounded-md border border-light-outline-variant text-light-error hover:bg-light-error-container hover:border-light-error transition-colors font-label text-[12px]">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
                        Hapus
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-4 py-10 text-center text-light-on-surface-variant">
                  Belum ada data Kotoba yang cocok dengan filter ini.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($kotobas->hasPages())
        <div class="px-4 py-3 border-t border-light-outline-variant bg-light-surface-container-low/50">
          {{ $kotobas->links() }}
        </div>
      @endif
    </section>

  </div>
@endsection

@push('modals')
  <!-- Create / Edit Kotoba Modal -->
  <div id="kotoba-form-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-gutter-md bg-light-inverse-surface/40 backdrop-blur-[2px]" role="dialog" aria-modal="true" aria-labelledby="kotoba-modal-title">
    <div class="w-full max-w-[520px] max-h-[90dvh] overflow-y-auto rounded-lg border border-light-outline-variant bg-light-surface p-gutter-md sm:p-gutter-lg shadow-xl flex flex-col gap-gutter-md">
      <div class="flex items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-0.5">
          <span class="font-mono text-mono-sm text-light-primary">MODUL KOTOBA (SEMUA SSW)</span>
          <h2 id="kotoba-modal-title" class="font-headline text-[20px] leading-7 sm:text-headline-md text-light-on-surface">Tambah Kotoba Baru</h2>
        </div>
        <button type="button" data-close-kotoba-modal aria-label="Tutup dialog" class="inline-flex items-center justify-center w-9 h-9 rounded-full border border-light-outline-variant text-light-on-surface-variant hover:text-light-primary hover:border-light-primary">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
        </button>
      </div>

      <form id="kotoba-crud-form" method="POST" action="{{ route('admin.kotoba.store') }}" class="flex flex-col gap-3.5">
        @csrf
        <input type="hidden" name="_method" id="kotoba-form-method" value="POST">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div class="flex flex-col gap-1">
            <label for="input-kotoba-word" class="font-label text-label-md text-light-on-surface">Kata Jepang *</label>
            <input id="input-kotoba-word" name="word" type="text" required maxlength="60" placeholder="Contoh: 挨拶" class="w-full min-h-[42px] px-3 py-2 rounded-md border border-light-outline-variant focus:border-light-primary focus:ring-light-primary font-headline text-title-md">
          </div>
          <div class="flex flex-col gap-1">
            <label for="input-kotoba-category" class="font-label text-label-md text-light-on-surface">Bidang SSW *</label>
            <select id="input-kotoba-category" name="category" required class="w-full min-h-[42px] px-3 py-2 rounded-md border border-light-outline-variant focus:border-light-primary focus:ring-light-primary font-body text-body-md">
              @foreach (\App\Models\Kotoba::CATEGORIES as $catKey)
                <option value="{{ $catKey }}">{{ \App\Models\Kotoba::CATEGORY_LABELS[$catKey] }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div class="flex flex-col gap-1">
            <label for="input-kotoba-reading" class="font-label text-label-md text-light-on-surface">Bacaan Kana *</label>
            <input id="input-kotoba-reading" name="reading" type="text" required maxlength="120" placeholder="Contoh: あいさつ" class="w-full min-h-[42px] px-3 py-2 rounded-md border border-light-outline-variant focus:border-light-primary focus:ring-light-primary font-mono text-body-md">
          </div>
          <div class="flex flex-col gap-1">
            <label for="input-kotoba-romaji" class="font-label text-label-md text-light-on-surface">Romaji (Otomatis jika kosong)</label>
            <input id="input-kotoba-romaji" name="romaji" type="text" maxlength="140" placeholder="Contoh: aisatsu" class="w-full min-h-[42px] px-3 py-2 rounded-md border border-light-outline-variant focus:border-light-primary focus:ring-light-primary font-mono text-body-md">
          </div>
        </div>

        <div class="flex flex-col gap-1">
          <label for="input-kotoba-meaning" class="font-label text-label-md text-light-on-surface">Arti Bahasa Indonesia *</label>
          <input id="input-kotoba-meaning" name="meaning" type="text" required maxlength="255" placeholder="Contoh: Salam / Sapaan" class="w-full min-h-[42px] px-3 py-2 rounded-md border border-light-outline-variant focus:border-light-primary focus:ring-light-primary font-body text-body-md">
        </div>

        <div class="flex flex-col gap-1">
          <label for="input-kotoba-ex-jp" class="font-label text-label-md text-light-on-surface">Contoh Kalimat Jepang (Opsional)</label>
          <input id="input-kotoba-ex-jp" name="example_jp" type="text" maxlength="300" placeholder="Contoh: 毎朝、元気よく挨拶します。" class="w-full min-h-[42px] px-3 py-2 rounded-md border border-light-outline-variant focus:border-light-primary focus:ring-light-primary font-body text-body-md">
        </div>

        <div class="flex flex-col gap-1">
          <label for="input-kotoba-ex-id" class="font-label text-label-md text-light-on-surface">Terjemahan Contoh Kalimat (Opsional)</label>
          <input id="input-kotoba-ex-id" name="example_id" type="text" maxlength="300" placeholder="Contoh: Setiap pagi menyapa dengan bersemangat." class="w-full min-h-[42px] px-3 py-2 rounded-md border border-light-outline-variant focus:border-light-primary focus:ring-light-primary font-body text-body-md">
        </div>

        <label class="inline-flex items-center gap-2 cursor-pointer select-none">
          <input id="input-kotoba-active" name="is_active" type="checkbox" value="1" checked class="rounded-sm border-light-outline text-light-primary focus:ring-light-primary">
          <span class="font-label text-label-md text-light-on-surface">Aktif di modul publik &amp; kuis latihan</span>
        </label>

        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 pt-3 border-t border-light-outline-variant">
          <button type="button" data-close-kotoba-modal class="w-full sm:w-auto px-5 py-2.5 min-h-[42px] rounded-full border border-light-outline-variant text-light-on-surface hover:border-light-primary font-label text-label-lg">
            Batal
          </button>
          <button type="submit" id="kotoba-form-submit" class="w-full sm:w-auto px-5 py-2.5 min-h-[42px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-lg">
            Simpan Kotoba
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Bulk Import Excel Modal -->
  <div id="kotoba-import-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-gutter-md bg-light-inverse-surface/40 backdrop-blur-[2px]" role="dialog" aria-modal="true" aria-labelledby="kotoba-import-title">
    <div class="w-full max-w-[580px] max-h-[90dvh] overflow-y-auto rounded-lg border border-light-outline-variant bg-light-surface p-gutter-md sm:p-gutter-lg shadow-xl flex flex-col gap-gutter-md">
      <div class="flex items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-0.5">
          <span class="font-mono text-mono-sm text-light-primary">BULK INPUT EXCEL KOTOBA SSW</span>
          <h2 id="kotoba-import-title" class="font-headline text-[20px] leading-7 sm:text-headline-md text-light-on-surface">Import Massal Kotoba (.xlsx / .csv)</h2>
        </div>
        <button type="button" data-close-kotoba-modal aria-label="Tutup dialog" class="inline-flex items-center justify-center w-9 h-9 rounded-full border border-light-outline-variant text-light-on-surface-variant hover:text-light-primary hover:border-light-primary">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
        </button>
      </div>

      <div class="p-3.5 sm:p-gutter-md rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-3">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
          <div class="flex flex-col gap-0.5">
            <span class="font-label text-label-lg text-light-on-surface">1. Unduh Template Excel Kotoba Resmi</span>
            <span class="font-body text-[13px] text-light-on-surface-variant">Sudah berisi contoh SSW + sheet Panduan Pengisian.</span>
          </div>
          <a href="{{ route('admin.kotoba.template') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 min-h-[40px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors whitespace-nowrap shrink-0 font-label text-label-md">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span>
            Unduh Template (.xlsx)
          </a>
        </div>

        <div class="overflow-x-auto rounded border border-light-outline-variant bg-light-surface">
          <table class="w-full text-left font-mono text-[11px] border-collapse">
            <thead>
              <tr class="bg-light-primary text-light-on-primary">
                <th class="px-2 py-1.5">word</th>
                <th class="px-2 py-1.5">reading</th>
                <th class="px-2 py-1.5">romaji</th>
                <th class="px-2 py-1.5">meaning</th>
                <th class="px-2 py-1.5">category</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant/60 text-light-on-surface-variant">
              <tr>
                <td class="px-2 py-1.5" lang="ja">血圧</td>
                <td class="px-2 py-1.5" lang="ja">けつあつ</td>
                <td class="px-2 py-1.5">ketsuatsu</td>
                <td class="px-2 py-1.5">Tekanan Darah</td>
                <td class="px-2 py-1.5">kaigo</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <form method="POST" action="{{ route('admin.kotoba.import') }}" enctype="multipart/form-data" data-loading-text="Mengimpor kosakata SSW dari Excel..." data-loading-glyph="言" class="flex flex-col gap-3.5">
        @csrf
        <div class="flex flex-col gap-1.5">
          <label for="kotoba-excel-input" class="font-label text-label-lg text-light-on-surface">2. Unggah File Excel / CSV</label>
          <input
            id="kotoba-excel-input"
            name="excel_file"
            type="file"
            required
            accept=".xlsx,.csv"
            class="block w-full text-body-md text-light-on-surface file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:font-label file:text-label-md file:bg-light-surface-container file:text-light-primary hover:file:bg-light-secondary-container border border-light-outline-variant rounded-md p-2 bg-light-surface"
          >
          <p class="font-body text-[12px] text-light-on-surface-variant">
            Kolom <code class="font-mono">romaji</code> otomatis terisi jika dikosongkan. Kombinasi <code class="font-mono">word + category</code> yang sama otomatis diperbarui tanpa duplikat.
          </p>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 pt-3 border-t border-light-outline-variant">
          <button type="button" data-close-kotoba-modal class="w-full sm:w-auto px-5 py-2.5 min-h-[42px] rounded-full border border-light-outline-variant text-light-on-surface hover:border-light-primary font-label text-label-lg">
            Batal
          </button>
          <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-5 py-2.5 min-h-[42px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">cloud_upload</span>
            Import Sekarang
          </button>
        </div>
      </form>
    </div>
  </div>
@endpush
