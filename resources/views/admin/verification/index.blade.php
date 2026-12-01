{{-- //admin //verifikasi //search --}}
@extends('layouts.admin')

@section('title', 'Verifikasi Alumni')
@section('page_title', 'Verifikasi Akun Alumni')

@section('content')
    <div x-data="{ rejectModal: false, rejectAction: '', rejectName: '', catatan: '' }" class="space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="nm-tab-wrap flex-wrap">
                @foreach (['pending' => 'Menunggu', 'rejected' => 'Ditolak', 'verified' => 'Terverifikasi'] as $key => $label)
                    <a
                        href="{{ route('admin.verifikasi.index', ['status' => $key]) }}"
                        class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-medium transition-all {{ $status === $key ? 'nm-tab-active' : 'text-[var(--nm-text-muted)] hover:text-[var(--nm-text)]' }}"
                    >
                        <span>{{ $label }}</span>
                        <span class="rounded-full px-2 py-0.5 font-mono text-xs {{ $status === $key ? 'bg-[#4f7cff] text-white' : 'bg-[#dfe6f5] text-[var(--nm-text-soft)]' }}">
                            {{ $counts[$key] }}
                        </span>
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.verifikasi.index') }}" class="flex items-center gap-2">
                <input type="hidden" name="status" value="{{ $status }}">
                <input
                    type="text"
                    name="cari"
                    value="{{ $cari }}"
                    placeholder="Cari nama, username, instansi..."
                    class="nm-input min-h-[40px] px-3.5 py-1.5 text-sm"
                >
                <x-button type="submit" variant="tomato" size="sm">Cari</x-button>
            </form>
        </div>

        @if ($profiles->isEmpty())
            <x-empty-state title="Tidak ada data di tab {{ $status }}" description="Semua pengajuan verifikasi alumni pada status ini sudah selesai ditangani." icon="user-check" />
        @else
            <div class="nm-card overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-[#e2e8f6]/70 text-[var(--nm-text-muted)] font-mono text-xs uppercase tracking-wider border-b border-[#d7e0f2]">
                        <tr>
                            <th class="px-5 py-3.5 text-left">Alumni</th>
                            <th class="px-5 py-3.5 text-left">Jurusan / Angkatan</th>
                            <th class="px-5 py-3.5 text-left">Status &amp; Instansi</th>
                            <th class="px-5 py-3.5 text-left">Kontak</th>
                            <th class="px-5 py-3.5 text-left">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#d7e0f2]">
                        @foreach ($profiles as $profile)
                            <tr class="hover:bg-white/40 transition-colors">
                                <td class="px-5 py-4">
                                    <div class="font-bold text-[var(--nm-text)]">{{ $profile->user->name }}</div>
                                    <div class="font-mono text-xs text-[var(--nm-text-muted)]">{{ '@' . $profile->user->username }} &middot; {{ $profile->user->email }}</div>
                                </td>
                                <td class="px-5 py-4 font-mono text-xs">
                                    <span class="nm-badge {{ $profile->jurusan?->warnaKelas() ?? 'bg-lemon text-ink' }}">
                                        {{ $profile->jurusan?->kode }}
                                    </span>
                                    <div class="text-[var(--nm-text-muted)] mt-1.5">Angkatan {{ $profile->angkatan }}</div>
                                </td>
                                <td class="px-5 py-4">
                                    <x-badge :status="$profile->status_saat_ini">{{ $profile->status_saat_ini }}</x-badge>
                                    <div class="mt-1.5 text-xs text-[var(--nm-text-soft)]">
                                        {{ $profile->nama_instansi ?? '-' }}{{ $profile->jabatan ? ' · ' . $profile->jabatan : '' }}
                                    </div>
                                    @if ($profile->catatan_verifikasi && $status === 'rejected')
                                        <div class="mt-1 text-xs text-[var(--nm-danger)] font-semibold">Catatan: {{ $profile->catatan_verifikasi }}</div>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-xs text-[var(--nm-text-soft)]">
                                    <div>{{ $profile->no_hp ?? '-' }}</div>
                                    <div class="text-[var(--nm-text-muted)]">{{ $profile->kota ?? '-' }}</div>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap items-center gap-2">
                                        @if ($profile->status_verifikasi !== 'verified')
                                            <form method="POST" action="{{ route('admin.verifikasi.approve', $profile) }}">
                                                @csrf
                                                <x-button type="submit" variant="mint" size="sm" title="Setujui alumni">
                                                    <x-icon name="check" class="w-3.5 h-3.5" />
                                                    <span>Verifikasi</span>
                                                </x-button>
                                            </form>
                                        @endif

                                        @if ($profile->status_verifikasi !== 'rejected')
                                            <x-button
                                                type="button"
                                                variant="bahaya"
                                                size="sm"
                                                title="Tolak pengajuan"
                                                @click="rejectModal = true; rejectAction = '{{ route('admin.verifikasi.reject', $profile) }}'; rejectName = '{{ addslashes($profile->user->name) }}'; catatan = ''"
                                            >
                                                <x-icon name="x" class="w-3.5 h-3.5" />
                                                <span>Tolak</span>
                                            </x-button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div>{{ $profiles->links() }}</div>
        @endif

        {{-- log riwayat keputusan --}}
        <div class="nm-card p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-[#d7e0f2] pb-3">
                <h2 class="font-display text-lg font-bold text-[var(--nm-text)]">Log Keputusan Verifikasi Terbaru</h2>
                <span class="font-mono text-xs text-[var(--nm-text-muted)]">8 Aktivitas Terakhir</span>
            </div>

            @if ($logs->isEmpty())
                <p class="text-sm text-[var(--nm-text-muted)]">Belum ada riwayat keputusan admin.</p>
            @else
                <div class="divide-y divide-[#d7e0f2] text-sm">
                    @foreach ($logs as $log)
                        <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <x-badge :status="$log->aksi" />
                                <span class="font-bold text-[var(--nm-text)]">{{ $log->alumniProfile?->user?->name }}</span>
                                <span class="text-xs text-[var(--nm-text-soft)]">&mdash; {{ $log->catatan }}</span>
                            </div>
                            <span class="font-mono text-xs text-[var(--nm-text-muted)] shrink-0">
                                {{ $log->admin?->name }} &middot; {{ $log->created_at->format('d/m/Y H:i') }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div x-show="rejectModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-[#2d3a5a]/35 backdrop-blur-sm p-4" role="dialog" aria-modal="true">
            <div class="w-full max-w-md nm-card-lg p-6 space-y-4">
                <h3 class="font-display text-xl font-bold text-[var(--nm-text)]">Tolak Akun <span x-text="rejectName"></span></h3>
                <form method="POST" :action="rejectAction" class="space-y-4">
                    @csrf
                    <div class="space-y-1.5">
                        <label for="catatan_tolak" class="block text-sm font-semibold text-[var(--nm-text)]">Catatan Perbaikan <span class="text-[var(--nm-danger)]">*</span></label>
                        <textarea id="catatan_tolak" name="catatan" x-model="catatan" rows="3" required placeholder="Jelaskan bagian yang perlu diperbaiki..." class="nm-input text-sm"></textarea>
                    </div>
                    <div class="flex justify-end gap-2">
                        <x-button type="button" variant="outline" size="sm" @click="rejectModal = false">Batal</x-button>
                        <x-button type="submit" variant="bahaya" size="sm">Kirim Penolakan</x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
