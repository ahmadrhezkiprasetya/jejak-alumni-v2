{{-- //komponen komponen judul bagian --}}
@props([
    'number' => '01',
    'label' => 'BAGIAN',
    'title',
    'subtitle' => null,
])

<div {{ $attributes->merge(['class' => 'space-y-2']) }}>
    <div class="flex items-center gap-3 font-mono text-xs uppercase tracking-widest text-[var(--nm-text-muted)]">
        <span class="nm-badge nm-badge-primary">{{ $number }}</span>
        <span class="h-px w-8 bg-[#cfd8ec]" aria-hidden="true"></span>
        <span>{{ $label }}</span>
    </div>
    <h2 class="font-display font-extrabold tracking-tight text-[var(--nm-text)] leading-[1.15]" style="font-size: clamp(1.75rem, 4vw, 2.75rem);">
        {{ $title }}
    </h2>
    @if ($subtitle)
        <p class="max-w-2xl text-base text-[var(--nm-text-soft)]">{{ $subtitle }}</p>
    @endif
</div>
