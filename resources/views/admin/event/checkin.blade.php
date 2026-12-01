{{-- //admin //checkin //qrcode --}}
@extends('layouts.admin')

@section('title', 'Check-in Tiket')
@section('page_title', 'Hasil Pemindaian Tiket Event')

@section('content')
    <div class="max-w-xl space-y-5">
        <a href="{{ route('admin.event.show', $registration->event) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[var(--nm-text-soft)] hover:text-[var(--nm-primary)] transition-colors">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Daftar Peserta Event</span>
        </a>

        <x-card class="space-y-5">
            <div class="flex items-start justify-between gap-4 border-b border-[#d7e0f2] pb-4">
                <div class="space-y-1">
                    <span class="font-mono text-xs uppercase tracking-wider text-[var(--nm-primary)] font-bold">Kode Tiket: {{ $registration->kode_tiket }}</span>
                    <h2 class="font-display text-2xl font-extrabold text-[var(--nm-text)]">{{ $registration->user->name }}</h2>
                    <p class="text-sm text-[var(--nm-text-soft)]">
                        {{ $registration->user->alumniProfile?->jurusan?->kode ?? '-' }} &middot; Angkatan {{ $registration->user->alumniProfile?->angkatan ?? '-' }}
                    </p>
                </div>
                <x-badge :status="$registration->status_kehadiran" />
            </div>

            @if ($dibatalkan)
                <x-alert type="error" :dismissible="false" message="Tiket ini sudah dibatalkan oleh peserta dan tidak berlaku untuk check-in." />
            @elseif ($sudahHadirSebelumnya)
                <x-alert type="warning" :dismissible="false" message="Peserta ini sudah tercatat hadir sebelumnya." />
            @else
                <x-alert type="success" :dismissible="false" message="Check-in berhasil! Status kehadiran peserta otomatis berubah menjadi HADIR." />
            @endif

            <div class="nm-inset-sm p-4 text-sm space-y-1">
                <p class="font-mono text-[11px] uppercase tracking-wider text-[var(--nm-text-muted)]">Event Terkait</p>
                <p class="font-bold text-[var(--nm-text)]">{{ $registration->event->judul }}</p>
                <p class="text-xs text-[var(--nm-text-soft)]">{{ $registration->event->tanggal_mulai->translatedFormat('d F Y, H:i') }} WIB &middot; {{ $registration->event->lokasi }}</p>
            </div>
        </x-card>
    </div>
@endsection
