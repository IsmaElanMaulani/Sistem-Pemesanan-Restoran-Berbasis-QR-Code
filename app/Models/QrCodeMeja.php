<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QrCodeMeja extends Model
{
    use HasFactory;

    protected $table = 'qr_code_meja';

    protected $fillable = [
        'kode_qr',
        'no_meja',
        'status',
    ];

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'qr_code_meja_id');
    }
}
