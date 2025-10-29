<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Package;
use Illuminate\Support\Str;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Paket Wisata Malioboro & Keraton',
                'slug' => Str::slug('Paket Wisata Malioboro & Keraton'),
                'description' => 'Jelajahi kawasan Malioboro, Keraton Yogyakarta, dan cicipi kuliner khas Jogja.',
                'image' => 'malioboro.jpg',
                'price' => 500000,
                'duration' => '1D',
                'status' => 'active',
            ],
            [
                'name' => 'Paket Wisata Candi Borobudur & Prambanan',
                'slug' => Str::slug('Paket Wisata Candi Borobudur & Prambanan'),
                'description' => 'Nikmati keindahan candi Borobudur dan Prambanan dengan tour guide profesional.',
                'image' => 'borobudur-prambanan.jpg',
                'price' => 750000,
                'duration' => '2D1N',
                'status' => 'active',
            ],
            [
                'name' => 'Paket Wisata Gunung Merapi & Kaliurang',
                'slug' => Str::slug('Paket Wisata Gunung Merapi & Kaliurang'),
                'description' => 'Petualangan seru ke Gunung Merapi dan menikmati udara sejuk Kaliurang.',
                'image' => 'merapi-kaliurang.jpg',
                'price' => 650000,
                'duration' => '1D',
                'status' => 'active',
            ],
        ];

        foreach ($packages as $p) {
            Package::create($p);
        }
    }
}
