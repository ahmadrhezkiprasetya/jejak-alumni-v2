{{-- //admin //yajra //alumni berprestasi //export --}}
@extends('layouts.admin')

@section('title', 'Data Alumni')
@section('page_title', 'Database Alumni Sekolah')

@section('content')
    <div
        x-data="{
            prestasiModal: false,
            prestasiAction: '',
            prestasiName: '',
            isBerprestasi: false,
            prestasiText: '',
            exportExcelBase: '{{ route('admin.alumni.export.excel') }}',
            exportPdfBase: '{{ route('admin.alumni.export.pdf') }}',
            jurusanId: '{{ $jurusanId ?? '' }}',
            angkatan: '{{ $angkatan ?? '' }}',
            statusVerifikasi: '{{ $statusVerifikasi ?? '' }}',
            exportUrl(base) {
                const params = new URLSearchParams();
                if (this.jurusanId) params.set('jurusan_id', this.jurusanId);
                if (this.angkatan) params.set('angkatan', this.angkatan);
                if (this.statusVerifikasi) params.set('status_verifikasi', this.statusVerifikasi);
                const q = params.toString();
                return q ? base + '?' + q : base;
            }
        }"
        @open-prestasi-modal.window="prestasiModal = true; prestasiAction = $event.detail.action; prestasiName = $event.detail.name; isBerprestasi = Boolean($event.detail.is_berprestasi); prestasiText = $event.detail.prestasi || ''"
        class="space-y-6"
    >
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <p class="text-sm text-[var(--nm-text-soft)]">
                Total <strong class="text-[var(--nm-text)]">{{ $totalAlumni }}</strong> alumni {{ config('app.school_name') }} tercatat di database.
            </p>
            <div class="flex flex-wrap items-center gap-2.5">
                <a :href="exportUrl(exportExcelBase)" class="nm-btn min-h-[38px] px-4 py-1.5 text-xs sm:text-sm nm-btn-success">
                    <x-icon name="file-spreadsheet" class="w-4 h-4" />
                    <span>Export Excel</span>
                </a>
                <a :href="exportUrl(exportPdfBase)" class="nm-btn min-h-[38px] px-4 py-1.5 text-xs sm:text-sm nm-btn-warning">
                    <x-icon name="file-text" class="w-4 h-4" />
                    <span>Export PDF</span>
                </a>
            </div>
        </div>

        <div class="nm-card p-5">
            <form id="filter-alumni" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4 items-end">
                <x-select name="jurusan_id" label="Jurusan" :selected="$jurusanId" placeholder="Semua" x-model="jurusanId">
                    @foreach ($jurusans as $jurusan)
                        <option value="{{ $jurusan->id }}">{{ $jurusan->kode }}</option>
                    @endforeach
                </x-select>

                <x-select name="angkatan" label="Angkatan" :selected="$angkatan" placeholder="Semua" x-model="angkatan">
                    @foreach ($angkatanList as $thn)
                        <option value="{{ $thn }}">{{ $thn }}</option>
                    @endforeach
                </x-select>

                <x-select name="status_verifikasi" label="Verifikasi" :selected="$statusVerifikasi" placeholder="Semua" x-model="statusVerifikasi">
                    <option value="verified">VERIFIED</option>
                    <option value="pending">PENDING</option>
                    <option value="rejected">DITOLAK</option>
                </x-select>

                <div class="flex gap-2">
                    <x-button type="submit" variant="tomato" class="flex-1">Terapkan</x-button>
                    <x-button type="button" variant="outline" @click="jurusanId = ''; angkatan = ''; statusVerifikasi = ''; $nextTick(() => document.getElementById('filter-alumni').dispatchEvent(new Event('submit')))">Reset</x-button>
                </div>
            </form>
        </div>

        <div class="nm-card overflow-x-auto">
            <table
                data-yajra-url="{{ route('admin.alumni.index') }}"
                data-filter-form="#filter-alumni"
                data-yajra-columns='[
                    {"data":"nama_akun","name":"nama_akun"},
                    {"data":"jurusan_badge","name":"jurusan_badge","orderable":false},
                    {"data":"angkatan","name":"angkatan"},
                    {"data":"status_karier","name":"status_karier"},
                    {"data":"instansi_kota","name":"instansi_kota","orderable":false},
                    {"data":"verifikasi_badge","name":"verifikasi_badge","searchable":false},
                    {"data":"aksi","name":"aksi","orderable":false,"searchable":false}
                ]'
                class="w-full text-sm"
            >
                <thead>
                    <tr>
                        <th>Nama &amp; Akun</th>
                        <th>Jurusan</th>
                        <th>Angkatan</th>
                        <th>Status Karier</th>
                        <th>Instansi &amp; Kota</th>
                        <th>Verifikasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>

        {{-- //alumni berprestasi modal atur prestasi --}}
        <div x-show="prestasiModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4" role="dialog" aria-modal="true">
            <div class="w-full max-w-md nm-card-lg p-6 space-y-4">
                <h3 class="font-display text-xl font-bold text-[var(--nm-text)]">Prestasi: <span x-text="prestasiName"></span></h3>
                <form method="POST" :action="prestasiAction" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <label class="inline-flex items-center gap-2.5 text-sm font-medium text-[var(--nm-text)] cursor-pointer">
                        <input type="checkbox" name="is_berprestasi" value="1" x-model="isBerprestasi" class="nm-checkbox">
                        <span>Tampilkan sebagai Alumni Berprestasi di Beranda</span>
                    </label>

                    <div class="space-y-1.5">
                        <label for="prestasi_text" class="block text-sm font-semibold text-[var(--nm-text)]">Judul / Keterangan Prestasi</label>
                        <input
                            id="prestasi_text"
                            type="text"
                            name="prestasi"
                            x-model="prestasiText"
                            maxlength="255"
                            placeholder="contoh: Juara 1 LKS Nasional 2024"
                            class="nm-input min-h-[44px]"
                        >
                    </div>

                    <div class="flex justify-end gap-2 pt-1">
                        <x-button type="button" variant="outline" size="sm" @click="prestasiModal = false">Batal</x-button>
                        <x-button type="submit" variant="tomato" size="sm">Simpan Prestasi</x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
