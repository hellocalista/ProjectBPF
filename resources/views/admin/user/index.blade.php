@extends('layouts.AppDashboard')
@section('title', 'Data Pengguna')
@section('content')
<section class="container padding-large">
    <div class="d-flex justify-content-between align-items-center mb-4"><div><p class="text-muted small mb-1">ADMINISTRASI</p><h1 class="display-5 mb-0">Data Pengguna</h1></div><a href="{{ route('admin.user.create') }}" class="btn btn-dark">Tambah pengguna</a></div>
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="table-responsive bg-white p-3"><table class="table align-middle"><thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr></thead><tbody>
    @forelse ($users as $user)<tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->role ?? 'Belum diatur' }}</td><td class="d-flex gap-2"><a class="btn btn-sm btn-outline-dark" href="{{ route('admin.user.edit', $user) }}">Edit</a><form method="POST" action="{{ route('admin.user.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>@empty<tr><td colspan="4" class="text-center text-muted py-4">Belum ada pengguna.</td></tr>@endforelse
    </tbody></table></div>
</section>
@endsection
