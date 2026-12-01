{{-- //komponen komponen avatar inisial bersih --}}
@props([
    'name' => 'Alumni',
    'color' => 'lemon',
    'size' => 'md',
])

@php
    $words = preg_split('/\s+/', trim((string) $name)) ?: ['AL'];
    $initials = strtoupper(substr($words[0] ?? 'A', 0, 1) . substr($words[1] ?? ($words[0][1] ?? ''), 0, 1));

    $sizeClass = match ($size) {
        'sm' => 'h-10 w-10 text-xs rounded-full',
        'lg' => 'h-20 w-20 text-xl rounded-full',
        'xl' => 'h-28 w-28 text-2xl rounded-full',
        'full' => 'w-full h-full text-2xl sm:text-3xl rounded-lg',
        default => 'h-11 w-11 text-sm rounded-full',
    };
@endphp

<div {{ $attributes->merge(['class' => "relative inline-flex items-center justify-center overflow-hidden font-bold tracking-tight bg-slate-100 text-slate-700 border border-slate-200 {$sizeClass}"]) }}>
    <span>{{ $initials }}</span>
</div>
