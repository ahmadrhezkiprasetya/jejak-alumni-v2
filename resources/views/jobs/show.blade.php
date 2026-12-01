{{-- //lowongan --}}
@extends('layouts.alumni')

@section('title', $job->judul)

@section('content')
    @php
        $stripColor = match ($job->tipe) {
            'Beasiswa' => 'bg-[var(--nm-warning)]',
            'Magang' => 'bg-[#8c7dff]',
            'Part-time' => 'bg-[var(--nm-teal)]',
            'Freelance' => 'bg-[var(--nm-danger)]',
            default => 'bg-[var(--nm-primary)]',
        };
        $stickerTone = match ($job->tipe) {
            'Beasiswa' => 'lemon',
            'Magang' => 'bubblegum',
            'Part-time' => 'mint',
            'Freelance' => 'tomato',
            default => 'cobalt',
        };
    @endphp

    <div class="max-w-3xl mx-auto space-y-6">
        <a href="{{ route('jobs.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[var(--nm-text-soft)] hover:text-[var(--nm-primary)] transition-colors">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Daftar Lowongan</span>
        </a>

        <article class="nm-card-lg overflow-hidden">
            <div class="h-2.5 {{ $stripColor }} opacity-80"></div>

            <div class="p-6 sm:p-8 space-y-6">
                <div class="space-y-3 border-b border-[#d7e0f2] pb-5">
                    <div class="flex flex-wrap items-center gap-3">
                        <x-sticker :color="$stickerTone" rotate="0deg">{{ $job->tipe }}</x-sticker>
                        <span class="font-mono text-xs text-[var(--nm-text-muted)]">
                            {{ $job->deadline ? 'Batas Lamaran: ' . $job->deadline->translatedFormat('d F Y') : 'Terbuka hingga terpenuhi' }}
                        </span>
                    </div>

                    <h1 class="font-display text-3xl sm:text-4xl font-extrabold text-[var(--nm-text)] leading-tight">
                        {{ $job->judul }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-5 text-sm text-[var(--nm-text-soft)]">
                        <span class="inline-flex items-center gap-1.5 font-bold text-[var(--nm-text)]">
                            <x-icon name="building" class="w-4 h-4 text-[var(--nm-primary)]" />
                            {{ $job->perusahaan }}
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <x-icon name="map-pin" class="w-4 h-4 text-[var(--nm-teal)]" />
                            {{ $job->lokasi }}
                        </span>
                    </div>
                </div>

                <div class="space-y-2">
                    <h2 class="font-mono text-xs uppercase tracking-wider text-[var(--nm-text-muted)]">Deskripsi &amp; Kualifikasi</h2>
                    <div class="text-[var(--nm-text-soft)] leading-relaxed whitespace-pre-line">{{ $job->deskripsi }}</div>
                </div>

                <div class="pt-4 border-t border-[#d7e0f2] flex flex-wrap items-center justify-between gap-4">
                    <p class="font-mono text-xs text-[var(--nm-text-muted)]">
                        Diposting {{ $job->created_at->translatedFormat('d M Y') }} &middot; {{ config('app.school_name') }}
                    </p>

                    @if ($job->link_lamaran)
                        <x-button :href="$job->link_lamaran" target="_blank" rel="noopener noreferrer" variant="tomato">
                            <span>Kirim Lamaran</span>
                            <x-icon name="external-link" class="w-4 h-4" />
                        </x-button>
                    @endif
                </div>
            </div>
        </article>
    </div>
@endsection
