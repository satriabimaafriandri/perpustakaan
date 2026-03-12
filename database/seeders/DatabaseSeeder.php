<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Membuat Akun Administrator
        User::create([
            'username' => 'admin',
            'email' => 'admin@perpustakaan.com',
            'password' => Hash::make('password123'), // Password default: password123
            'nama_lengkap' => 'Administrator Utama',
            'alamat' => 'Kantor Perpustakaan Pusat',
            'role' => 'administrator'
        ]);

        // 2. Membuat Akun Petugas (Sebagai tambahan)
        User::create([
            'username' => 'petugas',
            'email' => 'petugas@perpustakaan.com',
            'password' => Hash::make('password123'), // Password default: password123
            'nama_lengkap' => 'Petugas Jaga',
            'alamat' => 'Meja Layanan Perpustakaan',
            'role' => 'petugas'
        ]);
    }
}