# Implementasi role pelanggan UniClub

Bagian yang ditambahkan:
- Icon akun di desktop dan mobile membuka halaman masuk pelanggan atau profil setelah masuk.
- Pendaftaran publik hanya membuat role `pelanggan`.
- Login memvalidasi email, password, dan role yang dipilih.
- Logout mengakhiri sesi.
- Profil pelanggan dapat dibaca dan diperbarui, termasuk mengganti password.
- `UserController` menyediakan CRUD pengguna pada route admin sesuai kebutuhan materi.
- Tampilan login dan daftar mengikuti warna gelap, tipografi, serta aset UniClub yang sudah ada.

## Menjalankan

1. Salin `.env.example` menjadi `.env`.
2. Atur `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` sesuai database MySQL yang dibuat melalui HeidiSQL.
3. Jalankan `composer install`.
4. Jalankan `php artisan key:generate`.
5. Jalankan `php artisan migrate`.
6. Jalankan `php artisan serve`.

## Catatan integrasi

File proyek yang diberikan belum memiliki kolom `role` pada migration `users`, sehingga disertakan satu migration tambahan yang hanya menambahkan kolom `role` secara kondisional. Migration ini tidak mengubah tabel role lain milik anggota tim.

Arsip sumber juga belum memuat struktur tabel barang, keranjang, pesanan, dan rating, serta `Barang` model masih kosong. Karena itu operasi database untuk keranjang, order, dan rating belum dapat diimplementasikan secara aman tanpa struktur tabel dari tim. Halaman dan route yang tidak tersedia di arsip sumber tidak dibuat-buat agar tidak bertabrakan dengan pekerjaan anggota lain.

Route admin pengguna disediakan dan dibatasi pemeriksaan role di controller. Pastikan akun admin dibuat atau role-nya diatur oleh pengelola database; tidak ada pendaftaran publik untuk admin, pabrik, atau penjual.
