@extends('layouts.app')

@section('title', 'Modul Sedang Maintenance — Nihongo Drill')
@section('meta_robots', 'noindex, nofollow')

@section('content')
  <section class="flex-1 flex items-center justify-center px-gutter-md sm:px-page-margin py-gutter-xl sm:py-section bg-jp-seigaiha min-h-[calc(100dvh-132px)]">
    <div class="w-full max-w-[480px] rounded-lg border border-dashed border-warning/50 bg-light-surface shadow-sm p-gutter-lg sm:p-gutter-xl flex flex-col items-center text-center gap-gutter-md">
      <span class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-warning/10 text-warning border border-warning/30" aria-hidden="true">
        <span class="material-symbols-outlined text-[32px]">construction</span>
      </span>

      <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-warning/10 border border-warning/30 font-mono text-mono-sm text-warning">
        Maintenance
      </span>

      <h1 class="font-display text-[24px] leading-[32px] sm:text-headline-md text-light-on-surface text-balance">
        Modul {{ $moduleName ?? 'Latihan' }} Sedang Maintenance
      </h1>

      <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
        Modul ini sedang dalam pemeliharaan atau pembaruan materi oleh tim developer. Silakan coba kembali beberapa saat lagi atau pilih modul lain di beranda.
      </p>

      <a href="{{ route('home') }}" class="jp-btn mt-1 inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-gutter-sm min-h-[44px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary font-label text-label-lg touch-manipulation">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        Kembali ke Beranda
      </a>
    </div>
  </section>
@endsection
