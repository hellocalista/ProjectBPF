@extends('layouts.AppDashboard')
@section('title', 'Edit Pengguna')
@section('content')
<section class="container padding-large"><div class="col-lg-7 mx-auto"><h1 class="display-5 mb-4">Edit Pengguna</h1>@if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif<form method="POST" action="{{ route('admin.user.update', $user) }}" class="bg-white border p-4">@csrf @method('PUT')
<div class="mb-3"><label class="form-label" for="name">Nama</label><input class="form-control" id="name" name="name" value="{{ old('name', $user->name ?? '') }}" required></div>
<div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" id="email" name="email" type="email" value="{{ old('email', $user->email ?? '') }}" required></div>
<div class="mb-3"><label class="form-label" for="role">Role</label><select class="form-select" id="role" name="role" required>@foreach (['pelanggan' => 'Pelanggan', 'penjual' => 'Penjual toko', 'pabrik' => 'Pabrik', 'admin' => 'Admin'] as $key => $label)<option value="{{ $key }}" @selected(old('role', $user->role ?? 'pelanggan') === $key)>{{ $label }}</option>@endforeach</select></div>
<div class="mb-3"><label class="form-label" for="password">Password {{ isset($user) ? '(kosongkan jika tidak diubah)' : '' }}</label><input class="form-control" id="password" name="password" type="password" {{ isset($user) ? '' : 'required' }}></div>
<button class="btn btn-dark">Simpan perubahan</button> <a href="{{ route('admin.user.index') }}" class="btn btn-light">Batal</a></form></div></section>
@endsection
