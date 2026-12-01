<?php

namespace App\Exports;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Database\Query\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

//export
class EventParticipantsExport implements FromQuery, WithHeadings, WithMapping
{
    public function __construct(protected Event $event) {}

    // query peserta event terkait dengan urutan id stabil
    public function query(): Builder|EloquentBuilder|Relation
    {
        return EventRegistration::with(['user.alumniProfile.jurusan'])
            ->where('event_id', $this->event->id)
            ->orderBy('id', 'asc');
    }

    // judul kolom Excel peserta event
    public function headings(): array
    {
        return [
            'Kode Tiket',
            'Nama Alumni',
            'Email',
            'Jurusan',
            'Angkatan',
            'No. HP',
            'Status Kehadiran',
            'Waktu Daftar',
        ];
    }

    // pemetaan isi baris per peserta event
    public function map(mixed $row): array
    {
        $profile = $row->user?->alumniProfile;

        return [
            $row->kode_tiket,
            $row->user?->name ?? '-',
            $row->user?->email ?? '-',
            $profile?->jurusan?->kode ?? '-',
            $profile?->angkatan ?? '-',
            $profile?->no_hp ?? '-',
            strtoupper((string) $row->status_kehadiran),
            $row->created_at?->format('d/m/Y H:i') ?? '-',
        ];
    }
}
