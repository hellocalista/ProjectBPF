<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'produk_id';
    protected $fillable = [
        'nama',
        'kategori',
        'warna',
        'ukuran',
        'stok',
        'min_stok',
        'harga_modal',
        'harga_jual',
    ];
}
