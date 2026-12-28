<?php

namespace Database\Seeders;

use App\Models\Competency;
use App\Models\Question;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SimpanghamiAssessmentSeeder extends Seeder
{
    public function run(): void
    {
        $bank = json_decode(file_get_contents(database_path('seeders/asesmen08.json')), true, 512, JSON_THROW_ON_ERROR);
        DB::transaction(function () use ($bank) {
            foreach ($bank as $name => $items) {
                $skill = Competency::where('name', $name)->lockForUpdate()->sole();
                foreach ($items as [$type, $text, $options, $key, $reason]) {
                    $question = Question::firstOrCreate([
                        'competency_id' => $skill->id, 'type' => $type, 'question_text' => $text,
                    ], ['explanation' => $reason]);
                    if ($question->wasRecentlyCreated) {
                        foreach ($options as $index => $label) {
                            $question->questionOptions()->create(['option_text' => $label, 'is_correct' => $index === $key]);
                        }
                    }
                    $saved = $question->questionOptions()->orderBy('id')->get();
                    if ($saved->pluck('option_text')->all() !== $options ||
                        $saved->where('is_correct', true)->count() !== 1 || ! $saved[$key]->is_correct) {
                        throw new RuntimeException('Pilihan berbeda dari paket 08. Periksa soal '.$question->id);
                    }
                }
            }
        });
    }
}
