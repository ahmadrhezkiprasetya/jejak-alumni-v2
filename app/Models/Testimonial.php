<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

//testimoni //relasi
class Testimonial extends Model
{
    protected $fillable = [
        'user_id',
        'judul',
        'isi',
        'status',
    ];

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', 'approved');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
