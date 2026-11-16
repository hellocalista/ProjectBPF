<div class="mb-3">
    <label for="name" class="form-label">Nama pelanggan</label>
    <input id="name" name="name" class="form-control" value="{{ old('name', $user->name ?? '') }}" required>
</div>
<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input id="email" type="email" name="email" class="form-control" value="{{ old('email', $user->email ?? '') }}" required>
</div>
<div class="mb-3">
    <label for="password" class="form-label">{{ isset($user) ? 'Password baru' : 'Password' }}</label>
    <input id="password" type="password" name="password" class="form-control" {{ isset($user) ? '' : 'required' }}>
    @if (isset($user))
        <div class="form-text">Kosongkan jika tidak ingin mengganti password.</div>
    @endif
</div>
<div class="mb-3">
    <label for="password_confirmation" class="form-label">Konfirmasi password</label>
    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" {{ isset($user) ? '' : 'required' }}>
</div>
