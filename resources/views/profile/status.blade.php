{{-- //akun //verifikasi //notif --}}
@extends('layouts.alumni')

@section('title', 'Status Verifikasi')

@section('content')
    @php
        $status = $profile?->status_verifikasi ?? 'pending';
    @endphp

    <div class="max-w-3xl mx-auto space-y-6">
        <x-card class="space-y-6" data-stamp-shake>
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 border-b border-[#d7e0f2] pb-6">
                <div class="space-y-2">
                    <span class="font-mono text-xs uppercase tracking-wider text-[var(--nm-text-muted)]">Status Verifikasi &middot; {{ config('app.school_name') }}</span>
                    <h1 class="font-display text-3xl sm:text-4xl font-extrabold text-[var(--nm-text)] leading-tight">
                        @if ($status === 'verified')
                            Halamanmu Sudah Aktif!
                        @elseif ($status === 'rejected')
                            Data Perlu Diperbaiki
                        @else
                            Menunggu Cap Verifikasi
                        @endif
                    </h1>
                    <p class="text-sm sm:text-base text-[var(--nm-text-soft)]">
                        @if ($status === 'verified')
                            Selamat, akun kamu sudah terverifikasi admin dan seluruh fitur buku tahunan terbuka penuh.
                        @elseif ($status === 'rejected')
                            Admin BKK memberikan catatan perbaikan sebelum akunmu tampil di direktori.
                        @else
                            Admin sekolah sedang memeriksa data kelulusanmu. Proses verifikasi biasanya selesai dalam 1&ndash;2 hari kerja.
                        @endif
                    </p>
                </div>

                <div class="shrink-0 pt-2">
                    <x-stamp :status="$status" :slam="true" class="!text-sm !px-4 !py-1.5" />
                </div>
            </div>

            {{-- 3 tahap progres verifikasi --}}
            <div class="grid sm:grid-cols-3 gap-4">
                <div class="nm-card-sm bg-[#dff6e9] p-4 space-y-1">
                    <span class="font-mono text-xs font-bold uppercase text-[#167a45]">01. Terkirim</span>
                    <p class="text-sm font-bold text-[var(--nm-text)]">Pendaftaran Masuk</p>
                    <p class="text-xs text-[var(--nm-text-soft)]">Akun &amp; jurusan tersimpan.</p>
                </div>

                @php
                    $step2Bg = match ($status) {
                        'pending' => 'bg-[#fdf0d8]',
                        'rejected' => 'bg-[#fde3e7]',
                        default => 'bg-[#dff6e9]',
                    };
                    $step2Text = match ($status) {
                        'pending' => 'text-[#9e6305]',
                        'rejected' => 'text-[#b8283e]',
                        default => 'text-[#167a45]',
                    };
                @endphp
                <div class="nm-card-sm {{ $step2Bg }} p-4 space-y-1">
                    <span class="font-mono text-xs font-bold uppercase {{ $step2Text }}">02. Diperiksa</span>
                    <p class="text-sm font-bold text-[var(--nm-text)]">Tinjauan Admin</p>
                    <p class="text-xs text-[var(--nm-text-soft)]">
                        {{ $status === 'rejected' ? 'Ditemukan data yang perlu direvisi.' : ($status === 'verified' ? 'Cocok dengan arsip sekolah.' : 'Sedang dalam antrean pemeriksaan.') }}
                    </p>
                </div>

                <div class="{{ $status === 'verified' ? 'nm-card-sm bg-[#dff6e9]' : 'nm-inset-sm' }} p-4 space-y-1">
                    <span class="font-mono text-xs font-bold uppercase {{ $status === 'verified' ? 'text-[#167a45]' : 'text-[var(--nm-text-muted)]' }}">03. Selesai</span>
                    <p class="text-sm font-bold text-[var(--nm-text)]">Akses Penuh</p>
                    <p class="text-xs text-[var(--nm-text-soft)]">Direktori, event &amp; tiket QR.</p>
                </div>
            </div>

            @if ($status === 'rejected' && $profile?->catatan_verifikasi)
                <x-note color="tomato" rotate="0deg" :tape="false">
                    <p class="font-mono text-xs uppercase tracking-wider font-bold text-[var(--nm-danger)] flex items-center gap-1.5">
                        <x-icon name="alert-triangle" class="w-4 h-4" />
                        <span>Catatan Penolakan Admin</span>
                    </p>
                    <p class="mt-1.5 text-base font-medium text-[var(--nm-text)]">{{ $profile->catatan_verifikasi }}</p>
                </x-note>
            @endif

            @if ($profile)
                <div class="grid sm:grid-cols-3 gap-4 nm-inset-sm p-4 text-sm">
                    <div>
                        <p class="font-mono text-[11px] uppercase tracking-wider text-[var(--nm-text-muted)]">Nama &amp; Angkatan</p>
                        <p class="font-bold text-[var(--nm-text)]">{{ auth()->user()->name }} ({{ $profile->angkatan }})</p>
                    </div>
                    <div>
                        <p class="font-mono text-[11px] uppercase tracking-wider text-[var(--nm-text-muted)]">Jurusan</p>
                        <p class="font-bold text-[var(--nm-text)]">{{ $profile->jurusan?->kode }} &mdash; {{ $profile->jurusan?->nama }}</p>
                    </div>
                    <div>
                        <p class="font-mono text-[11px] uppercase tracking-wider text-[var(--nm-text-muted)]">Status Saat Ini</p>
                        <p class="font-bold text-[var(--nm-text)]">{{ $profile->status_saat_ini }}{{ $profile->nama_instansi ? ' · ' . $profile->nama_instansi : '' }}</p>
                    </div>
                </div>
            @endif

            <div class="flex flex-wrap items-center gap-3 pt-2">
                @if ($status === 'verified')
                    <x-button :href="route('directory.index')" variant="tomato">
                        <span>Buka Direktori Alumni</span>
                        <x-icon name="arrow-right" class="w-4 h-4" />
                    </x-button>
                @else
                    <x-button :href="route('profile.edit')" variant="tomato">
                        <x-icon name="pencil" class="w-4 h-4" />
                        <span>{{ $status === 'rejected' ? 'Perbaiki Profil Sekarang' : 'Lengkapi Profil Sambil Menunggu' }}</span>
                    </x-button>
                @endif

                <x-button :href="route('password.edit')" variant="outline">
                    <x-icon name="lock" class="w-4 h-4" />
                    <span>Ubah Password</span>
                </x-button>
            </div>
        </x-card>
    </div>
@endsection
