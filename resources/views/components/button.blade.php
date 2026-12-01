{{-- //komponen komponen tombol dengan varian primary biru, secondary timbul, dan pastel --}}
@props([
    'variant' => 'ink',
    'type' => 'button',
    'href' => null,
    'size' => 'md',
    'loadingText' => 'Memproses...',
])

@php
    $sizeClass = match ($size) {
        'sm' => 'min-h-[38px] px-4 py-1.5 text-xs sm:text-sm',
        'lg' => 'min-h-[48px] px-7 py-3 text-base',
        default => 'min-h-[44px] px-5 py-2.5 text-sm',
    };

    $variantClass = match ($variant) {
        'tomato', 'aksen', 'primer', 'cobalt', 'primary' => 'nm-btn-primary',
        'bahaya', 'danger' => 'nm-btn-danger',
        'mint', 'success' => 'nm-btn-success',
        'lemon', 'warning' => 'nm-btn-warning',
        'ghost' => 'nm-btn-ghost',
        default => 'nm-btn-secondary',
    };

    $baseClass = "nm-btn {$sizeClass} {$variantClass}";
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $baseClass]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" @if ($type === 'submit') data-loading-text="{{ $loadingText }}" @endif {{ $attributes->merge(['class' => $baseClass]) }}>
        {{ $slot }}
    </button>
@endif
