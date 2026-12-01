{{-- //admin //dashboard //chart --}}
@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Ringkasan')

@section('content')
    <div x-data="{ rejectModal: false, rejectAction: '', rejectName: '', catatan: '' }" class="space-y-8">
        {{-- kartu statistik --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4" data-reveal-group>
            <div class="nm-card p-5 space-y-2" data-reveal>
                <span class="text-xs font-medium text-[var(--nm-text-muted)]">Total Alumni</span>
                <p class="font-display text-3xl font-extrabold text-[var(--nm-text)]" data-countup="{{ $cards['total_alumni'] }}">{{ $cards['total_alumni'] }}</p>
                <span class="text-xs font-semibold text-[var(--nm-success)]">{{ $cards['terverifikasi'] }} terverifikasi</span>
            </div>

            <div class="nm-card p-5 space-y-2" data-reveal>
                <span class="text-xs font-medium text-[var(--nm-text-muted)]">Menunggu Verifikasi</span>
                <p class="font-display text-3xl font-extrabold text-[var(--nm-text)]" data-countup="{{ $cards['menunggu_verifikasi'] }}">{{ $cards['menunggu_verifikasi'] }}</p>
                <a href="{{ route('admin.verifikasi.index') }}" class="inline-block text-xs font-semibold text-[var(--nm-primary)] hover:underline">
                    Tinjau antrean &rarr;
                </a>
            </div>

            <div class="nm-card p-5 space-y-2" data-reveal>
                <span class="text-xs font-medium text-[var(--nm-text-muted)]">Event Mendatang</span>
                <p class="font-display text-3xl font-extrabold text-[var(--nm-text)]" data-countup="{{ $cards['event_mendatang'] }}">{{ $cards['event_mendatang'] }}</p>
                <a href="{{ route('admin.event.index') }}" class="inline-block text-xs font-semibold text-[var(--nm-primary)] hover:underline">Kelola event &rarr;</a>
            </div>

            <div class="nm-card p-5 space-y-2" data-reveal>
                <span class="text-xs font-medium text-[var(--nm-text-muted)]">Testimoni Pending</span>
                <p class="font-display text-3xl font-extrabold text-[var(--nm-text)]" data-countup="{{ $cards['testimoni_menunggu'] }}">{{ $cards['testimoni_menunggu'] }}</p>
                <a href="{{ route('admin.testimoni.index', ['status' => 'pending']) }}" class="inline-block text-xs font-semibold text-[var(--nm-primary)] hover:underline">Moderasi &rarr;</a>
            </div>
        </div>

        {{-- 4 grafik Chart.js --}}
        <div class="grid gap-5 lg:grid-cols-2">
            <div class="nm-card p-5 space-y-3">
                <h2 class="font-display text-base font-bold text-[var(--nm-text)] border-b border-slate-200 pb-2.5">Alumni per Angkatan</h2>
                <div class="h-60">
                    <canvas id="chart-angkatan"></canvas>
                </div>
            </div>

            <div class="nm-card p-5 space-y-3">
                <h2 class="font-display text-base font-bold text-[var(--nm-text)] border-b border-slate-200 pb-2.5">Alumni per Jurusan</h2>
                <div class="h-60">
                    <canvas id="chart-jurusan"></canvas>
                </div>
            </div>

            <div class="nm-card p-5 space-y-3">
                <h2 class="font-display text-base font-bold text-[var(--nm-text)] border-b border-slate-200 pb-2.5">Distribusi Status Alumni</h2>
                <div class="h-60">
                    <canvas id="chart-status"></canvas>
                </div>
            </div>

            <div class="nm-card p-5 space-y-3">
                <h2 class="font-display text-base font-bold text-[var(--nm-text)] border-b border-slate-200 pb-2.5">Pendaftar Tiap Event</h2>
                <div class="h-60">
                    <canvas id="chart-event"></canvas>
                </div>
            </div>
        </div>

        <script id="admin-charts-data" type="application/json">{!! json_encode($chartData) !!}</script>

        {{-- tabel 5 pendaftar terbaru yang perlu diverifikasi --}}
        <div class="nm-card overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-5 py-3.5">
                <h2 class="font-display text-base font-bold text-[var(--nm-text)]">Antrean Verifikasi Terbaru</h2>
                <x-button :href="route('admin.verifikasi.index')" variant="outline" size="sm">Lihat Semua</x-button>
            </div>

            @if ($pendingTerbaru->isEmpty())
                <div class="p-6">
                    <x-empty-state title="Antrean verifikasi kosong" description="Seluruh pendaftar alumni sudah diperiksa." icon="check-circle" />
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-[var(--nm-text-muted)] font-mono text-xs uppercase tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="px-5 py-3.5 text-left">Nama Alumni</th>
                                <th class="px-5 py-3.5 text-left">Jurusan &amp; Angkatan</th>
                                <th class="px-5 py-3.5 text-left">Status Saat Ini</th>
                                <th class="px-5 py-3.5 text-left">Aksi Cepat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#d7e0f2]">
                            @foreach ($pendingTerbaru as $profile)
                                <tr class="hover:bg-white/40 transition-colors">
                                    <td class="px-5 py-3.5">
                                        <div class="font-bold text-[var(--nm-text)]">{{ $profile->user->name }}</div>
                                        <div class="font-mono text-xs text-[var(--nm-text-muted)]">{{ '@' . $profile->user->username }}</div>
                                    </td>
                                    <td class="px-5 py-3.5 font-mono text-xs">
                                        <span class="nm-badge {{ $profile->jurusan?->warnaKelas() ?? 'bg-lemon text-ink' }}">
                                            {{ $profile->jurusan?->kode }}
                                        </span>
                                        <span class="ml-1.5 text-[var(--nm-text-soft)]">{{ $profile->angkatan }}</span>
                                    </td>
                                    <td class="px-5 py-3.5 text-xs text-[var(--nm-text-soft)]">
                                        {{ $profile->status_saat_ini }}{{ $profile->nama_instansi ? ' · ' . $profile->nama_instansi : '' }}
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <form method="POST" action="{{ route('admin.verifikasi.approve', $profile) }}">
                                                @csrf
                                                <x-button type="submit" variant="mint" size="sm" title="Setujui verifikasi">
                                                    <x-icon name="check" class="w-3.5 h-3.5" />
                                                    <span>Verifikasi</span>
                                                </x-button>
                                            </form>
                                            <x-button
                                                type="button"
                                                variant="bahaya"
                                                size="sm"
                                                title="Tolak verifikasi"
                                                @click="rejectModal = true; rejectAction = '{{ route('admin.verifikasi.reject', $profile) }}'; rejectName = '{{ addslashes($profile->user->name) }}'; catatan = ''"
                                            >
                                                <x-icon name="x" class="w-3.5 h-3.5" />
                                                <span>Tolak</span>
                                            </x-button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div x-show="rejectModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4" role="dialog" aria-modal="true">
            <div class="w-full max-w-md nm-card-lg p-6 space-y-4">
                <h3 class="font-display text-xl font-bold text-[var(--nm-text)]">Tolak Akun <span x-text="rejectName"></span></h3>
                <form method="POST" :action="rejectAction" class="space-y-4">
                    @csrf
                    <div class="space-y-1.5">
                        <label for="dash_catatan" class="block text-sm font-semibold text-[var(--nm-text)]">Alasan Penolakan <span class="text-[var(--nm-danger)]">*</span></label>
                        <textarea id="dash_catatan" name="catatan" x-model="catatan" rows="3" required class="nm-input text-sm"></textarea>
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
