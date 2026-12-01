<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//karier //relasi
// model riwayat karier dan studi lanjut alumni
class CareerHistory extends Model
{
    protected $fillable = [
        'alumni_profile_id',
        'jenis',
        'instansi',
        'posisi',
        'tahun_mulai',
        'tahun_selesai',
    ];

    protected function casts(): array
    {
        return [
            'tahun_mulai' => 'integer',
            'tahun_selesai' => 'integer',
        ];
    }

    // relasi balik ke profil alumni
    public function alumniProfile()
    {
        return $this->belongsTo(AlumniProfile::class);
    }
}
