<?php

namespace App\Http\Controllers\Pabrik;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\ProdukVariasi;
use App\Models\StokPenjual;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PesananController extends Controller
{
    public function index()
    {
        $dataPesanan = Pesanan::with(['penjual.user', 'items.produk', 'items.variasi'])
            ->whereHas('items.produk', function ($query) {
                $query->whereNull('pabrik_user_id')->orWhere('pabrik_user_id', auth()->id());
            })
            ->latest()
            ->get();

        return view('pages.pesanan.index', compact('dataPesanan'));
    }

    public function edit(string $pesanan)
    {
        $dataPesanan = Pesanan::with(['penjual.user', 'items.produk', 'items.variasi'])->where('pesanan_id', $pesanan)->firstOrFail();
        $this->authorizeOrder($dataPesanan);

        return view('pages.pesanan.edit', compact('dataPesanan'));
    }

    public function update(Request $request, string $pesanan)
    {
        $dataPesanan = Pesanan::with('items')->where('pesanan_id', $pesanan)->firstOrFail();
        $this->authorizeOrder($dataPesanan);

        $data = $request->validate([
            'status' => ['required', Rule::in(['pending', 'diproses', 'dikirim', 'selesai'])],
        ]);

        if ($dataPesanan->status === 'selesai' && $data['status'] !== 'selesai') {
            return back()->withErrors(['status' => 'Pesanan yang sudah selesai tidak dapat diubah kembali.']);
        }

        DB::transaction(function () use ($pesanan, $data) {
            $order = Pesanan::with(['items', 'penjual'])
                ->where('pesanan_id', $pesanan)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status === 'selesai' && $data['status'] !== 'selesai') {
                abort(422, 'Pesanan yang sudah selesai tidak dapat diubah kembali.');
            }

            if ($data['status'] === 'selesai' && $order->status !== 'selesai') {
                $sellerId = $order->penjual?->user_id;
                abort_if(!$sellerId, 422, 'Akun Penjual untuk pesanan ini belum terhubung.');

                foreach ($order->items as $item) {
                    if (!$item->variasi_id) {
                        continue;
                    }

                    ProdukVariasi::whereKey($item->variasi_id)->lockForUpdate()->firstOrFail();
                    $stock = StokPenjual::where('penjual_user_id', $sellerId)
                        ->where('variasi_id', $item->variasi_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$stock) {
                        $stock = new StokPenjual([
                            'penjual_user_id' => $sellerId,
                            'variasi_id' => $item->variasi_id,
                            'stok' => 0,
                            'harga_modal' => 0,
                        ]);
                    }

                    $oldQuantity = (int) $stock->stok;
                    $incomingQuantity = (int) $item->jumlah;
                    $newQuantity = $oldQuantity + $incomingQuantity;
                    $oldValue = $oldQuantity * (int) $stock->harga_modal;
                    $incomingValue = $incomingQuantity * (int) $item->harga_modal_saat_transaksi;

                    $stock->stok = $newQuantity;
                    $stock->harga_modal = $newQuantity > 0 ? (int) round(($oldValue + $incomingValue) / $newQuantity) : (int) $item->harga_modal_saat_transaksi;
                    $stock->save();
                }
            }

            $order->status = $data['status'];
            $order->save();
        });

        return redirect()->route('pabrik.pesanan.index')->with('success', 'Status pesanan berhasil diperbarui.');
    }

    private function authorizeOrder(Pesanan $pesanan): void
    {
        $productIds = $pesanan->items()->pluck('produk_id');
        $owned = \App\Models\Produk::whereIn('produk_id', $productIds)
            ->where(function ($query) {
                $query->whereNull('pabrik_user_id')->orWhere('pabrik_user_id', auth()->id());
            })
            ->count();

        abort_unless($owned === $productIds->count(), 403);
    }
}
