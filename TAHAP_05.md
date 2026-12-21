# SIMPANGHAMI | Akun dan akses

Prasyarat: tahap 03–04 dengan User yang memakai HasSimpanghamiRelations. Gunakan pada proyek Laravel 13 yang belum memasang paket autentikasi lain. Jika ada berkas bernama sama, periksa perubahan lokal dahulu.

1. Ekstrak di folder yang memuat artisan. Paket tidak mengubah User.php, .env, routes/web.php atau migration.
2. Pada bagian paling bawah routes/web.php, setelah blok route terakhir, tambahkan sekali di dalam PHP:

```php
require __DIR__.'/simpanghami.php';
```

3. Jalankan php artisan route:clear dan php artisan route:list --path=login. Jika server belum berjalan, gunakan php artisan serve --port=8002.
4. Buka http://127.0.0.1:8002/register dan buat akun mahasiswa. Cek /admin menghasilkan 403. Keluar, lalu coba masuk kembali di /login. Halaman / masih bawaan Laravel. Tampilan tahap ini memakai CSS mandiri.
5. Untuk admin lokal, buat akun kedua milik sendiri, keluar, lalu jalankan php artisan simpanghami:admin admin@example.test dengan email akun kedua. Periksa email sebelum menyetujui. Masuk lagi dan periksa /admin. Perintah ini hanya bekerja saat APP_ENV=local.
6. Jika menguji otomatis, gunakan database pengujian MySQL terpisah di .env.testing yang sudah dimigrasikan. Sesuaikan phpunit.xml jika masih memilih SQLite :memory:. Jangan gunakan database kerja. Jalankan php artisan test --filter=SimpanghamiAuthTest. Tes memakai transaksi dan membutuhkan tabel yang sudah tersedia.

Dashboard menampilkan hitungan data. Belum ada pemulihan kata sandi, verifikasi email, form pengelolaan misi atau alur simulasi. Jangan unggah .env atau kredensial ke repositori. Perintah pemberian admin ditujukan untuk laptop lokal.
