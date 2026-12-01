{{-- //komponen komponen state kosong dengan ikon lingkaran timbul --}}
@props([
    'title' => 'Belum ada data di sini',
    'description' => null,
    'icon' => 'search',
    'actionLabel' => null,
    'actionHref' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center nm-inset px-6 py-12 text-center']) }}>
    <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-full nm-icon-box text-[var(--nm-primary)]">
        <x-icon :name="$icon" class="w-6 h-6" />
    </div>
    <h3 class="font-display text-xl font-bold text-[var(--nm-text)]">{{ $title }}</h3>
    @if ($description)
        <p class="mt-2 max-w-md text-sm text-[var(--nm-text-muted)] leading-relaxed">{{ $description }}</p>
    @endif
    @if ($actionLabel && $actionHref)
        <div class="mt-5">
            <x-button :href="$actionHref" variant="ink" size="sm">
                {{ $actionLabel }}
            </x-button>
        </div>
    @endif
    @if (trim($slot) !== '')
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
