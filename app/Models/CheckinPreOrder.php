<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CheckinPreOrder extends Model
{
    use HasFactory;

    protected $table = 'checkin_preorder';

    protected $fillable = [
        'pre_order_id',
        'kasir_id',
        'waktu_checkin',
        'status_checkin',
    ];

    protected $casts = [
        'waktu_checkin' => 'datetime',
    ];

    public function preOrder()
    {
        return $this->belongsTo(PreOrder::class, 'pre_order_id');
    }

    public function kasir()
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }
}
