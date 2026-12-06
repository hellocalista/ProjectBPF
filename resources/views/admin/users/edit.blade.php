
@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h3 class="page-title">Edit Data User</h3>
    <p class="text-muted">Perbarui informasi pengguna.</p>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Form Edit User</h4>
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

                <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name"
                            value="{{ old('name', $user->name) }}"
                            class="form-control"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                            value="{{ old('email', $user->email) }}"
                            class="form-control"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="password"
                            class="form-control"
                            placeholder="Kosongkan jika tidak ingin mengubah password">
                        <small class="text-muted">
                            Kosongkan jika tidak ingin mengubah password.
                        </small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Role / Peran</label>
                        <select name="role" class="form-select" required>
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="pelanggan" {{ old('role', $user->role) == 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                            <option value="penjual" {{ old('role', $user->role) == 'penjual' ? 'selected' : '' }}>Penjual</option>
                            <option value="pabrik" {{ old('role', $user->role) == 'pabrik' ? 'selected' : '' }}>Pabrik</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-light">
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Perbarui User
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
