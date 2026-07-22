<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menu';

    protected $fillable = [
        'kategori_menu_id',
        'nama_menu',
        'harga',
        'stok',
        'foto',
        'deskripsi',
        'is_preorder',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'is_preorder' => 'boolean',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriMenu::class, 'kategori_menu_id');
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'menu_id');
    }

    public function detailPreOrder()
    {
        return $this->hasMany(DetailPreOrder::class, 'menu_id');
    }
}
