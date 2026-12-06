<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'produk_id';

    protected $fillable = [
        'pabrik_user_id',
        'nama',
        'kategori',
        'deskripsi',
        'jenis_bahan',
        'warna',
        'ukuran',
        'stok',
        'min_stok',
        'harga_modal',
        'harga_jual',
        'gambar',
    ];

    public function getRouteKeyName(): string
    {
        return 'produk_id';
    }

    public function variasi()
    {
        return $this->hasMany(ProdukVariasi::class, 'produk_id', 'produk_id');
    }

    public function pabrik()
    {
        return $this->belongsTo(User::class, 'pabrik_user_id');
    }

    public function tokoPenjual()
    {
        return $this->hasMany(ProdukToko::class, 'produk_id', 'produk_id');
    }
}
