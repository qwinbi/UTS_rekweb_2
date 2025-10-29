<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Facility;
use App\Models\Package;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $malioboro = Package::where('slug', 'paket-wisata-malioboro-keraton')->firstOrFail();
        $candi = Package::where('slug', 'paket-wisata-candi-borobudur-prambanan')->firstOrFail();
        $merapi = Package::where('slug', 'paket-wisata-gunung-merapi-kaliurang')->firstOrFail();

        $facilities = [
            // Malioboro
            ['package_id' => $malioboro->id, 'name' => 'Transportasi Pulang Pergi'],
            ['package_id' => $malioboro->id, 'name' => 'Makan Siang Prasmanan'],
            ['package_id' => $malioboro->id, 'name' => 'Guide Profesional'],

            // Candi
            ['package_id' => $candi->id, 'name' => 'Tiket Masuk Borobudur & Prambanan'],
            ['package_id' => $candi->id, 'name' => 'Transportasi Antar Paket'],
            ['package_id' => $candi->id, 'name' => 'Makan Siang & Snack'],

            // Merapi
            ['package_id' => $merapi->id, 'name' => 'Transportasi Jeep Merapi'],
            ['package_id' => $merapi->id, 'name' => 'Guide Lokal'],
            ['package_id' => $merapi->id, 'name' => 'Makan Siang'],
        ];

        foreach ($facilities as $f) {
            Facility::create($f);
        }
    }
}
