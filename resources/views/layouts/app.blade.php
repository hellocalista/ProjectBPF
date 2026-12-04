<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Sistem Distribusi Pakaian</title>
    <!-- CSS Template Spark Admin -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body style="background: #f8fafc; font-family: sans-serif; margin: 0; display: flex;">

    <!-- Sidebar Sederhana / Menu Kiri -->
    <div style="width: 260px; background: #0f172a; color: white; min-height: 100vh; padding: 20px;">
        <h2 style="color: #10b981; margin-bottom: 30px; font-size: 22px;">Spark Admin</h2>
        <ul style="list-style: none; padding: 0;">
            <li style="margin-bottom: 15px;">
                <a href="#" style="color: #cbd5e1; text-decoration: none; display: block; padding: 10px; border-radius: 6px;">Dashboard</a>
            </li>
            <li style="margin-bottom: 15px;">
                <a href="{{ route('admin.users.index') }}" style="color: white; background: #1e293b; text-decoration: none; display: block; padding: 10px; border-radius: 6px; font-weight: bold;">Manajemen User</a>
            </li>
        </ul>
    </div>

    <!-- Konten Utama di Kanan -->
    <div style="flex: 1; display: flex; flex-direction: column;">
        <!-- Topbar -->
        <div style="background: white; padding: 15px 30px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: flex-end; align-items: center;">
            <span style="font-weight: bold; color: #334155;">Administrator</span>
        </div>

        <!-- Bagian Konten yang Akan Berubah-ubah -->
        <div style="padding: 30px; flex: 1;">
            @yield('content')
        </div>
    </div>

</body>
</html>