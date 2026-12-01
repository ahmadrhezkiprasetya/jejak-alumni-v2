{{-- //event //search --}}
@extends('layouts.alumni')

@section('title', 'Agenda & Event Alumni')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-200 pb-4">
            <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-[var(--nm-text)]">
                Event &amp; Reuni
            </h1>

            <div class="nm-tab-wrap">
                <a
                    href="{{ route('events.index', ['waktu' => 'mendatang', 'cari' => $cari]) }}"
                    class="rounded-full px-4 py-2 font-mono text-xs uppercase transition-all {{ $waktu === 'mendatang' ? 'nm-tab-active' : 'text-[var(--nm-text-muted)]' }}"
                >
                    Akan Datang
                </a>
                <a
                    href="{{ route('events.index', ['waktu' => 'selesai', 'cari' => $cari]) }}"
                    class="rounded-full px-4 py-2 font-mono text-xs uppercase transition-all {{ $waktu === 'selesai' ? 'nm-tab-active' : 'text-[var(--nm-text-muted)]' }}"
                >
                    Sudah Selesai
                </a>
            </div>
        </div>

        <form method="GET" action="{{ route('events.index') }}" class="flex flex-wrap gap-3">
            <input type="hidden" name="waktu" value="{{ $waktu }}">
            <div class="flex-1 min-w-[220px]">
                <x-input name="cari" :value="$cari" placeholder="Cari judul acara atau lokasi..." />
            </div>
            <x-button type="submit" variant="tomato">
                <x-icon name="search" class="w-4 h-4" />
                <span>Cari Event</span>
            </x-button>
        </form>

        @if ($events->isEmpty())
            <x-empty-state
                title="Belum ada event pada kategori ini"
                description="Pantau terus pengumuman agenda reuni dan seminar alumni {{ config('app.school_name') }}."
                icon="calendar"
            />
        @else
            <div class="space-y-6">
                @foreach ($events as $event)
                    @php $reg = $myRegistrations->get($event->id); @endphp
                    <x-ticket
                        :event="$event"
                        :registration="$reg"
                        :href="$reg ? route('tickets.show', $reg) : route('events.show', $event)"
                    >
                        @if ($reg)
                            <p class="font-mono text-[11px] uppercase text-[var(--nm-text-muted)]">Kode Tiket</p>
                            <p class="font-mono text-base font-bold text-[var(--nm-primary)]">{{ $reg->kode_tiket }}</p>
                            <div class="flex flex-wrap justify-center gap-2">
                                <x-button :href="route('tickets.show', $reg)" variant="tomato" size="sm">Tiket QR</x-button>
                                <x-button :href="route('events.show', $event)" variant="outline" size="sm">Detail</x-button>
                            </div>
                        @else
                            <p class="font-mono text-[11px] uppercase text-[var(--nm-text-muted)]">
                                {{ $event->active_registrations_count }} / {{ $event->kuota ?? 'Bebas' }} Terdaftar
                            </p>
                            <x-button :href="route('events.show', $event)" variant="tomato" size="sm">
                                <span>Lihat Detail</span>
                                <x-icon name="arrow-right" class="w-4 h-4" />
                            </x-button>
                        @endif
                    </x-ticket>
                @endforeach
            </div>

            <div>{{ $events->links() }}</div>
        @endif
    </div>
@endsection
