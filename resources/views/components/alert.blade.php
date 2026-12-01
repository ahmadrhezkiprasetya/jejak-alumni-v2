{{-- //komponen //notif --}}
@props([
    'type' => 'info',
    'message' => null,
    'dismissible' => true,
])

@php
    $style = match ($type) {
        'success' => 'bg-[#dff6e9] text-[#167a45]',
        'error' => 'bg-[#fde3e7] text-[#b8283e]',
        'warning' => 'bg-[#fdf0d8] text-[#9e6305]',
        default => 'bg-[#eaeff9] text-[var(--nm-text)]',
    };

    $iconBadge = match ($type) {
        'success' => 'bg-emerald-100 text-emerald-700',
        'error' => 'bg-rose-100 text-rose-700',
        'warning' => 'bg-amber-100 text-amber-700',
        default => 'bg-blue-100 text-blue-700',
    };

    $iconName = match ($type) {
        'success' => 'check-circle',
        'error' => 'x-circle',
        'warning' => 'alert-triangle',
        default => 'info',
    };
@endphp

<div
    x-data="{ open: true }"
    x-show="open"
    data-toast
    role="alert"
    {{ $attributes->merge(['class' => "flex items-center justify-between gap-3 rounded-xl border border-slate-200 px-4 py-3.5 text-sm font-semibold {$style}"]) }}
>
    <div class="flex items-center gap-3">
        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $iconBadge }}">
            <x-icon :name="$iconName" class="w-4 h-4" />
        </span>
        <div>{{ $message ?? $slot }}</div>
    </div>

    @if ($dismissible)
        <button type="button" @click="open = false" class="p-1.5 rounded-full opacity-75 hover:opacity-100 hover:bg-white/40 cursor-pointer transition-all" aria-label="Tutup pesan">
            <x-icon name="x" class="w-4 h-4" />
        </button>
    @endif
</div>
