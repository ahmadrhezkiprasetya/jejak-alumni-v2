{{-- //export //admin --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Data Alumni &mdash; {{ config('app.school_name') }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #141414; }
        .header { border-bottom: 2px solid #141414; padding-bottom: 8px; margin-bottom: 12px; }
        .header h1 { margin: 0 0 4px 0; font-size: 18px; }
        .meta { font-size: 10px; color: #444; }
        .summary { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        .summary td { border: 1px solid #141414; padding: 6px 8px; background: #FFF6E5; font-size: 10px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #141414; color: #FFF6E5; text-align: left; padding: 6px; font-size: 10px; border: 1px solid #141414; }
        table.data td { padding: 5px 6px; border: 1px solid #999; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #FFFDF9; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Pendataan Alumni &mdash; {{ config('app.school_name') }}</h1>
        <div class="meta">
            Dicetak pada: {{ $tanggalCetak }}
            @if ($filterAngkatan) | Angkatan: {{ $filterAngkatan }} @endif
            @if ($filterJurusan) | Jurusan: {{ $filterJurusan->kode }} - {{ $filterJurusan->nama }} @endif
            | Total Data: {{ $profiles->count() }} alumni
        </div>
    </div>

    <table class="summary">
        <tr>
            @foreach ($ringkasanStatus as $label => $jumlah)
                <td><strong>{{ $label }}:</strong> {{ $jumlah }} alumni</td>
            @endforeach
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Alumni</th>
                <th>Jurusan</th>
                <th>Angkatan</th>
                <th>Status</th>
                <th>Instansi &amp; Jabatan</th>
                <th>Kota</th>
                <th>Verifikasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($profiles as $i => $profile)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $profile->user?->name }}</td>
                    <td>{{ $profile->jurusan?->kode }}</td>
                    <td>{{ $profile->angkatan }}</td>
                    <td>{{ $profile->status_saat_ini }}</td>
                    <td>{{ $profile->nama_instansi ?? '-' }}{{ $profile->jabatan ? ' (' . $profile->jabatan . ')' : '' }}</td>
                    <td>{{ $profile->kota ?? '-' }}</td>
                    <td>{{ strtoupper((string) $profile->status_verifikasi) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Tidak ada data alumni yang cocok dengan filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
