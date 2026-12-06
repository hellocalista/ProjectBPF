<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PesananPelanggan;
use App\Models\Produk;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUser = User::count();
        $totalAdmin = User::where('role', 'admin')->count();
        $totalPabrik = User::where('role', 'pabrik')->count();
        $totalPenjual = User::where('role', 'penjual')->count();
        $totalPelanggan = User::where('role', 'pelanggan')->count();
        $totalProduk = Produk::count();
        $totalPesanan = PesananPelanggan::count();
        $pesananTerbaru = PesananPelanggan::with(['pelanggan', 'penjual'])->latest()->take(8)->get();

        return view('admin.dashboard', compact(
            'totalUser',
            'totalAdmin',
            'totalPabrik',
            'totalPenjual',
            'totalPelanggan',
            'totalProduk',
            'totalPesanan',
            'pesananTerbaru'
        ));
    }
}
