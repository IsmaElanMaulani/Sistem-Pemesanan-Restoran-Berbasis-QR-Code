<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reservasi extends Model
{
    use HasFactory;

    protected $table = 'reservasi';

    protected $fillable = [
        'user_id',
        'jenis_event',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'jumlah_tamu',
        'paket',
        'status',
        'total_biaya',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'total_biaya' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pembayaran()
    {
        return $this->morphOne(Pembayaran::class, 'paymentable');
    }
}
