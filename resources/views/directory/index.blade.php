{{-- //direktori //search --}}
@extends('layouts.alumni')

@section('title', 'Direktori Alumni')

@section('content')
    <div x-data="{ viewMode: 'polaroid' }" class="space-y-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-200 pb-4">
            <div class="space-y-1">
                <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-[var(--nm-text)]">
                    Direktori Alumni
                </h1>
                <p class="text-xs text-[var(--nm-text-muted)]">{{ $profiles->total() }} alumni terverifikasi</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                {{-- toggle tampilan Polaroid atau Daftar --}}
                <div class="nm-tab-wrap" role="group" aria-label="Pilih mode tampilan">
                    <button
                        type="button"
                        @click="viewMode = 'polaroid'"
                        class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 font-mono text-xs uppercase cursor-pointer transition-all"
                        :class="viewMode === 'polaroid' ? 'nm-tab-active' : 'text-[var(--nm-text-muted)]'"
                    >
                        <x-icon name="grid" class="w-3.5 h-3.5" />
                        <span>Polaroid</span>
                    </button>
                    <button
                        type="button"
                        @click="viewMode = 'list'"
                        class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 font-mono text-xs uppercase cursor-pointer transition-all"
                        :class="viewMode === 'list' ? 'nm-tab-active' : 'text-[var(--nm-text-muted)]'"
                    >
                        <x-icon name="list" class="w-3.5 h-3.5" />
                        <span>Daftar</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- filter chip berbentuk pill --}}
        <div class="flex flex-wrap items-center gap-2.5">
            <span class="font-mono text-xs uppercase tracking-wider text-[var(--nm-text-muted)] mr-1">Filter Status:</span>
            @php
                $statusOpsi = [
                    '' => ['label' => 'Semua', 'color' => 'cream'],
                    'Bekerja' => ['label' => 'Bekerja', 'color' => 'mint'],
                    'Wirausaha' => ['label' => 'Wirausaha', 'color' => 'lemon'],
                    'Kuliah' => ['label' => 'Kuliah', 'color' => 'cobalt'],
                    'Belum Bekerja' => ['label' => 'Belum Bekerja', 'color' => 'tomato'],
                ];
            @endphp
            @foreach ($statusOpsi as $st => $meta)
                @php
                    $isActive = (string) $status === (string) $st;
                    $chipUrl = route('directory.index', array_filter([
                        'cari' => $cari !== '' ? $cari : null,
                        'angkatan' => $angkatan,
                        'jurusan_id' => $jurusanId,
                        'status' => $st !== '' ? $st : null,
                        'urut' => $urut,
                        'arah' => $arah,
                    ]));
                @endphp
                <a
                    href="{{ $chipUrl }}"
                    class="nm-btn px-4 py-1.5 font-mono text-xs uppercase tracking-wider {{ $isActive ? 'nm-btn-primary' : 'nm-btn-secondary' }}"
                >
                    {{ $meta['label'] }}
                </a>
            @endforeach
        </div>

        {{-- form pencarian, filter jurusan/angkatan, dan dropdown Urutkan --}}
        <x-card padding="p-5">
            <form method="GET" action="{{ route('directory.index') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6 items-end">
                @if ($status)
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif

                <div class="sm:col-span-2">
                    <x-input name="cari" label="Cari Nama, Instansi, atau Kota" :value="$cari" placeholder="contoh: Rizky, Telkom, Bogor..." />
                </div>

                <x-select name="jurusan_id" label="Jurusan" :selected="$jurusanId" placeholder="Semua Jurusan">
                    @foreach ($jurusans as $jurusan)
                        <option value="{{ $jurusan->id }}" @selected((string) $jurusanId === (string) $jurusan->id)>
                            {{ $jurusan->kode }} &mdash; {{ $jurusan->nama }}
                        </option>
                    @endforeach
                </x-select>

                <x-select name="angkatan" label="Angkatan" :selected="$angkatan" placeholder="Semua Tahun">
                    @foreach ($angkatanList as $thn)
                        <option value="{{ $thn }}" @selected((string) $angkatan === (string) $thn)>{{ $thn }}</option>
                    @endforeach
                </x-select>

                <x-select name="urut" label="Urutkan" :selected="$urut" :placeholder="null" class="font-medium">
                    <option value="nama" @selected($urut === 'nama')>Nama Alumni</option>
                    <option value="angkatan" @selected($urut === 'angkatan')>Angkatan</option>
                    <option value="terbaru" @selected($urut === 'terbaru')>Baru Terverifikasi</option>
                </x-select>

                <div class="flex gap-2">
                    <div class="flex-1">
                        <x-select name="arah" label="Arah" :selected="$arah" :placeholder="null">
                            <option value="asc" @selected($arah === 'asc')>A - Z</option>
                            <option value="desc" @selected($arah === 'desc')>Z - A</option>
                        </x-select>
                    </div>
                    <x-button type="submit" variant="tomato" class="self-end" aria-label="Terapkan filter">
                        <x-icon name="search" class="w-4 h-4" />
                    </x-button>
                </div>
            </form>
        </x-card>

        @if ($profiles->isEmpty())
            <x-empty-state
                title="Alumni tidak ditemukan"
                description="Belum ada halaman alumni terverifikasi yang cocok dengan filter pilihanmu."
                icon="users"
                actionLabel="Reset Filter"
                :actionHref="route('directory.index')"
            />
        @else
            {{-- tampilan bento grid kartu alumni --}}
            <div x-show="viewMode === 'polaroid'" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 pt-2">
                @foreach ($profiles as $idx => $profile)
                    <a href="{{ route('directory.show', $profile) }}" class="group block nm-card nm-card-interactive p-5 space-y-4">
                        <div class="mx-auto max-w-[210px]">
                            <x-polaroid
                                :name="$profile->user->name"
                                :foto="$profile->foto"
                                :color="$profile->jurusan?->warna() ?? 'lemon'"
                                :sub="$profile->nama_instansi ?? $profile->status_saat_ini"
                                rotate="0deg"
                            />
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-[#d7e0f2]">
                            <div class="flex items-center gap-2">
                                <span class="nm-badge {{ $profile->jurusan?->warnaKelas() ?? 'bg-lemon text-ink' }}">
                                    {{ $profile->jurusan?->kode }}
                                </span>
                                <span class="font-mono text-xs text-[var(--nm-text-muted)]">{{ $profile->angkatan }}</span>
                            </div>
                            <x-badge :status="$profile->status_saat_ini">{{ $profile->status_saat_ini }}</x-badge>
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- tampilan daftar baris --}}
            <div x-show="viewMode === 'list'" x-cloak class="nm-card divide-y divide-[#d7e0f2] overflow-hidden">
                @foreach ($profiles as $profile)
                    <a href="{{ route('directory.show', $profile) }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 px-5 py-4 hover:bg-white/40 transition-colors">
                        <div class="flex items-center gap-4 min-w-0">
                            @if ($profile->foto)
                                <img src="{{ asset('storage/' . $profile->foto) }}" alt="Foto {{ $profile->user->name }}" class="h-12 w-12 shrink-0 rounded-full object-cover border border-slate-200">
                            @else
                                <x-avatar :name="$profile->user->name" :color="$profile->jurusan?->warna() ?? 'lemon'" size="sm" class="shrink-0" />
                            @endif

                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="font-bold text-lg text-[var(--nm-text)] truncate">{{ $profile->user->name }}</h2>
                                    <span class="nm-badge text-[10px] {{ $profile->jurusan?->warnaKelas() ?? 'bg-lemon text-ink' }}">
                                        {{ $profile->jurusan?->kode }}
                                    </span>
                                    <span class="font-mono text-xs text-[var(--nm-text-muted)]">&middot; {{ $profile->angkatan }}</span>
                                </div>
                                <p class="text-sm text-[var(--nm-text-soft)] truncate">
                                    @if ($profile->nama_instansi)
                                        {{ $profile->jabatan ? $profile->jabatan . ' di ' : '' }}<strong class="text-[var(--nm-text)]">{{ $profile->nama_instansi }}</strong>
                                    @else
                                        Belum mencantumkan instansi
                                    @endif
                                    @if ($profile->kota)
                                        &middot; {{ $profile->kota }}
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-3 shrink-0">
                            <x-badge :status="$profile->status_saat_ini">{{ $profile->status_saat_ini }}</x-badge>
                            <x-icon name="chevron-right" class="w-4 h-4 text-[var(--nm-text-muted)]" />
                        </div>
                    </a>
                @endforeach
            </div>

            <div>{{ $profiles->links() }}</div>
        @endif
    </div>
@endsection
