{{-- //komponen komponen kartu dengan shadow ganda lembut --}}
@props([
    'padding' => 'p-6',
    'bg' => null,
    'shadow' => true,
])

@php
    $surfaceClass = $shadow ? 'nm-card' : 'nm-inset';
    $bgOverride = match ($bg) {
        null, 'bg-[#FFFDF9]', 'bg-cream', 'bg-white' => '',
        'bg-lemon', 'bg-lemon/35', 'bg-cream/60', 'bg-cream/40', 'bg-cream/45' => 'bg-[#eaeff9]',
        'bg-mint/45' => 'bg-[#e4f3ef]',
        default => $bg,
    };
@endphp

<div {{ $attributes->merge(['class' => "{$surfaceClass} {$bgOverride} {$padding}"]) }}>
    {{ $slot }}
</div>
