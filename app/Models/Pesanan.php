<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\models\PesananItems;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id';
    protected $fillable = [
        'pesanan_id',
        'penjual_id',
        'jenis_pesanan',
        'status',
        'catatan',
    ];

    protected static function booted()
    {
        static::creating(function ($pesanan) {
            if (empty($pesanan->pesanan_id)) {
                $lastPesanan = self::orderBy('pesanan_id', 'desc')->first();
                $nextNumber = $lastPesanan ? ((int) substr($lastPesanan->pesanan_id, -4)) + 1 : 1;
                $pesanan->pesanan_id = 'PSN-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function penjual()
    {
        return $this->belongsTo(Penjual::class, 'penjual_id', 'penjual_id');
    }

    public function items()
    {
        return $this->hasMany(PesananItems::class, 'pesanan_id', 'pesanan_id');
    }
}
