<?php

namespace Database\Seeders;

use App\Models\Competency;
use App\Models\Mission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SimpanghamiMissionSeeder extends Seeder
{
    public function run(): void
    {
        $cases = json_decode(file_get_contents(database_path('seeders/misi07.json')), true, 512, JSON_THROW_ON_ERROR);
        DB::transaction(function () use ($cases) {
            foreach ($cases as $case) {
                $skill = Competency::where('name', $case['skill'])->lockForUpdate()->firstOrFail();
                if (Mission::where('title', $case['name'])->exists()) {
                    $this->command?->warn('Dilewati karena judul sudah ada: '.$case['name']);

                    continue;
                }

                $mission = $skill->missions()->create([
                    'title' => $case['name'], 'description' => $case['summary'],
                    'difficulty' => $case['level'], 'is_active' => false,
                ]);
                $nodes = [];
                foreach ($case['nodes'] as $key => $item) {
                    $nodes[$key] = $mission->scenarios()->create([
                        'competency_id' => $skill->id, 'title' => $item['title'],
                        'content' => $item['text'], 'is_start' => $key === 'start',
                        'is_end' => $key === 'end',
                    ]);
                }
                foreach ($case['nodes'] as $key => $item) {
                    if ($key === 'end') {
                        continue;
                    }
                    foreach ($item['actions'] as [$text, $correct, $target, $feedback]) {
                        $nodes[$key]->choices()->create([
                            'choice_text' => $text, 'is_correct' => $correct,
                            'next_scenario_id' => $nodes[$target]->id,
                            'consequence' => $feedback, 'explanation' => $item['why'],
                        ]);
                    }
                    foreach ($item['proof'] as [$text, $correct]) {
                        $nodes[$key]->evidences()->create([
                            'evidence_text' => $text, 'is_correct' => $correct,
                            'explanation' => $item['why'],
                        ]);
                    }
                }
                $mission->update(['is_active' => true]);
            }
        });
    }
}
