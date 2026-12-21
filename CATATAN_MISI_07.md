# SIMPANGHAMI | Tahap 07

Gunakan setelah Tahap 03–05. Halaman latihan memakai aset Premium yang disertakan. Halaman awal, halaman admin, .env, User.php, migration dan routes/web.php tetap seperti semula.

1. Simpan cadangan routes/simpanghami.php atau commit perubahan lokal. Bila sudah mengedit route sendiri, gabungkan perubahan pada GET /mahasiswa, impor MisiController, dan grup misi di akhir file. Simpan juga salinan public/simpanghami dan resources/views/simpanghami/frame.blade.php bila pernah disesuaikan.
2. Ekstrak isi ZIP di direktori yang memuat artisan. Terima penggantian file paket sebelumnya bila belum diubah. Pastikan routes/web.php masih memuat require __DIR__.'/simpanghami.php'; tepat satu kali.
3. Dari folder proyek jalankan satu per satu.

    composer dump-autoload
    php artisan route:clear
    php artisan view:clear
    php artisan db:seed --class=SimpanghamiMissionSeeder
    php artisan route:list --path=latihan

Seeder perlu kompetensi Tahap 03. Misi yang judulnya sudah ada akan dilewati agar riwayat lama tetap utuh. Tidak perlu menjalankan migrate:fresh. Jika muncul error, berhenti dan baca pesan pertama.

4. Bila server belum aktif, jalankan php artisan serve --port=8002. Keluar dari admin, masuk dengan akun mahasiswa melalui http://127.0.0.1:8002/login dan buka /mahasiswa. Gunakan akun terpisah dari admin.
5. Mulai Beasiswa Impian. Kirim satu keputusan lalu kembali ke dasbor. Klik Lanjutkan dan pastikan keputusan kedua muncul. Selesaikan misi. Buka riwayat, coba jalur lain dan pastikan hasil pertama masih ada. Coba akun admin untuk memeriksa jumlah misi aktif.
6. Uji otomatis opsional hanya pada database pengujian terpisah yang sudah dimigrasikan. Sesuaikan .env.testing dan phpunit.xml agar memakai database pengujian tersebut. Jalankan php artisan test --filter=SimpanghamiMissionTest. Tes menggunakan transaksi.

## Keputusan desain

Lima kompetensi tersedia, tiga dipakai dalam paket ini. Setiap misi memakai satu kompetensi dan dua tahap. Tiap tahap menghasilkan satu poin untuk tindakan dan satu untuk bukti. Nilai akhir = jumlah poin dibagi empat dikalikan 100. Keyakinan 1–5 dicatat terpisah. Muat ulang halaman tidak menyimpan pilihan yang belum dikirim.

Sistem memprioritaskan misi yang belum memiliki dua keputusan selesai, kemudian skor terakhir terendah. Jika sama, sistem mengutamakan jumlah langkah keliru dengan keyakinan 4–5, lalu ID misi terkecil. Bila semua skor terakhir mencapai 100, tidak ada rekomendasi tambahan. Riwayat tetap disimpan, sedangkan rekomendasi di halaman hasil selalu berupa saran terkini.

Materi fiktif dapat ditinjau di database/seeders/misi07.json. Jangan mengubah konteks dan kunci untuk misi yang sudah dimainkan. Demo beranda terpisah. Pre-test, post-test dan editor admin belum termasuk. Untuk menonaktifkan fitur, pulihkan routes/simpanghami.php sebelumnya dan jalankan php artisan route:clear. Data tetap tersimpan.
