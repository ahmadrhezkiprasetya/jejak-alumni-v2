<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//jurusan //relasi
// model master data jurusan sekolah
class Jurusan extends Model
{
    protected $fillable = [
        'kode',
        'nama',
    ];

    // relasi 1-banyak ke profil alumni
    public function alumniProfiles()
    {
        return $this->hasMany(AlumniProfile::class);
    }

    // pemetaan warna badge tetap berdasarkan kode jurusan
    public function warna(): string
    {
        return match (strtoupper((string) $this->kode)) {
            'PPLG' => 'cobalt',
            'DKV', 'HTL' => 'bubblegum',
            'TJKT', 'PMN' => 'mint',
            'MPLB' => 'lemon',
            'KLN' => 'tomato',
            default => 'lemon',
        };
    }

    // kelas warna latar dan teks agar kontras di atas cobalt tetap cream
    public function warnaKelas(): string
    {
        return match ($this->warna()) {
            'cobalt' => 'nm-badge-primary',
            'bubblegum' => 'nm-badge-neutral',
            'mint' => 'nm-badge-success',
            'tomato' => 'nm-badge-danger',
            default => 'nm-badge-warning',
        };
    }
}
