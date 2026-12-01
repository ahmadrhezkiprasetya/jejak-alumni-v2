{{-- //admin //event //search //datatable --}}
@extends('layouts.admin')

@section('title', 'Kelola Event')
@section('page_title', 'Manajemen Event Alumni')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-sm text-[var(--nm-text-soft)]">Buat agenda reuni atau seminar, pantau kuota peserta, dan kelola kehadiran.</p>
        <x-button :href="route('admin.event.create')" variant="tomato">
            <x-icon name="plus" class="w-4 h-4" />
            <span>Buat Event Baru</span>
        </x-button>
    </div>

    <div class="nm-card p-5">
        <form method="GET" action="{{ route('admin.event.index') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5 items-end">
            <div class="sm:col-span-2">
                <x-input name="cari" label="Cari Judul atau Lokasi" :value="$cari" placeholder="contoh: Temu Kangen..." />
            </div>
            <x-select name="waktu" label="Waktu" :selected="$waktu" :placeholder="null">
                <option value="semua" @selected($waktu === 'semua')>Semua Waktu</option>
                <option value="mendatang" @selected($waktu === 'mendatang')>Akan Datang</option>
                <option value="selesai" @selected($waktu === 'selesai')>Sudah Lewat</option>
            </x-select>
            <x-select name="urut" label="Urutkan" :selected="$urut" :placeholder="null">
                <option value="tanggal_mulai" @selected($urut === 'tanggal_mulai')>Tanggal Event</option>
                <option value="judul" @selected($urut === 'judul')>Judul Event</option>
                <option value="created_at" @selected($urut === 'created_at')>Terbaru Dibuat</option>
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

    @if ($events->isEmpty())
        <x-empty-state title="Belum ada event tercatat" description="Buat agenda alumni baru untuk memulai pendaftaran." icon="calendar" actionLabel="Buat Event Baru" :actionHref="route('admin.event.create')" />
    @else
        <div class="nm-card overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#e2e8f6]/70 text-[var(--nm-text-muted)] font-mono text-xs uppercase tracking-wider border-b border-[#d7e0f2]">
                    <tr>
                        <th class="px-5 py-3.5 text-left">Event</th>
                        <th class="px-5 py-3.5 text-left">Jadwal</th>
                        <th class="px-5 py-3.5 text-left">Peserta / Kuota</th>
                        <th class="px-5 py-3.5 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#d7e0f2]">
                    @foreach ($events as $event)
                        <tr class="hover:bg-white/40 transition-colors">
                            <td class="px-5 py-4">
                                <a href="{{ route('admin.event.show', $event) }}" class="font-bold text-[var(--nm-text)] hover:text-[var(--nm-primary)] transition-colors">
                                    {{ $event->judul }}
                                </a>
                                <div class="text-xs text-[var(--nm-text-muted)]">{{ $event->lokasi }}</div>
                            </td>
                            <td class="px-5 py-4 font-mono text-xs">
                                <div class="text-[var(--nm-text)]">{{ $event->tanggal_mulai->translatedFormat('d M Y, H:i') }}</div>
                                <span class="text-[var(--nm-text-muted)]">{{ $event->tanggal_mulai->isPast() ? 'Selesai' : 'Mendatang' }}</span>
                            </td>
                            <td class="px-5 py-4 font-mono text-xs font-semibold text-[var(--nm-text)]">
                                {{ $event->active_registrations_count }} / {{ $event->kuota ?? 'Tanpa batas' }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-button :href="route('admin.event.show', $event)" variant="mint" size="sm" title="Daftar peserta">
                                        <x-icon name="users" class="w-3.5 h-3.5" />
                                        <span>Peserta</span>
                                    </x-button>
                                    <x-button :href="route('admin.event.edit', $event)" variant="outline" size="sm" title="Edit event">
                                        <x-icon name="pencil" class="w-3.5 h-3.5" />
                                    </x-button>
                                    <x-button
                                        type="button"
                                        variant="bahaya"
                                        size="sm"
                                        title="Hapus event"
                                        @click="$dispatch('open-delete-modal', { action: '{{ route('admin.event.destroy', $event) }}', label: 'event {{ addslashes($event->judul) }}' })"
                                    >
                                        <x-icon name="trash" class="w-3.5 h-3.5" />
                                    </x-button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div>{{ $events->links() }}</div>
    @endif
@endsection
