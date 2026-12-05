{{-- //beranda --}}
@extends('layouts.public')

@section('title', 'Beranda')
@section('meta_description', 'Portal data dan jejaring alumni ' . config('app.school_name') . '.')

@section('content')
    <div class="space-y-14 py-2 sm:py-4">
        {{-- hero utama simpel dan bersih --}}
        <section class="max-w-3xl space-y-5">
            <h1 data-hero-title class="font-display text-3xl sm:text-5xl font-extrabold text-[var(--nm-text)] leading-[1.12] tracking-tight">
                Portal Alumni
                <span class="block text-[var(--nm-primary)]">{{ config('app.school_name') }}</span>
            </h1>

            <p class="text-base text-[var(--nm-text-soft)] max-w-2xl leading-relaxed" data-hero-item>
                Terhubung kembali dengan sesama lulusan lintas angkatan, perbarui riwayat karier, temukan informasi lowongan BKK, dan daftar event reuni bertiket QR.
            </p>

            <div class="flex flex-wrap items-center gap-3 pt-1" data-hero-item>
                @auth
                    @if (auth()->user()->role === 'admin')
                        <x-button :href="route('admin.dashboard')" variant="tomato">Buka Dashboard Admin</x-button>
                    @elseif (auth()->user()->alumniProfile?->status_verifikasi === 'verified')
                        <x-button :href="route('directory.index')" variant="tomato">Buka Direktori</x-button>
                        <x-button :href="route('profile.edit')" variant="outline">Profil Saya</x-button>
                    @else
                        <x-button :href="route('alumni.status')" variant="tomato">Cek Status Verifikasi</x-button>
                    @endif
                @else
                    <x-button :href="route('register')" variant="tomato">
                        <span>Daftar Alumni</span>
                        <x-icon name="arrow-right" class="w-4 h-4" />
                    </x-button>
                    <x-button :href="route('login')" variant="outline">Masuk Portal</x-button>
                @endauth
            </div>
        </section>

        {{-- ringkasan statistik ringkas --}}
        <section id="statistik" class="nm-card grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 lg:divide-x divide-slate-200" data-reveal-group>
            <div class="p-5 sm:p-6 space-y-1" data-reveal>
                <p class="text-xs font-medium text-[var(--nm-text-muted)]">Total Alumni</p>
                <p class="font-display text-3xl font-extrabold text-[var(--nm-text)]" data-countup="{{ $totalAlumni }}">{{ $totalAlumni }}</p>
            </div>

            <div class="p-5 sm:p-6 space-y-1" data-reveal>
                <p class="text-xs font-medium text-[var(--nm-success)]">Bekerja</p>
                <p class="font-display text-3xl font-extrabold text-[var(--nm-text)]" data-countup="{{ $bekerja }}">{{ $bekerja }}</p>
            </div>

            <div class="p-5 sm:p-6 space-y-1" data-reveal>
                <p class="text-xs font-medium text-[var(--nm-primary)]">Kuliah</p>
                <p class="font-display text-3xl font-extrabold text-[var(--nm-text)]" data-countup="{{ $kuliah }}">{{ $kuliah }}</p>
            </div>

            <div class="p-5 sm:p-6 space-y-1" data-reveal>
                <p class="text-xs font-medium text-[var(--nm-warning)]">Wirausaha</p>
                <p class="font-display text-3xl font-extrabold text-[var(--nm-text)]" data-countup="{{ $wirausaha }}">{{ $wirausaha }}</p>
            </div>
        </section>

        {{-- alur pendaftaran singkat --}}
        <section id="cara-kerja" class="space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-[var(--nm-primary)]">Cara Bergabung</p>
                    <h2 class="font-display text-2xl font-bold text-[var(--nm-text)] mt-0.5">Alur Penggunaan Portal</h2>
                </div>
                <p class="text-sm text-[var(--nm-text-muted)]">Tiga langkah singkat sampai akun Anda aktif.</p>
            </div>

            <div class="grid gap-4 md:grid-cols-3" data-reveal-group>
                <div class="nm-card p-6 space-y-3" data-reveal>
                    <div class="flex items-center justify-between">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600 border border-blue-100">
                            <x-icon name="user-plus" class="w-5 h-5" />
                        </span>
                        <span class="text-xs font-bold text-[var(--nm-text-muted)]">01</span>
                    </div>
                    <h3 class="font-display text-base font-bold text-[var(--nm-text)]">Daftar Akun Alumni</h3>
                    <p class="text-sm text-[var(--nm-text-soft)] leading-relaxed">Lengkapi data diri, pilih jurusan, angkatan lulus, serta status aktivitas Anda saat ini.</p>
                </div>

                <div class="nm-card p-6 space-y-3" data-reveal>
                    <div class="flex items-center justify-between">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600 border border-amber-100">
                            <x-icon name="shield-check" class="w-5 h-5" />
                        </span>
                        <span class="text-xs font-bold text-[var(--nm-text-muted)]">02</span>
                    </div>
                    <h3 class="font-display text-base font-bold text-[var(--nm-text)]">Verifikasi Sekolah</h3>
                    <p class="text-sm text-[var(--nm-text-soft)] leading-relaxed">Admin memvalidasi pendaftar agar data direktori dan informasi lowongan tetap akurat.</p>
                </div>

                <div class="nm-card p-6 space-y-3" data-reveal>
                    <div class="flex items-center justify-between">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100">
                            <x-icon name="compass" class="w-5 h-5" />
                        </span>
                        <span class="text-xs font-bold text-[var(--nm-text-muted)]">03</span>
                    </div>
                    <h3 class="font-display text-base font-bold text-[var(--nm-text)]">Akses Semua Fitur</h3>
                    <p class="text-sm text-[var(--nm-text-soft)] leading-relaxed">Cari teman seangkatan, catat riwayat karier, cek info BKK, dan klaim tiket event QR.</p>
                </div>
            </div>
        </section>

        {{-- //alumni berprestasi --}}
        @if ($alumniBerprestasi->isNotEmpty())
            <section id="alumni-berprestasi" class="space-y-5">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-[var(--nm-warning)]">Kebanggaan Sekolah</p>
                        <h2 class="font-display text-2xl font-bold text-[var(--nm-text)] mt-0.5">Alumni Berprestasi</h2>
                    </div>
                    <x-button :href="auth()->check() && auth()->user()->alumniProfile?->status_verifikasi === 'verified' ? route('directory.index') : route('login')" variant="outline" size="sm">
                        <span>Jelajahi Direktori</span>
                        <x-icon name="arrow-right" class="w-4 h-4" />
                    </x-button>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4" data-reveal-group>
                    @foreach ($alumniBerprestasi as $alum)
                        <div class="nm-card p-4 space-y-3 border-amber-200 hover:border-amber-400 transition-colors" data-reveal>
                            <div class="flex items-center justify-between gap-2">
                                <span class="nm-badge nm-badge-warning">
                                    <x-icon name="award" class="w-3.5 h-3.5" />
                                    <span>Berprestasi</span>
                                </span>
                                <span class="text-xs font-medium text-[var(--nm-text-muted)]">{{ $alum->angkatan }}</span>
                            </div>

                            <div class="flex items-center gap-3">
                                @if ($alum->foto)
                                    <img src="{{ asset('storage/' . $alum->foto) }}" alt="Foto {{ $alum->user->name }}" class="h-11 w-11 shrink-0 rounded-full object-cover border border-slate-200">
                                @else
                                    <x-avatar :name="$alum->user->name" :color="$alum->jurusan?->warna() ?? 'lemon'" size="md" class="shrink-0" />
                                @endif
                                <div class="min-w-0">
                                    <p class="font-semibold text-sm text-[var(--nm-text)] truncate">{{ $alum->user->name }}</p>
                                    <p class="text-xs text-[var(--nm-text-muted)] truncate">{{ $alum->nama_instansi ?? $alum->status_saat_ini }}</p>
                                </div>
                            </div>

                            @if ($alum->prestasi)
                                <p class="text-xs text-[var(--nm-text-soft)] leading-relaxed bg-amber-50/70 border border-amber-100 rounded-lg px-3 py-2">
                                    {{ $alum->prestasi }}
                                </p>
                            @endif

                            <div class="flex items-center justify-between text-xs pt-2 border-t border-slate-100">
                                <span class="nm-badge {{ $alum->jurusan?->warnaKelas() ?? 'bg-lemon text-ink' }}">{{ $alum->jurusan?->kode }}</span>
                                <span class="text-[var(--nm-text-muted)] font-medium">{{ $alum->status_saat_ini }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- daftar alumni terbaru --}}
        <section id="jejak-alumni" class="space-y-5">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-[var(--nm-primary)]">Jejaring Lulusan</p>
                    <h2 class="font-display text-2xl font-bold text-[var(--nm-text)] mt-0.5">Alumni Terbaru</h2>
                </div>
                <x-button :href="auth()->check() && auth()->user()->alumniProfile?->status_verifikasi === 'verified' ? route('directory.index') : route('login')" variant="outline" size="sm">
                    <span>Lihat Direktori</span>
                    <x-icon name="arrow-right" class="w-4 h-4" />
                </x-button>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($featuredAlumni as $alum)
                    <div class="nm-card p-4 space-y-3 hover:border-blue-300 transition-colors">
                        <div class="flex items-center gap-3">
                            @if ($alum->foto)
                                <img src="{{ asset('storage/' . $alum->foto) }}" alt="Foto {{ $alum->user->name }}" class="h-11 w-11 shrink-0 rounded-full object-cover border border-slate-200">
                            @else
                                <x-avatar :name="$alum->user->name" :color="$alum->jurusan?->warna() ?? 'lemon'" size="md" class="shrink-0" />
                            @endif
                            <div class="min-w-0">
                                <p class="font-semibold text-sm text-[var(--nm-text)] truncate">{{ $alum->user->name }}</p>
                                <p class="text-xs text-[var(--nm-text-muted)] truncate">{{ $alum->nama_instansi ?? $alum->status_saat_ini }}</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between text-xs pt-2.5 border-t border-slate-100">
                            <span class="nm-badge {{ $alum->jurusan?->warnaKelas() ?? 'bg-lemon text-ink' }}">{{ $alum->jurusan?->kode }}</span>
                            <span class="text-[var(--nm-text-muted)] font-medium">Angkatan {{ $alum->angkatan }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- event mendatang --}}
        <section id="event" class="space-y-5">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-[var(--nm-primary)]">Agenda Sekolah</p>
                <h2 class="font-display text-2xl font-bold text-[var(--nm-text)] mt-0.5">Event &amp; Reuni Mendatang</h2>
            </div>

            @if ($upcomingEvents->isEmpty())
                <x-empty-state
                    title="Belum ada agenda mendatang"
                    :description="'Agenda reuni ' . config('app.school_name') . ' akan segera diumumkan.'"
                    icon="calendar"
                />
            @else
                <div class="space-y-3" data-reveal-group>
                    @foreach ($upcomingEvents as $ev)
                        <div data-reveal>
                            <x-ticket
                                :event="$ev"
                                :href="auth()->check() && auth()->user()->alumniProfile?->status_verifikasi === 'verified' ? route('events.show', $ev) : route('login')"
                            />
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- testimoni alumni --}}
        <section id="testimoni" class="space-y-5">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-[var(--nm-primary)]">Cerita Lulusan</p>
                <h2 class="font-display text-2xl font-bold text-[var(--nm-text)] mt-0.5">Testimoni Alumni</h2>
            </div>

            @if ($testimonials->isEmpty())
                <x-empty-state
                    title="Belum ada testimoni"
                    description="Alumni terverifikasi dapat menulis testimoni lewat portal."
                    icon="message-square"
                />
            @else
                <div class="grid gap-4 md:grid-cols-3" data-reveal-group>
                    @foreach ($testimonials as $item)
                        @php $p = $item->user?->alumniProfile; @endphp
                        <div class="nm-card p-5 flex flex-col justify-between gap-4" data-reveal>
                            <div class="space-y-2">
                                <p class="text-xs font-semibold text-[var(--nm-primary)]">{{ $item->judul }}</p>
                                <p class="text-sm text-[var(--nm-text-soft)] leading-relaxed">&ldquo;{{ $item->isi }}&rdquo;</p>
                            </div>
                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                                <span class="font-semibold text-[var(--nm-text)]">{{ $item->user?->name }}</span>
                                @if ($p)
                                    <span class="text-[var(--nm-text-muted)] font-medium">{{ $p->jurusan?->kode }} &middot; {{ $p->angkatan }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- ajakan bergabung penutup --}}
        @guest
            <section class="rounded-2xl bg-slate-900 text-white p-6 sm:p-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="space-y-1.5 max-w-xl">
                    <h2 class="font-display text-xl sm:text-2xl font-bold text-white">Sudah lulus dari {{ config('app.school_name') }}?</h2>
                    <p class="text-sm text-slate-300">Daftarkan akun alumni Anda sekarang untuk terhubung dengan sesama lulusan, info lowongan BKK, dan event resmi sekolah.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <x-button :href="route('register')" variant="tomato">Daftar Sekarang</x-button>
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 transition-colors">
                        Masuk
                    </a>
                </div>
            </section>
        @endguest
    </div>
@endsection
