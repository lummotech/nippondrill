@extends('layouts.admin')

@section('page_id', 'admin-basic-words')
@section('title', 'Admin Bank Soal Baca Kata Dasar — Nihongo Drill')
@section('page_title', 'Hiragana & Katakana • Baca Kata Dasar')
@section('page_subtitle', 'Kelola bank soal kata dasar & bulk import Excel (.xlsx)')

@section('topbar_actions')
  <a href="{{ route('hiragana-katakana.baca-kata') }}" title="Buka halaman latihan Baca Kata Dasar" class="inline-flex items-center justify-center gap-1.5 px-3 sm:px-gutter-md py-2 min-h-[38px] sm:min-h-[40px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:text-light-primary transition-colors whitespace-nowrap touch-manipulation">
    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
    <span class="font-label text-label-md sm:text-label-lg hidden xs:inline">Lihat Modul</span>
  </a>
@endsection

@section('content')
  <!-- Main Admin Container -->
  <div
    id="admin-basic-words-app"
    data-store-url="{{ route('admin.basic-words.store') }}"
    data-update-base-url="{{ url('/admin/baca-kata') }}"
    class="max-w-[1120px] w-full mx-auto px-gutter-md sm:px-gutter-lg py-gutter-md sm:py-gutter-lg flex flex-col gap-gutter-md sm:gap-gutter-lg"
  >

    <!-- Action Bar -->
    <div class="p-3.5 sm:p-gutter-md rounded-lg border border-light-outline-variant bg-light-surface shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div class="flex flex-col gap-0.5 min-w-0">
        <span class="font-mono text-[11px] text-light-primary uppercase">Modul Hafalan › Hiragana &amp; Katakana</span>
        <h1 class="font-display text-[20px] leading-[28px] sm:text-headline-md text-light-on-surface">
          Bank Soal Baca Kata Dasar
        </h1>
      </div>

      <div class="flex flex-wrap items-center gap-2 shrink-0">
        <button
          type="button"
          data-open-import-modal
          class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-4 py-2.5 min-h-[42px] rounded-full border border-light-primary bg-light-surface text-light-primary hover:bg-light-surface-container active:scale-[0.98] transition-all whitespace-nowrap touch-manipulation"
        >
          <span class="material-symbols-outlined text-[19px]" aria-hidden="true">upload_file</span>
          <span class="font-label text-label-lg">Bulk Import Excel</span>
        </button>
        <button
          type="button"
          data-open-create-modal
          class="jp-btn flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-4 py-2.5 min-h-[42px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] whitespace-nowrap touch-manipulation"
        >
          <span class="material-symbols-outlined text-[19px]" aria-hidden="true">add</span>
          <span class="font-label text-label-lg">Tambah Kata</span>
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
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-gutter-md">
      <div class="p-3.5 sm:p-gutter-md rounded-lg border border-light-outline-variant bg-light-surface shadow-sm flex flex-col gap-1">
        <span class="font-label text-label-md text-light-on-surface-variant">Total Soal</span>
        <span class="font-display text-[26px] leading-8 text-light-on-surface tabular-nums">{{ number_format($stats['total']) }}</span>
      </div>
      <div class="p-3.5 sm:p-gutter-md rounded-lg border border-light-outline-variant bg-light-surface shadow-sm flex flex-col gap-1">
        <span class="font-label text-label-md text-light-on-surface-variant">Hiragana (あ)</span>
        <span class="font-display text-[26px] leading-8 text-light-primary tabular-nums">{{ number_format($stats['hiragana']) }}</span>
      </div>
      <div class="p-3.5 sm:p-gutter-md rounded-lg border border-light-outline-variant bg-light-surface shadow-sm flex flex-col gap-1">
        <span class="font-label text-label-md text-light-on-surface-variant">Katakana (ア)</span>
        <span class="font-display text-[26px] leading-8 text-light-primary tabular-nums">{{ number_format($stats['katakana']) }}</span>
      </div>
      <div class="p-3.5 sm:p-gutter-md rounded-lg border border-light-outline-variant bg-light-surface shadow-sm flex flex-col gap-1">
        <span class="font-label text-label-md text-light-on-surface-variant">Status Aktif</span>
        <span class="font-display text-[26px] leading-8 text-success tabular-nums">{{ number_format($stats['active']) }}</span>
      </div>
    </div>

    <!-- Search & Filter Bar -->
    <form method="GET" action="{{ route('admin.basic-words.index') }}" class="p-3.5 sm:p-gutter-md rounded-lg border border-light-outline-variant bg-light-surface shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5 sm:gap-3 items-end">
      <div class="lg:col-span-4 flex flex-col gap-1">
        <label for="filter-q" class="font-label text-label-md text-light-on-surface-variant">Cari Kata / Romaji / Arti</label>
        <input
          id="filter-q"
          name="q"
          type="search"
          value="{{ $search }}"
          placeholder="Contoh: ねこ, neko, kucing..."
          class="w-full min-h-[40px] px-3 py-2 rounded-md border border-light-outline-variant bg-light-surface text-light-on-surface focus:border-light-primary focus:ring-light-primary font-body text-body-md"
        >
      </div>

      <div class="lg:col-span-2 flex flex-col gap-1">
        <label for="filter-script" class="font-label text-label-md text-light-on-surface-variant">Aksara</label>
        <select id="filter-script" name="script" class="w-full min-h-[40px] px-3 py-2 rounded-md border border-light-outline-variant bg-light-surface text-light-on-surface focus:border-light-primary focus:ring-light-primary font-body text-body-md">
          <option value="all" @selected($script === 'all')>Semua</option>
          <option value="hiragana" @selected($script === 'hiragana')>Hiragana</option>
          <option value="katakana" @selected($script === 'katakana')>Katakana</option>
        </select>
      </div>

      <div class="lg:col-span-2 flex flex-col gap-1">
        <label for="filter-len" class="font-label text-label-md text-light-on-surface-variant">Panjang</label>
        <select id="filter-len" name="len" class="w-full min-h-[40px] px-3 py-2 rounded-md border border-light-outline-variant bg-light-surface text-light-on-surface focus:border-light-primary focus:ring-light-primary font-body text-body-md">
          <option value="all" @selected($length === 'all')>Semua</option>
          <option value="short" @selected($length === 'short')>2 Suku Kata</option>
          <option value="medium" @selected($length === 'medium')>3+ Suku Kata</option>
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

      <div class="lg:col-span-2 flex items-center gap-2">
        <button type="submit" class="flex-1 inline-flex items-center justify-center gap-1 px-3 py-2 min-h-[40px] rounded-md bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors font-label text-label-md">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
          Filter
        </button>
        @if ($search !== '' || $script !== 'all' || $length !== 'all' || $status !== 'all')
          <a href="{{ route('admin.basic-words.index') }}" title="Reset filter" class="inline-flex items-center justify-center px-3 py-2 min-h-[40px] rounded-md border border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary font-label text-label-md">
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
              <th class="px-4 py-3">Kata</th>
              <th class="px-4 py-3">Romaji</th>
              <th class="px-4 py-3">Arti</th>
              <th class="px-4 py-3">Aksara</th>
              <th class="px-4 py-3">Panjang</th>
              <th class="px-4 py-3">Status</th>
              <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-outline-variant/60 font-body text-body-md">
            @forelse ($words as $item)
              <tr class="hover:bg-light-surface-container-low/60 transition-colors">
                <td class="px-4 py-3 font-headline text-[18px] text-light-primary whitespace-nowrap" lang="ja">{{ $item->word }}</td>
                <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface whitespace-nowrap">{{ $item->romaji }}</td>
                <td class="px-4 py-3 text-light-on-surface">{{ $item->meaning }}</td>
                <td class="px-4 py-3 whitespace-nowrap">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-mono text-[11px] border border-light-outline-variant {{ $item->script === 'hiragana' ? 'bg-light-surface-container text-light-primary' : 'bg-light-surface-container-low text-light-on-surface' }}">
                    {{ ucfirst($item->script) }}
                  </span>
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-light-on-surface-variant">
                  <span class="font-mono text-[11px]">{{ $item->length_label }}</span>
                </td>
                <td class="px-4 py-3 whitespace-nowrap">
                  <form method="POST" action="{{ route('admin.basic-words.toggle', array_merge(['basicWord' => $item->id], request()->only(['q', 'script', 'len', 'status', 'page']))) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" title="Klik untuk ubah status" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full font-label text-[12px] border transition-colors {{ $item->is_active ? 'bg-success/10 border-success/30 text-success hover:bg-success/20' : 'bg-light-surface-dim border-light-outline-variant text-light-on-surface-variant hover:border-light-primary' }}">
                      <span class="w-1.5 h-1.5 rounded-full {{ $item->is_active ? 'bg-success' : 'bg-light-outline' }}"></span>
                      {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                    </button>
                  </form>
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-right">
                  <div class="inline-flex items-center justify-end gap-1.5">
                    <button
                      type="button"
                      data-edit-word="{{ json_encode($item->only(['id', 'word', 'romaji', 'meaning', 'script', 'length_category', 'length_label', 'is_active'])) }}"
                      title="Edit kata"
                      class="inline-flex items-center justify-center gap-1 px-2.5 py-1.5 rounded-md border border-light-outline-variant text-light-on-surface hover:border-light-primary hover:text-light-primary transition-colors font-label text-[12px]"
                    >
                      <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                      Edit
                    </button>
                    <form
                      method="POST"
                      action="{{ route('admin.basic-words.destroy', array_merge(['basicWord' => $item->id], request()->only(['q', 'script', 'len', 'status', 'page']))) }}"
                      data-confirm-delete="Hapus kata {{ $item->word }} ({{ $item->romaji }})?"
                    >
                      @csrf
                      @method('DELETE')
                      <button type="submit" title="Hapus kata" class="inline-flex items-center justify-center gap-1 px-2.5 py-1.5 rounded-md border border-light-outline-variant text-light-error hover:bg-light-error-container hover:border-light-error transition-colors font-label text-[12px]">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
                        Hapus
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="px-4 py-10 text-center text-light-on-surface-variant">
                  Belum ada data kata yang cocok dengan filter ini.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($words->hasPages())
        <div class="px-4 py-3 border-t border-light-outline-variant bg-light-surface-container-low/50">
          {{ $words->links() }}
        </div>
      @endif
    </section>

  </div>
@endsection

@push('modals')
  <!-- Create / Edit Word Modal -->
  <div id="word-form-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-gutter-md bg-light-inverse-surface/40 backdrop-blur-[2px]" role="dialog" aria-modal="true" aria-labelledby="word-modal-title">
    <div class="w-full max-w-[500px] max-h-[90dvh] overflow-y-auto rounded-lg border border-light-outline-variant bg-light-surface p-gutter-md sm:p-gutter-lg shadow-xl flex flex-col gap-gutter-md">
      <div class="flex items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-0.5">
          <span class="font-mono text-mono-sm text-light-primary">MODUL BACA KATA DASAR</span>
          <h2 id="word-modal-title" class="font-headline text-[20px] leading-7 sm:text-headline-md text-light-on-surface">Tambah Kata Baru</h2>
        </div>
        <button type="button" data-close-admin-modal aria-label="Tutup dialog" class="inline-flex items-center justify-center w-9 h-9 rounded-full border border-light-outline-variant text-light-on-surface-variant hover:text-light-primary hover:border-light-primary">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
        </button>
      </div>

      <form id="word-crud-form" method="POST" action="{{ route('admin.basic-words.store') }}" class="flex flex-col gap-3.5">
        @csrf
        <input type="hidden" name="_method" id="word-form-method" value="POST">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div class="flex flex-col gap-1">
            <label for="input-word" class="font-label text-label-md text-light-on-surface">Kata Jepang *</label>
            <input id="input-word" name="word" type="text" required maxlength="100" placeholder="Contoh: ねこ / パン" class="w-full min-h-[42px] px-3 py-2 rounded-md border border-light-outline-variant focus:border-light-primary focus:ring-light-primary font-headline text-title-md">
          </div>
          <div class="flex flex-col gap-1">
            <label for="input-romaji" class="font-label text-label-md text-light-on-surface">Romaji (Jawaban) *</label>
            <input id="input-romaji" name="romaji" type="text" required maxlength="120" placeholder="Contoh: neko / pan" class="w-full min-h-[42px] px-3 py-2 rounded-md border border-light-outline-variant focus:border-light-primary focus:ring-light-primary font-mono text-body-md">
          </div>
        </div>

        <div class="flex flex-col gap-1">
          <label for="input-meaning" class="font-label text-label-md text-light-on-surface">Arti Bahasa Indonesia *</label>
          <input id="input-meaning" name="meaning" type="text" required maxlength="255" placeholder="Contoh: kucing / roti" class="w-full min-h-[42px] px-3 py-2 rounded-md border border-light-outline-variant focus:border-light-primary focus:ring-light-primary font-body text-body-md">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div class="flex flex-col gap-1">
            <label for="input-script" class="font-label text-label-md text-light-on-surface">Aksara *</label>
            <select id="input-script" name="script" required class="w-full min-h-[42px] px-3 py-2 rounded-md border border-light-outline-variant focus:border-light-primary focus:ring-light-primary font-body text-body-md">
              <option value="hiragana">Hiragana</option>
              <option value="katakana">Katakana</option>
            </select>
          </div>
          <div class="flex flex-col gap-1">
            <label for="input-length-category" class="font-label text-label-md text-light-on-surface">Kategori Panjang *</label>
            <select id="input-length-category" name="length_category" required class="w-full min-h-[42px] px-3 py-2 rounded-md border border-light-outline-variant focus:border-light-primary focus:ring-light-primary font-body text-body-md">
              <option value="short">short (2 Suku Kata)</option>
              <option value="medium">medium (3+ Suku Kata)</option>
            </select>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-center">
          <div class="flex flex-col gap-1">
            <label for="input-length-label" class="font-label text-label-md text-light-on-surface">Label Panjang (Opsional)</label>
            <input id="input-length-label" name="length_label" type="text" maxlength="40" placeholder="2 Suku Kata / 3 Suku Kata" class="w-full min-h-[42px] px-3 py-2 rounded-md border border-light-outline-variant focus:border-light-primary focus:ring-light-primary font-body text-body-md">
          </div>
          <label class="inline-flex items-center gap-2 pt-2 sm:pt-5 cursor-pointer select-none">
            <input id="input-is-active" name="is_active" type="checkbox" value="1" checked class="rounded-sm border-light-outline text-light-primary focus:ring-light-primary">
            <span class="font-label text-label-md text-light-on-surface">Aktif di modul latihan</span>
          </label>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 pt-3 border-t border-light-outline-variant">
          <button type="button" data-close-admin-modal class="w-full sm:w-auto px-5 py-2.5 min-h-[42px] rounded-full border border-light-outline-variant text-light-on-surface hover:border-light-primary font-label text-label-lg">
            Batal
          </button>
          <button type="submit" id="word-form-submit" class="w-full sm:w-auto px-5 py-2.5 min-h-[42px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-lg">
            Simpan Kata
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Bulk Import Excel Modal -->
  <div id="bulk-import-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-gutter-md bg-light-inverse-surface/40 backdrop-blur-[2px]" role="dialog" aria-modal="true" aria-labelledby="import-modal-title">
    <div class="w-full max-w-[560px] max-h-[90dvh] overflow-y-auto rounded-lg border border-light-outline-variant bg-light-surface p-gutter-md sm:p-gutter-lg shadow-xl flex flex-col gap-gutter-md">
      <div class="flex items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-0.5">
          <span class="font-mono text-mono-sm text-light-primary">BULK INPUT EXCEL</span>
          <h2 id="import-modal-title" class="font-headline text-[20px] leading-7 sm:text-headline-md text-light-on-surface">Import Massal Soal (.xlsx / .csv)</h2>
        </div>
        <button type="button" data-close-admin-modal aria-label="Tutup dialog" class="inline-flex items-center justify-center w-9 h-9 rounded-full border border-light-outline-variant text-light-on-surface-variant hover:text-light-primary hover:border-light-primary">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
        </button>
      </div>

      <!-- Step 1: Download Template -->
      <div class="p-3.5 sm:p-gutter-md rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-3">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
          <div class="flex flex-col gap-0.5">
            <span class="font-label text-label-lg text-light-on-surface">1. Unduh Template Excel Resmi</span>
            <span class="font-body text-[13px] text-light-on-surface-variant">Sudah termasuk contoh 4 baris + sheet Panduan Pengisian.</span>
          </div>
          <a href="{{ route('admin.basic-words.template') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 min-h-[40px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors whitespace-nowrap shrink-0 font-label text-label-md">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span>
            Unduh Template (.xlsx)
          </a>
        </div>

        <div class="overflow-x-auto rounded border border-light-outline-variant bg-light-surface">
          <table class="w-full text-left font-mono text-[11px] border-collapse">
            <thead>
              <tr class="bg-light-primary text-light-on-primary">
                <th class="px-2 py-1.5">word</th>
                <th class="px-2 py-1.5">romaji</th>
                <th class="px-2 py-1.5">meaning</th>
                <th class="px-2 py-1.5">script</th>
                <th class="px-2 py-1.5">length_category</th>
                <th class="px-2 py-1.5">length_label</th>
                <th class="px-2 py-1.5">is_active</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant/60 text-light-on-surface-variant">
              <tr>
                <td class="px-2 py-1.5" lang="ja">ねこ</td>
                <td class="px-2 py-1.5">neko</td>
                <td class="px-2 py-1.5">kucing</td>
                <td class="px-2 py-1.5">hiragana</td>
                <td class="px-2 py-1.5">short</td>
                <td class="px-2 py-1.5">2 Suku Kata</td>
                <td class="px-2 py-1.5">1</td>
              </tr>
              <tr>
                <td class="px-2 py-1.5" lang="ja">コーヒー</td>
                <td class="px-2 py-1.5">koohii</td>
                <td class="px-2 py-1.5">kopi</td>
                <td class="px-2 py-1.5">katakana</td>
                <td class="px-2 py-1.5">medium</td>
                <td class="px-2 py-1.5">Kata Panjang</td>
                <td class="px-2 py-1.5">1</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Step 2: Upload Form -->
      <form method="POST" action="{{ route('admin.basic-words.import') }}" enctype="multipart/form-data" data-loading-text="Mengimpor kata dari Excel..." data-loading-glyph="あ" class="flex flex-col gap-3.5">
        @csrf
        <div class="flex flex-col gap-1.5">
          <label for="excel-file-input" class="font-label text-label-lg text-light-on-surface">2. Unggah File Excel / CSV</label>
          <input
            id="excel-file-input"
            name="excel_file"
            type="file"
            required
            accept=".xlsx,.csv"
            class="block w-full text-body-md text-light-on-surface file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:font-label file:text-label-md file:bg-light-surface-container file:text-light-primary hover:file:bg-light-secondary-container border border-light-outline-variant rounded-md p-2 bg-light-surface"
          >
          <p class="font-body text-[12px] text-light-on-surface-variant">
            Mendukung 1.000+ baris sekaligus (maks. 10 MB). Kata yang sudah ada (kombinasi <code class="font-mono">word + script</code>) akan otomatis diperbarui tanpa duplikat.
          </p>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 pt-3 border-t border-light-outline-variant">
          <button type="button" data-close-admin-modal class="w-full sm:w-auto px-5 py-2.5 min-h-[42px] rounded-full border border-light-outline-variant text-light-on-surface hover:border-light-primary font-label text-label-lg">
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
