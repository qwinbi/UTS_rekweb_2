<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;
use App\Models\User;
use App\Models\Package;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('role', 'user')->first();
        $package = Package::first();

        if ($user && $package) {
            Booking::create([
                'user_id' => $user->id,
                'package_id' => $package->id,
                'tanggal_booking' => now()->addDays(2),
                'jumlah_orang' => 3,
                'status' => 'confirmed',
            ]);
        }
    }
}
