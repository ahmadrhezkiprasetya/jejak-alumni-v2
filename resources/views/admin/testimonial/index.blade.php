{{-- //admin //testimoni //search --}}
@extends('layouts.admin')

@section('title', 'Moderasi Testimoni')
@section('page_title', 'Moderasi Testimoni Alumni')

@section('content')
    <div class="nm-card p-5">
        <form method="GET" action="{{ route('admin.testimoni.index') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5 items-end">
            <div class="sm:col-span-2">
                <x-input name="cari" label="Cari Judul, Isi, atau Penulis" :value="$cari" placeholder="contoh: Praktik, Rizky..." />
            </div>
            <x-select name="status" label="Status" :selected="$status" :placeholder="null">
                <option value="semua" @selected($status === 'semua')>Semua Status</option>
                <option value="pending" @selected($status === 'pending')>PENDING</option>
                <option value="approved" @selected($status === 'approved')>DISETUJUI</option>
                <option value="rejected" @selected($status === 'rejected')>DITOLAK</option>
            </x-select>
            <x-select name="urut" label="Urutkan" :selected="$urut" :placeholder="null">
                <option value="created_at" @selected($urut === 'created_at')>Tanggal Kirim</option>
                <option value="judul" @selected($urut === 'judul')>Judul</option>
                <option value="status" @selected($urut === 'status')>Status</option>
            </x-select>
            <div class="flex gap-2">
                <x-select name="arah" label="Arah" :selected="$arah" :placeholder="null" class="flex-1">
                    <option value="desc" @selected($arah === 'desc')>Terbaru</option>
                    <option value="asc" @selected($arah === 'asc')>Terlama</option>
                </x-select>
                <x-button type="submit" variant="tomato" class="self-end">Filter</x-button>
            </div>
        </form>
    </div>

    @if ($testimonials->isEmpty())
        <x-empty-state title="Belum ada testimoni pada filter ini" description="Testimoni baru dari alumni akan muncul di sini." icon="message-square" />
    @else
        <div class="space-y-4">
            @foreach ($testimonials as $item)
                @php $p = $item->user?->alumniProfile; @endphp
                <div class="nm-card p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                    <div class="space-y-2 max-w-3xl">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <x-badge :status="$item->status" />
                            <span class="font-mono text-xs text-[var(--nm-text-muted)]">
                                {{ $item->user?->name }}
                                @if ($p)
                                    &middot; {{ $p->jurusan?->kode }} {{ $p->angkatan }}
                                @endif
                            </span>
                        </div>
                        <h2 class="text-lg font-bold text-[var(--nm-text)]">{{ $item->judul }}</h2>
                        <p class="text-sm text-[var(--nm-text-soft)] leading-relaxed">{{ $item->isi }}</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                        @if ($item->status !== 'approved')
                            <form method="POST" action="{{ route('admin.testimoni.update', $item) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="approved">
                                <x-button type="submit" variant="mint" size="sm">
                                    <x-icon name="check" class="w-4 h-4" />
                                    <span>Setujui</span>
                                </x-button>
                            </form>
                        @endif

                        @if ($item->status !== 'rejected')
                            <form method="POST" action="{{ route('admin.testimoni.update', $item) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="rejected">
                                <x-button type="submit" variant="bahaya" size="sm">
                                    <x-icon name="x" class="w-4 h-4" />
                                    <span>Tolak</span>
                                </x-button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div>{{ $testimonials->links() }}</div>
    @endif
@endsection
