<?php

namespace App\Http\Controllers\Pabrik;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Pesanan;

class DashboardController extends Controller
{
    public function index()
    {
        $produk = Produk::where(function ($query) {
            $query->whereNull('pabrik_user_id')->orWhere('pabrik_user_id', auth()->id());
        });

        $pesanan = Pesanan::whereHas('items.produk', function ($query) {
            $query->whereNull('pabrik_user_id')->orWhere('pabrik_user_id', auth()->id());
        });

        $totalProduk = (clone $produk)->count();
        $totalPesanan = (clone $pesanan)->count();
        $pesananMenunggu = (clone $pesanan)->where('status', 'pending')->count();
        $pesananSelesai = (clone $pesanan)->where('status', 'selesai')->count();
        $totalStok = (clone $produk)->withSum('variasi', 'stok')->get()->sum('variasi_sum_stok');
        $pesananTerbaru = (clone $pesanan)->with(['penjual.user', 'items.produk', 'items.variasi'])->latest()->take(8)->get();

        return view('pages.dashboard', compact(
            'totalProduk',
            'totalPesanan',
            'pesananMenunggu',
            'pesananSelesai',
            'totalStok',
            'pesananTerbaru'
        ));
    }
}
