{{-- //komponen komponen bingkai foto alumni --}}
@props([
    'name' => 'Alumni',
    'foto' => null,
    'color' => 'lemon',
    'caption' => null,
    'sub' => null,
    'rotate' => '0deg',
    'tape' => false,
    'compact' => false,
])

<div {{ $attributes->merge(['class' => 'polaroid select-none ' . ($compact ? 'polaroid-compact' : '')]) }}>
    <div data-polaroid-inner class="transition-all duration-200">
        <div
            data-polaroid-media
            data-compact="{{ $compact ? 'true' : 'false' }}"
            class="{{ $compact ? 'aspect-[5/4] rounded-[12px]' : 'aspect-[4/4] rounded-[16px]' }} w-full overflow-hidden nm-inset-sm p-1"
        >
            @if ($foto)
                <img
                    src="{{ asset('storage/' . $foto) }}"
                    alt="Foto {{ $name }}"
                    class="h-full w-full {{ $compact ? 'rounded-[9px]' : 'rounded-[12px]' }} object-cover"
                    draggable="false"
                >
            @else
                <x-avatar :name="$name" :color="$color" size="full" />
            @endif
        </div>

        <div class="{{ $compact ? 'pt-2 px-0.5' : 'pt-3 px-1' }} text-center space-y-0.5">
            <p data-polaroid-name class="font-display {{ $compact ? 'text-xs sm:text-sm' : 'text-base' }} font-bold leading-tight text-[var(--nm-text)] truncate">
                {{ $caption ?? $name }}
            </p>
            @if ($sub)
                <p data-polaroid-sub class="font-mono {{ $compact ? 'text-[10px]' : 'text-[11px]' }} uppercase tracking-wider text-[var(--nm-text-muted)] truncate">
                    {{ $sub }}
                </p>
            @endif
        </div>
    </div>
</div>
