<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\ProdukToko;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $products = ProdukToko::with(['produk.variasi.stokPenjual', 'penjual'])
            ->where('aktif', true)
            ->whereHas('produk', function ($query) use ($request) {
                $query->when($request->filled('search'), fn ($q) => $q->where('nama', 'like', '%' . $request->search . '%'))
                    ->when($request->filled('bahan'), fn ($q) => $q->where('jenis_bahan', $request->bahan));
            })
            ->whereHas('produk.variasi', function ($query) use ($request) {
                $query->when($request->filled('warna'), fn ($q) => $q->where('warna', $request->warna))
                    ->when($request->filled('ukuran'), fn ($q) => $q->where('ukuran', $request->ukuran))
                    ->whereHas('stokPenjual', function ($stock) {
                        $stock->whereColumn('stok_penjual.penjual_user_id', 'produk_toko.penjual_user_id')
                            ->where('stok', '>', 0);
                    });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $sizes = \App\Models\ProdukVariasi::whereHas('produk.tokoPenjual', fn ($q) => $q->where('aktif', true))->distinct()->orderBy('ukuran')->pluck('ukuran');
        $colors = \App\Models\ProdukVariasi::whereHas('produk.tokoPenjual', fn ($q) => $q->where('aktif', true))->select('warna')->distinct()->orderBy('warna')->pluck('warna');
        $materials = Produk::whereHas('tokoPenjual', fn ($q) => $q->where('aktif', true))->whereNotNull('jenis_bahan')->distinct()->orderBy('jenis_bahan')->pluck('jenis_bahan');

        return view('pelanggan.katalog', compact('products', 'sizes', 'colors', 'materials'));
    }

    public function show(ProdukToko $listing)
    {
        abort_unless($listing->aktif, 404);
        $listing->load(['produk.variasi.stokPenjual', 'penjual']);
        abort_unless($listing->produk->variasi->contains(fn ($variant) => $variant->stokPenjual->contains(fn ($stock) => (int) $stock->penjual_user_id === (int) $listing->penjual_user_id && $stock->stok > 0)), 404);

        return view('pelanggan.detail-produk', compact('listing'));
    }
}
