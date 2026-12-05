{{-- //admin //lowongan //komponen form tambah dan edit info lowongan --}}
@extends('layouts.admin')

@php $isEdit = isset($job); @endphp

@section('title', $isEdit ? 'Edit Lowongan' : 'Tambah Lowongan')
@section('page_title', $isEdit ? 'Edit Lowongan: ' . $job->judul : 'Tambah Lowongan & Beasiswa')

@section('content')
    <div class="max-w-2xl space-y-5">
        <a href="{{ route('admin.lowongan.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[var(--nm-text-soft)] hover:text-[var(--nm-primary)] transition-colors">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Daftar Lowongan</span>
        </a>

        <x-card>
            <form method="POST" action="{{ $isEdit ? route('admin.lowongan.update', $job) : route('admin.lowongan.store') }}" class="space-y-5">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="space-y-4">
                    <x-input
                        name="judul"
                        label="Judul Posisi / Beasiswa"
                        :value="$job?->judul"
                        placeholder="contoh: Junior Web Developer"
                        maxlength="150"
                        required
                    />

                    <div class="grid sm:grid-cols-2 gap-4">
                        <x-input
                            name="perusahaan"
                            label="Nama Perusahaan / Penyelenggara"
                            :value="$job?->perusahaan"
                            placeholder="contoh: PT Nusantara Kreasi"
                            maxlength="150"
                            required
                        />
                        <x-input
                            name="lokasi"
                            label="Lokasi"
                            :value="$job?->lokasi"
                            placeholder="contoh: Bandung / Remote"
                            maxlength="150"
                            required
                        />
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <x-select name="tipe" label="Tipe Peluang" :selected="$job?->tipe" :placeholder="null" required>
                            @foreach (['Full-time', 'Part-time', 'Magang', 'Freelance', 'Beasiswa'] as $opsi)
                                <option value="{{ $opsi }}" @selected(old('tipe', $job?->tipe) === $opsi)>{{ $opsi }}</option>
                            @endforeach
                        </x-select>

                        <x-input
                            name="deadline"
                            type="date"
                            label="Batas Lamaran (opsional)"
                            :value="$job?->deadline?->format('Y-m-d')"
                        />
                    </div>

                    {{-- //no telp --}}
                    <div class="grid sm:grid-cols-2 gap-4">
                        <x-input
                            name="no_telp"
                            label="Nomor Telepon / WhatsApp Kontak"
                            :value="$job?->no_telp"
                            placeholder="contoh: 081234567890"
                            maxlength="20"
                            required
                        />
                        <x-input
                            name="link_lamaran"
                            type="url"
                            label="Tautan Pendaftaran / Lamaran (opsional)"
                            :value="$job?->link_lamaran"
                            placeholder="https://karir.perusahaan.id/posisi"
                        />
                    </div>

                    <x-input
                        name="deskripsi"
                        type="textarea"
                        label="Deskripsi & Kualifikasi"
                        :value="$job?->deskripsi"
                        placeholder="Tuliskan tanggung jawab, syarat pelamar, dan cara melamar..."
                        rows="5"
                        required
                    />

                    <label class="inline-flex items-center gap-2.5 text-sm font-medium text-[var(--nm-text)] cursor-pointer">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', $job ? $job->is_active : true))
                            class="nm-checkbox"
                        >
                        <span>Aktif dan tampilkan di papan lowongan alumni</span>
                    </label>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <x-button type="submit" :variant="$isEdit ? 'primer' : 'aksen'">
                        <x-icon name="check" class="w-4 h-4" />
                        <span>{{ $isEdit ? 'Perbarui Lowongan' : 'Simpan Lowongan' }}</span>
                    </x-button>
                    <x-button :href="route('admin.lowongan.index')" variant="ghost">Batal</x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
