{{-- //komponen komponen badge status memakai teks eksplisit dan --}}
@props([
    'status' => null,
    'tone' => null,
    'rotate' => '0deg',
])

@php
    $norm = strtolower((string) $status);
    $resolvedTone = $tone ?? match ($norm) {
        'verified', 'approved', 'hadir', 'aktif', 'bekerja' => 'mint',
        'pending', 'terdaftar', 'wirausaha' => 'lemon',
        'kuliah' => 'cobalt',
        'rejected', 'ditolak', 'batal', 'nonaktif', 'belum bekerja' => 'tomato',
        default => 'cream',
    };

    $labelText = match ($norm) {
        'verified' => 'VERIFIED',
        'pending' => 'PENDING',
        'rejected', 'ditolak' => 'DITOLAK',
        'approved' => 'DISETUJUI',
        'terdaftar' => 'TERDAFTAR',
        'hadir' => 'HADIR',
        'batal' => 'BATAL',
        default => null,
    };
@endphp

<x-sticker :color="$resolvedTone" rotate="0deg" {{ $attributes }}>
    <span>{{ trim($slot) !== '' ? $slot : ($labelText ?? $status) }}</span>
</x-sticker>
