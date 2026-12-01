{{-- //admin //event //komponen form tambah dan edit event alumni --}}
@extends('layouts.admin')

@php $isEdit = isset($event); @endphp

@section('title', $isEdit ? 'Edit Event' : 'Buat Event')
@section('page_title', $isEdit ? 'Edit Event: ' . $event->judul : 'Buat Event Alumni Baru')

@section('content')
    <div class="max-w-2xl space-y-5">
        <a href="{{ $isEdit ? route('admin.event.show', $event) : route('admin.event.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[var(--nm-text-soft)] hover:text-[var(--nm-primary)] transition-colors">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>{{ $isEdit ? 'Kembali ke Detail Event' : 'Kembali ke Daftar Event' }}</span>
        </a>

        <x-card>
            <form method="POST" action="{{ $isEdit ? route('admin.event.update', $event) : route('admin.event.store') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="space-y-4">
                    <x-input
                        name="judul"
                        label="Judul Event"
                        :value="$event?->judul"
                        placeholder="contoh: Temu Kangen Akbar Lintas Angkatan"
                        maxlength="150"
                        required
                    />

                    <div class="grid sm:grid-cols-2 gap-4">
                        <x-input
                            name="tanggal_mulai"
                            type="datetime-local"
                            label="Tanggal & Jam Mulai"
                            :value="$event?->tanggal_mulai?->format('Y-m-d\TH:i')"
                            required
                        />

                        <x-input
                            name="kuota"
                            type="number"
                            label="Kuota Peserta (opsional)"
                            :value="$event?->kuota"
                            min="1"
                            placeholder="Kosongkan jika tanpa batas"
                        />
                    </div>

                    <x-input
                        name="lokasi"
                        label="Lokasi Pelaksanaan"
                        :value="$event?->lokasi"
                        placeholder="contoh: Aula Utama SMK Wikrama Bogor"
                        maxlength="150"
                        required
                    />

                    <x-input
                        name="deskripsi"
                        type="textarea"
                        label="Deskripsi Agenda"
                        :value="$event?->deskripsi"
                        placeholder="Tuliskan detail acara, pembicara, dan catatan peserta..."
                        rows="5"
                        required
                    />

                    <div class="space-y-1.5">
                        <label for="poster" class="block text-sm font-semibold text-[var(--nm-text)]">Poster Event (opsional, maks. 2 MB)</label>
                        <input
                            id="poster"
                            type="file"
                            name="poster"
                            accept="image/png,image/jpeg,image/webp"
                            class="nm-input block w-full px-3 py-2 text-sm file:mr-3 file:rounded-full file:border-0 file:bg-[#dbe6ff] file:text-[#2c52c9] file:px-3.5 file:py-1.5 file:font-mono file:text-xs file:font-semibold cursor-pointer"
                        >
                        @error('poster')
                            <p class="flex items-center gap-1.5 text-xs font-semibold text-[var(--nm-danger)]" role="alert">
                                <x-icon name="alert-circle" class="w-4 h-4 shrink-0" />
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <x-button type="submit" :variant="$isEdit ? 'primer' : 'aksen'">
                        <x-icon name="check" class="w-4 h-4" />
                        <span>{{ $isEdit ? 'Simpan Perubahan' : 'Terbitkan Event' }}</span>
                    </x-button>
                    <x-button :href="$isEdit ? route('admin.event.show', $event) : route('admin.event.index')" variant="ghost">Batal</x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
