# SIMPANGHAMI • Tahap 08

Paket kumulatif tahap 07 dan 08 untuk Laravel dengan autentikasi tahap 05 dan database tahap 03–04. Materi misi dan asesmen menggunakan tabel lama. Tidak ada migration tambahan, penghapusan riwayat atau perubahan akun.

## Pasang

1. Cadangkan rute dan file tahap sebelumnya jika pernah disunting. Paket ini mengganti routes/simpanghami.php, MisiController, tampilan dasbor mahasiswa dan beberapa aset tahap 07. Ekstrak di folder yang memuat artisan. Pastikan routes/web.php masih menyertakan require __DIR__.'/simpanghami.php'; satu kali.
2. Di terminal proyek jalankan perintah di bawah ini satu per satu. Hentikan jika ada galat.

    composer dump-autoload
    php artisan route:clear
    php artisan view:clear
    php artisan db:seed --class=SimpanghamiMissionSeeder
    php artisan db:seed --class=SimpanghamiAssessmentSeeder
    php artisan route:list --path=asesmen

Seeder pertama melewati judul misi yang sudah ada. Seeder kedua memakai lima nama kompetensi dari tahap 03. Menjalankan ulang paket soal identik tidak membuat duplikat. Jangan mengubah teks atau urutan opsi setelah tes digunakan.
3. Bila perlu jalankan php artisan serve --port=8002. Buka http://127.0.0.1:8002/mahasiswa dengan akun mahasiswa. Halaman depan hanya demo. Admin tidak mengerjakan tes.

## Uji manual

- Akun mahasiswa baru memulai pre-test. Kirim satu jawaban lalu kembali ke dasbor. Saat dilanjutkan, soal kedua terbuka.
- Setelah 10 jawaban, cek skor pre-test. Coba akses /asesmen/post sebelum menyelesaikan misi. Sistem seharusnya kembali ke dasbor.
- Selesaikan semua misi aktif setidaknya sekali. Mengulang satu misi tidak menaikkan jumlah misi unik. Hasil misi lama tetap dihitung. Untuk pengukuran awal yang bersih, gunakan akun baru.
- Selesaikan post-test. Cek /asesmen/laporan, rincian jawaban dan tombol cetak. Versi cetak memuat ringkasan dan lima kompetensi. Pilih Simpan sebagai PDF di dialog cetak.
- Tes otomatis opsional: di database pengujian terpisah yang sudah dimigrasikan dan kosong, jalankan php artisan test --filter=Simpanghami. Pastikan .env.testing dan phpunit.xml memakai database uji, bukan database kerja.

## Batas penilaian

Satu pre-test dan satu post-test per akun. Jawaban tersimpan saat menekan tombol lanjut. Setiap paket berisi dua soal per kompetensi dengan satu jawaban benar per soal. Nilai = jumlah benar × 10. Selisih dinyatakan dalam poin. Skor ini terpisah dari rekomendasi latihan tahap 07. Materi ini adalah draf internal, belum divalidasi kesetaraan tingkat kesulitannya. Dua kompetensi tambahan (identifikasi manipulasi dan pengambilan keputusan) diukur dalam asesmen tetapi belum memiliki misi khusus.
