<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // Pastikan ini ada
use Illuminate\Support\Facades\Hash; // Pastikan ini ada

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun Admin
        User::create([
            'name' => 'Admin PDAM',
            'email' => 'admin@pdam.com',
            'password' => Hash::make('password123'), // Password akan otomatis dienkripsi
            'role' => 'admin',
        ]);
    }
}