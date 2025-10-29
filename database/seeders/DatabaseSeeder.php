<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,       // Jalankan dulu user (karena relasi ke booking)
            PackageSeeder::class,    // Paket wisata
            FacilitySeeder::class,   // Fasilitas (opsional)
            ItinerarySeeder::class,  // Itinerary (opsional)
            ExtraCostSeeder::class,  // Biaya tambahan (opsional)
            BookingSeeder::class,    // Jalankan terakhir karena butuh user & package
        ]);
    }
}
