{{-- //event --}}
@extends('layouts.alumni')

@section('title', $event->judul)

@section('content')
    @php
        $sisa = $event->kuota !== null ? max(0, $event->kuota - $event->active_registrations_count) : null;
        $isPast = $event->tanggal_mulai->isPast();
        $isFull = $sisa === 0;
    @endphp

    <div class="space-y-6">
        <a href="{{ route('events.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[var(--nm-text-soft)] hover:text-[var(--nm-primary)] transition-colors">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Daftar Event</span>
        </a>

        <div class="grid gap-8 lg:grid-cols-12 items-start">
            <div class="lg:col-span-8">
                <x-card class="space-y-5">
                    @if ($event->poster)
                        <img src="{{ asset('storage/' . $event->poster) }}" alt="Poster {{ $event->judul }}" class="w-full max-h-80 rounded-xl border border-slate-200 object-cover">
                    @endif

                    <div class="space-y-3">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <x-sticker :color="$isPast ? 'cream' : 'mint'" rotate="0deg">
                                {{ $isPast ? 'Agenda Selesai' : 'Agenda Mendatang' }}
                            </x-sticker>
                            @if ($registration)
                                <x-stamp :status="$registration->status_kehadiran" />
                            @endif
                        </div>

                        <h1 class="font-display text-3xl sm:text-4xl font-extrabold text-[var(--nm-text)] leading-tight">
                            {{ $event->judul }}
                        </h1>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4 nm-inset-sm p-4 text-sm">
                        <div class="flex items-start gap-2.5">
                            <x-icon name="calendar" class="w-5 h-5 text-[var(--nm-primary)] shrink-0 mt-0.5" />
                            <div>
                                <p class="font-mono text-[11px] uppercase tracking-wider text-[var(--nm-text-muted)]">Waktu</p>
                                <p class="font-bold text-[var(--nm-text)]">{{ $event->tanggal_mulai->translatedFormat('d F Y, H:i') }} WIB</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <x-icon name="map-pin" class="w-5 h-5 text-[var(--nm-teal)] shrink-0 mt-0.5" />
                            <div>
                                <p class="font-mono text-[11px] uppercase tracking-wider text-[var(--nm-text-muted)]">Lokasi</p>
                                <p class="font-bold text-[var(--nm-text)]">{{ $event->lokasi }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="text-[var(--nm-text-soft)] leading-relaxed whitespace-pre-line">
                        {{ $event->deskripsi }}
                    </div>
                </x-card>
            </div>

            <div class="lg:col-span-4">
                <x-card class="space-y-5">
                    <div class="border-b border-[#d7e0f2] pb-3">
                        <x-sticker color="cobalt" rotate="0deg">Pendaftaran</x-sticker>
                        <h2 class="font-display text-2xl font-extrabold text-[var(--nm-text)] pt-2">Status Kursi</h2>
                    </div>

                    <div class="space-y-2.5 text-sm">
                        <div class="flex justify-between">
                            <span class="text-[var(--nm-text-soft)]">Peserta Terdaftar</span>
                            <span class="font-mono font-bold text-[var(--nm-text)]">{{ $event->active_registrations_count }} orang</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[var(--nm-text-soft)]">Batas Kuota</span>
                            <span class="font-mono font-bold text-[var(--nm-text)]">{{ $event->kuota ? $event->kuota . ' kursi' : 'Tanpa batas' }}</span>
                        </div>
                        @if ($sisa !== null)
                            <div class="flex justify-between">
                                <span class="text-[var(--nm-text-soft)]">Sisa Kursi</span>
                                <span class="font-mono font-bold text-[var(--nm-primary)]">{{ $sisa }} kursi</span>
                            </div>
                        @endif
                    </div>

                    <div class="pt-2 space-y-3">
                        @if ($registration)
                            <div class="nm-inset-sm p-3.5 text-center space-y-1">
                                <p class="font-mono text-[11px] uppercase tracking-wider text-[var(--nm-text-muted)]">Kode Tiketmu</p>
                                <p class="font-mono text-lg font-bold text-[var(--nm-primary)]">{{ $registration->kode_tiket }}</p>
                            </div>

                            <x-button :href="route('tickets.show', $registration)" variant="tomato" class="w-full">
                                <x-icon name="qr-code" class="w-4 h-4" />
                                <span>Buka Tiket &amp; QR</span>
                            </x-button>

                            @if (!$isPast && $registration->status_kehadiran === 'terdaftar')
                                <form method="POST" action="{{ route('events.cancel', $event) }}">
                                    @csrf
                                    @method('DELETE')
                                    <x-button type="submit" variant="bahaya" size="sm" class="w-full">
                                        <span>Batalkan Pendaftaran</span>
                                    </x-button>
                                </form>
                            @endif
                        @elseif ($isPast)
                            <x-button type="button" variant="outline" class="w-full" disabled>
                                Event Sudah Selesai
                            </x-button>
                        @elseif ($isFull)
                            <x-button type="button" variant="outline" class="w-full" disabled>
                                Kuota penuh
                            </x-button>
                        @else
                            <form method="POST" action="{{ route('events.register', $event) }}">
                                @csrf
                                <x-button type="submit" variant="tomato" size="lg" class="w-full">
                                    <x-icon name="ticket" class="w-4 h-4" />
                                    <span>Daftar Event Ini</span>
                                </x-button>
                            </form>
                        @endif
                    </div>
                </x-card>
            </div>
        </div>
    </div>
@endsection
