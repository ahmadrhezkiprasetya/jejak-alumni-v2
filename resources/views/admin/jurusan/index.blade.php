{{-- //admin //jurusan //search --}}
@extends('layouts.admin')

@section('title', 'Master Jurusan')
@section('page_title', 'Master Data Jurusan')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-sm text-[var(--nm-text-soft)]">
            Kelola kompetensi keahlian SMK Wikrama Bogor (PPLG, DKV, TJKT, MPLB, KLN, PMN, HTL).
        </p>
        <x-button :href="route('admin.jurusan.create')" variant="tomato">
            <x-icon name="plus" class="w-4 h-4" />
            <span>Tambah Jurusan</span>
        </x-button>
    </div>

    <div class="nm-card p-5">
        <form method="GET" action="{{ route('admin.jurusan.index') }}" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <x-input name="cari" label="Cari Kode atau Nama" :value="$cari" placeholder="contoh: PPLG atau Kuliner..." />
            </div>
            <div class="w-44">
                <x-select name="urut" label="Urutkan" :selected="$urut" :placeholder="null">
                    <option value="kode" @selected($urut === 'kode')>Kode Jurusan</option>
                    <option value="nama" @selected($urut === 'nama')>Nama Jurusan</option>
                    <option value="created_at" @selected($urut === 'created_at')>Terbaru</option>
                </x-select>
            </div>
            <div class="w-36">
                <x-select name="arah" label="Arah" :selected="$arah" :placeholder="null">
                    <option value="asc" @selected($arah === 'asc')>A - Z</option>
                    <option value="desc" @selected($arah === 'desc')>Z - A</option>
                </x-select>
            </div>
            <div class="flex gap-2">
                <x-button type="submit" variant="tomato">
                    <x-icon name="search" class="w-4 h-4" />
                    <span>Filter</span>
                </x-button>
                @if ($cari !== '' || $urut !== 'kode' || $arah !== 'asc')
                    <x-button :href="route('admin.jurusan.index')" variant="outline">Reset</x-button>
                @endif
            </div>
        </form>
    </div>

    @if ($jurusans->isEmpty())
        <x-empty-state title="Belum ada data jurusan" description="Tambahkan kode dan nama jurusan baru." icon="graduation-cap" actionLabel="Tambah Jurusan" :actionHref="route('admin.jurusan.create')" />
    @else
        <div class="nm-card overflow-x-auto">
            <table data-datatable class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Jurusan</th>
                        <th>Jumlah Alumni</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jurusans as $jurusan)
                        <tr>
                            <td>
                                <span class="nm-badge font-mono font-bold {{ $jurusan->warnaKelas() }}">
                                    {{ $jurusan->kode }}
                                </span>
                            </td>
                            <td class="font-bold text-[var(--nm-text)]">{{ $jurusan->nama }}</td>
                            <td class="font-mono text-xs text-[var(--nm-text-soft)]">{{ $jurusan->alumni_profiles_count }} alumni</td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <x-button :href="route('admin.jurusan.edit', $jurusan)" variant="outline" size="sm" title="Edit jurusan">
                                        <x-icon name="pencil" class="w-3.5 h-3.5" />
                                        <span>Edit</span>
                                    </x-button>
                                    <x-button
                                        type="button"
                                        variant="bahaya"
                                        size="sm"
                                        title="Hapus jurusan"
                                        @click="$dispatch('open-delete-modal', { action: '{{ route('admin.jurusan.destroy', $jurusan) }}', label: 'jurusan {{ addslashes($jurusan->nama) }}' })"
                                    >
                                        <x-icon name="trash" class="w-3.5 h-3.5" />
                                    </x-button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div>{{ $jurusans->links() }}</div>
    @endif
@endsection
