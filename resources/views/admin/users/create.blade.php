
@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h3 class="page-title">Tambah User Baru</h3>
    <p class="text-muted">Tambahkan pengguna baru ke dalam sistem.</p>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Form Tambah User</h4>
            </div>

            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name"
                            value="{{ old('name') }}"
                            class="form-control"
                            placeholder="Masukkan nama lengkap"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                            value="{{ old('email') }}"
                            class="form-control"
                            placeholder="Masukkan email"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Role / Peran</label>
                        <select name="role" class="form-select" required>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="pelanggan" {{ old('role') == 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                            <option value="penjual" {{ old('role') == 'penjual' ? 'selected' : '' }}>Penjual</option>
                            <option value="pabrik" {{ old('role') == 'pabrik' ? 'selected' : '' }}>Pabrik</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-light">
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Simpan User
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
