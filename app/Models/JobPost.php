<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

 //lowongan //relasi 
class JobPost extends Model
{
    protected $fillable = [
        'posted_by',
        'judul',
        'perusahaan',
        'lokasi',
        'tipe',
        'deskripsi',
        'no_telp', //no telp
        'link_lamaran',
        'deadline',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'is_active' => 'boolean',
        ];
    }

    // ==================== //lowongan //search ====================
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(fn (Builder $q) => $q->whereNull('deadline')->orWhereDate('deadline', '>=', now()->toDateString()));
    }

    public function scopeCari(Builder $query, string $cari, bool $includeLokasi = true): Builder
    {
        return $query->when($cari !== '', fn (Builder $q) => $q->where(fn (Builder $sub) => $sub
            ->where('judul', 'like', "%{$cari}%")
            ->orWhere('perusahaan', 'like', "%{$cari}%")
            ->when($includeLokasi, fn (Builder $s) => $s->orWhere('lokasi', 'like', "%{$cari}%"))));
    }

    public function posterUser()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }
}
