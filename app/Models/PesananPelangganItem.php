<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananPelangganItem extends Model
{
    protected $table = 'pesanan_pelanggan_items';

    protected $fillable = [
        'pesanan_pelanggan_id',
        'produk_id',
        'variasi_id',
        'nama_produk_saat_transaksi',
        'warna_saat_transaksi',
        'ukuran_saat_transaksi',
        'jumlah',
        'harga_jual_saat_transaksi',
        'harga_modal_saat_transaksi',
        'subtotal',
    ];

    public function pesanan()
    {
        return $this->belongsTo(PesananPelanggan::class, 'pesanan_pelanggan_id');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id', 'produk_id');
    }
}
