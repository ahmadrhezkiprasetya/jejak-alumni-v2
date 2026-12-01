{{-- //komponen //tiket komponen kartu event rapi tanpa celah kosong --}}
@props([
    'event',
    'registration' => null,
    'bg' => null,
    'outerBg' => null,
    'href' => null,
])

@php
    $sisa = $event->kuota !== null
        ? max(0, $event->kuota - ($event->active_registrations_count ?? $event->activeRegistrations()->count()))
        : null;
@endphp

<article {{ $attributes->merge(['class' => 'nm-card overflow-hidden flex flex-col md:flex-row']) }}>
    <div class="flex-1 p-5 sm:p-6 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="h-11 w-11 rounded-lg bg-blue-50 border border-blue-200 flex items-center justify-center shrink-0">
                    <span class="font-display text-lg font-extrabold text-[var(--nm-primary)] leading-none">
                        {{ $event->tanggal_mulai->format('d') }}
                    </span>
                </div>
                <div class="text-xs leading-tight">
                    <div class="font-semibold text-[var(--nm-text)]">{{ $event->tanggal_mulai->translatedFormat('M Y') }}</div>
                    <div class="text-[var(--nm-text-muted)]">{{ $event->tanggal_mulai->format('H:i') }} WIB</div>
                </div>
            </div>

            @if ($registration)
                <x-stamp :status="$registration->status_kehadiran" />
            @elseif ($sisa === 0)
                <x-sticker color="tomato">Kuota Penuh</x-sticker>
            @elseif ($sisa !== null)
                <x-sticker color="lemon">Sisa {{ $sisa }} Kursi</x-sticker>
            @else
                <x-sticker color="mint">Terbuka</x-sticker>
            @endif
        </div>

        <div class="space-y-1">
            <h3 class="font-display text-lg sm:text-xl font-bold text-[var(--nm-text)] leading-snug">
                @if ($href)
                    <a href="{{ $href }}" class="hover:text-[var(--nm-primary)] transition-colors">{{ $event->judul }}</a>
                @else
                    {{ $event->judul }}
                @endif
            </h3>
            <p class="text-sm text-[var(--nm-text-soft)] line-clamp-2">{{ $event->deskripsi }}</p>
        </div>

        <div class="flex items-center gap-1.5 text-xs text-[var(--nm-text-muted)] pt-0.5">
            <x-icon name="map-pin" class="w-3.5 h-3.5 text-[var(--nm-primary)] shrink-0" />
            <span class="truncate">{{ $event->lokasi }}</span>
        </div>
    </div>

    <div class="md:w-56 shrink-0 bg-slate-50 border-t md:border-t-0 md:border-l border-slate-200 p-5 flex flex-col items-center justify-center text-center gap-2.5">
        @if (trim($slot) !== '')
            {{ $slot }}
        @elseif ($registration)
            <p class="text-[11px] font-medium text-[var(--nm-text-muted)]">Kode Tiket</p>
            <p class="text-sm font-bold text-[var(--nm-primary)]">{{ $registration->kode_tiket }}</p>
            @if ($href)
                <x-button :href="$href" variant="ink" size="sm">Buka Tiket</x-button>
            @endif
        @else
            <p class="text-xs font-medium text-[var(--nm-text-muted)]">Tiket Acara</p>
            @if ($href)
                <x-button :href="$href" variant="tomato" size="sm">
                    <span>Lihat Event</span>
                    <x-icon name="arrow-right" class="w-4 h-4" />
                </x-button>
            @endif
        @endif
    </div>
</article>
