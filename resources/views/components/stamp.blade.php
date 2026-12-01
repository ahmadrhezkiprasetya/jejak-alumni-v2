{{-- //komponen komponen status pill untuk status verifikasi atau kehadiran --}}
@props([
    'status' => 'pending',
    'slam' => false,
])

@php
    $norm = strtolower((string) $status);
    $bgClass = match ($norm) {
        'verified', 'approved', 'hadir' => 'nm-badge-success',
        'rejected', 'ditolak', 'batal' => 'nm-badge-danger',
        default => 'nm-badge-warning',
    };

    $label = match ($norm) {
        'verified' => 'VERIFIED',
        'pending' => 'PENDING',
        'rejected', 'ditolak' => 'DITOLAK',
        'approved' => 'DISETUJUI',
        'hadir' => 'HADIR',
        'terdaftar' => 'TERDAFTAR',
        'batal' => 'BATAL',
        default => strtoupper((string) $status),
    };
@endphp

<span
    @if ($slam) data-stamp-slam @endif
    {{ $attributes->merge(['class' => "stamp {$bgClass}"]) }}
>
    <span>{{ trim($slot) !== '' ? $slot : $label }}</span>
</span>
