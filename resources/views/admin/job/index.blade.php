{{-- //admin //lowongan //search //datatable --}}
@extends('layouts.admin')

@section('title', 'Kelola Lowongan')
@section('page_title', 'Manajemen Info Lowongan & Beasiswa')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-sm text-[var(--nm-text-soft)]">Kelola informasi lowongan kerja dan beasiswa resmi bagi alumni SMK Wikrama Bogor.</p>
        <x-button :href="route('admin.lowongan.create')" variant="tomato">
            <x-icon name="plus" class="w-4 h-4" />
            <span>Tambah Lowongan</span>
        </x-button>
    </div>

    <div class="nm-card p-5">
        <form method="GET" action="{{ route('admin.lowongan.index') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6 items-end">
            <div class="sm:col-span-2">
                <x-input name="cari" label="Cari Judul atau Perusahaan" :value="$cari" placeholder="contoh: Developer, Tokopedia..." />
            </div>
            <x-select name="tipe" label="Tipe" :selected="$tipe" placeholder="Semua Tipe">
                @foreach (['Full-time', 'Part-time', 'Magang', 'Freelance', 'Beasiswa'] as $opsi)
                    <option value="{{ $opsi }}" @selected($tipe === $opsi)>{{ $opsi }}</option>
                @endforeach
            </x-select>
            <x-select name="status" label="Status" :selected="$status" :placeholder="null">
                <option value="semua" @selected($status === 'semua')>Semua</option>
                <option value="aktif" @selected($status === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
            </x-select>
            <x-select name="urut" label="Urutkan" :selected="$urut" :placeholder="null">
                <option value="created_at" @selected($urut === 'created_at')>Terbaru</option>
                <option value="deadline" @selected($urut === 'deadline')>Deadline</option>
                <option value="judul" @selected($urut === 'judul')>Judul</option>
            </x-select>
            <div class="flex gap-2">
                <x-select name="arah" label="Arah" :selected="$arah" :placeholder="null" class="flex-1">
                    <option value="desc" @selected($arah === 'desc')>Turun</option>
                    <option value="asc" @selected($arah === 'asc')>Naik</option>
                </x-select>
                <x-button type="submit" variant="tomato" class="self-end">Filter</x-button>
            </div>
        </form>
    </div>

    @if ($jobs->isEmpty())
        <x-empty-state title="Belum ada data lowongan" description="Tambahkan info lowongan kerja atau beasiswa baru." icon="briefcase" actionLabel="Tambah Lowongan" :actionHref="route('admin.lowongan.create')" />
    @else
        <div class="nm-card overflow-x-auto">
            <table data-datatable class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Posisi &amp; Perusahaan</th>
                        <th>Tipe</th>
                        <th>Lokasi</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jobs as $job)
                        <tr>
                            <td>
                                <div class="font-bold text-[var(--nm-text)]">{{ $job->judul }}</div>
                                <div class="text-xs text-[var(--nm-text-muted)]">{{ $job->perusahaan }}</div>
                            </td>
                            <td>
                                <x-badge :tone="$job->tipe === 'Beasiswa' ? 'lemon' : 'cream'">{{ $job->tipe }}</x-badge>
                            </td>
                            <td class="text-xs text-[var(--nm-text-soft)]">{{ $job->lokasi }}</td>
                            <td class="font-mono text-xs text-[var(--nm-text-soft)]">
                                {{ $job->deadline ? $job->deadline->format('d/m/Y') : 'Terbuka' }}
                            </td>
                            <td>
                                <x-badge :status="$job->is_active ? 'aktif' : 'nonaktif'">
                                    {{ $job->is_active ? 'AKTIF' : 'NONAKTIF' }}
                                </x-badge>
                            </td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <x-button :href="route('admin.lowongan.edit', $job)" variant="outline" size="sm" title="Edit lowongan">
                                        <x-icon name="pencil" class="w-3.5 h-3.5" />
                                        <span>Edit</span>
                                    </x-button>
                                    <x-button
                                        type="button"
                                        variant="bahaya"
                                        size="sm"
                                        title="Hapus lowongan"
                                        @click="$dispatch('open-delete-modal', { action: '{{ route('admin.lowongan.destroy', $job) }}', label: 'lowongan {{ addslashes($job->judul) }}' })"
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

        <div>{{ $jobs->links() }}</div>
    @endif
@endsection
