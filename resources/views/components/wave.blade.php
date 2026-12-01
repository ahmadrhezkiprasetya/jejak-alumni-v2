{{-- //komponen pembatas section halus untuk menjaga jarak antar blok tanpa garis hitam --}}
@props([
    'top' => 'var(--nm-bg)',
    'bottom' => 'var(--nm-bg)',
    'variant' => 'wave',
])

<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-2 select-none" aria-hidden="true">
    <div class="h-1.5 w-full rounded-full nm-inset-sm opacity-60"></div>
</div>
