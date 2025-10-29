<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Package;

class Itinerary extends Model
{
    use HasFactory;

    protected $fillable = [
        'package_id',
        'day',
        'title',
        'time_activity',
    ];

    /**
     * Relasi: Itinerary dimiliki oleh 1 Package
     */
    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
