<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $table = 'items';
    protected $fillable = [
        'nama_bahan',
        'kategori_id',
        'satuan',
        'harga',
        'waktu_pengiriman',
        'no_po',
        'deskripsi_produk',
        'foto_bahan',
        'user_id',
    ];

    public function category()
    {
        return $this->belongsTo(CategoryItem::class, 'kategori_id');
    }
}
