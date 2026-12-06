@php
    $isEdit = isset($produk);
    $oldRows = old('variasi');
    if (!$oldRows && $isEdit) {
        $oldRows = $produk->variasi->map(fn($variant) => ['warna' => $variant->warna, 'warna_hex' => $variant->warna_hex, 'ukuran' => $variant->ukuran, 'stok' => $variant->stok])->toArray();
    }
    if (!$oldRows) {
        $oldRows = [['warna' => 'Hitam', 'warna_hex' => '#111111', 'ukuran' => 'M', 'stok' => 0]];
    }
@endphp
<div class="custom-container py-4">
    <div class="mb-4"><h2 class="mb-1">{{ $isEdit ? 'Edit Produk' : 'Tambah Produk' }}</h2><p class="text-secondary mb-0">Satu produk dapat memiliki banyak variasi warna dan ukuran.</p></div>
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card card-lg"><div class="card-body">
        <form action="{{ $isEdit ? route('pabrik.produk.update', $produk) : route('pabrik.produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($isEdit) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Nama Produk</label><input name="nama" class="form-control" value="{{ old('nama', $produk->nama ?? '') }}" required></div>
                <div class="col-md-6"><label class="form-label">Jenis Bahan</label><input name="jenis_bahan" class="form-control" value="{{ old('jenis_bahan', $produk->jenis_bahan ?? '') }}" placeholder="Cotton Combed 24s" required></div>
                <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $produk->deskripsi ?? '') }}</textarea></div>
                <div class="col-md-4"><label class="form-label">Harga Modal Pabrik</label><input type="number" name="harga_modal" min="0" class="form-control" value="{{ old('harga_modal', $produk->harga_modal ?? 0) }}" required></div>
                <div class="col-md-4"><label class="form-label">Harga Jual ke Penjual</label><input type="number" name="harga_jual" min="1" class="form-control" value="{{ old('harga_jual', $produk->harga_jual ?? 0) }}" required></div>
                <div class="col-md-4"><label class="form-label">Batas Stok Minimum</label><input type="number" name="min_stok" min="0" class="form-control" value="{{ old('min_stok', $produk->min_stok ?? 0) }}"></div>
                <div class="col-12"><label class="form-label">Gambar Produk</label><input type="file" name="gambar" accept="image/*" class="form-control">@if($isEdit && $produk->gambar)<img src="{{ asset('storage/' . $produk->gambar) }}" class="mt-2 rounded" width="100">@endif</div>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-4 mb-2"><h5 class="mb-0">Variasi Warna dan Ukuran</h5><button type="button" class="btn btn-outline-primary btn-sm" id="add-variation">Tambah Variasi</button></div>
            <div id="variation-rows">
                @foreach($oldRows as $index => $row)
                    <div class="row g-2 align-items-end variation-row mb-2">
                        <div class="col-md-3"><label class="form-label">Warna</label><input name="variasi[{{ $index }}][warna]" class="form-control" value="{{ $row['warna'] }}" required></div>
                        <div class="col-md-2"><label class="form-label">Kode Warna</label><input type="color" name="variasi[{{ $index }}][warna_hex]" class="form-control form-control-color w-100" value="{{ $row['warna_hex'] }}" required></div>
                        <div class="col-md-2"><label class="form-label">Ukuran</label><select name="variasi[{{ $index }}][ukuran]" class="form-select">@foreach(['S','M','L','XL','XXL'] as $size)<option value="{{ $size }}" @selected($row['ukuran'] === $size)>{{ $size }}</option>@endforeach</select></div>
                        <div class="col-md-3"><label class="form-label">Stok</label><input type="number" min="0" name="variasi[{{ $index }}][stok]" class="form-control" value="{{ $row['stok'] }}" required></div>
                        <div class="col-md-2"><button type="button" class="btn btn-outline-danger w-100 remove-variation">Hapus</button></div>
                    </div>
                @endforeach
            </div>
            <div class="d-flex justify-content-end gap-2 mt-4"><a href="{{ route('pabrik.produk.index') }}" class="btn btn-outline-secondary">Batal</a><button class="btn btn-primary">Simpan Produk</button></div>
        </form>
    </div></div>
</div>
@push('scripts')
<script>
let variationIndex = {{ count($oldRows) }};
document.getElementById('add-variation').addEventListener('click', function () {
    const row = document.createElement('div');
    row.className = 'row g-2 align-items-end variation-row mb-2';
    row.innerHTML = `<div class="col-md-3"><label class="form-label">Warna</label><input name="variasi[${variationIndex}][warna]" class="form-control" required></div><div class="col-md-2"><label class="form-label">Kode Warna</label><input type="color" name="variasi[${variationIndex}][warna_hex]" class="form-control form-control-color w-100" value="#111111" required></div><div class="col-md-2"><label class="form-label">Ukuran</label><select name="variasi[${variationIndex}][ukuran]" class="form-select"><option>S</option><option selected>M</option><option>L</option><option>XL</option><option>XXL</option></select></div><div class="col-md-3"><label class="form-label">Stok</label><input type="number" min="0" name="variasi[${variationIndex}][stok]" class="form-control" value="0" required></div><div class="col-md-2"><button type="button" class="btn btn-outline-danger w-100 remove-variation">Hapus</button></div>`;
    document.getElementById('variation-rows').appendChild(row);
    variationIndex++;
});
document.getElementById('variation-rows').addEventListener('click', function (event) {
    if (event.target.classList.contains('remove-variation') && document.querySelectorAll('.variation-row').length > 1) event.target.closest('.variation-row').remove();
});
</script>
@endpush
