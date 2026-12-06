<?php

namespace Database\Seeders;

use App\Models\Penjual;
use App\Models\Produk;
use App\Models\ProdukToko;
use App\Models\ProdukVariasi;
use App\Models\StokPenjual;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['name' => 'Administrator Joymaker', 'email' => 'admin@joymaker.test', 'role' => 'admin'],
            ['name' => 'Pabrik Joymaker', 'email' => 'pabrik@joymaker.test', 'role' => 'pabrik'],
            ['name' => 'Toko Demo', 'email' => 'penjual@joymaker.test', 'role' => 'penjual'],
            ['name' => 'Pelanggan Demo', 'email' => 'pelanggan@joymaker.test', 'role' => 'pelanggan'],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'role' => $account['role'],
                    'password' => Hash::make('password'),
                ]
            );
        }

        $seller = User::where('email', 'penjual@joymaker.test')->first();
        $factory = User::where('email', 'pabrik@joymaker.test')->first();

        Penjual::firstOrCreate(
            ['user_id' => $seller->id],
            [
                'nama_toko' => 'Toko Demo',
                'nama_penjual' => $seller->name,
                'noHp' => '081234567890',
                'alamat' => 'Jl. Contoh No. 1',
                'domisili' => 'Pekanbaru',
                'tanggal_bergabung' => today(),
            ]
        );

        $product = Produk::firstOrCreate(
            ['nama' => 'Kaos Polos Cotton Combed 24s'],
            [
                'pabrik_user_id' => $factory->id,
                'kategori' => 'Kaos Polos',
                'deskripsi' => 'Kaos polos nyaman untuk pemakaian sehari-hari.',
                'jenis_bahan' => 'Cotton Combed 24s',
                'warna' => 'Hitam',
                'ukuran' => 'M',
                'stok' => 80,
                'min_stok' => 5,
                'harga_modal' => 28000,
                'harga_jual' => 35000,
            ]
        );

        $variations = [
            ['warna' => 'Hitam', 'warna_hex' => '#111111', 'ukuran' => 'S', 'stok' => 20],
            ['warna' => 'Hitam', 'warna_hex' => '#111111', 'ukuran' => 'M', 'stok' => 20],
            ['warna' => 'Hitam', 'warna_hex' => '#111111', 'ukuran' => 'L', 'stok' => 20],
            ['warna' => 'Putih', 'warna_hex' => '#FFFFFF', 'ukuran' => 'M', 'stok' => 20],
        ];

        foreach ($variations as $variation) {
            ProdukVariasi::firstOrCreate(
                [
                    'produk_id' => $product->produk_id,
                    'warna' => $variation['warna'],
                    'ukuran' => $variation['ukuran'],
                ],
                [
                    'warna_hex' => $variation['warna_hex'],
                    'stok' => $variation['stok'],
                ]
            );
        }

        $product->update(['stok' => $product->variasi()->sum('stok')]);

        ProdukToko::firstOrCreate(
            ['penjual_user_id' => $seller->id, 'produk_id' => $product->produk_id],
            ['harga_jual' => 50000, 'aktif' => true]
        );

        foreach ($product->variasi as $variation) {
            StokPenjual::firstOrCreate(
                ['penjual_user_id' => $seller->id, 'variasi_id' => $variation->id],
                ['stok' => 5, 'harga_modal' => (int) $product->harga_jual]
            );
        }
    }
}
