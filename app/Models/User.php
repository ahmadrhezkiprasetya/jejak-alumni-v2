<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

//akun //role //relasi
class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // casting kolom password agar selalu di-hash otomatis
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // relasi 1-1 ke profil alumni
    public function alumniProfile()
    {
        return $this->hasOne(AlumniProfile::class);
    }

    // relasi 1-banyak ke testimoni milik user
    public function testimonials()
    {
        return $this->hasMany(Testimonial::class);
    }

    // relasi 1-banyak ke pendaftaran event milik user
    public function eventRegistrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    // relasi 1-banyak ke event yang dibuat admin
    public function createdEvents()
    {
        return $this->hasMany(Event::class, 'created_by');
    }

    // relasi 1-banyak ke lowongan yang diposting admin
    public function jobPosts()
    {
        return $this->hasMany(JobPost::class, 'posted_by');
    }

    // relasi 1-banyak ke log verifikasi yang diputuskan admin
    public function verificationLogs()
    {
        return $this->hasMany(VerificationLog::class, 'admin_id');
    }
}
