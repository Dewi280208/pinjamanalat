<?php

namespace Database\Seeders;

use App\Models\Alat; 
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class AlatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $books = [
            // BUKU KELAS 10
            [
                'nama_alat' => 'Informatika Kelas X - Kurikulum Merdeka',
                'kategori' => 'Kelas 10',
                'stok' => 40,
                'status' => 'Tersedia',
                'deskripsi' => 'Buku pegangan siswa untuk mata pelajaran Informatika kelas 10.',
            ],
            [
                'nama_alat' => 'Dasar-Dasar PPLG Volume 1',
                'kategori' => 'Kelas 10',
                'stok' => 40,
                'status' => 'Tersedia',
                'deskripsi' => 'Materi dasar pemrograman dan pengembangan perangkat lunak.',
            ],

            // BUKU KELAS 11
            [
                'nama_alat' => 'Pemrograman Web dan Perangkat Bergerak XI',
                'kategori' => 'Kelas 11',
                'stok' => 40,
                'status' => 'Tersedia',
                'deskripsi' => 'Buku kompetensi keahlian untuk kelas 11 PPLG.',
            ],
            [
                'nama_alat' => 'Basis Data Kelas XI',
                'kategori' => 'Kelas 11',
                'stok' => 40,
                'status' => 'Tersedia',
                'deskripsi' => 'Mempelajari perancangan database dan SQL.',
            ],

            // BUKU KELAS 12
            [
                'nama_alat' => 'Produk Kreatif dan Kewirausahaan XII',
                'kategori' => 'Kelas 12',
                'stok' => 40,
                'status' => 'Tersedia',
                'deskripsi' => 'Materi pengembangan produk dan bisnis software.',
            ],
            [
                'nama_alat' => 'Pemrograman Berorientasi Objek XII',
                'kategori' => 'Kelas 12',
                'stok' => 40,
                'status' => 'Tersedia',
                'deskripsi' => 'Lanjutan materi Java dan OOP untuk kelas 12.',
            ],
        ];

        foreach ($books as $item) {
            // Pastikan nama_kategori di database sudah kamu ubah dulu 
            // menjadi 'Buku Kelas 10', dll via Dashboard atau Seeder Kategori
            $kategori = Kategori::where('nama_kategori', $item['kategori'])->first();

            if ($kategori) {
                Alat::updateOrCreate(
                    ['nama_alat' => $item['nama_alat']],
                    [
                        'id_kategori' => $kategori->id_kategori,
                        'stok' => $item['stok'],
                        'status' => $item['status'],
                        'deskripsi' => $item['deskripsi'],
                        'gambar' => null,
                    ]
                );
            }
        }
    }
}