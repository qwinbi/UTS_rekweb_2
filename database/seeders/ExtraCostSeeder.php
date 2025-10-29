<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ExtraCost;
use App\Models\Package;

class ExtraCostSeeder extends Seeder
{
    public function run(): void
    {
        $malioboro = Package::where('slug', 'paket-wisata-malioboro-keraton')->firstOrFail();
        $candi = Package::where('slug', 'paket-wisata-candi-borobudur-prambanan')->firstOrFail();
        $merapi = Package::where('slug', 'paket-wisata-gunung-merapi-kaliurang')->firstOrFail();

        $extraCosts = [
            ['package_id' => $malioboro->id, 'name' => 'Tips Guide', 'price' => 50000],
            ['package_id' => $candi->id, 'name' => 'Foto Drone', 'price' => 75000],
            ['package_id' => $merapi->id, 'name' => 'Asuransi Jeep', 'price' => 100000],
        ];

        foreach ($extraCosts as $e) {
            ExtraCost::create($e);
        }
    }
}
