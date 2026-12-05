{{-- //lowongan //rekomendasi kerja //no telp --}}
@extends('layouts.alumni')

@php $isEdit = isset($job); @endphp

@section('title', $isEdit ? 'Edit Rekomendasi Kerja' : 'Rekomendasikan Kerja')

@section('content')
    <div class="max-w-2xl mx-auto space-y-5">
        <a href="{{ $isEdit ? route('jobs.show', $job) : route('jobs.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[var(--nm-text-soft)] hover:text-[var(--nm-primary)] transition-colors">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali</span>
        </a>

        <x-card class="space-y-5">
            <div class="space-y-2 border-b border-[#d7e0f2] pb-4">
                <x-sticker color="cobalt" rotate="0deg">Rekomendasi Alumni</x-sticker>
                <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-[var(--nm-text)]">
                    {{ $isEdit ? 'Edit Rekomendasi Kerja' : 'Rekomendasikan Lowongan Kerja' }}
                </h1>
                <p class="text-sm text-[var(--nm-text-soft)]">Bagikan informasi lowongan kerja atau magang terpercaya untuk sesama alumni.</p>
            </div>

            <form method="POST" action="{{ $isEdit ? route('jobs.update', $job) : route('jobs.store') }}" class="space-y-4">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <x-input
                    name="judul"
                    label="Judul Posisi / Lowongan"
                    :value="$job?->judul"
                    placeholder="contoh: Junior Web Developer"
                    maxlength="150"
                    required
                />

                <div class="grid sm:grid-cols-2 gap-4">
                    <x-input
                        name="perusahaan"
                        label="Nama Perusahaan / Instansi"
                        :value="$job?->perusahaan"
                        placeholder="contoh: PT Nusantara Kreasi"
                        maxlength="150"
                        required
                    />
                    <x-input
                        name="lokasi"
                        label="Lokasi Kerja"
                        :value="$job?->lokasi"
                        placeholder="contoh: Bogor / Remote"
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
                        label="Tautan Lamaran (opsional)"
                        :value="$job?->link_lamaran"
                        placeholder="https://karir.perusahaan.id/posisi"
                    />
                </div>

                <x-input
                    name="deskripsi"
                    type="textarea"
                    label="Deskripsi & Kualifikasi"
                    :value="$job?->deskripsi"
                    placeholder="Tuliskan deskripsi singkat, syarat pelamar, dan info kontak..."
                    rows="5"
                    required
                />

                <div class="flex items-center gap-3 pt-2">
                    <x-button type="submit" variant="tomato">
                        <x-icon name="check" class="w-4 h-4" />
                        <span>{{ $isEdit ? 'Simpan Perubahan' : 'Terbitkan Rekomendasi' }}</span>
                    </x-button>
                    <x-button :href="$isEdit ? route('jobs.show', $job) : route('jobs.index')" variant="outline">Batal</x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
