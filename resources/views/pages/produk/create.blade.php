@extends('partials.app')

@section('content')
    <div class="custom-container">
        <!-- row -->
        <div class="row g-6 mb-6">
            <div class="col-xl-12">
                <!-- card -->
                <div class="card card-lg">
                    <!-- card header -->
                    <div class="card-header border-bottom-0">
                        <div>
                            <h5 class="mb-0">Tambah Produk</h5>
                        </div>
                    </div>
                    <form action="{{ route('produk.store') }}" method="POST">
                        @csrf
                        <div class="row mb-4">
                            <div class="col-lg-4 col-sm-6">
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama</label>
                                    <input type="text" id="nama" class="form-control" name="nama" required>
                                </div>

                                <!-- Last Name -->
                                <div class="mb-3">
                                    <label for="kategori" class="form-label">Kategori</label>
                                    <input type="text" id="kategori" class="form-control" name="kategori" required>
                                </div>

                                <div class="mb-3">
                                    <label for="warna" class="form-label">Warna</label>
                                    <input type="text" id="warna" class="form-control" name="warna" required>
                                </div>
                            </div>

                            <div class="col-lg-4 col-sm-6">
                                <div class="mb-3">
                                    <label for="ukuran" class="form-label">Ukuran</label>
                                    <select id="ukuran" name="ukuran" class="form-select">
                                        <option value="">-- Pilih --</option>
                                        <option value="XS">XS</option>
                                        <option value="S">S</option>
                                        <option value="M">M</option>
                                        <option value="L">L</option>
                                        <option value="XL">XL</option>
                                        <option value="Custom">Custom</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="stok" class="form-label">Stok</label>
                                    <input type="number" id="stok" class="form-control" name="stok" required>
                                </div>

                                <!-- Phone -->
                                <div class="mb-3">
                                    <label for="min_stok" class="form-label">Min. Stok</label>
                                    <input type="number" id="min_stok" class="form-control" name="min_stok">
                                </div>
                            </div>

                            <div class="col-lg-4 col-sm-12">
                                <div class="mb-3">
                                    <label for="stok" class="form-label">Harga Modal</label>
                                    <input type="number" id="harga_modal" class="form-control" name="harga_modal" required>
                                </div>

                                <div class="mb-3">
                                    <label for="min_stok" class="form-label">Harga Jual</label>
                                    <input type="number" id="harga_jual" class="form-control" name="harga_jual">
                                </div>
                                <div class="">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                    <a href="{{ route('produk.index') }}"
                                        class="btn btn-outline-secondary ms-2">Batal</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
@endsection
