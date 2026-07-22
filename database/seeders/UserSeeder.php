<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'username' => 'admin',
            'nama' => 'Administrator Dusun Mahkota',
            'email' => 'admin@dusunmahkota.com',
            'password' => Hash::make('password'),
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Mahkota No. 1, Dusun Mahkota',
            'role' => 'admin',
        ]);

        // Kasir
        User::create([
            'username' => 'kasir',
            'nama' => 'Kasir Dusun Mahkota',
            'email' => 'kasir@dusunmahkota.com',
            'password' => Hash::make('password'),
            'no_hp' => '081234567891',
            'alamat' => 'Jl. Mahkota No. 2, Dusun Mahkota',
            'role' => 'kasir',
        ]);

        // Pelanggan
        User::create([
            'username' => 'pelanggan',
            'nama' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password'),
            'no_hp' => '081234567892',
            'alamat' => 'Jl. Melati No. 10, Jakarta',
            'role' => 'pelanggan',
        ]);
    }
}
