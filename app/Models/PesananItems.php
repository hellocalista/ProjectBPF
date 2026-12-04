<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananItems extends Model
{
    protected $table = 'pesanan_items';

    protected $fillable = [
        'pesanan_id',
        'produk_id',
        'jumlah',
        'harga_modal_saat_transaksi',
        'harga_jual_saat_transaksi',
    ];

    // Relasi balik ke pesanan
    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id', 'pesanan_id');
    }

    // Relasi ke produk (sesuaikan 'produk_id' jika nama PK di tabel produk berbeda)
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id', 'produk_id');
    }
}
