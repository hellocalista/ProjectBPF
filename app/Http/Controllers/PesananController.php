<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\models\Pesanan;
use App\models\PesananItems;

class PesananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataPesanan = Pesanan::with(['penjual', 'items.produk'])->latest()->get();

        return view('pages.pesanan.index', compact('dataPesanan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['dataPesanan'] = Pesanan::findOrFail($id);
        return view ('pages.pesanan.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pesanan_id = $id;
        $pesanan = Pesanan::findOrFail($pesanan_id);

        $pesanan->status = $request->status;
        $pesanan->save();
        return redirect()->route('pesanan.index')->with('success', 'Perubahan status berhasil!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
