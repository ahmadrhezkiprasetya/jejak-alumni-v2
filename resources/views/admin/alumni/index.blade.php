{{-- //admin //search //datatable //export --}}
@extends('layouts.admin')

@section('title', 'Data Alumni')
@section('page_title', 'Database Alumni Sekolah')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-sm text-[var(--nm-text-soft)]">
            Menampilkan <strong class="text-[var(--nm-text)]">{{ $profiles->total() }}</strong> alumni SMK Wikrama Bogor sesuai filter aktif.
        </p>
        <div class="flex flex-wrap items-center gap-2.5">
            <x-button :href="route('admin.alumni.export.excel', request()->query())" variant="mint" size="sm">
                <x-icon name="file-spreadsheet" class="w-4 h-4" />
                <span>Export Excel</span>
            </x-button>
            <x-button :href="route('admin.alumni.export.pdf', request()->query())" variant="lemon" size="sm">
                <x-icon name="file-text" class="w-4 h-4" />
                <span>Export PDF</span>
            </x-button>
        </div>
    </div>

    <div class="nm-card p-5">
        <form method="GET" action="{{ route('admin.alumni.index') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-7 items-end">
            <div class="sm:col-span-2">
                <x-input name="cari" label="Cari Nama / Instansi / Kota" :value="$cari" placeholder="contoh: Rizky, Telkom..." />
            </div>

            <x-select name="jurusan_id" label="Jurusan" :selected="$jurusanId" placeholder="Semua">
                @foreach ($jurusans as $jurusan)
                    <option value="{{ $jurusan->id }}" @selected((string) $jurusanId === (string) $jurusan->id)>{{ $jurusan->kode }}</option>
                @endforeach
            </x-select>

            <x-select name="angkatan" label="Angkatan" :selected="$angkatan" placeholder="Semua">
                @foreach ($angkatanList as $thn)
                    <option value="{{ $thn }}" @selected((string) $angkatan === (string) $thn)>{{ $thn }}</option>
                @endforeach
            </x-select>

            <x-select name="status_verifikasi" label="Verifikasi" :selected="$statusVerifikasi" placeholder="Semua">
                <option value="verified" @selected($statusVerifikasi === 'verified')>VERIFIED</option>
                <option value="pending" @selected($statusVerifikasi === 'pending')>PENDING</option>
                <option value="rejected" @selected($statusVerifikasi === 'rejected')>DITOLAK</option>
            </x-select>

            <x-select name="urut" label="Urutkan" :selected="$urut" :placeholder="null">
                <option value="terbaru" @selected($urut === 'terbaru')>Terbaru</option>
                <option value="nama" @selected($urut === 'nama')>Nama</option>
                <option value="angkatan" @selected($urut === 'angkatan')>Angkatan</option>
                <option value="status_verifikasi" @selected($urut === 'status_verifikasi')>Verifikasi</option>
            </x-select>

            <div class="flex gap-2">
                <x-select name="arah" label="Arah" :selected="$arah" :placeholder="null" class="flex-1">
                    <option value="desc" @selected($arah === 'desc')>Turun</option>
                    <option value="asc" @selected($arah === 'asc')>Naik</option>
                </x-select>
                <x-button type="submit" variant="tomato" class="self-end">Filter</x-button>
            </div>
        </form>
    </div>

    @if ($profiles->isEmpty())
        <x-empty-state title="Data alumni tidak ditemukan" description="Ubah filter pencarian untuk menampilkan data." icon="users" actionLabel="Reset Filter" :actionHref="route('admin.alumni.index')" />
    @else
        <div class="nm-card overflow-x-auto">
            <table data-datatable data-datatable-paginate="false" class="w-full text-sm">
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
                <tbody>
                    @foreach ($profiles as $profile)
                        <tr>
                            <td>
                                <div class="font-bold text-[var(--nm-text)]">{{ $profile->user->name }}</div>
                                <div class="font-mono text-xs text-[var(--nm-text-muted)]">{{ '@' . $profile->user->username }}</div>
                            </td>
                            <td>
                                <span class="nm-badge {{ $profile->jurusan?->warnaKelas() ?? 'bg-lemon text-ink' }}">
                                    {{ $profile->jurusan?->kode }}
                                </span>
                            </td>
                            <td class="font-mono text-[var(--nm-text)]">{{ $profile->angkatan }}</td>
                            <td>
                                <x-badge :status="$profile->status_saat_ini">{{ $profile->status_saat_ini }}</x-badge>
                            </td>
                            <td>
                                <div class="font-semibold text-[var(--nm-text)]">{{ $profile->nama_instansi ?? '-' }}</div>
                                <div class="text-xs text-[var(--nm-text-muted)]">{{ $profile->kota ?? '-' }}</div>
                            </td>
                            <td>
                                <x-badge :status="$profile->status_verifikasi" />
                            </td>
                            <td>
                                <x-button :href="route('directory.show', $profile)" variant="outline" size="sm" title="Lihat profil lengkap">
                                    <x-icon name="eye" class="w-3.5 h-3.5" />
                                    <span>Detail</span>
                                </x-button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div>{{ $profiles->links() }}</div>
    @endif
@endsection
