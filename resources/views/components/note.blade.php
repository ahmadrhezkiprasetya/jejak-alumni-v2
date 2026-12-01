{{-- //komponen komponen kartu catatan / testimoni --}}
@props([
    'color' => 'lemon',
    'rotate' => '0deg',
    'tape' => false,
])

@php
    $accentClass = match ($color) {
        'mint' => 'bg-[#dff6e9] text-[#167a45]',
        'bubblegum' => 'bg-[#ebe7fb] text-[#5c46b5]',
        'tomato' => 'bg-[#fde3e7] text-[#b8283e]',
        'cobalt' => 'bg-[#dbe6ff] text-[#2c52c9]',
        'lemon' => 'bg-[#fdf0d8] text-[#9e6305]',
        default => 'bg-[#eaeff9] text-[var(--nm-primary)]',
    };
@endphp

<div {{ $attributes->merge(['class' => 'relative nm-card p-6']) }}>
    <div class="mb-3 inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 {{ $accentClass }}" aria-hidden="true">
        <span class="font-display text-lg font-extrabold leading-none">&ldquo;</span>
    </div>

    {{ $slot }}
</div>
