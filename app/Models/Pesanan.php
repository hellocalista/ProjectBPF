<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'pesanan_id',
        'penjual_id',
        'jenis_pesanan',
        'status',
        'catatan',
    ];

    protected static function booted(): void
    {
        static::creating(function ($pesanan) {
            if (empty($pesanan->pesanan_id)) {
                $next = (int) static::max('id') + 1;
                $pesanan->pesanan_id = 'PSN-' . str_pad((string) $next, 6, '0', STR_PAD_LEFT);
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
