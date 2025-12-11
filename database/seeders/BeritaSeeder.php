<?php

namespace Database\Seeders;

use App\Models\Berita;
use Illuminate\Database\Seeder;

class BeritaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'user_id' => 1,
                'judul' => 'Hoax Hari pertama',
                'deskripsi' => 'Deskripsi Berita 1',
                'gambar' => 'allstar.png',
                'kategori_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 1,
                'judul' => 'Hoax Hari kedua',
                'deskripsi' => 'Deskripsi Berita 2',
                'gambar' => 'allstar.png',
                'kategori_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 1,
                'judul' => 'Hoax Hari ketiga',
                'deskripsi' => 'Deskripsi Berita 2',
                'gambar' => 'allstar.png',
                'kategori_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 1,
                'judul' => 'Hoax Hari keempat',
                'deskripsi' => 'Deskripsi Berita 2',
                'gambar' => 'allstar.png',
                'kategori_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 1,
                'judul' => 'Hoax Hari kelima',
                'deskripsi' => 'Deskripsi Berita 2',
                'gambar' => 'allstar.png',
                'kategori_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        Berita::insert($data);
    }
}
