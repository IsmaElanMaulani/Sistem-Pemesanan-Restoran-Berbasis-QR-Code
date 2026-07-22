<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = [
        'paymentable_type',
        'paymentable_id',
        'metode',
        'status',
        'nominal',
        'kode_qris',
        'tanggal_bayar',
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
        'tanggal_bayar' => 'datetime',
    ];

    public function paymentable()
    {
        return $this->morphTo();
    }
}
