<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // ⭐️ Pastikan Anda import Model User
use Illuminate\Support\Facades\Hash; // ⭐️ Pastikan Anda import Hash

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat User ADMIN
        User::create([
            'name' => 'Admin Donasi',
            'email' => 'admin@donasi.com',
            'password' => Hash::make('admin123'), // passwordnya: "password"
            'role' => 'admin', // ⭐️ Role-nya 'admin'
        ]);

        // 2. Buat User BIASA (untuk tes)
        User::create([
            'name' => 'User Biasa',
            'email' => 'user@donasi.com',
            'password' => Hash::make('user123'), // passwordnya: "password"
            'role' => 'user', // ⭐️ Role-nya 'user'
        ]);
    }
}