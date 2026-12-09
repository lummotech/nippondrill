@props([
  'glyph' => '日',
  'label' => 'Memuat...',
  'sublabel' => '読み込み中',
  'size' => 'md',
])

@php
  $boxClass = match ($size) {
    'sm' => 'w-12 h-12',
    'lg' => 'w-20 h-20',
    default => 'w-16 h-16',
  };
  $sealClass = match ($size) {
    'sm' => 'w-6 h-6 text-[13px]',
    'lg' => 'w-10 h-10 text-[20px]',
    default => 'w-8 h-8 text-[16px]',
  };
@endphp

<div class="flex flex-col items-center justify-center gap-2.5 text-center select-none" role="status" aria-live="polite">
  <div class="relative {{ $boxClass }} flex items-center justify-center">
    <!-- Enso Brush Circle SVG -->
    <svg class="absolute inset-0 w-full h-full jp-enso-ring" viewBox="0 0 88 88" fill="none" aria-hidden="true">
      <circle cx="44" cy="44" r="35" stroke="#FADCD9" stroke-width="4" stroke-dasharray="180 40" stroke-linecap="round" />
      <circle class="jp-enso-stroke" cx="44" cy="44" r="35" stroke="#C81E2B" stroke-width="4.5" stroke-linecap="round" />
    </svg>

    <!-- Orbiting Sakura Petals -->
    <svg class="absolute inset-0 w-full h-full jp-sakura-orbit" viewBox="0 0 88 88" fill="none" aria-hidden="true">
      <path d="M44 4 C46.5 7, 46.5 11, 44 13 C41.5 11, 41.5 7, 44 4 Z" fill="#FFB3AE" />
      <path d="M78 58 C75 59.5, 72 58.5, 71 56 C73.5 54.5, 76.5 55.5, 78 58 Z" fill="#E4BDBB" />
      <path d="M12 52 C14.5 50.5, 17.5 51.5, 18.5 54 C16 55.5, 13 54.5, 12 52 Z" fill="#C81E2B" opacity="0.6" />
    </svg>

    <!-- Center Vermilion Hanko Seal -->
    <span lang="ja" class="jp-hanko-loader relative z-10 inline-flex items-center justify-center {{ $sealClass }} rounded-full bg-light-primary text-light-on-primary font-headline font-bold leading-none shadow-sm" aria-hidden="true">
      {{ $glyph }}
    </span>
  </div>

  <div class="flex flex-col items-center gap-0.5">
    <span data-jp-loader-label class="font-label text-[13px] sm:text-label-lg text-light-on-surface">{{ $label }}</span>
    @if ($sublabel)
      <span lang="ja" class="font-mono text-[10px] tracking-widest text-light-primary/80">{{ $sublabel }}</span>
    @endif
  </div>
</div>
