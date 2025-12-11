<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'nama' => 'admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin'),
                'no_hp' => '08123456789',
                'role' => 'admin',
            ],
            [
                'nama' => 'user',
                'email' => 'user@gmail.com',
                'password' => Hash::make('user'),
                'no_hp' => '08123456789',
                'role' => 'user',
            ],
        ];

        User::insert($data);
    }
}
