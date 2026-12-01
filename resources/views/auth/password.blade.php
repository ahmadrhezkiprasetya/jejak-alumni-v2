{{-- //password //akun --}}
@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.alumni')

@section('title', 'Ubah Password')
@section('page_title', 'Ubah Password')

@section('content')
    <div class="max-w-xl space-y-6">
        <div class="space-y-2">
            <x-sticker color="lemon" rotate="0deg">Keamanan Akun</x-sticker>
            <h2 class="font-display text-3xl font-extrabold text-[var(--nm-text)]">Perbarui Password</h2>
            <p class="text-sm text-[var(--nm-text-soft)]">Gunakan minimal 8 karakter yang mudah diingat namun aman.</p>
        </div>

        <x-card>
            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <x-input name="current_password" type="password" label="Password Lama" placeholder="Masukkan password saat ini" required />
                <x-input name="password" type="password" label="Password Baru" placeholder="Minimal 8 karakter" required />
                <x-input name="password_confirmation" type="password" label="Konfirmasi Password Baru" placeholder="Ulangi password baru" required />

                <div class="pt-2">
                    <x-button type="submit" variant="tomato">
                        <x-icon name="lock" class="w-4 h-4" />
                        <span>Simpan Password Baru</span>
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
