<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'destination',
        'description',
        'price',
        'duration',
        'status',
    ];

    // Relasi: 1 package bisa punya banyak booking
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
