@extends('layouts.app')

@section('page_id', 'dev-login')
@section('title', 'Login Developer Admin — Nihongo Drill')
@section('meta_description', 'Halaman login khusus Developer untuk mengelola bank soal Admin Nihongo Drill.')
@section('meta_robots', 'noindex, nofollow')

@section('header_actions')
  <a href="{{ route('home') }}" title="Kembali ke Beranda" aria-label="Kembali ke Beranda" class="inline-flex items-center justify-center gap-gutter-xs px-3 sm:px-gutter-md py-gutter-sm min-h-[40px] rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary hover:text-light-primary active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-all duration-state-change ease-state-change whitespace-nowrap touch-manipulation">
    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
    <span class="font-label text-label-lg" data-design-text-token="label-lg">Beranda</span>
  </a>
@endsection

@section('content')
  <section class="flex-1 flex items-center justify-center px-gutter-md sm:px-page-margin py-gutter-xl sm:py-section bg-jp-seigaiha min-h-[calc(100dvh-132px)]">
    <div class="w-full max-w-[440px] rounded-lg border border-light-outline-variant bg-light-surface shadow-md p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">

      <!-- Card Header -->
      <div class="flex flex-col items-center text-center gap-gutter-sm">
        <span class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-light-surface-container text-light-primary border border-light-outline-variant" aria-hidden="true">
          <span class="material-symbols-outlined text-[28px]">admin_panel_settings</span>
        </span>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-light-surface-container-low border border-light-outline-variant font-mono text-mono-sm text-light-primary">
          <span class="material-symbols-outlined text-[14px]" aria-hidden="true">code</span>
          Khusus Developer
        </span>
        <h1 class="font-display text-[24px] leading-[32px] sm:text-headline-md text-light-on-surface">
          Login Admin Panel
        </h1>
        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
          Masuk dengan akun Developer untuk mengelola bank soal dan konten latihan Nihongo Drill.
        </p>
      </div>

      @if ($errors->any())
        <div role="alert" class="p-3 sm:p-gutter-md rounded-md bg-light-error-container border border-light-error/30 text-light-on-error-container flex items-start gap-2.5">
          <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5" aria-hidden="true">error</span>
          <div class="flex flex-col gap-1 font-body text-body-md">
            @foreach ($errors->all() as $error)
              <span>{{ $error }}</span>
            @endforeach
          </div>
        </div>
      @endif

      <form method="POST" action="{{ route('login.attempt') }}" class="flex flex-col gap-gutter-md" novalidate>
        @csrf

        <!-- Email -->
        <div class="flex flex-col gap-1.5">
          <label for="email" class="font-label text-label-lg text-light-on-surface">
            Email Developer
          </label>
          <input
            id="email"
            name="email"
            type="email"
            value="{{ old('email') }}"
            required
            autofocus
            autocomplete="username"
            placeholder="dev@nippondrill.local"
            class="w-full min-h-[44px] px-3.5 py-2.5 rounded-md border border-light-outline-variant bg-light-surface text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-light-primary font-body text-body-md"
          >
        </div>

        <!-- Password -->
        <div class="flex flex-col gap-1.5">
          <label for="password" class="font-label text-label-lg text-light-on-surface">
            Password
          </label>
          <div class="relative">
            <input
              id="password"
              name="password"
              type="password"
              required
              autocomplete="current-password"
              placeholder="Masukkan password"
              class="w-full min-h-[44px] pl-3.5 pr-11 py-2.5 rounded-md border border-light-outline-variant bg-light-surface text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-light-primary font-body text-body-md"
            >
            <button
              type="button"
              data-toggle-password
              aria-label="Tampilkan password"
              class="absolute inset-y-0 right-1 inline-flex items-center justify-center w-9 h-9 my-auto rounded-full text-light-on-surface-variant hover:text-light-primary transition-colors touch-manipulation"
            >
              <span id="password-eye-icon" class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
            </button>
          </div>
        </div>

        <!-- Remember Me -->
        <label class="inline-flex items-center gap-2 cursor-pointer select-none w-fit">
          <input
            type="checkbox"
            name="remember"
            value="1"
            @checked(old('remember'))
            class="rounded-sm border-light-outline text-light-primary focus:ring-light-primary"
          >
          <span class="font-body text-body-md text-light-on-surface-variant">Ingat sesi login saya</span>
        </label>

        <!-- Submit -->
        <button
          type="submit"
          class="jp-btn w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 min-h-[46px] rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary touch-manipulation mt-1"
        >
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
          <span class="font-label text-label-lg">Masuk ke Halaman Admin</span>
        </button>
      </form>

      <p class="font-body text-[12px] leading-5 text-light-on-surface-variant text-center pt-gutter-sm border-t border-light-outline-variant">
        Pengguna umum tidak memerlukan login untuk berlatih di seluruh modul Nihongo Drill.
      </p>
    </div>
  </section>
@endsection
