<?php

namespace Database\Seeders;

use App\Models\DetectiveCase;
use Illuminate\Database\Seeder;

class DetectiveGameSeeder extends Seeder
{
    public function run(): void
    {
        $cases = [
            [
                'slug' => 'banjir-rektorat',
                'title' => 'Banjir Rektorat',
                'message' => 'Rektorat banjir PAGI INI, kuliah libur!',
                'image' => 'detective/banjir.svg',
                'correct_verdict' => 'hoax',
                'question' => 'Tahun berapa foto itu diambil?',
                'finding_pattern' => '^2021$',
                'explanation' => 'Spanduk Dies ke-38 menunjukkan foto dari 2021. Pesan kebanjiran tanpa tanggal dan sumber tidak bisa diverifikasi.',
                'sort_order' => 1,
                'sources' => [
                    ['pattern' => 'dies|natalis|spanduk', 'title' => 'Arsip kampus', 'body' => "Dies Natalis ke-38: Maret 2021\nke-43: Maret 2026"],
                    ['pattern' => 'banjir|rektorat', 'title' => 'kabarcepat.example', 'body' => 'Rektorat banjir! Tanpa tanggal dan penulis.'],
                ],
                'tools' => [
                    [
                        'name' => 'Cuaca',
                        'prompt' => 'Tanggal yang mau dicek',
                        'type' => 'date',
                        'options' => [
                            ['pattern' => '2026-12-2[23]', 'result' => 'Hujan 42 mm.'],
                            ['pattern' => '.', 'result' => 'Tidak hujan (0 mm).', 'fallback' => true],
                        ],
                    ],
                ],
                'chat' => [
                    'contact' => 'Pak Satpam',
                    'replies' => [
                        ['pattern' => 'banjir|genang|air|hujan', 'answer' => 'Parkiran belakang sempat tergenang subuh tadi. Halaman depan aman.'],
                        ['pattern' => 'foto|kapan', 'answer' => 'Saya tidak tahu foto itu dari kapan.'],
                        ['pattern' => '.', 'answer' => 'Maaf, maksudnya soal apa?', 'fallback' => true],
                    ],
                ],
            ],
            [
                'slug' => 'beasiswa-prestasi',
                'title' => 'Beasiswa Prestasi',
                'message' => 'Yth. Mahasiswa, Beasiswa Prestasi dibuka. IPK min. 3,25. Daftar lewat tautan di surel.',
                'image' => 'detective/surel.svg',
                'correct_verdict' => 'hoax',
                'question' => 'Tulis alamat portal resmi kampus',
                'finding_pattern' => '^(https://)?portal\\.unraya\\.ac\\.example/?$',
                'explanation' => 'Tautan surel memakai unraya-ac, bukan unraya.ac. Alamat resmi adalah portal.unraya.ac.example.',
                'sort_order' => 2,
                'sources' => [
                    ['pattern' => 'beasiswa', 'title' => 'unraya.ac.example', 'body' => 'Beasiswa Prestasi dibuka. Daftar lewat portal akademik.'],
                    ['pattern' => 'portal|alamat|domain|resmi', 'title' => 'Buku panduan', 'body' => 'Alamat resmi: portal.unraya.ac.example'],
                ],
                'tools' => [
                    [
                        'name' => 'Cek situs',
                        'prompt' => 'Ketik alamat situs',
                        'type' => 'text',
                        'options' => [
                            ['pattern' => 'unraya-ac', 'result' => 'Didaftarkan 18 Desember 2026 oleh perorangan.'],
                            ['pattern' => 'unraya\\.ac', 'result' => 'Milik Universitas Nusantara Raya sejak 2004.'],
                            ['pattern' => '.', 'result' => 'Data tidak ditemukan.', 'fallback' => true],
                        ],
                    ],
                ],
                'chat' => [
                    'contact' => 'Kakak tingkat',
                    'replies' => [
                        ['pattern' => 'daftar|aman|beasiswa|link|tautan', 'answer' => 'Aku sudah isi sih, diminta kata sandi portal.'],
                        ['pattern' => '.', 'answer' => 'Maaf, maksudnya soal apa?', 'fallback' => true],
                    ],
                ],
            ],
            [
                'slug' => 'perpustakaan-tutup',
                'title' => 'Perpustakaan Tutup',
                'message' => 'perpus tutup 28-30 ya, sebarin',
                'image' => 'detective/surat.svg',
                'correct_verdict' => 'fact',
                'question' => 'Berapa nomor urut suratnya (3 angka)?',
                'finding_pattern' => '^0?41$',
                'explanation' => 'Surat, jadwal pemadaman, dan petugas saling menguatkan. Layanan gedung dihentikan 28–30 Desember.',
                'sort_order' => 3,
                'sources' => [
                    ['pattern' => 'listrik|sarana|teknisi', 'title' => 'Unit Sarana', 'body' => 'Gedung perpustakaan dipadamkan 28–30 Desember.'],
                    ['pattern' => 'perpus', 'title' => 'Laman perpustakaan', 'body' => 'Buka Senin–Jumat. Diperbarui 3 November.'],
                ],
                'tools' => [
                    [
                        'name' => 'Arsip surat',
                        'prompt' => 'Ketik nomor surat',
                        'type' => 'text',
                        'options' => [
                            ['pattern' => '0?41', 'result' => '22 Desember: layanan gedung dihentikan 28–30 Desember.'],
                            ['pattern' => '.', 'result' => 'Data tidak ditemukan.', 'fallback' => true],
                        ],
                    ],
                ],
                'chat' => [
                    'contact' => 'Petugas perpus',
                    'replies' => [
                        ['pattern' => 'tutup|buka|libur|tanggal', 'answer' => 'Iya, tiga hari itu kami tidak beroperasi.'],
                        ['pattern' => '.', 'answer' => 'Maaf, maksudnya soal apa?', 'fallback' => true],
                    ],
                ],
            ],
            [
                'slug' => 'ukt-naik',
                'title' => 'UKT Naik',
                'message' => 'Parah, UKT naik 30%! Cek tangkapan layarnya!',
                'image' => 'detective/berita.svg',
                'correct_verdict' => 'hoax',
                'question' => 'Berapa rupiah kenaikan yang sebenarnya?',
                'finding_pattern' => '30[.]?000|30 ?ribu',
                'explanation' => 'Judul diubah; hanya biaya praktikum Lab Bahasa yang naik Rp30.000. UKT tidak berubah.',
                'sort_order' => 4,
                'sources' => [
                    ['pattern' => 'kabar|nusantara|berita', 'title' => 'Arsip Kabar Nusantara, 20 Des', 'body' => '“Biaya Praktikum Bahasa UNRAYA Disesuaikan”'],
                    ['pattern' => 'ukt', 'title' => 'beritaviral.example', 'body' => 'UKT dikabarkan naik 30%. Tanpa sumber.'],
                ],
                'tools' => [
                    [
                        'name' => 'Dokumen',
                        'prompt' => 'Ketik topik surat',
                        'type' => 'text',
                        'options' => [
                            ['pattern' => 'ukt|biaya|praktikum|208', 'result' => 'No. 208/2026: biaya praktikum Lab Bahasa naik Rp30.000.'],
                            ['pattern' => '.', 'result' => 'Data tidak ditemukan.', 'fallback' => true],
                        ],
                    ],
                ],
                'chat' => [
                    'contact' => 'Bagian keuangan',
                    'replies' => [
                        ['pattern' => 'ukt|naik|biaya', 'answer' => 'UKT tetap. Silakan cek dokumen rektorat.'],
                        ['pattern' => '.', 'answer' => 'Maaf, maksudnya soal apa?', 'fallback' => true],
                    ],
                ],
            ],
            [
                'slug' => 'krs-diundur',
                'title' => 'KRS Diundur',
                'message' => 'krs diundur cuy, abaikan yang di portal',
                'image' => 'detective/portal.svg',
                'correct_verdict' => 'fact',
                'question' => 'KRS dimulai tanggal berapa di bulan Januari?',
                'finding_pattern' => '^18',
                'explanation' => 'Edaran No. 112/AK/2026 menunjuk 18 Januari 2027. Portal di gambar hanyalah salinan lama.',
                'sort_order' => 5,
                'sources' => [
                    ['pattern' => 'krs|edaran', 'title' => 'Edaran No. 112/AK/2026', 'body' => 'KRS dipindah ke 18 Januari 2027.'],
                ],
                'tools' => [
                    [
                        'name' => 'Kalender',
                        'prompt' => 'Pilih tanggal',
                        'type' => 'date',
                        'options' => [
                            ['pattern' => '2027-01-18', 'result' => 'Pengisian KRS dimulai.'],
                            ['pattern' => '.', 'result' => 'Tidak ada agenda dimulai.', 'fallback' => true],
                        ],
                    ],
                ],
                'chat' => [
                    'contact' => 'Akademik',
                    'replies' => [
                        ['pattern' => 'krs|undur|jadwal|portal', 'answer' => 'Muat ulang portalnya. Yang kamu lihat mungkin salinan lama.'],
                        ['pattern' => '.', 'answer' => 'Maaf, maksudnya soal apa?', 'fallback' => true],
                    ],
                ],
            ],
            [
                'slug' => 'donor-darah',
                'title' => 'Donor Darah',
                'message' => 'Donor darah 29 atau 30 sih? Jangan-jangan hoaks.',
                'image' => 'detective/poster.svg',
                'correct_verdict' => 'fact',
                'question' => 'Acaranya tanggal berapa di bulan Desember?',
                'finding_pattern' => '^29',
                'explanation' => 'Ralat BEM dan izin aula menunjuk 29 Desember. Poster yang menunjuk 30 Desember sudah diperbaiki.',
                'sort_order' => 6,
                'sources' => [
                    ['pattern' => 'bem|donor', 'title' => '@bem_unraya', 'body' => "10 Des: donor 30 Desember.\n18 Des: ralat, maju sehari."],
                ],
                'tools' => [
                    [
                        'name' => 'Izin aula',
                        'prompt' => 'Pilih tanggal pemakaian',
                        'type' => 'date',
                        'options' => [
                            ['pattern' => '2026-12-29', 'result' => 'BEM: kegiatan donor darah.'],
                            ['pattern' => '.', 'result' => 'Tidak ada pemakaian.', 'fallback' => true],
                        ],
                    ],
                ],
                'chat' => [
                    'contact' => 'Teman',
                    'replies' => [
                        ['pattern' => 'donor|poster|batal', 'answer' => 'Kayaknya batal deh, posternya aneh.'],
                        ['pattern' => '.', 'answer' => 'Maaf, maksudnya soal apa?', 'fallback' => true],
                    ],
                ],
            ],
            [
                'slug' => 'berkas-seleksi',
                'title' => 'Berkas Seleksi',
                'message' => 'Kamu diminta membawa CV dan portofolio saat wawancara. Kontak baru juga meminta foto kartu keluarga. Apakah KK memang wajib?',
                'image' => 'detective/chat.svg',
                'correct_verdict' => 'hoax',
                'question' => 'Sebutkan dua berkas yang benar diminta',
                'finding_pattern' => 'cv.*porto|porto.*cv',
                'explanation' => 'Panduan resmi hanya meminta CV dan portofolio. Nomor pengirim tidak terdaftar dan KK tidak diminta pada tahap ini.',
                'sort_order' => 7,
                'sources' => [
                    ['pattern' => 'seleksi|wawancara|syarat|panduan|kk', 'title' => 'Panduan resmi', 'body' => 'Tahap wawancara: bawa CV dan portofolio.'],
                ],
                'tools' => [
                    [
                        'name' => 'Cek nomor',
                        'prompt' => 'Ketik nomor pengirim',
                        'type' => 'text',
                        'options' => [
                            ['pattern' => '0199', 'result' => 'Nomor tidak terdaftar sebagai narahubung panitia.'],
                            ['pattern' => '.', 'result' => 'Data tidak ditemukan.', 'fallback' => true],
                        ],
                    ],
                ],
                'chat' => [
                    'contact' => 'Panitia (surel)',
                    'replies' => [
                        ['pattern' => 'kk|kartu|berkas|nomor', 'answer' => 'Kami tidak meminta KK pada tahap ini.'],
                        ['pattern' => '.', 'answer' => 'Maaf, maksudnya soal apa?', 'fallback' => true],
                    ],
                ],
            ],
        ];

        $findingOptions = [
            'banjir-rektorat' => [
                ['value' => '2021', 'label' => 'Spanduk Dies ke-38 (2021)'],
                ['value' => '2022', 'label' => 'Foto dari 2022'],
                ['value' => '2023', 'label' => 'Foto dari 2023'],
                ['value' => '2024', 'label' => 'Foto dari 2024'],
            ],
            'beasiswa-prestasi' => [
                ['value' => 'portal.unraya.ac.example', 'label' => 'Portal resmi kampus: portal.unraya.ac.example'],
                ['value' => 'unraya.ac.example', 'label' => 'Tautan palsu di feed: unraya.ac.example'],
                ['value' => 'portal.unraya-ac.example', 'label' => 'Domain dengan tanda hubung: portal.unraya-ac.example'],
                ['value' => 'portal.unraya.ac.id', 'label' => 'Domain berbeda: portal.unraya.ac.id'],
            ],
            'perpustakaan-tutup' => [
                ['value' => '041', 'label' => 'Surat nomor 041 (nomor benar)'],
                ['value' => '042', 'label' => 'Surat nomor 042'],
                ['value' => '141', 'label' => 'Surat nomor 141'],
                ['value' => '410', 'label' => 'Surat nomor 410'],
            ],
            'ukt-naik' => [
                ['value' => 'Rp30.000', 'label' => 'Kenaikan Rp30.000 sesuai surat'],
                ['value' => 'Rp300.000', 'label' => 'Kenaikan Rp300.000 (angka salah)'],
                ['value' => 'Rp3.000', 'label' => 'Kenaikan Rp3.000 (terlalu kecil)'],
                ['value' => 'Rp3.000.000', 'label' => 'Kenaikan Rp3.000.000 (terlalu besar)'],
            ],
            'krs-diundur' => [
                ['value' => '18 Januari 2027', 'label' => 'KRS dimulai 18 Januari 2027'],
                ['value' => '19 Januari 2027', 'label' => 'KRS dimulai 19 Januari 2027'],
                ['value' => '17 Januari 2027', 'label' => 'KRS dimulai 17 Januari 2027'],
                ['value' => '25 Januari 2027', 'label' => 'KRS dimulai 25 Januari 2027'],
            ],
            'donor-darah' => [
                ['value' => '29 Desember 2026', 'label' => 'Acara 29 Desember 2026'],
                ['value' => '30 Desember 2026', 'label' => 'Acara 30 Desember 2026'],
                ['value' => '28 Desember 2026', 'label' => 'Acara 28 Desember 2026'],
                ['value' => '15 Desember 2026', 'label' => 'Acara 15 Desember 2026'],
            ],
            'berkas-seleksi' => [
                ['value' => 'CV dan portofolio', 'label' => 'CV dan portofolio (dua berkas benar)'],
                ['value' => 'KK dan kartu keluarga', 'label' => 'KK dan kartu keluarga'],
                ['value' => 'CV dan KK', 'label' => 'CV dan KK (tanpa portofolio)'],
                ['value' => 'portofolio dan surat izin', 'label' => 'Portofolio dan surat izin (tanpa CV)'],
            ],
        ];

        foreach ($cases as $data) {
            $case = DetectiveCase::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'title' => $data['title'],
                    'message' => $data['message'],
                    'image' => $data['image'],
                    'correct_verdict' => $data['correct_verdict'],
                    'finding_pattern' => $data['finding_pattern'],
                    'finding_options' => $data['finding_options'] ?? $findingOptions[$data['slug']] ?? [],
                    'question' => $data['question'],
                    'explanation' => $data['explanation'],
                    'is_active' => true,
                    'sort_order' => $data['sort_order'],
                ]
            );

