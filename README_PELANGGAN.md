# ProjectBPF - Implementasi Pelanggan

Paket ini mempertahankan struktur proyek Laravel yang dikirim. Perubahan utama dibatasi pada autentikasi, pengelolaan akun pelanggan, dan CRUD data user untuk halaman admin.

## Yang sudah disiapkan

- Login dengan pemilihan role pelanggan, penjual, pabrik, dan admin.
- Registrasi hanya untuk pelanggan dan penjual toko.
- Registrasi dengan role admin dan pabrik ditolak oleh validasi server.
- Password disimpan menggunakan `Hash::make()`.
- Session login diregenerasi setelah autentikasi.
- Logout menghapus session.
- Pelanggan dapat membaca, mengubah, dan menghapus profil sendiri.
- Resource `UserController` untuk CRUD data user.
- `UserController@index()` menggunakan `User::all()` dan menampilkan `admin.user.index`.
- Halaman tambah, edit, daftar user menggunakan partial view.
- Alert autentikasi menggunakan partial view bersama.

## Catatan penting database

File proyek yang dikirim hanya memiliki migration tabel `users` standar. Migration tersebut belum memiliki kolom `role`. Model `Barang.php` kosong, dan tidak ditemukan model, migration, atau struktur tabel untuk barang, keranjang, pesanan, maupun rating.

Agar login multi-role dapat berjalan, jalankan SQL berikut satu kali pada database MySQL melalui HeidiSQL atau phpMyAdmin:

```sql
ALTER TABLE users
ADD COLUMN role VARCHAR(30) NOT NULL DEFAULT 'pelanggan' AFTER password;
```

Untuk mengubah akun yang sudah ada menjadi admin, jalankan perintah berikut dengan email admin yang benar:

```sql
UPDATE users SET role = 'admin' WHERE email = 'email-admin-anda@example.com';
```

File SQL tersedia di `database/manual/add_role_to_users.sql`. Ganti email contoh sebelum menjalankannya. Jangan jalankan perintah `ALTER TABLE` berulang kali karena kolom `role` hanya perlu ditambahkan satu kali.

Role yang dipakai aplikasi:
- `pelanggan`
- `penjual`
- `pabrik`
- `admin`

Akun yang sudah ada akan menjadi `pelanggan` secara default setelah kolom role ditambahkan. Ubah role akun admin, penjual, atau pabrik secara manual sesuai data yang benar.

## Menjalankan proyek

1. Salin file `.env.example` menjadi `.env`.
2. Sesuaikan `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, dan `DB_PORT` dengan MySQL lokal.
3. Jalankan `composer install`.
4. Jalankan `php artisan key:generate`.
5. Jalankan migration bawaan proyek jika database belum memiliki tabel Laravel.
6. Tambahkan kolom role sesuai petunjuk database di atas.
7. Jalankan `php artisan optimize:clear`.
8. Jalankan `php artisan serve`.

## Fitur yang belum dapat dibuat secara aman dari file yang dikirim

Fitur create/read order, CRUD keranjang, dan CRUD rating belum dihubungkan ke database. ZIP sumber tidak menyertakan struktur tabel atau model untuk `barangs`, `carts`, `orders`, `order_items`, dan `ratings`; bahkan `Barang.php` kosong. Nama tabel dan kolom tidak boleh ditebak karena bisa bertentangan dengan database yang dipakai anggota tim lain.

Agar tiga fitur tersebut dapat diselesaikan tanpa merusak pekerjaan role lain, diperlukan export struktur database MySQL (Structure only) atau file SQL dari database kelompok. Setelah struktur itu tersedia, controller dan route dapat disesuaikan dengan nama tabel serta foreign key yang benar.

## Batas perubahan untuk kolaborasi Git

Tidak ada migration atau model baru yang dibuat. Folder `.git`, `vendor`, `node_modules`, dan file `.env` lokal tidak disertakan dalam ZIP. Salin file perubahan ke working tree masing-masing atau buat branch baru sebelum menggabungkan perubahan ke branch utama.
