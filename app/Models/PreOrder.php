<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PreOrder extends Model
{
    use HasFactory;

    protected $table = 'pre_order';

    protected $fillable = [
        'user_id',
        'kode_booking',
        'tanggal_pesan',
        'jadwal_kedatangan',
        'status',
        'total',
    ];

    protected $casts = [
        'tanggal_pesan' => 'date',
        'jadwal_kedatangan' => 'datetime',
        'total' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detailPreOrder()
    {
        return $this->hasMany(DetailPreOrder::class, 'pre_order_id');
    }

    public function checkin()
    {
        return $this->hasOne(CheckinPreOrder::class, 'pre_order_id');
    }

    public function pembayaran()
    {
        return $this->morphOne(Pembayaran::class, 'paymentable');
    }
}
