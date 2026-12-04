<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['dataProduk'] = Produk::all();
        return view('pages.produk.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.produk.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data['nama'] = $request->nama;
        $data['kategori'] = $request->kategori;
        $data['warna'] = $request->warna;
        $data['ukuran'] = $request->ukuran;
        $data['stok'] = $request->stok;
        $data['min_stok'] = $request->min_stok;
        $data['harga_modal'] = $request->harga_modal;
        $data['harga_jual'] = $request->harga_jual;

        Produk::create($data);
        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan');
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
        $data['dataProduk'] = Produk::findOrFail($id);
        return view ('pages.produk.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $produk_id = $id;
        $produk = Produk::findOrFail($produk_id);

        $produk->nama = $request->nama;
        $produk->kategori = $request->kategori;
        $produk->warna = $request->warna;
        $produk->ukuran = $request->ukuran;
        $produk->stok = $request->stok;
        $produk->min_stok = $request->min_stok;
        $produk->harga_modal = $request->harga_modal;
        $produk->harga_jual = $request->harga_jual;

        $produk->save();
        return redirect()->route('produk.index')->with('success', 'Perubahan data berhasil!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $produk = Produk::findOrFail($id);

        $produk->delete();
        return redirect()->route('produk.index')->with('success', 'Data produk berhasil dihapus');
    }
}
