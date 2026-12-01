{{-- //testimoni --}}
@extends('layouts.alumni')

@section('title', 'Testimoni Alumni')

@section('content')
    @php
        $user = auth()->user();
        $profile = $user->alumniProfile;
    @endphp

    <div
        x-data="{
            judul: @js(old('judul', '')),
            isi: @js(old('isi', '')),
            noteColor: 'lemon'
        }"
        class="space-y-10"
    >
        <div class="border-b border-slate-200 pb-4 space-y-1">
            <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-[var(--nm-text)]">
                Testimoni Alumni
            </h1>
            <p class="text-sm text-[var(--nm-text-soft)]">Tulis kesan dan pesan untuk alumni {{ config('app.school_name') }}.</p>
        </div>

        {{-- form di kiri, preview live kartu testimoni di kanan --}}
        <div class="grid gap-8 lg:grid-cols-12 items-start">
            <div class="lg:col-span-6">
                <x-card>
                    <h2 class="font-display text-2xl font-extrabold text-[var(--nm-text)] mb-4">Tulis Catatan Baru</h2>

                    <form method="POST" action="{{ route('testimonials.store') }}" class="space-y-4">
                        @csrf

                        <div class="space-y-1.5">
                            <label for="field_judul" class="block text-sm font-semibold text-[var(--nm-text)]">
                                Judul Singkat <span class="text-[var(--nm-danger)] font-bold">*</span>
                            </label>
                            <input
                                id="field_judul"
                                type="text"
                                name="judul"
                                x-model="judul"
                                maxlength="100"
                                required
                                placeholder="contoh: Praktik PPLG Bikin Siap Kerja"
                                class="nm-input min-h-[44px]"
                            >
                            @error('judul')
                                <p class="flex items-center gap-1.5 text-xs font-semibold text-[var(--nm-danger)]" role="alert">
                                    <x-icon name="alert-circle" class="w-4 h-4 shrink-0" />
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror
                        </div>

                        <div class="space-y-1.5">
                            <label for="field_isi" class="block text-sm font-semibold text-[var(--nm-text)]">
                                Isi Testimoni <span class="text-[var(--nm-danger)] font-bold">*</span>
                            </label>
                            <textarea
                                id="field_isi"
                                name="isi"
                                x-model="isi"
                                rows="5"
                                required
                                placeholder="Ceritakan pengalamanmu minimal 30 karakter..."
                                class="nm-input"
                            ></textarea>
                            <p class="font-mono text-xs text-[var(--nm-text-muted)]">
                                <span x-text="isi.length"></span>/800 karakter (min. 30 karakter)
                            </p>
                            @error('isi')
                                <p class="flex items-center gap-1.5 text-xs font-semibold text-[var(--nm-danger)]" role="alert">
                                    <x-icon name="alert-circle" class="w-4 h-4 shrink-0" />
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror
                        </div>

                        <x-button type="submit" variant="tomato" size="lg" class="w-full">
                            <x-icon name="message-square" class="w-4 h-4" />
                            <span>Kirim ke Moderasi Admin</span>
                        </x-button>
                    </form>
                </x-card>
            </div>

            {{-- preview live kartu testimoni --}}
            <div class="lg:col-span-6 space-y-3">
                <span class="block text-xs font-semibold uppercase tracking-wider text-[var(--nm-text-muted)]">Pratinjau Kartu</span>

                <div class="nm-card p-6 transition-all">
                    <p class="font-mono text-xs uppercase tracking-wider text-[var(--nm-primary)] mb-2" x-text="judul || 'JUDUL CATATANMU AKAN TAMPIL DI SINI'"></p>
                    <p class="text-lg font-medium leading-relaxed text-[var(--nm-text)]" x-text="isi ? '“' + isi + '”' : '“Ketik pengalamanmu di formulir sebelah kiri untuk melihat pratinjau catatan secara langsung...”'"></p>
                    <div class="mt-5 pt-3 border-t border-[#d7e0f2]">
                        <p class="font-bold text-base text-[var(--nm-text)] leading-none">{{ $user->name }}</p>
                        @if ($profile)
                            <p class="font-mono text-xs text-[var(--nm-text-muted)] mt-1">{{ $profile->jurusan?->kode }} &middot; {{ $profile->angkatan }}</p>
                        @endif
                    </div>
                </div>

                {{-- riwayat kiriman milik sendiri --}}
                <x-card padding="p-5" class="space-y-3">
                    <h3 class="font-display text-lg font-extrabold text-[var(--nm-text)] border-b border-[#d7e0f2] pb-2">Kiriman Saya</h3>
                    @if ($myTestimonials->isEmpty())
                        <p class="text-sm text-[var(--nm-text-muted)]">Kamu belum pernah mengirim testimoni.</p>
                    @else
                        <div class="space-y-3">
                            @foreach ($myTestimonials as $mine)
                                <div class="nm-inset-sm p-3.5 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-bold text-sm text-[var(--nm-text)]">{{ $mine->judul }}</span>
                                        <x-stamp :status="$mine->status" class="!text-[10px] !px-2.5 !py-0.5" />
                                    </div>
                                    <p class="text-xs text-[var(--nm-text-soft)]">{{ $mine->isi }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </x-card>
            </div>
        </div>

        {{-- daftar testimoni yang sudah disetujui --}}
        <div class="space-y-5 pt-6 border-t border-[#d7e0f2]">
            <h2 class="font-display text-2xl font-extrabold text-[var(--nm-text)]">Catatan Alumni Terbit</h2>
            @if ($approvedTestimonials->isEmpty())
                <x-empty-state title="Belum ada testimoni terbit" description="Jadilah alumni pertama yang membagikan kisah inspiratifmu." icon="message-square" />
            @else
                <div class="grid gap-6 md:grid-cols-2">
                    @foreach ($approvedTestimonials as $i => $item)
                        @php $p = $item->user?->alumniProfile; @endphp
                        <x-note :color="$i % 2 === 0 ? 'cobalt' : 'mint'" rotate="0deg">
                            <p class="font-mono text-xs uppercase tracking-wider text-[var(--nm-text-muted)] mb-2">{{ $item->judul }}</p>
                            <p class="text-base font-medium leading-relaxed text-[var(--nm-text)]">&ldquo;{{ $item->isi }}&rdquo;</p>
                            <div class="mt-4 pt-3 border-t border-[#d7e0f2] flex items-center justify-between">
                                <span class="font-bold text-base text-[var(--nm-text)]">{{ $item->user->name }}</span>
                                @if ($p)
                                    <span class="font-mono text-xs text-[var(--nm-text-muted)]">{{ $p->jurusan?->kode }} &middot; {{ $p->angkatan }}</span>
                                @endif
                            </div>
                        </x-note>
                    @endforeach
                </div>
                <div>{{ $approvedTestimonials->links() }}</div>
            @endif
        </div>
    </div>
@endsection
