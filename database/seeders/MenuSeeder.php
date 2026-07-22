<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\KategoriMenu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $makananUtama = KategoriMenu::where('nama_kategori', 'Makanan Utama')->first();
        $minuman = KategoriMenu::where('nama_kategori', 'Minuman')->first();
        $makananRingan = KategoriMenu::where('nama_kategori', 'Makanan Ringan')->first();

        // Makanan Utama
        Menu::create([
            'kategori_menu_id' => $makananUtama->id,
            'nama_menu' => 'Nasi Goreng Spesial',
            'harga' => 25000,
            'stok' => 50,
            'foto' => null,
            'deskripsi' => 'Nasi goreng dengan bumbu khas Dusun Mahkota ditambah telur mata sapi dan kerupuk renyah.',
            'is_preorder' => false,
        ]);

        Menu::create([
            'kategori_menu_id' => $makananUtama->id,
            'nama_menu' => 'Ayam Bakar Madu',
            'harga' => 30000,
            'stok' => 40,
            'foto' => null,
            'deskripsi' => 'Ayam bakar empuk dengan olesan madu murni disajikan bersama sambal bajak dan lalapan.',
            'is_preorder' => false,
        ]);

        Menu::create([
            'kategori_menu_id' => $makananUtama->id,
            'nama_menu' => 'Nasi Tumpeng Dusun (Pre-Order)',
            'harga' => 250000,
            'stok' => 5,
            'foto' => null,
            'deskripsi' => 'Nasi tumpeng porsi 5-7 orang untuk perayaan khusus, lengkap dengan lauk pauk komplit.',
            'is_preorder' => true,
        ]);

        // Minuman
        Menu::create([
            'kategori_menu_id' => $minuman->id,
            'nama_menu' => 'Es Teh Manis',
            'harga' => 5000,
            'stok' => 100,
            'foto' => null,
            'deskripsi' => 'Teh manis segar disajikan dingin dengan es batu kristal.',
            'is_preorder' => false,
        ]);

        Menu::create([
            'kategori_menu_id' => $minuman->id,
            'nama_menu' => 'Kopi Susu Gula Aren',
            'harga' => 18000,
            'stok' => 80,
            'foto' => null,
            'deskripsi' => 'Kopi espresso dengan susu segar dan manisnya gula aren alami.',
            'is_preorder' => false,
        ]);

        // Makanan Ringan
        Menu::create([
            'kategori_menu_id' => $makananRingan->id,
            'nama_menu' => 'Kentang Goreng Keju',
            'harga' => 15000,
            'stok' => 60,
            'foto' => null,
            'deskripsi' => 'French fries renyah bertabur bumbu keju dan disajikan dengan saus sambal.',
            'is_preorder' => false,
        ]);

        Menu::create([
            'kategori_menu_id' => $makananRingan->id,
            'nama_menu' => 'Pisang Bakar Cokelat',
            'harga' => 12000,
            'stok' => 30,
            'foto' => null,
            'deskripsi' => 'Pisang kepok bakar manis dengan taburan keju parut, meses cokelat, dan susu kental manis.',
            'is_preorder' => false,
        ]);
    }
}
