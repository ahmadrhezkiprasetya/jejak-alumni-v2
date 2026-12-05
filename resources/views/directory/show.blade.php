{{-- //direktori --}}
@extends('layouts.alumni')

@section('title', $profile->user->name)

@section('content')
    <div class="space-y-6">
        <a href="{{ route('directory.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[var(--nm-text-soft)] hover:text-[var(--nm-primary)] transition-colors">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Direktori</span>
        </a>

        <section class="nm-card-lg p-6 sm:p-8">
            <div class="grid gap-8 md:grid-cols-12 md:items-center">
                <div class="md:col-span-4 flex justify-center">
                    <div class="w-52">
                        <x-polaroid
                            :name="$profile->user->name"
                            :foto="$profile->foto"
                            :color="$profile->jurusan?->warna() ?? 'lemon'"
                            :sub="$profile->jurusan?->kode . ' · ' . $profile->angkatan"
                            rotate="0deg"
                        />
                    </div>
                </div>

                <div class="md:col-span-8 space-y-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <x-stamp :status="$profile->status_verifikasi" />
                        <span class="nm-badge uppercase {{ $profile->jurusan?->warnaKelas() ?? 'bg-lemon text-ink' }}">
                            {{ $profile->jurusan?->kode }} &mdash; {{ $profile->jurusan?->nama }}
                        </span>
                    </div>

                    <h1 class="font-display text-3xl sm:text-5xl font-extrabold text-[var(--nm-text)] leading-tight">
                        {{ $profile->user->name }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <x-sticker color="cream" rotate="0deg">Angkatan {{ $profile->angkatan }}</x-sticker>
                        <x-badge :status="$profile->status_saat_ini">{{ $profile->status_saat_ini }}</x-badge>
                        @if ($profile->is_berprestasi)
                            <x-sticker color="lemon" rotate="0deg">
                                <x-icon name="award" class="w-3.5 h-3.5" />
                                <span>Alumni Berprestasi</span>
                            </x-sticker>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <div class="grid gap-6 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-card class="space-y-4">
                    <h2 class="font-display text-xl font-extrabold text-[var(--nm-text)] border-b border-[#d7e0f2] pb-3">Catatan Singkat</h2>

                    <dl class="space-y-3 text-sm">
                        <div>
                            <dt class="font-mono text-[11px] uppercase tracking-wider text-[var(--nm-text-muted)]">Instansi / Kampus / Usaha</dt>
                            <dd class="font-bold text-[var(--nm-text)]">{{ $profile->nama_instansi ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="font-mono text-[11px] uppercase tracking-wider text-[var(--nm-text-muted)]">Jabatan / Program Studi</dt>
                            <dd class="font-medium text-[var(--nm-text)]">{{ $profile->jabatan ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="font-mono text-[11px] uppercase tracking-wider text-[var(--nm-text-muted)]">Kota Domisili</dt>
                            <dd class="font-medium text-[var(--nm-text)]">{{ $profile->kota ?? '-' }}</dd>
                        </div>
                        @if ($profile->linkedin_url)
                            <div>
                                <dt class="font-mono text-[11px] uppercase tracking-wider text-[var(--nm-text-muted)]">LinkedIn</dt>
                                <dd>
                                    <a href="{{ $profile->linkedin_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-bold text-[var(--nm-primary)] hover:underline">
                                        <span>Buka Profil LinkedIn</span>
                                        <x-icon name="external-link" class="w-3.5 h-3.5" />
                                    </a>
                                </dd>
                            </div>
                        @endif
                    </dl>

                    @if ($profile->prestasi)
                        <div class="pt-3 border-t border-[#d7e0f2]">
                            <p class="font-mono text-[11px] uppercase tracking-wider text-[var(--nm-warning)] mb-1">Prestasi</p>
                            <p class="text-sm font-semibold text-[var(--nm-text)] leading-relaxed">{{ $profile->prestasi }}</p>
                        </div>
                    @endif

                    @if ($profile->bio)
                        <div class="pt-3 border-t border-[#d7e0f2]">
                            <p class="font-mono text-[11px] uppercase tracking-wider text-[var(--nm-text-muted)] mb-1">Bio</p>
                            <p class="text-sm text-[var(--nm-text-soft)] leading-relaxed">{{ $profile->bio }}</p>
                        </div>
                    @endif
                </x-card>
            </div>

            <div class="lg:col-span-7">
                <x-card class="space-y-5">
                    <h2 class="font-display text-xl font-extrabold text-[var(--nm-text)] border-b border-[#d7e0f2] pb-3">Jejak Karier &amp; Pendidikan</h2>

                    @if ($profile->careerHistories->isEmpty())
                        <x-empty-state
                            title="Belum ada riwayat karier"
                            description="Alumni ini belum menambahkan catatan perjalanan kariernya."
                            icon="briefcase"
                        />
                    @else
                        <ol class="relative border-l-2 border-dashed border-[#c7d2e7] ml-3 space-y-6 pl-6">
                            @foreach ($profile->careerHistories as $history)
                                @php
                                    $dotColor = match ($history->jenis) {
                                        'Kuliah' => 'bg-[var(--nm-teal)]',
                                        'Wirausaha' => 'bg-[var(--nm-warning)]',
                                        default => 'bg-[var(--nm-primary)]',
                                    };
                                @endphp
                                <li class="relative">
                                    <span class="absolute -left-[33px] top-1.5 h-4 w-4 rounded-full border-2 border-white {{ $dotColor }}"></span>
                                    <div class="space-y-1">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <span class="font-mono text-xs text-[var(--nm-text-muted)]">
                                                {{ $history->tahun_mulai }} &ndash; {{ $history->tahun_selesai ?? 'Sekarang' }}
                                            </span>
                                            <x-sticker color="cream" rotate="0deg">{{ $history->jenis }}</x-sticker>
                                        </div>
                                        <h3 class="text-lg font-bold text-[var(--nm-text)]">{{ $history->posisi }}</h3>
                                        <p class="text-sm text-[var(--nm-text-soft)]">{{ $history->instansi }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </x-card>
            </div>
        </div>
    </div>
@endsection
