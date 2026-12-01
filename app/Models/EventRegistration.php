<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//event //tiket //qrcode //relasi
// model pendaftaran peserta event sekaligus data tiket QR
class EventRegistration extends Model
{
    protected $fillable = [
        'event_id',
        'user_id',
        'kode_tiket',
        'status_kehadiran',
    ];

    // relasi ke event yang diikuti
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    // relasi ke user alumni peserta
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
