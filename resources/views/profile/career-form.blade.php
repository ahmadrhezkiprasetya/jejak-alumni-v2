{{-- //karier --}}
@extends('layouts.alumni')

@section('title', $career ? 'Edit Riwayat Karier' : 'Tambah Riwayat Karier')

@section('content')
    <div class="max-w-xl mx-auto space-y-5">
        <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[var(--nm-text-soft)] hover:text-[var(--nm-primary)] transition-colors">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Profil</span>
        </a>

        <x-card class="space-y-5">
            <div class="space-y-2 border-b border-[#d7e0f2] pb-4">
                <x-sticker color="mint" rotate="0deg">Tracer Study</x-sticker>
                <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-[var(--nm-text)]">
                    {{ $career ? 'Edit Jejak Karier' : 'Tambah Jejak Karier' }}
                </h1>
            </div>

            <form method="POST" action="{{ $career ? route('career.update', $career) : route('career.store') }}" class="space-y-4">
                @csrf
                @if ($career)
                    @method('PUT')
                @endif

                <x-select name="jenis" label="Jenis Aktivitas" :selected="$career?->jenis" :placeholder="null" required>
                    @foreach (['Kerja', 'Kuliah', 'Wirausaha'] as $jenis)
                        <option value="{{ $jenis }}" @selected(old('jenis', $career?->jenis) === $jenis)>{{ $jenis }}</option>
                    @endforeach
                </x-select>

                <x-input name="instansi" label="Nama Perusahaan / Kampus / Usaha" :value="$career?->instansi" placeholder="contoh: PT Tokopedia" required />
                <x-input name="posisi" label="Jabatan / Program Studi / Peran" :value="$career?->posisi" placeholder="contoh: Backend Developer" required />

                <div class="grid sm:grid-cols-2 gap-4">
                    <x-input name="tahun_mulai" type="number" label="Tahun Mulai" :value="$career?->tahun_mulai" min="1990" max="{{ date('Y') }}" required />
                    <x-input name="tahun_selesai" type="number" label="Tahun Selesai (opsional)" :value="$career?->tahun_selesai" min="1990" max="{{ (int) date('Y') + 5 }}" hint="Kosongkan jika masih berjalan." />
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <x-button type="submit" variant="tomato">
                        <x-icon name="check" class="w-4 h-4" />
                        <span>{{ $career ? 'Simpan Perubahan' : 'Simpan Riwayat' }}</span>
                    </x-button>
                    <x-button :href="route('profile.edit')" variant="outline">Batal</x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
