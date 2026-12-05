{{-- //layout //admin //notif --}}
<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts._head')
</head>
<body class="min-h-screen text-[var(--nm-text-soft)] antialiased" x-data="{ sidebarOpen: false, deleteModal: false, deleteAction: '', deleteLabel: '' }" @open-delete-modal.window="deleteModal = true; deleteAction = $event.detail.action; deleteLabel = $event.detail.label">
    <div class="flex min-h-screen lg:p-4 lg:gap-6">
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-slate-900/40 lg:hidden"></div>

        {{-- sidebar navigasi admin --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 w-68 shrink-0 bg-white border border-slate-200 lg:rounded-2xl flex flex-col transition-transform duration-200 lg:static lg:self-start lg:sticky lg:top-4 lg:max-h-[calc(100vh-2rem)]"
        >
            <div class="flex items-center justify-between border-b border-[#d9e2f2] px-6 py-5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <span class="font-display text-2xl font-extrabold lowercase text-[var(--nm-text)]">jejak<span class="text-[var(--nm-primary)]">.</span></span>
                    <span class="nm-badge nm-badge-primary uppercase tracking-wider text-[10px]">Admin</span>
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden nm-icon-box h-9 w-9 rounded-full text-[var(--nm-text)] cursor-pointer" aria-label="Tutup menu">
                    <x-icon name="x" class="w-4 h-4" />
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-1.5 text-sm font-medium" aria-label="Navigasi admin">
                @php
                    $navItems = [
                        ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'icon' => 'layout-dashboard', 'label' => 'Dashboard'],
                        ['route' => 'admin.verifikasi.index', 'match' => 'admin.verifikasi.*', 'icon' => 'user-check', 'label' => 'Verifikasi Alumni'],
                        ['route' => 'admin.alumni.index', 'match' => 'admin.alumni.*', 'icon' => 'users', 'label' => 'Data Alumni'],
                        ['route' => 'admin.jurusan.index', 'match' => 'admin.jurusan.*', 'icon' => 'graduation-cap', 'label' => 'Master Jurusan'],
                        ['route' => 'admin.event.index', 'match' => 'admin.event.*', 'icon' => 'calendar', 'label' => 'Event Reuni'],
                        ['route' => 'admin.testimoni.index', 'match' => 'admin.testimoni.*', 'icon' => 'message-square', 'label' => 'Testimoni'],
                        ['route' => 'admin.lowongan.index', 'match' => 'admin.lowongan.*', 'icon' => 'briefcase', 'label' => 'Lowongan'],
                    ];
                @endphp

                @foreach ($navItems as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        class="flex items-center gap-3 rounded-[16px] px-4 py-2.5 transition-all {{ $active ? 'nm-card-sm text-[var(--nm-primary)] font-bold' : 'text-[var(--nm-text-muted)] hover:text-[var(--nm-text)] hover:bg-white/30' }}"
                    >
                        <x-icon :name="$item['icon']" class="w-4 h-4 shrink-0 {{ $active ? 'text-[var(--nm-primary)]' : '' }}" />
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach

                <div class="pt-4 mt-4 border-t border-[#d9e2f2] space-y-1">
                    <a href="{{ route('directory.index') }}" class="flex items-center gap-3 rounded-[16px] px-4 py-2.5 text-[var(--nm-text-muted)] hover:text-[var(--nm-text)] hover:bg-white/30 transition-all">
                        <x-icon name="compass" class="w-4 h-4 shrink-0" />
                        <span>Direktori Alumni</span>
                    </a>
                    <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-[16px] px-4 py-2.5 text-[var(--nm-text-muted)] hover:text-[var(--nm-text)] hover:bg-white/30 transition-all">
                        <x-icon name="globe" class="w-4 h-4 shrink-0" />
                        <span>Beranda Publik</span>
                    </a>
                    <a href="{{ route('password.edit') }}" class="flex items-center gap-3 rounded-[16px] px-4 py-2.5 text-[var(--nm-text-muted)] hover:text-[var(--nm-text)] hover:bg-white/30 transition-all">
                        <x-icon name="lock" class="w-4 h-4 shrink-0" />
                        <span>Ubah Password</span>
                    </a>
                </div>
            </nav>

            <div class="border-t border-[#d9e2f2] p-4 space-y-3">
                <div class="nm-inset-sm px-3.5 py-2.5">
                    <p class="font-mono text-[10px] uppercase tracking-wider text-[var(--nm-text-muted)]">Sekolah</p>
                    <p class="text-xs font-bold text-[var(--nm-text)] truncate">{{ config('app.school_name') }}</p>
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

        {{-- area konten admin menyatu dengan background neumorphic --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="sticky top-0 lg:top-4 z-30 flex items-center justify-between bg-white border border-slate-200 px-4 sm:px-6 py-3.5 lg:rounded-xl lg:mb-4">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = true" class="lg:hidden nm-icon-box h-10 w-10 rounded-[14px] text-[var(--nm-text)] cursor-pointer" aria-label="Buka sidebar">
                        <x-icon name="menu" class="w-5 h-5" />
                    </button>
                    <div>
                        <p class="font-mono text-[11px] uppercase tracking-wider text-[var(--nm-text-muted)]">Admin &middot; {{ config('app.school_name') }}</p>
                        <h1 class="font-display text-xl sm:text-2xl font-bold leading-tight text-[var(--nm-text)]">@yield('page_title', 'Dashboard')</h1>
                    </div>
                </div>

                <div class="hidden sm:flex items-center gap-2 nm-card-sm rounded-full px-4 py-1.5 text-xs font-semibold text-[var(--nm-text)]">
                    <x-icon name="user" class="w-3.5 h-3.5 text-[var(--nm-primary)]" />
                    <span>{{ auth()->user()->name }}</span>
                </div>
            </header>

            {{-- //notif --}}
            <main class="flex-1 px-4 pb-8 pt-2 sm:px-6 lg:px-2 space-y-6">
                @if (session('success'))
                    <x-alert type="success" :message="session('success')" />
                @endif
                @if (session('error'))
                    <x-alert type="error" :message="session('error')" />
                @endif
                @if (session('warning'))
                    <x-alert type="warning" :message="session('warning')" />
                @endif

                <div class="space-y-6">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    {{-- //x-cloak modal konfirmasi hapus admin --}}
    <div x-show="deleteModal" x-cloak @keydown.escape.window="deleteModal = false" @click.self="deleteModal = false" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4" role="dialog" aria-modal="true">
        <div class="w-full max-w-md nm-card-lg p-6 space-y-5">
            <div class="flex items-start gap-4">
                <div class="nm-icon-box h-12 w-12 shrink-0 rounded-full bg-[#fde3e7] text-[var(--nm-danger)]">
                    <x-icon name="trash" class="w-5 h-5" />
                </div>
                <div>
                    <h3 class="font-display text-xl font-bold text-[var(--nm-text)]">Konfirmasi Hapus</h3>
                    <p class="mt-1 text-sm text-[var(--nm-text-soft)]">Yakin ingin menghapus <span class="font-bold text-[var(--nm-text)]" x-text="deleteLabel"></span>? Tindakan ini permanen.</p>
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
