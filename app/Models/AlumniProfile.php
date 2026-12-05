<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

//profil //akun //relasi 
class AlumniProfile extends Model
{
    protected $fillable = [
        'user_id',
        'jurusan_id',
        'angkatan',
        'no_hp',
        'kota',
        'bio',
        'foto',
        'status_saat_ini',
        'nama_instansi',
        'jabatan',
        'linkedin_url',
        'status_verifikasi',
        'catatan_verifikasi',
        'verified_at',
        'is_berprestasi', //alumni berprestasi
        'prestasi', //alumni berprestasi
    ];

    protected function casts(): array
    {
        return [
            'angkatan' => 'integer',
            'verified_at' => 'datetime',
            'is_berprestasi' => 'boolean', //alumni berprestasi
        ];
    }

    //search //verifikasi
    public function scopeVerified(Builder $query): Builder
    {
        return $query->where('status_verifikasi', 'verified');
    }

    //alumni berprestasi
    public function scopeBerprestasi(Builder $query): Builder
    {
        return $query->where('is_berprestasi', true);
    }

    public function scopeFilter(Builder $query, array $filters, bool $includeJabatan = false, bool $includeUsername = true): Builder
    {
        $cari = trim((string) ($filters['cari'] ?? ''));

        return $query
            ->when($cari !== '', function (Builder $q) use ($cari, $includeJabatan, $includeUsername) {
                $q->where(function (Builder $sub) use ($cari, $includeJabatan, $includeUsername) {
                    $sub->where('nama_instansi', 'like', "%{$cari}%")
                        ->orWhere('kota', 'like', "%{$cari}%")
                        ->when($includeJabatan, fn (Builder $s) => $s->orWhere('jabatan', 'like', "%{$cari}%"))
                        ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'like', "%{$cari}%")
                            ->when($includeUsername, fn (Builder $un) => $un->orWhere('username', 'like', "%{$cari}%")));
                });
            })
            ->when(! empty($filters['angkatan']), fn (Builder $q) => $q->where('angkatan', $filters['angkatan']))
            ->when(! empty($filters['jurusan_id']), fn (Builder $q) => $q->where('jurusan_id', $filters['jurusan_id']))
            ->when(! empty($filters['status_verifikasi']), fn (Builder $q) => $q->where('status_verifikasi', $filters['status_verifikasi']))
            ->when(! empty($filters['status_saat_ini']), fn (Builder $q) => $q->where('status_saat_ini', $filters['status_saat_ini']));
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function careerHistories()
    {
        return $this->hasMany(CareerHistory::class)->orderByDesc('tahun_mulai');
    }

    public function verificationLogs()
    {
        return $this->hasMany(VerificationLog::class)->latest();
    }
}
