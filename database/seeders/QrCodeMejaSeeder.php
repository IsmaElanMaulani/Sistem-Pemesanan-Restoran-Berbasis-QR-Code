<?php

namespace Database\Seeders;

use App\Models\QrCodeMeja;
use Illuminate\Database\Seeder;

class QrCodeMejaSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            QrCodeMeja::create([
                'kode_qr' => 'MEJA0' . $i,
                'no_meja' => 'Meja 0' . $i,
                'status' => 'tersedia',
            ]);
        }
    }
}
