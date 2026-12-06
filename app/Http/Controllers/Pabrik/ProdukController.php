<?php

namespace App\Http\Controllers\Pabrik;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\ProdukVariasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProdukController extends Controller
{
    public function index()
    {
        $dataProduk = Produk::with('variasi')
            ->where(function ($query) {
                $query->whereNull('pabrik_user_id')->orWhere('pabrik_user_id', auth()->id());
            })
            ->latest()
            ->get();

        return view('pages.produk.index', compact('dataProduk'));
    }

    public function create()
    {
        return view('pages.produk.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateProduct($request);
        $image = $request->file('gambar')?->store('produk', 'public');
        $variations = $data['variasi'];

        $produk = Produk::create([
            'pabrik_user_id' => auth()->id(),
            'nama' => $data['nama'],
            'kategori' => 'Kaos Polos',
            'deskripsi' => $data['deskripsi'] ?? null,
            'jenis_bahan' => $data['jenis_bahan'],
            'warna' => $variations[0]['warna'],
            'ukuran' => $variations[0]['ukuran'],
            'stok' => collect($variations)->sum('stok'),
            'min_stok' => $data['min_stok'] ?? 0,
            'harga_modal' => $data['harga_modal'],
            'harga_jual' => $data['harga_jual'],
            'gambar' => $image,
        ]);

        foreach ($variations as $variation) {
            $produk->variasi()->create($variation);
        }

        return redirect()->route('pabrik.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        $this->authorizeProduct($produk);
        $produk->load('variasi');

        return view('pages.produk.edit', compact('produk'));
    }

    public function update(Request $request, Produk $produk)
    {
        $this->authorizeProduct($produk);
        $data = $this->validateProduct($request);
        $variations = $data['variasi'];

        if ($request->hasFile('gambar')) {
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $produk->gambar = $request->file('gambar')->store('produk', 'public');
        }

        $produk->fill([
            'nama' => $data['nama'],
            'kategori' => 'Kaos Polos',
            'deskripsi' => $data['deskripsi'] ?? null,
            'jenis_bahan' => $data['jenis_bahan'],
            'warna' => $variations[0]['warna'],
            'ukuran' => $variations[0]['ukuran'],
            'stok' => collect($variations)->sum('stok'),
            'min_stok' => $data['min_stok'] ?? 0,
            'harga_modal' => $data['harga_modal'],
            'harga_jual' => $data['harga_jual'],
        ])->save();

        $activeKeys = [];
        foreach ($variations as $variation) {
            $record = $produk->variasi()->firstOrNew([
                'warna' => $variation['warna'],
                'ukuran' => $variation['ukuran'],
            ]);
            $record->fill($variation)->save();
            $activeKeys[] = $record->id;
        }

        $produk->variasi()->whereNotIn('id', $activeKeys)->whereDoesntHave('stokPenjual')->delete();
        $produk->variasi()->whereNotIn('id', $activeKeys)->update(['stok' => 0]);

        return redirect()->route('pabrik.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        $this->authorizeProduct($produk);

        if ($produk->tokoPenjual()->exists() || \App\Models\PesananItems::where('produk_id', $produk->produk_id)->exists() || \App\Models\PesananPelangganItem::where('produk_id', $produk->produk_id)->exists()) {
            return back()->withErrors(['produk' => 'Produk sudah memiliki riwayat transaksi dan tidak dapat dihapus.']);
        }

        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return redirect()->route('pabrik.produk.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function validateProduct(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'jenis_bahan' => ['required', 'string', 'max:120'],
            'harga_modal' => ['required', 'integer', 'min:0'],
            'harga_jual' => ['required', 'integer', 'min:1'],
            'min_stok' => ['nullable', 'integer', 'min:0'],
            'gambar' => ['nullable', 'image', 'max:3072'],
            'variasi' => ['required', 'array', 'min:1'],
            'variasi.*.warna' => ['required', 'string', 'max:60'],
            'variasi.*.warna_hex' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'variasi.*.ukuran' => ['required', 'string', 'max:15'],
            'variasi.*.stok' => ['required', 'integer', 'min:0'],
        ]);

        $keys = collect($data['variasi'])->map(function ($variation) {
            return strtolower(trim($variation['warna'])) . '|' . strtoupper(trim($variation['ukuran']));
        });

        if ($keys->count() !== $keys->unique()->count()) {
            throw ValidationException::withMessages([
                'variasi' => 'Kombinasi warna dan ukuran tidak boleh dimasukkan lebih dari satu kali.',
            ]);
        }

        foreach ($data['variasi'] as $index => $variation) {
            $data['variasi'][$index]['warna'] = trim($variation['warna']);
            $data['variasi'][$index]['ukuran'] = strtoupper(trim($variation['ukuran']));
        }

        return $data;
    }

    private function authorizeProduct(Produk $produk): void
    {
        abort_unless($produk->pabrik_user_id === null || (int) $produk->pabrik_user_id === (int) auth()->id(), 403);
    }
}
