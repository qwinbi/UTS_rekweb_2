<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Itinerary;
use App\Models\Package;

class ItinerarySeeder extends Seeder
{
    public function run(): void
    {
        $malioboro = Package::where('slug', 'paket-wisata-malioboro-keraton')->firstOrFail();
        $candi = Package::where('slug', 'paket-wisata-candi-borobudur-prambanan')->firstOrFail();
        $merapi = Package::where('slug', 'paket-wisata-gunung-merapi-kaliurang')->firstOrFail();

        $itineraries = [
            // Malioboro
            ['package_id' => $malioboro->id, 'day' => 1, 'title' => 'Jelajah Malioboro', 'time_activity' => '09:00-17:00: Belanja, kuliner, dan kunjungan Keraton'],

            // Candi
            ['package_id' => $candi->id, 'day' => 1, 'title' => 'Candi Borobudur', 'time_activity' => '07:00-12:00: Kunjungan dan foto di Borobudur'],
            ['package_id' => $candi->id, 'day' => 1, 'title' => 'Candi Prambanan', 'time_activity' => '13:00-17:00: Kunjungan Prambanan'],

            // Merapi
            ['package_id' => $merapi->id, 'day' => 1, 'title' => 'Gunung Merapi', 'time_activity' => '08:00-12:00: Jeep tour Merapi'],
            ['package_id' => $merapi->id, 'day' => 1, 'title' => 'Kaliurang', 'time_activity' => '13:00-17:00: Wisata alam Kaliurang'],
        ];

        foreach ($itineraries as $i) {
            Itinerary::create($i);
        }
    }
}
