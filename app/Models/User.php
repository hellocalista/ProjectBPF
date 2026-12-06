<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'district',
        'city',
        'province',
        'postal_code',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function profilPenjual()
    {
        return $this->hasOne(Penjual::class, 'user_id', 'id');
    }

    public function produkToko()
    {
        return $this->hasMany(ProdukToko::class, 'penjual_user_id');
    }

    public function pesananPelanggan()
    {
        return $this->hasMany(PesananPelanggan::class, 'pelanggan_user_id');
    }

    public function pesananMasuk()
    {
        return $this->hasMany(PesananPelanggan::class, 'penjual_user_id');
    }
}
