{{-- //login //akun --}}
@extends('layouts.public')

@section('title', 'Masuk')
@section('meta_description', 'Masuk ke portal Jejak Alumni ' . config('app.school_name') . ' menggunakan username dan password.')

@section('content')
    <div class="mx-auto max-w-md py-6 sm:py-10">
        <div class="nm-card p-6 sm:p-8 space-y-6">
            <div class="space-y-1">
                <h1 class="font-display text-2xl font-extrabold text-[var(--nm-text)]">Masuk</h1>
                <p class="text-sm text-[var(--nm-text-soft)]">Gunakan username dan password akunmu.</p>
            </div>

            <form method="POST" action="{{ route('login.authenticate') }}" class="space-y-4">
                @csrf

                <x-input
                    name="username"
                    label="Username"
                    placeholder="contoh: ahmad.rhezki"
                    required
                    autofocus
                />

                <x-input
                    name="password"
                    type="password"
                    label="Password"
                    placeholder="Masukkan password"
                    required
                />

                <label class="inline-flex items-center gap-2 text-sm text-[var(--nm-text-soft)] cursor-pointer">
                    <input type="checkbox" name="remember" class="nm-checkbox">
                    <span>Ingat saya</span>
                </label>

                <x-button type="submit" variant="tomato" size="lg" class="w-full">
                    <x-icon name="log-in" class="w-4 h-4" />
                    <span>Masuk</span>
                </x-button>
            </form>

            <div class="border-t border-slate-200 pt-4 flex items-center justify-between text-sm">
                <span class="text-[var(--nm-text-soft)]">Belum punya akun?</span>
                <a href="{{ route('register') }}" class="font-semibold text-[var(--nm-primary)] hover:underline">
                    Daftar alumni &rarr;
                </a>
            </div>
        </div>
    </div>
@endsection
