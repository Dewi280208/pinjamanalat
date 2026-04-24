<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Kamera',
            'Lensa',
            'Aksesoris',
            'Audio',
            'Lighting',
            'Drone',
            'Komputer',
            'Proyektor',
        ];

        foreach ($categories as $nama) {
            Kategori::updateOrCreate(
                ['nama_kategori' => $nama],
                ['nama_kategori' => $nama]
            );
        }
    }
}
