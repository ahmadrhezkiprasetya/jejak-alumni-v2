{{-- //profil //akun --}}
@extends('layouts.alumni')

@section('title', 'Profil Alumni')

@section('content')
    {{-- kartu identitas alumni --}}
    <section class="nm-card-lg p-6 sm:p-8" data-stamp-shake>
        <div class="grid gap-8 md:grid-cols-12 md:items-center">
            <div class="md:col-span-4 flex justify-center">
                <div class="w-52 sm:w-56">
                    <x-polaroid
                        :name="$user->name"
                        :foto="$profile->foto"
                        :color="$profile->jurusan?->warna() ?? 'cobalt'"
                        :sub="$profile->jurusan?->kode . ' · ' . $profile->angkatan"
                        rotate="0deg"
                    />
                </div>
            </div>

            <div class="md:col-span-8 space-y-4">
                <div class="flex flex-wrap items-center gap-3">
                    <x-stamp :status="$profile->status_verifikasi" :slam="true" />
                    <span class="nm-badge uppercase {{ $profile->jurusan?->warnaKelas() ?? 'bg-cream text-ink' }}">
                        {{ $profile->jurusan?->kode }} &mdash; {{ $profile->jurusan?->nama }}
                    </span>
                </div>

                <h1 class="font-display text-3xl sm:text-5xl font-extrabold text-[var(--nm-text)] leading-tight">
                    {{ $user->name }}
                </h1>

                <div class="flex flex-wrap items-center gap-2.5">
                    <x-sticker color="cream" rotate="0deg">Angkatan {{ $profile->angkatan }}</x-sticker>
                    <x-badge :status="$profile->status_saat_ini">{{ $profile->status_saat_ini }}</x-badge>
                    <span class="font-mono text-xs text-[var(--nm-text-muted)]">{{ '@' . $user->username }}</span>
                </div>

                @if ($profile->nama_instansi)
                    <p class="text-base font-medium text-[var(--nm-text-soft)]">
                        {{ $profile->jabatan ? $profile->jabatan . ' di ' : '' }}<strong class="text-[var(--nm-text)]">{{ $profile->nama_instansi }}</strong>
                        {{ $profile->kota ? '(' . $profile->kota . ')' : '' }}
                    </p>
                @endif

                @if ($profile->status_verifikasi === 'rejected' && $profile->catatan_verifikasi)
                    <x-note color="tomato" rotate="0deg" :tape="false" class="!p-4 text-sm">
                        <p class="font-mono text-xs uppercase tracking-wider font-bold text-[var(--nm-danger)]">Catatan Penolakan Admin:</p>
                        <p class="mt-1 text-[var(--nm-text)]">{{ $profile->catatan_verifikasi }}</p>
                    </x-note>
                @endif
            </div>
        </div>
    </section>

    <div class="grid gap-8 lg:grid-cols-12 items-start">
        {{-- form edit profil alumni --}}
        <div class="lg:col-span-7">
            <x-card>
                <div class="border-b border-[#d7e0f2] pb-4 mb-5 space-y-1">
                    <x-sticker color="cobalt" rotate="0deg">Perbarui Halamanmu</x-sticker>
                    <h2 class="font-display text-2xl font-extrabold text-[var(--nm-text)] pt-1">Data Diri &amp; Status</h2>
                    @if ($profile->status_verifikasi === 'verified')
                        <p class="text-xs text-[var(--nm-text-muted)]">
                            Mengubah data inti (selain <strong class="text-[var(--nm-text)]">bio</strong>, <strong class="text-[var(--nm-text)]">foto</strong>, dan <strong class="text-[var(--nm-text)]">LinkedIn</strong>) akan mengembalikan status ke <strong class="text-[var(--nm-text)]">PENDING</strong> untuk verifikasi ulang admin.
                        </p>
                    @endif
                </div>

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4" x-data="{ status: '{{ old('status_saat_ini', $profile->status_saat_ini) }}' }">
                    @csrf
                    @method('PUT')

                    <x-input name="name" label="Nama Lengkap" :value="$user->name" required />

                    <div class="grid sm:grid-cols-2 gap-4">
                        <x-input name="angkatan" type="number" label="Tahun Lulus (Angkatan)" :value="$profile->angkatan" min="1990" max="{{ date('Y') }}" required />
                        <x-select name="jurusan_id" label="Jurusan" :selected="$profile->jurusan_id" required>
                            @foreach ($jurusans as $jurusan)
                                <option value="{{ $jurusan->id }}" @selected((string) old('jurusan_id', $profile->jurusan_id) === (string) $jurusan->id)>
                                    {{ $jurusan->kode }} &mdash; {{ $jurusan->nama }}
                                </option>
                            @endforeach
                        </x-select>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <x-select name="status_saat_ini" label="Status Saat Ini" :selected="$profile->status_saat_ini" :placeholder="null" x-model="status" required>
                            @foreach (['Bekerja', 'Wirausaha', 'Kuliah', 'Belum Bekerja'] as $opsi)
                                <option value="{{ $opsi }}" @selected(old('status_saat_ini', $profile->status_saat_ini) === $opsi)>{{ $opsi }}</option>
                            @endforeach
                        </x-select>

                        <x-input name="kota" label="Kota Domisili" :value="$profile->kota" placeholder="contoh: Bogor" />
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4" x-show="status !== 'Belum Bekerja'">
                        <x-input name="nama_instansi" label="Nama Instansi / Kampus / Usaha" :value="$profile->nama_instansi" placeholder="contoh: PT Telkom Indonesia" />
                        <x-input name="jabatan" label="Jabatan / Program Studi" :value="$profile->jabatan" placeholder="contoh: Junior Developer" />
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <x-input name="no_hp" label="Nomor HP / WhatsApp" :value="$profile->no_hp" placeholder="081234567890" hint="9 sampai 15 digit angka." />
                        <x-input name="linkedin_url" type="url" label="Tautan LinkedIn (opsional)" :value="$profile->linkedin_url" placeholder="https://linkedin.com/in/username" />
                    </div>

                    <x-input name="bio" type="textarea" label="Bio Singkat" :value="$profile->bio" rows="3" />

                    {{-- //alumni berprestasi --}}
                    <x-input name="prestasi" label="Prestasi / Pencapaian (opsional)" :value="$profile->prestasi" placeholder="contoh: Juara 1 LKS Tingkat Provinsi" maxlength="255" />

                    <div class="space-y-1.5">
                        <label for="foto" class="block text-sm font-semibold text-[var(--nm-text)]">Foto Polaroid (JPG/PNG, maks. 2 MB)</label>
                        <input
                            id="foto"
                            type="file"
                            name="foto"
                            accept="image/png,image/jpeg"
                            class="nm-input block w-full px-3 py-2 text-sm file:mr-3 file:rounded-full file:border-0 file:bg-[#dbe6ff] file:text-[#2c52c9] file:px-3.5 file:py-1.5 file:font-mono file:text-xs file:font-semibold cursor-pointer"
                        >
                        @error('foto')
                            <p class="flex items-center gap-1.5 text-xs font-semibold text-[var(--nm-danger)]" role="alert">
                                <x-icon name="alert-circle" class="w-4 h-4 shrink-0" />
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <div class="pt-2">
                        <x-button type="submit" variant="tomato" size="lg">
                            <x-icon name="check" class="w-4 h-4" />
                            <span>Simpan Perubahan Profil</span>
                        </x-button>
                    </div>
                </form>
            </x-card>
        </div>

        {{-- timeline riwayat karier vertikal dengan titik neumorphic --}}
        <div class="lg:col-span-5">
            <x-card>
                <div class="flex items-center justify-between gap-3 border-b border-[#d7e0f2] pb-4 mb-5">
                    <div>
                        <x-sticker color="bubblegum" rotate="0deg">Tracer Study</x-sticker>
                        <h2 class="font-display text-2xl font-extrabold text-[var(--nm-text)] pt-1">Jejak Karier</h2>
                    </div>

                    @if ($profile->status_verifikasi === 'verified')
                        <x-button :href="route('career.create')" variant="outline" size="sm">
                            <x-icon name="plus" class="w-4 h-4" />
                            <span>Tambah</span>
                        </x-button>
                    @endif
                </div>

                @if ($profile->status_verifikasi !== 'verified')
                    <x-empty-state
                        title="Jejak karier masih terkunci"
                        description="Kamu bisa menambahkan riwayat kerja, kuliah, atau wirausaha setelah akun mendapat stempel VERIFIED."
                        icon="lock"
                    />
                @elseif ($profile->careerHistories->isEmpty())
                    <x-empty-state
                        title="Belum ada catatan karier"
                        description="Tambahkan tempat kerja, kampus, atau usahamu sejak lulus dari {{ config('app.school_name') }}."
                        icon="briefcase"
                        actionLabel="Tambah Jejak Pertama"
                        :actionHref="route('career.create')"
                    />
                @else
                    <ol class="relative border-l-2 border-dashed border-[#c7d2e7] ml-3 space-y-6 pl-6">
                        @foreach ($profile->careerHistories as $history)
                            @php
                                $dotColor = match ($history->jenis) {
                                    'Kuliah' => 'bg-[var(--nm-teal)]',
                                    'Wirausaha' => 'bg-[var(--nm-warning)]',
                                    default => 'bg-[var(--nm-primary)]',
                                };
                                $badgeTone = match ($history->jenis) {
                                    'Kuliah' => 'mint',
                                    'Wirausaha' => 'lemon',
                                    default => 'cobalt',
                                };
                            @endphp
                            <li class="relative">
                                <span class="absolute -left-[33px] top-1.5 h-4 w-4 rounded-full border-2 border-white {{ $dotColor }}"></span>
                                <div class="space-y-1.5">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="font-mono text-xs font-medium text-[var(--nm-text-muted)]">
                                            {{ $history->tahun_mulai }} &ndash; {{ $history->tahun_selesai ?? 'Sekarang' }}
                                        </span>
                                        <x-sticker :color="$badgeTone" rotate="0deg">{{ $history->jenis }}</x-sticker>
                                    </div>
                                    <h3 class="text-lg font-bold text-[var(--nm-text)] leading-snug">{{ $history->posisi }}</h3>
                                    <p class="text-sm text-[var(--nm-text-soft)]">{{ $history->instansi }}</p>

                                    <div class="flex items-center gap-4 pt-1 font-mono text-xs">
                                        <a href="{{ route('career.edit', $history) }}" class="text-[var(--nm-primary)] font-semibold hover:underline">Edit</a>
                                        <button
                                            type="button"
                                            @click="$dispatch('open-delete-modal', { action: '{{ route('career.destroy', $history) }}', label: 'riwayat di {{ addslashes($history->instansi) }}' })"
                                            class="text-[var(--nm-danger)] font-semibold hover:underline cursor-pointer"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </x-card>
        </div>
    </div>
@endsection
