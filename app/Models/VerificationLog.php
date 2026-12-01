<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//verifikasi //relasi
// model catatan riwayat keputusan verifikasi oleh admin
class VerificationLog extends Model
{
    protected $fillable = [
        'alumni_profile_id',
        'admin_id',
        'aksi',
        'catatan',
    ];

    // relasi ke profil alumni yang diverifikasi
    public function alumniProfile()
    {
        return $this->belongsTo(AlumniProfile::class);
    }

    // relasi ke admin yang memberi keputusan
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
