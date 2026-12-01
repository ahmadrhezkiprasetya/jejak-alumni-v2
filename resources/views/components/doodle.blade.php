{{-- //komponen komponen aksen vektor SVG inline --}}
@props([
    'name' => 'underline',
    'class' => 'w-24 h-6 text-[var(--nm-primary)]',
    'draw' => false,
])

@php
    $drawAttr = $draw ? 'data-doodle-draw' : '';
@endphp

@if ($name === 'underline')
    <svg viewBox="0 0 180 22" fill="none" {{ $attributes->merge(['class' => $class, 'aria-hidden' => 'true']) }}>
        <path {!! $drawAttr !!} d="M4 15C48 6 122 5 176 14" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
        <path {!! $drawAttr !!} d="M18 19C64 13 128 12 162 17" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" opacity="0.55"/>
    </svg>
@elseif ($name === 'arrow')
    <svg viewBox="0 0 88 52" fill="none" {{ $attributes->merge(['class' => $class, 'aria-hidden' => 'true']) }}>
        <path {!! $drawAttr !!} d="M6 10C28 6 58 14 74 38" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
        <path {!! $drawAttr !!} d="M58 37L75 40L77 23" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
@elseif ($name === 'circle')
    <svg viewBox="0 0 120 60" fill="none" {{ $attributes->merge(['class' => $class, 'aria-hidden' => 'true']) }}>
        <path {!! $drawAttr !!} d="M15 32C12 12 52 5 88 12C116 17 114 45 78 51C42 57 9 46 16 25" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"/>
    </svg>
@elseif ($name === 'star')
    <svg viewBox="0 0 32 32" fill="currentColor" {{ $attributes->merge(['class' => $class, 'aria-hidden' => 'true']) }}>
        <path d="M16 2L19.6 11.4L29.5 12.1L21.8 18.4L24.3 28.2L16 22.8L7.7 28.2L10.2 18.4L2.5 12.1L12.4 11.4L16 2Z" stroke="none"/>
    </svg>
@elseif ($name === 'spark')
    <svg viewBox="0 0 48 48" fill="none" {{ $attributes->merge(['class' => $class, 'aria-hidden' => 'true']) }}>
        <path d="M24 5V16M24 32V43M5 24H16M32 24H43M11 11L18 18M30 30L37 37M37 11L30 18M18 30L11 37" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"/>
    </svg>
@elseif ($name === 'squiggle')
    <svg viewBox="0 0 140 24" fill="none" {{ $attributes->merge(['class' => $class, 'aria-hidden' => 'true']) }}>
        <path {!! $drawAttr !!} d="M4 14C16 4 26 22 38 12C50 2 60 22 72 12C84 2 94 22 106 12C118 2 128 20 136 10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
    </svg>
@endif
