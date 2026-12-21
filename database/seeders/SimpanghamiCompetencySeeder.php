<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SimpanghamiCompetencySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            'Verifikasi sumber' => 'Memeriksa asal informasi melalui kanal resmi.',
            'Identifikasi manipulasi' => 'Mengenali tekanan waktu dan bujukan emosional.',
            'Perlindungan data pribadi' => 'Menilai kelayakan permintaan data pribadi.',
            'Evaluasi informasi' => 'Membandingkan pesan dengan bukti yang relevan.',
            'Pengambilan keputusan' => 'Memilih tindakan yang sesuai dengan bukti dan risiko.',
        ];

        foreach ($items as $name => $description) {
            DB::table('competencies')->insertOrIgnore([
                'name' => $name,
                'description' => $description,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
