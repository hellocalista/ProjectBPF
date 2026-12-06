<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdukVariasi extends Model
{
    protected $table = 'produk_variasi';

    protected $fillable = [
        'produk_id',
        'warna',
        'warna_hex',
        'ukuran',
        'stok',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id', 'produk_id');
    }

    public function stokPenjual()
    {
        return $this->hasMany(StokPenjual::class, 'variasi_id');
    }
}
