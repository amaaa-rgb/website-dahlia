<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Panggil semua seeder di sini
        $this->call([
            AdminSeeder::class,
            ProdukSeeder::class, // Tambahkan ini
        ]);
    }
}