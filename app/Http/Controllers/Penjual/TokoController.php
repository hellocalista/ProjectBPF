<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\ProdukToko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TokoController extends Controller
{
    public function index()
    {
        $products = ProdukToko::with(['produk.variasi.stokPenjual'])
            ->where('penjual_user_id', auth()->id())
            ->latest()
            ->get();

        return view('penjual.toko.index', compact('products'));
    }

    public function update(Request $request, ProdukToko $produkToko)
    {
        abort_unless((int) $produkToko->penjual_user_id === (int) auth()->id(), 403);

        $data = $request->validate([
            'harga_jual' => ['required', 'integer', 'min:1'],
            'aktif' => ['required', 'boolean'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $newImage = $request->file('gambar')->store('produk-penjual', 'public');

            if ($produkToko->gambar) {
                Storage::disk('public')->delete($produkToko->gambar);
            }

            $data['gambar'] = $newImage;
        } else {
            unset($data['gambar']);
        }

        $produkToko->update($data);

        return back()->with('success', 'Pengaturan produk toko berhasil diperbarui.');
    }
}
