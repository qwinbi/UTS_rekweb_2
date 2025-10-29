<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Package;

class ExtraCost extends Model
{
    use HasFactory;

    protected $fillable = [
        'package_id',
        'name',
        'price',
    ];

    /**
     * Relasi: ExtraCost dimiliki oleh 1 Package
     */
    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
