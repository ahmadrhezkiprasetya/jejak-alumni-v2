{{-- //layout //notif layout publik dengan top navbar --}}
<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts._head')
</head>
<body class="min-h-screen flex flex-col text-[var(--nm-text-soft)] antialiased" x-data="{ mobileOpen: false }">
    {{-- navbar publik di bagian atas --}}
    <header class="sticky top-0 z-40 bg-white border-b border-slate-200">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                <span class="font-display text-2xl font-extrabold lowercase text-[var(--nm-text)] leading-none">
                    jejak<span class="text-[var(--nm-primary)]">.</span>
                </span>
                <span class="hidden sm:inline-block border-l border-slate-200 pl-2.5 text-xs font-medium text-[var(--nm-text-muted)]">
                    {{ config('app.school_name') }}
                </span>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-[var(--nm-text-soft)]" aria-label="Navigasi publik">
                <a href="{{ route('home') }}#statistik" class="hover:text-[var(--nm-text)] transition-colors">Statistik</a>
                <a href="{{ route('home') }}#cara-kerja" class="hover:text-[var(--nm-text)] transition-colors">Alur</a>
                <a href="{{ route('home') }}#alumni-berprestasi" class="hover:text-[var(--nm-text)] transition-colors">Berprestasi</a>
                <a href="{{ route('home') }}#jejak-alumni" class="hover:text-[var(--nm-text)] transition-colors">Alumni</a>
                <a href="{{ route('home') }}#event" class="hover:text-[var(--nm-text)] transition-colors">Event</a>
                <a href="{{ route('home') }}#testimoni" class="hover:text-[var(--nm-text)] transition-colors">Testimoni</a>
            </nav>

            <div class="hidden md:flex items-center gap-2.5 shrink-0">
                @auth
                    @if (auth()->user()->role === 'admin')
                        <x-button :href="route('admin.dashboard')" variant="tomato" size="sm">Panel Admin</x-button>
                    @elseif (auth()->user()->alumniProfile?->status_verifikasi === 'verified')
                        <x-button :href="route('directory.index')" variant="tomato" size="sm">Direktori</x-button>
                        <x-button :href="route('profile.edit')" variant="outline" size="sm">Profil Saya</x-button>
                    @else
                        <x-button :href="route('alumni.status')" variant="lemon" size="sm">Cek Verifikasi</x-button>
                    @endif
                @else
                    <x-button :href="route('login')" variant="outline" size="sm">Masuk</x-button>
                    <x-button :href="route('register')" variant="tomato" size="sm">Daftar Alumni</x-button>
                @endauth
            </div>

            <button
                type="button"
                @click="mobileOpen = !mobileOpen"
                class="md:hidden nm-icon-box h-10 w-10 rounded-lg text-[var(--nm-text)] cursor-pointer"
                aria-label="Toggle menu navigasi"
            >
                <x-icon name="menu" class="w-5 h-5" />
            </button>
        </div>

        {{-- menu mobile dropdown --}}
        <div x-show="mobileOpen" x-cloak class="md:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-3">
            <nav class="flex flex-col space-y-1 text-sm font-medium" aria-label="Navigasi mobile">
                <a href="{{ route('home') }}#statistik" @click="mobileOpen = false" class="rounded-lg px-3 py-2 text-[var(--nm-text-soft)] hover:bg-slate-50 hover:text-[var(--nm-text)]">Statistik</a>
                <a href="{{ route('home') }}#cara-kerja" @click="mobileOpen = false" class="rounded-lg px-3 py-2 text-[var(--nm-text-soft)] hover:bg-slate-50 hover:text-[var(--nm-text)]">Alur</a>
                <a href="{{ route('home') }}#alumni-berprestasi" @click="mobileOpen = false" class="rounded-lg px-3 py-2 text-[var(--nm-text-soft)] hover:bg-slate-50 hover:text-[var(--nm-text)]">Berprestasi</a>
                <a href="{{ route('home') }}#jejak-alumni" @click="mobileOpen = false" class="rounded-lg px-3 py-2 text-[var(--nm-text-soft)] hover:bg-slate-50 hover:text-[var(--nm-text)]">Alumni</a>
                <a href="{{ route('home') }}#event" @click="mobileOpen = false" class="rounded-lg px-3 py-2 text-[var(--nm-text-soft)] hover:bg-slate-50 hover:text-[var(--nm-text)]">Event</a>
                <a href="{{ route('home') }}#testimoni" @click="mobileOpen = false" class="rounded-lg px-3 py-2 text-[var(--nm-text-soft)] hover:bg-slate-50 hover:text-[var(--nm-text)]">Testimoni</a>
            </nav>

            <div class="border-t border-slate-200 pt-3 flex flex-col gap-2">
                @auth
                    @if (auth()->user()->role === 'admin')
                        <x-button :href="route('admin.dashboard')" variant="tomato" size="sm" class="w-full">Panel Admin</x-button>
                    @elseif (auth()->user()->alumniProfile?->status_verifikasi === 'verified')
                        <x-button :href="route('directory.index')" variant="tomato" size="sm" class="w-full">Direktori Alumni</x-button>
                        <x-button :href="route('profile.edit')" variant="outline" size="sm" class="w-full">Profil Saya</x-button>
                    @else
                        <x-button :href="route('alumni.status')" variant="lemon" size="sm" class="w-full">Cek Verifikasi</x-button>
                    @endif
                @else
                    <x-button :href="route('register')" variant="tomato" size="sm" class="w-full">Daftar Alumni</x-button>
                    <x-button :href="route('login')" variant="outline" size="sm" class="w-full">Masuk</x-button>
                @endauth
            </div>
        </div>
    </header>

    {{-- //notif --}}
    @if (session('success') || session('error') || session('warning'))
        <div class="mx-auto w-full max-w-6xl px-4 sm:px-6 lg:px-8 pt-6 space-y-2">
            @if (session('success'))
                <x-alert type="success" :message="session('success')" />
            @endif
            @if (session('error'))
                <x-alert type="error" :message="session('error')" />
            @endif
            @if (session('warning'))
                <x-alert type="warning" :message="session('warning')" />
            @endif
        </div>
    @endif

    <main class="flex-1 mx-auto w-full max-w-6xl px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-5 text-xs text-[var(--nm-text-muted)] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <span>Jejak Alumni &middot; {{ config('app.school_name') }}</span>
            <span>&copy; {{ date('Y') }} BKK &amp; Alumni</span>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
