<?php

namespace App\Exports;

use App\Models\AlumniProfile;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Database\Query\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

// ==================== //export //search ====================
class AlumniExport implements FromQuery, WithHeadings, WithMapping
{
    public function __construct(protected array $filters = []) {}

    public function query(): Builder|EloquentBuilder|Relation
    {
        return AlumniProfile::with(['user', 'jurusan'])
            ->filter($this->filters, includeJabatan: false, includeUsername: false)
            ->orderByDesc('angkatan')
            ->orderBy('id');
    }

    public function headings(): array
    {
        return [
            'Nama Lengkap',
            'Username',
            'Email',
            'Jurusan',
            'Angkatan',
            'Status Saat Ini',
            'Instansi / Kampus',
            'Jabatan / Prodi',
            'Kota',
            'No. HP',
            'Status Verifikasi',
        ];
    }

    public function map(mixed $row): array
    {
        return [
            $row->user?->name ?? '-',
            $row->user?->username ?? '-',
            $row->user?->email ?? '-',
            ($row->jurusan?->kode ?? '').' - '.($row->jurusan?->nama ?? ''),
            $row->angkatan,
            $row->status_saat_ini,
            $row->nama_instansi ?? '-',
            $row->jabatan ?? '-',
            $row->kota ?? '-',
            $row->no_hp ?? '-',
            strtoupper((string) $row->status_verifikasi),
        ];
    }
}
