{{-- //admin //jurusan //yajra --}}
@extends('layouts.admin')

@section('title', 'Master Jurusan')
@section('page_title', 'Master Data Jurusan')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-sm text-[var(--nm-text-soft)]">
            Kelola kompetensi keahlian {{ config('app.school_name') }} (PPLG, DKV, TJKT, MPLB, KLN, PMN, HTL).
        </p>
        <x-button :href="route('admin.jurusan.create')" variant="tomato">
            <x-icon name="plus" class="w-4 h-4" />
            <span>Tambah Jurusan</span>
        </x-button>
    </div>

    <div class="nm-card overflow-x-auto">
        <table
            data-yajra-url="{{ route('admin.jurusan.index') }}"
            data-yajra-columns='[
                {"data":"kode_badge","name":"kode_badge"},
                {"data":"nama","name":"nama"},
                {"data":"jumlah_alumni","name":"jumlah_alumni","searchable":false},
                {"data":"aksi","name":"aksi","orderable":false,"searchable":false}
            ]'
            class="w-full text-sm"
        >
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Jurusan</th>
                    <th>Jumlah Alumni</th>
                    <th>Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
@endsection
