<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Package;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'package_id',
        'date',
        'number_of_people',
        'total_price',
        'status',
    ];

    // Relasi: Booking dimiliki oleh 1 User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Booking dimiliki oleh 1 Package
    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
