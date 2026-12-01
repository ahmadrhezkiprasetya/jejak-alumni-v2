{{-- //tiket //qrcode --}}
@extends('layouts.alumni')

@section('title', 'Tiket Event ' . $registration->kode_tiket)

@section('content')
    @php
        $profile = $registration->user->alumniProfile;
    @endphp

    <div class="max-w-4xl mx-auto space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('events.show', $registration->event) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[var(--nm-text-soft)] hover:text-[var(--nm-primary)] transition-colors">
                <x-icon name="arrow-left" class="w-4 h-4" />
                <span>Kembali ke Detail Event</span>
            </a>

            <x-button type="button" variant="outline" size="sm" onclick="window.print()">
                <x-icon name="printer" class="w-4 h-4" />
                <span>Cetak Tiket</span>
            </x-button>
        </div>

        <x-ticket :event="$registration->event" :registration="$registration">
            <div class="rounded-xl bg-white p-3 border border-slate-200">
                {!! $qrSvg !!}
            </div>
            <div class="space-y-0.5">
                <p class="font-mono text-[10px] uppercase tracking-widest text-[var(--nm-text-muted)]">Kode Tiket</p>
                <p class="font-mono text-base font-bold tracking-wider text-[var(--nm-primary)]">{{ $registration->kode_tiket }}</p>
            </div>
            <p class="text-[11px] text-[var(--nm-text-soft)] leading-snug">
                Tunjukkan QR Code ini kepada admin saat registrasi ulang di lokasi acara.
            </p>
        </x-ticket>

        <x-card padding="p-5">
            <div class="grid sm:grid-cols-3 gap-4 text-sm">
                <div>
                    <p class="font-mono text-[11px] uppercase tracking-wider text-[var(--nm-text-muted)]">Pemegang Tiket</p>
                    <p class="font-bold text-[var(--nm-text)]">{{ $registration->user->name }}</p>
                </div>
                <div>
                    <p class="font-mono text-[11px] uppercase tracking-wider text-[var(--nm-text-muted)]">Jurusan &amp; Angkatan</p>
                    <p class="font-mono font-bold text-[var(--nm-text)]">{{ $profile?->jurusan?->kode ?? '-' }} &middot; {{ $profile?->angkatan ?? '-' }}</p>
                </div>
                <div>
                    <p class="font-mono text-[11px] uppercase tracking-wider text-[var(--nm-text-muted)]">Sekolah</p>
                    <p class="font-bold text-[var(--nm-text)]">{{ config('app.school_name') }}</p>
                </div>
            </div>
        </x-card>
    </div>
@endsection
