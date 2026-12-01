{{-- //export //admin --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Peserta Event &mdash; {{ config('app.school_name') }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #141414; }
        .header { border-bottom: 2px solid #141414; padding-bottom: 8px; margin-bottom: 12px; }
        .header h1 { margin: 0 0 4px 0; font-size: 16px; }
        .meta { font-size: 10px; color: #444; line-height: 1.5; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #141414; color: #FFF6E5; text-align: left; padding: 6px; font-size: 10px; border: 1px solid #141414; }
        td { padding: 5px 6px; border: 1px solid #999; }
        tr:nth-child(even) td { background: #FFFDF9; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Daftar Peserta Event: {{ $event->judul }} &mdash; {{ config('app.school_name') }}</h1>
        <div class="meta">
            Waktu: {{ $event->tanggal_mulai->translatedFormat('d F Y, H:i') }} WIB | Lokasi: {{ $event->lokasi }}<br>
            Dicetak pada: {{ $tanggalCetak }} | Total Pendaftar: {{ $registrations->count() }} orang
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Tiket</th>
                <th>Nama Alumni</th>
                <th>Jurusan / Angkatan</th>
                <th>No. HP</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($registrations as $i => $reg)
                @php $p = $reg->user?->alumniProfile; @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $reg->kode_tiket }}</td>
                    <td>{{ $reg->user?->name }}</td>
                    <td>{{ $p?->jurusan?->kode ?? '-' }} ({{ $p?->angkatan ?? '-' }})</td>
                    <td>{{ $p?->no_hp ?? '-' }}</td>
                    <td>{{ strtoupper((string) $reg->status_kehadiran) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada peserta terdaftar pada event ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
