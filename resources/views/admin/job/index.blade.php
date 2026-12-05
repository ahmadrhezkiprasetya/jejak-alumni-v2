{{-- //admin //lowongan //yajra //no telp --}}
@extends('layouts.admin')

@section('title', 'Kelola Lowongan')
@section('page_title', 'Manajemen Info Lowongan & Beasiswa')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-sm text-[var(--nm-text-soft)]">Kelola informasi lowongan kerja, beasiswa, serta rekomendasi dari alumni {{ config('app.school_name') }}.</p>
        <x-button :href="route('admin.lowongan.create')" variant="tomato">
            <x-icon name="plus" class="w-4 h-4" />
            <span>Tambah Lowongan</span>
        </x-button>
    </div>

    <div class="nm-card p-5">
        <form id="filter-lowongan" class="grid gap-3 sm:grid-cols-3 items-end">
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
            <div class="flex gap-2">
                <x-button type="submit" variant="tomato" class="flex-1">Filter</x-button>
                <x-button type="button" variant="outline" onclick="const f = document.getElementById('filter-lowongan'); f.reset(); f.dispatchEvent(new Event('submit'));">Reset</x-button>
            </div>
        </form>
    </div>

    <div class="nm-card overflow-x-auto">
        <table
            data-yajra-url="{{ route('admin.lowongan.index') }}"
            data-filter-form="#filter-lowongan"
            data-yajra-columns='[
                {"data":"posisi_perusahaan","name":"posisi_perusahaan"},
                {"data":"pengirim","name":"pengirim","orderable":false},
                {"data":"no_telp","name":"no_telp"},
                {"data":"tipe_badge","name":"tipe_badge"},
                {"data":"lokasi","name":"lokasi"},
                {"data":"deadline_fmt","name":"deadline_fmt","searchable":false},
                {"data":"status_badge","name":"status_badge","searchable":false},
                {"data":"aksi","name":"aksi","orderable":false,"searchable":false}
            ]'
            class="w-full text-sm"
        >
            <thead>
                <tr>
                    <th>Posisi &amp; Perusahaan</th>
                    <th>Pengirim</th>
                    <th>No. Telepon</th>
                    <th>Tipe</th>
                    <th>Lokasi</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
@endsection
