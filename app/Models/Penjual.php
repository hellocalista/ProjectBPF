<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjual extends Model
{
    protected $table = 'penjual';
    protected $primaryKey = 'penjual_id';
    protected $fillable = [
        'nama_toko',
        'nama_penjual',
        'noHp',
        'alamat',
        'domisili',
        'tanggal_bergabung',
    ];
}
