<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // Jangan lupa import ini

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat atau mengupdate akun admin
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'], // Cek berdasarkan email
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'), // Password di-hash otomatis di sini
            ]
        );
    }
}