{{-- //admin //event //checkin //export halaman detail event admin, daftar peserta, absensi, dan export --}}
@extends('layouts.admin')

@section('title', 'Peserta Event')
@section('page_title', $event->judul)

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.event.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[var(--nm-text-soft)] hover:text-[var(--nm-primary)] transition-colors">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Daftar Event</span>
        </a>

        <div class="flex flex-wrap items-center gap-2.5">
            <x-button :href="route('admin.event.peserta.excel', $event)" variant="mint" size="sm">
                <x-icon name="file-spreadsheet" class="w-4 h-4" />
                <span>Export Excel</span>
            </x-button>
            <x-button :href="route('admin.event.peserta.pdf', $event)" variant="lemon" size="sm">
                <x-icon name="file-text" class="w-4 h-4" />
                <span>Export PDF</span>
            </x-button>
            <x-button :href="route('admin.event.edit', $event)" variant="outline" size="sm">
                <x-icon name="pencil" class="w-4 h-4" />
                <span>Edit</span>
            </x-button>
        </div>
    </div>

    <div class="grid sm:grid-cols-3 gap-4 nm-card p-5 text-sm">
        <div>
            <p class="font-mono text-[11px] uppercase tracking-wider text-[var(--nm-text-muted)]">Jadwal</p>
            <p class="font-bold text-[var(--nm-text)]">{{ $event->tanggal_mulai->translatedFormat('d F Y, H:i') }} WIB</p>
        </div>
        <div>
            <p class="font-mono text-[11px] uppercase tracking-wider text-[var(--nm-text-muted)]">Lokasi</p>
            <p class="font-bold text-[var(--nm-text)]">{{ $event->lokasi }}</p>
        </div>
        <div>
            <p class="font-mono text-[11px] uppercase tracking-wider text-[var(--nm-text-muted)]">Peserta Aktif / Kuota</p>
            <p class="font-mono font-bold text-[var(--nm-primary)]">{{ $event->active_registrations_count }} / {{ $event->kuota ?? 'Tanpa batas' }}</p>
        </div>
    </div>

    @if ($registrations->isEmpty())
        <x-empty-state title="Belum ada peserta terdaftar" description="Daftar peserta beserta kode tiket QR akan tampil di sini." icon="users" />
    @else
        <div class="nm-card overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#e2e8f6]/70 text-[var(--nm-text-muted)] font-mono text-xs uppercase tracking-wider border-b border-[#d7e0f2]">
                    <tr>
                        <th class="px-5 py-3.5 text-left">Kode Tiket</th>
                        <th class="px-5 py-3.5 text-left">Nama Alumni</th>
                        <th class="px-5 py-3.5 text-left">Jurusan / Angkatan</th>
                        <th class="px-5 py-3.5 text-left">Kehadiran</th>
                        <th class="px-5 py-3.5 text-left">Ubah Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#d7e0f2]">
                    @foreach ($registrations as $reg)
                        @php $p = $reg->user?->alumniProfile; @endphp
                        <tr class="hover:bg-white/40 transition-colors">
                            <td class="px-5 py-3.5 font-mono font-bold text-[var(--nm-primary)]">{{ $reg->kode_tiket }}</td>
                            <td class="px-5 py-3.5">
                                <div class="font-bold text-[var(--nm-text)]">{{ $reg->user?->name }}</div>
                                <div class="font-mono text-xs text-[var(--nm-text-muted)]">{{ $reg->user?->email }}</div>
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs">
                                <span class="nm-badge {{ $p?->jurusan?->warnaKelas() ?? 'bg-lemon text-ink' }}">
                                    {{ $p?->jurusan?->kode ?? '-' }}
                                </span>
                                <span class="ml-1.5 text-[var(--nm-text-soft)]">{{ $p?->angkatan ?? '-' }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <x-badge :status="$reg->status_kehadiran" />
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($reg->status_kehadiran !== 'hadir')
                                        <form method="POST" action="{{ route('admin.event.peserta.status', [$event, $reg]) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status_kehadiran" value="hadir">
                                            <x-button type="submit" variant="mint" size="sm">Tandai Hadir</x-button>
                                        </form>
                                    @endif
                                    @if ($reg->status_kehadiran === 'hadir')
                                        <form method="POST" action="{{ route('admin.event.peserta.status', [$event, $reg]) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status_kehadiran" value="terdaftar">
                                            <x-button type="submit" variant="outline" size="sm">Kembalikan Terdaftar</x-button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
