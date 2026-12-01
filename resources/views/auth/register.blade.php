{{-- //daftar //register //akun --}}
@extends('layouts.public')

@section('title', 'Daftar Alumni')
@section('meta_description', 'Buat akun alumni Jejak Alumni ' . config('app.school_name') . '.')

@php
    $step2HasError = $errors->has('angkatan') || $errors->has('jurusan_id');
    $step1HasError = $errors->has('name') || $errors->has('email') || $errors->has('username') || $errors->has('password');
    $initialStep = ($step2HasError && !$step1HasError) ? 2 : 1;
@endphp

@section('content')
    <div class="mx-auto max-w-lg py-6 sm:py-10">
        <div class="nm-card p-6 sm:p-8 space-y-6" x-data="{ step: {{ $initialStep }} }">
            <div class="flex items-center justify-between gap-2">
                <div class="space-y-1">
                    <h1 class="font-display text-2xl font-extrabold text-[var(--nm-text)]">Daftar Alumni</h1>
                    <p class="text-sm text-[var(--nm-text-soft)]">Lengkapi data akun dan informasi kelulusan.</p>
                </div>
                <span class="text-xs font-semibold text-[var(--nm-text-muted)] shrink-0" x-text="'Langkah ' + step + ' / 2'"></span>
            </div>

            <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                @csrf

                <div x-show="step === 1" class="space-y-4">
                    <x-input
                        name="name"
                        label="Nama Lengkap"
                        placeholder="contoh: Ahmad Fauzan"
                        required
                    />

                    <div class="grid sm:grid-cols-2 gap-4">
                        <x-input
                            name="username"
                            label="Username"
                            placeholder="contoh: ahmad_fauzan"
                            required
                        />
                        <x-input
                            name="email"
                            type="email"
                            label="Email"
                            placeholder="nama@email.com"
                            required
                        />
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <x-input
                            name="password"
                            type="password"
                            label="Password"
                            placeholder="Minimal 8 karakter"
                            required
                        />
                        <x-input
                            name="password_confirmation"
                            type="password"
                            label="Konfirmasi Password"
                            placeholder="Ulangi password"
                            required
                        />
                    </div>

                    <div class="pt-1 flex justify-end">
                        <x-button type="button" variant="tomato" @click="step = 2">
                            <span>Lanjut</span>
                            <x-icon name="arrow-right" class="w-4 h-4" />
                        </x-button>
                    </div>
                </div>

                <div x-show="step === 2" x-cloak class="space-y-4">
                    <x-input
                        name="angkatan"
                        type="number"
                        label="Tahun Lulus (Angkatan)"
                        placeholder="contoh: 2024"
                        min="1990"
                        max="{{ date('Y') }}"
                        required
                    />

                    <x-select
                        name="jurusan_id"
                        :label="'Jurusan ' . config('app.school_name')"
                        placeholder="-- Pilih jurusan asal --"
                        required
                    >
                        @foreach ($jurusans as $jurusan)
                            <option value="{{ $jurusan->id }}" @selected((string) old('jurusan_id') === (string) $jurusan->id)>
                                {{ $jurusan->kode }} &mdash; {{ $jurusan->nama }}
                            </option>
                        @endforeach
                    </x-select>

                    <div class="pt-1 flex items-center justify-between gap-3">
                        <x-button type="button" variant="outline" @click="step = 1">
                            <x-icon name="arrow-left" class="w-4 h-4" />
                            <span>Kembali</span>
                        </x-button>
                        <x-button type="submit" variant="tomato">
                            <x-icon name="user-plus" class="w-4 h-4" />
                            <span>Daftar Sekarang</span>
                        </x-button>
                    </div>
                </div>
            </form>

            <div class="border-t border-slate-200 pt-4 flex items-center justify-between text-sm">
                <span class="text-[var(--nm-text-soft)]">Sudah punya akun?</span>
                <a href="{{ route('login') }}" class="font-semibold text-[var(--nm-primary)] hover:underline">
                    Masuk &rarr;
                </a>
            </div>
        </div>
    </div>
@endsection