            $case->sources()->delete();
            foreach ($data['sources'] as $index => $source) {
                $case->sources()->create([
                    'match_pattern' => $source['pattern'],
                    'title' => $source['title'],
                    'body' => $source['body'],
                    'sort_order' => $index,
                ]);
            }

            $case->tools()->delete();
            foreach ($data['tools'] as $toolIndex => $tool) {
                $createdTool = $case->tools()->create([
                    'name' => $tool['name'],
                    'prompt' => $tool['prompt'],
                    'input_type' => $tool['type'],
                    'sort_order' => $toolIndex,
                ]);

                $createdTool->options()->delete();
                foreach ($tool['options'] as $optionIndex => $option) {
                    $createdTool->options()->create([
                        'match_pattern' => $option['pattern'],
                        'result' => $option['result'],
                        'is_fallback' => $option['fallback'] ?? false,
                        'sort_order' => $optionIndex,
                    ]);
                }
            }

            $case->chat()->delete();
            if (isset($data['chat'])) {
                $chat = $case->chat()->create(['contact' => $data['chat']['contact']]);
                foreach ($data['chat']['replies'] as $index => $reply) {
                    $chat->replies()->create([
                        'match_pattern' => $reply['pattern'],
                        'answer' => $reply['answer'],
                        'is_fallback' => $reply['fallback'] ?? false,
                        'sort_order' => $index,
                    ]);
                }
            }
        }
    }
}
