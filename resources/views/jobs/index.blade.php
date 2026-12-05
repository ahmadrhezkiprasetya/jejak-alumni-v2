{{-- //lowongan //search --}}
@extends('layouts.alumni')

@section('title', 'Info Lowongan & Beasiswa')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-200 pb-4">
            <div>
                <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-[var(--nm-text)]">
                    Lowongan &amp; Beasiswa
                </h1>
                <span class="text-xs font-medium text-[var(--nm-text-muted)]">
                    {{ $jobs->total() }} peluang aktif
                </span>
            </div>
            {{-- //rekomendasi kerja --}}
            <x-button :href="route('jobs.create')" variant="tomato" size="sm">
                <x-icon name="plus" class="w-4 h-4" />
                <span>Rekomendasikan Kerja</span>
            </x-button>
        </div>

        <x-card padding="p-5">
            <form method="GET" action="{{ route('jobs.index') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5 items-end">
                <div class="sm:col-span-2">
                    <x-input name="cari" label="Cari Posisi, Perusahaan, atau Lokasi" :value="$cari" placeholder="contoh: Laravel, Magang, Bogor..." />
                </div>

                <x-select name="tipe" label="Tipe Peluang" :selected="$tipe" placeholder="Semua Tipe">
                    @foreach (['Full-time', 'Part-time', 'Magang', 'Freelance', 'Beasiswa'] as $opsi)
                        <option value="{{ $opsi }}" @selected($tipe === $opsi)>{{ $opsi }}</option>
                    @endforeach
                </x-select>

                <x-select name="urut" label="Urutkan" :selected="$urut" :placeholder="null">
                    <option value="created_at" @selected($urut === 'created_at')>Terbaru</option>
                    <option value="deadline" @selected($urut === 'deadline')>Batas Lamaran</option>
                    <option value="judul" @selected($urut === 'judul')>Judul Posisi</option>
                </x-select>

                <div class="flex gap-2">
                    <div class="flex-1">
                        <x-select name="arah" label="Arah" :selected="$arah" :placeholder="null">
                            <option value="desc" @selected($arah === 'desc')>Turun</option>
                            <option value="asc" @selected($arah === 'asc')>Naik</option>
                        </x-select>
                    </div>
                    <x-button type="submit" variant="tomato" class="self-end" aria-label="Filter lowongan">
                        <x-icon name="search" class="w-4 h-4" />
                    </x-button>
                </div>
            </form>
        </x-card>

        @if ($jobs->isEmpty())
            <x-empty-state
                title="Belum ada lowongan aktif yang cocok"
                description="Coba ubah filter atau cek kembali nanti untuk info peluang terbaru."
                icon="briefcase"
                actionLabel="Reset Filter"
                :actionHref="route('jobs.index')"
            />
        @else
            <div class="grid gap-6 md:grid-cols-2">
                @foreach ($jobs as $job)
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
                    <a href="{{ route('jobs.show', $job) }}" class="group block nm-card nm-card-interactive overflow-hidden">
                        {{-- aksen strip pastel tipis di atas kartu --}}
                        <div class="h-2 {{ $stripColor }} opacity-80"></div>

                        <div class="p-6 space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <x-sticker :color="$stickerTone" rotate="0deg">{{ $job->tipe }}</x-sticker>
                                    @if ($job->posterUser?->role === 'alumni')
                                        <x-sticker color="cream" rotate="0deg">Rekomendasi Alumni</x-sticker>
                                    @endif
                                </div>
                                <span class="font-mono text-xs text-[var(--nm-text-muted)]">
                                    {{ $job->deadline ? 'Tutup ' . $job->deadline->translatedFormat('d M Y') : 'Terbuka' }}
                                </span>
                            </div>

                            <div>
                                <h2 class="text-xl font-bold text-[var(--nm-text)] group-hover:text-[var(--nm-primary)] transition-colors">{{ $job->judul }}</h2>
                                <p class="text-sm font-medium text-[var(--nm-text-soft)] mt-0.5">{{ $job->perusahaan }}</p>
                                @if ($job->posterUser?->role === 'alumni')
                                    <p class="text-xs text-[var(--nm-text-muted)] mt-1">Direkomendasikan oleh {{ $job->posterUser->name }}</p>
                                @endif
                            </div>

                            {{-- //no telp --}}
                            <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-[#d7e0f2] text-xs font-mono text-[var(--nm-text-muted)]">
                                <div class="flex flex-wrap items-center gap-3">
                                    <span class="inline-flex items-center gap-1.5">
                                        <x-icon name="map-pin" class="w-3.5 h-3.5 text-[var(--nm-primary)]" />
                                        {{ $job->lokasi }}
                                    </span>
                                    @if ($job->no_telp)
                                        <span class="inline-flex items-center gap-1.5">
                                            <x-icon name="phone" class="w-3.5 h-3.5 text-[var(--nm-teal)]" />
                                            {{ $job->no_telp }}
                                        </span>
                                    @endif
                                </div>
                                <span class="font-bold text-[var(--nm-primary)] uppercase">Baca Pamflet &rarr;</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div>{{ $jobs->links() }}</div>
        @endif
    </div>
@endsection
