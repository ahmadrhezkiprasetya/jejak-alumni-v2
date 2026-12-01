<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

//event //relasi
class Event extends Model
{
    protected $fillable = [
        'created_by',
        'judul',
        'slug',
        'deskripsi',
        'lokasi',
        'tanggal_mulai',
        'kuota',
        'poster',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'datetime',
            'kuota' => 'integer',
        ];
    }

//event //search
    public function scopeWaktu(Builder $query, string $waktu): Builder
    {
        return $query
            ->when($waktu === 'mendatang', fn (Builder $q) => $q->where('tanggal_mulai', '>=', now()))
            ->when($waktu === 'selesai', fn (Builder $q) => $q->where('tanggal_mulai', '<', now()));
    }

    public function scopeCari(Builder $query, string $cari): Builder
    {
        return $query->when($cari !== '', fn (Builder $q) => $q->where(fn (Builder $sub) => $sub
            ->where('judul', 'like', "%{$cari}%")
            ->orWhere('lokasi', 'like', "%{$cari}%")));
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function activeRegistrations()
    {
        return $this->hasMany(EventRegistration::class)->where('status_kehadiran', '!=', 'batal');
    }

    public function isFull(): bool
    {
        return $this->kuota !== null && $this->activeRegistrations()->count() >= $this->kuota;
    }

    public function remainingQuota(): ?int
    {
        return $this->kuota === null
            ? null
            : max(0, $this->kuota - $this->activeRegistrations()->count());
    }
}
