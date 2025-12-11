<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\BeritaSeeder;
use Database\Seeders\KategoriSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([UserSeeder::class, KategoriSeeder::class, BeritaSeeder::class]);
    }
}
