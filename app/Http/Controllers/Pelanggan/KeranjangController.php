<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\ProdukToko;
use App\Models\ProdukVariasi;
use App\Models\StokPenjual;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class KeranjangController extends Controller
{
    public function index()
    {
        $cart = session('keranjang', []);
        $items = [];
        $total = 0;

        $removedItems = false;
        $canCheckout = count($cart) > 0;

        foreach ($cart as $key => $row) {
            $listing = ProdukToko::with(['produk', 'penjual'])->find($row['listing_id'] ?? null);
            $variation = ProdukVariasi::find($row['variasi_id'] ?? null);

            if (!$listing || !$variation || !$listing->aktif || (int) $variation->produk_id !== (int) $listing->produk_id) {
                unset($cart[$key]);
                $removedItems = true;
                continue;
            }

            $stock = StokPenjual::where('penjual_user_id', $listing->penjual_user_id)
                ->where('variasi_id', $variation->id)
                ->first();
            $availableStock = (int) ($stock?->stok ?? 0);
            $quantity = (int) ($row['jumlah'] ?? 1);
            $subtotal = (int) $listing->harga_jual * $quantity;
            $total += $subtotal;

            if ($availableStock < 1 || $quantity > $availableStock) {
                $canCheckout = false;
            }

            $items[] = [
                'key' => $key,
                'listing' => $listing,
                'variation' => $variation,
                'stock' => $availableStock,
                'jumlah' => $quantity,
                'subtotal' => $subtotal,
            ];
        }

        if ($removedItems) {
            session(['keranjang' => $cart]);
        }

        return view('pelanggan.keranjang', compact('items', 'total', 'canCheckout', 'removedItems'));
    }

    public function store(Request $request, ProdukToko $listing)
    {
        abort_unless($listing->aktif, 404);

        $data = $request->validate([
            'variasi_id' => ['required', 'exists:produk_variasi,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $variation = $listing->produk->variasi()->findOrFail($data['variasi_id']);
        $stock = StokPenjual::where('penjual_user_id', $listing->penjual_user_id)
            ->where('variasi_id', $variation->id)
            ->first();

        if (!$stock || $stock->stok < $data['jumlah']) {
            throw ValidationException::withMessages(['jumlah' => 'Stok untuk warna dan ukuran tersebut tidak mencukupi.']);
        }

        $cart = session('keranjang', []);
        $key = $listing->id . ':' . $variation->id;
        $newQuantity = ($cart[$key]['jumlah'] ?? 0) + $data['jumlah'];
        if ($newQuantity > $stock->stok) {
            throw ValidationException::withMessages(['jumlah' => 'Jumlah melebihi stok yang tersedia.']);
        }

        $cart[$key] = [
            'listing_id' => $listing->id,
            'variasi_id' => $variation->id,
            'jumlah' => $newQuantity,
        ];
        session(['keranjang' => $cart]);

        return redirect()->route('pelanggan.keranjang')->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, int $listing, int $variation)
    {
        $data = $request->validate(['jumlah' => ['required', 'integer', 'min:1']]);
        $cart = session('keranjang', []);
        $key = $listing . ':' . $variation;
        abort_unless(isset($cart[$key]), 404);

        $listingData = ProdukToko::with('produk')->findOrFail($listing);
        abort_unless($listingData->aktif, 404);
        $listingData->produk->variasi()->findOrFail($variation);
        $stock = StokPenjual::where('penjual_user_id', $listingData->penjual_user_id)
            ->where('variasi_id', $variation)
            ->value('stok') ?? 0;

        if ($data['jumlah'] > $stock) {
            throw ValidationException::withMessages(['jumlah' => 'Jumlah melebihi stok yang tersedia.']);
        }
        $cart[$key]['jumlah'] = $data['jumlah'];
        session(['keranjang' => $cart]);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    public function destroy(int $listing, int $variation)
    {
        $cart = session('keranjang', []);
        unset($cart[$listing . ':' . $variation]);
        session(['keranjang' => $cart]);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
