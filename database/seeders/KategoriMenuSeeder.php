<?php

namespace Database\Seeders;

use App\Models\KategoriMenu;
use Illuminate\Database\Seeder;

class KategoriMenuSeeder extends Seeder
{
    public function run(): void
    {
        KategoriMenu::create([
            'nama_kategori' => 'Makanan Utama',
            'deskripsi' => 'Menu makanan berat khas Dusun Mahkota',
        ]);

        KategoriMenu::create([
            'nama_kategori' => 'Minuman',
            'deskripsi' => 'Minuman segar hangat maupun dingin',
        ]);

        KategoriMenu::create([
            'nama_kategori' => 'Makanan Ringan',
            'deskripsi' => 'Cemilan lezat untuk menemani waktu santai Anda',
        ]);
    }
}
