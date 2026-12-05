{{-- //layout //notif //akun layout portal alumni dengan sidebar kiri --}}
<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts._head')
</head>
<body class="min-h-screen text-[var(--nm-text-soft)] antialiased" x-data="{ mobileOpen: false, deleteModal: false, deleteAction: '', deleteLabel: '' }" @open-delete-modal.window="deleteModal = true; deleteAction = $event.detail.action; deleteLabel = $event.detail.label">
    @php
        $user = auth()->user();
        $isVerified = $user?->role === 'admin' || $user?->alumniProfile?->status_verifikasi === 'verified';
    @endphp

    <div class="flex min-h-screen lg:p-4 lg:gap-6">
        <div x-show="mobileOpen" x-cloak @click="mobileOpen = false" class="fixed inset-0 z-40 bg-slate-900/40 lg:hidden"></div>

        {{-- sidebar navigasi portal alumni di sisi kiri --}}
        <aside
            :class="mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 w-64 shrink-0 bg-white border border-slate-200 lg:rounded-2xl flex flex-col transition-transform duration-200 lg:static lg:self-start lg:sticky lg:top-4 lg:min-h-[calc(100vh-2rem)]"
        >
            <div class="flex items-center justify-between border-b border-[#d9e2f2] px-6 py-5">
                <a href="{{ route('home') }}" class="space-y-0.5">
                    <span class="block font-display text-2xl font-extrabold lowercase text-[var(--nm-text)] leading-none">
                        jejak<span class="text-[var(--nm-primary)]">.</span>
                    </span>
                    <span class="block text-xs text-[var(--nm-text-muted)]">Portal Alumni</span>
                </a>
                <button type="button" @click="mobileOpen = false" class="lg:hidden nm-icon-box h-9 w-9 rounded-full text-[var(--nm-text)] cursor-pointer" aria-label="Tutup">
                    <x-icon name="x" class="w-4 h-4" />
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-1.5 text-sm font-semibold" aria-label="Navigasi alumni">
                @if ($isVerified)
                    <a href="{{ route('directory.index') }}" class="flex items-center gap-3 rounded-full px-4 py-2.5 transition-all {{ request()->routeIs('directory.*') ? 'nm-tab-active' : 'text-[var(--nm-text-soft)] hover:text-[var(--nm-text)] hover:bg-[#e1e8f7]' }}">
                        <x-icon name="users" class="w-4 h-4 shrink-0" />
                        <span>Direktori</span>
                    </a>
                    <a href="{{ route('events.index') }}" class="flex items-center gap-3 rounded-full px-4 py-2.5 transition-all {{ request()->routeIs('events.*', 'tickets.*') ? 'nm-tab-active' : 'text-[var(--nm-text-soft)] hover:text-[var(--nm-text)] hover:bg-[#e1e8f7]' }}">
                        <x-icon name="calendar" class="w-4 h-4 shrink-0" />
                        <span>Event</span>
                    </a>
                    <a href="{{ route('testimonials.index') }}" class="flex items-center gap-3 rounded-full px-4 py-2.5 transition-all {{ request()->routeIs('testimonials.*') ? 'nm-tab-active' : 'text-[var(--nm-text-soft)] hover:text-[var(--nm-text)] hover:bg-[#e1e8f7]' }}">
                        <x-icon name="message-square" class="w-4 h-4 shrink-0" />
                        <span>Testimoni</span>
                    </a>
                    <a href="{{ route('jobs.index') }}" class="flex items-center gap-3 rounded-full px-4 py-2.5 transition-all {{ request()->routeIs('jobs.*') ? 'nm-tab-active' : 'text-[var(--nm-text-soft)] hover:text-[var(--nm-text)] hover:bg-[#e1e8f7]' }}">
                        <x-icon name="briefcase" class="w-4 h-4 shrink-0" />
                        <span>Lowongan</span>
                    </a>
                @else
                    <a href="{{ route('alumni.status') }}" class="flex items-center gap-3 rounded-full px-4 py-2.5 transition-all {{ request()->routeIs('alumni.status') ? 'nm-tab-active' : 'text-[var(--nm-text-soft)] hover:text-[var(--nm-text)] hover:bg-[#e1e8f7]' }}">
                        <x-icon name="clock" class="w-4 h-4 shrink-0" />
                        <span>Status Verifikasi</span>
                    </a>
                @endif

                @if ($user?->role === 'alumni')
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-full px-4 py-2.5 transition-all {{ request()->routeIs('profile.*', 'career.*') ? 'nm-tab-active' : 'text-[var(--nm-text-soft)] hover:text-[var(--nm-text)] hover:bg-[#e1e8f7]' }}">
                        <x-icon name="user" class="w-4 h-4 shrink-0" />
                        <span>Profil Saya</span>
                    </a>
                @elseif ($user?->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-full px-4 py-2.5 text-[var(--nm-primary)] hover:bg-[#e1e8f7] transition-all">
                        <x-icon name="layout-dashboard" class="w-4 h-4 shrink-0" />
                        <span>Panel Admin</span>
                    </a>
                @endif

                <a href="{{ route('password.edit') }}" class="flex items-center gap-3 rounded-full px-4 py-2.5 transition-all {{ request()->routeIs('password.*') ? 'nm-tab-active' : 'text-[var(--nm-text-soft)] hover:text-[var(--nm-text)] hover:bg-[#e1e8f7]' }}">
                    <x-icon name="lock" class="w-4 h-4 shrink-0" />
                    <span>Ubah Password</span>
                </a>
            </nav>

            <div class="border-t border-[#d9e2f2] p-4 space-y-3">
                <div class="px-2">
                    <p class="text-sm font-bold text-[var(--nm-text)] truncate">{{ $user?->name }}</p>
                    <p class="font-mono text-xs text-[var(--nm-text-muted)] truncate">{{ '@' . $user?->username }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-button type="submit" variant="tomato" size="sm" class="w-full">
                        <x-icon name="log-out" class="w-4 h-4" />
                        <span>Keluar</span>
                    </x-button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="lg:hidden sticky top-0 z-30 flex items-center justify-between bg-white px-4 py-3 border-b border-slate-200">
                <a href="{{ route('home') }}" class="font-display text-2xl font-extrabold lowercase text-[var(--nm-text)]">
                    jejak<span class="text-[var(--nm-primary)]">.</span>
                </a>
                <button type="button" @click="mobileOpen = true" class="nm-icon-box h-10 w-10 rounded-[14px] text-[var(--nm-text)] cursor-pointer" aria-label="Menu">
                    <x-icon name="menu" class="w-5 h-5" />
                </button>
            </header>

            {{-- //notif --}}
            <main class="flex-1 mx-auto w-full max-w-6xl px-4 sm:px-6 lg:px-2 py-6 space-y-6">
                @if (session('success'))
                    <x-alert type="success" :message="session('success')" />
                @endif
                @if (session('error'))
                    <x-alert type="error" :message="session('error')" />
                @endif
                @if (session('warning'))
                    <x-alert type="warning" :message="session('warning')" />
                @endif

                @yield('content')
            </main>

            <footer class="mt-8 border-t border-[#d7e0f2] px-4 sm:px-6 lg:px-2 py-5 text-xs text-[var(--nm-text-muted)] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <span>Jejak Alumni &middot; {{ config('app.school_name') }}</span>
                <span>&copy; {{ date('Y') }}</span>
            </footer>
        </div>
    </div>

    {{-- //x-cloak modal konfirmasi hapus --}}
    <div x-show="deleteModal" x-cloak @keydown.escape.window="deleteModal = false" @click.self="deleteModal = false" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4" role="dialog" aria-modal="true">
        <div class="w-full max-w-md nm-card-lg p-6 space-y-5">
            <div class="flex items-start gap-4">
                <div class="nm-icon-box h-12 w-12 shrink-0 rounded-full bg-[#fde3e7] text-[var(--nm-danger)]">
                    <x-icon name="trash" class="w-5 h-5" />
                </div>
                <div>
                    <h3 class="font-display text-xl font-bold text-[var(--nm-text)]">Konfirmasi Hapus</h3>
                    <p class="mt-1 text-sm text-[var(--nm-text-soft)]">Yakin ingin menghapus <span class="font-bold text-[var(--nm-text)]" x-text="deleteLabel"></span>?</p>
                </div>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <x-button type="button" variant="outline" size="sm" @click="deleteModal = false">Batal</x-button>
                <form method="POST" :action="deleteAction">
                    @csrf
                    @method('DELETE')
                    <x-button type="submit" variant="tomato" size="sm">Ya, Hapus</x-button>
                </form>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
