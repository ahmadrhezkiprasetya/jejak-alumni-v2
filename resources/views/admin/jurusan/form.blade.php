{{-- //admin //jurusan //komponen form tambah dan edit master jurusan --}}
@extends('layouts.admin')

@php $isEdit = isset($jurusan); @endphp

@section('title', $isEdit ? 'Edit Jurusan' : 'Tambah Jurusan')
@section('page_title', $isEdit ? 'Edit Data Jurusan' : 'Tambah Jurusan Baru')

@section('content')
    <div class="max-w-xl space-y-5">
        <a href="{{ route('admin.jurusan.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[var(--nm-text-soft)] hover:text-[var(--nm-primary)] transition-colors">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Daftar Jurusan</span>
        </a>

        <x-card>
            <form method="POST" action="{{ $isEdit ? route('admin.jurusan.update', $jurusan) : route('admin.jurusan.store') }}" class="space-y-5">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="space-y-4">
                    <x-input
                        name="kode"
                        label="Kode Jurusan"
                        :value="$jurusan?->kode"
                        placeholder="contoh: PPLG"
                        hint="Maksimal 10 karakter huruf kapital."
                        maxlength="10"
                        required
                    />

                    <x-input
                        name="nama"
                        label="Nama Lengkap Jurusan"
                        :value="$jurusan?->nama"
                        placeholder="contoh: Pengembangan Perangkat Lunak dan Gim"
                        maxlength="100"
                        required
                    />
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <x-button type="submit" :variant="$isEdit ? 'primer' : 'aksen'">
                        <x-icon name="check" class="w-4 h-4" />
                        <span>{{ $isEdit ? 'Perbarui Jurusan' : 'Simpan Jurusan' }}</span>
                    </x-button>
                    <x-button :href="route('admin.jurusan.index')" variant="ghost">Batal</x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
