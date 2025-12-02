<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Ini adalah "Manajer" yang memanggil "Staf"
        $this->call([
            UserSeeder::class,
            // Nanti kita bisa tambahkan seeder lain di sini
        ]);
    }
}