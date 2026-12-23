<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        DB::transaction(function () {
            $this->call(SimpanghamiCompetencySeeder::class);
            if (DB::table('missions')->exists()) {
                $this->command?->warn('Misi sudah ada. Konten yang tersimpan dipertahankan.');
            } else {
                $this->call(SimpanghamiMissionSeeder::class);
            }
            if (DB::table('questions')->exists()) {
                $this->command?->warn('Soal sudah ada. Konten yang tersimpan dipertahankan.');
            } else {
                $this->call(SimpanghamiAssessmentSeeder::class);
            }
            $this->call(DetectiveGameSeeder::class);
        });
    }
}
