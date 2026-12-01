{{-- //komponen komponen pill badge pastel --}}
@props([
    'color' => 'lemon',
    'rotate' => '0deg',
])

@php
    $colorClass = match ($color) {
        'cobalt', 'primary' => 'nm-badge-primary',
        'mint', 'success' => 'nm-badge-success',
        'tomato', 'danger' => 'nm-badge-danger',
        'lemon', 'warning' => 'nm-badge-warning',
        'teal' => 'nm-badge-teal',
        default => 'nm-badge-neutral',
    };
@endphp

<span {{ $attributes->merge(['class' => "nm-badge {$colorClass}"]) }}>
    {{ $slot }}
</span>
