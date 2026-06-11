<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TipeProduk;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Membuat Akun Admin & Pelanggan
        User::create([
            'name' => 'Admin Toko',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Budi Pembeli',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan',
        ]);

        // 2. Membuat Tipe Produk Elektronik
        TipeProduk::create(['nama_tipe' => 'Laptop & PC']);
        TipeProduk::create(['nama_tipe' => 'Smartphone']);
        TipeProduk::create(['nama_tipe' => 'Televisi & Audio']);
    }
}