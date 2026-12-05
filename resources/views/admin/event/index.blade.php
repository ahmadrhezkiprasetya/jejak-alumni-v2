{{-- //admin //event //yajra --}}
@extends('layouts.admin')

@section('title', 'Kelola Event')
@section('page_title', 'Manajemen Event & Reuni')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-sm text-[var(--nm-text-soft)]">Buat agenda reuni atau seminar, pantau kuota peserta, dan kelola kehadiran.</p>
        <x-button :href="route('admin.event.create')" variant="tomato">
            <x-icon name="plus" class="w-4 h-4" />
            <span>Buat Event Baru</span>
        </x-button>
    </div>

    <div class="nm-card p-5">
        <form id="filter-event" class="grid gap-3 sm:grid-cols-2 items-end max-w-md">
            <x-select name="waktu" label="Filter Waktu" :selected="$waktu" :placeholder="null">
                <option value="semua" @selected($waktu === 'semua')>Semua Waktu</option>
                <option value="mendatang" @selected($waktu === 'mendatang')>Akan Datang</option>
                <option value="selesai" @selected($waktu === 'selesai')>Sudah Lewat</option>
            </x-select>
            <div class="flex gap-2">
                <x-button type="submit" variant="tomato" class="flex-1">Filter</x-button>
                <x-button type="button" variant="outline" onclick="const f = document.getElementById('filter-event'); f.reset(); f.dispatchEvent(new Event('submit'));">Reset</x-button>
            </div>
        </form>
    </div>

    <div class="nm-card overflow-x-auto">
        <table
            data-yajra-url="{{ route('admin.event.index') }}"
            data-filter-form="#filter-event"
            data-yajra-columns='[
                {"data":"event_info","name":"event_info"},
                {"data":"jadwal","name":"jadwal","searchable":false},
                {"data":"peserta_kuota","name":"peserta_kuota","searchable":false},
                {"data":"aksi","name":"aksi","orderable":false,"searchable":false}
            ]'
            class="w-full text-sm"
        >
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Jadwal</th>
                    <th>Peserta / Kuota</th>
                    <th>Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
@endsection
