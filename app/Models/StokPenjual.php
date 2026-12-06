<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokPenjual extends Model
{
    protected $table = 'stok_penjual';

    protected $fillable = [
        'penjual_user_id',
        'variasi_id',
        'stok',
        'harga_modal',
    ];

    public function variasi()
    {
        return $this->belongsTo(ProdukVariasi::class, 'variasi_id');
    }
}
