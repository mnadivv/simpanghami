<?php

namespace App\Services;

use App\Models\Mission;
use App\Models\SimulationAttempt;
use App\Models\User;

class MissionCoach
{
    // Satu misi per kompetensi, dua keputusan per percobaan pada paket 07.
    public function refresh(User $user, SimulationAttempt $finished): void
    {
        $user->recommendations()->where('status', 'pending')->where('mission_id', $finished->mission_id)
            ->update(['status' => 'completed']);
        $user->recommendations()->where('status', 'pending')->update(['status' => 'dismissed']);

        $missions = Mission::with('competency')->where('is_active', true)->orderBy('id')->get();
        $rank = [];
        foreach ($missions as $mission) {
            $last = $user->simulationAttempts()->where('mission_id', $mission->id)
                ->where('status', 'completed')->orderByDesc('completed_at')->orderByDesc('id')->first();
            $rows = $last ? $last->decisions()->get() : collect();
            $missing = $rows->count() < 2;
            $score = $missing ? 0 : (float) $last->score;
            $confidentErrors = $rows->filter(fn ($r) => $r->confidence_level >= 4 &&
                (! $r->action_score || ! $r->evidence_score))->count();
            if ($score >= 100) {
                continue;
            }
            $rank[] = [
                'order' => [$missing ? 0 : 1, $score, -$confidentErrors, $mission->id],
                'mission_id' => $mission->id, 'competency_id' => $mission->competency_id,
                'priority_score' => 100 - $score,
                'reason' => $missing
                    ? 'Lengkapi dua keputusan untuk mengukur kemampuan '.mb_strtolower($mission->competency->name).'.'
                    : "Skor terakhirmu di misi ini {$score}/100. ".($confidentErrors
                        ? 'Cermati kembali keputusan yang terasa meyakinkan tetapi belum tepat.'
                        : 'Coba ulang dan cocokkan tindakan dengan bukti dalam cerita.'),
            ];
        }

        if ($rank) {
            usort($rank, fn ($a, $b) => $a['order'] <=> $b['order']);
            $best = $rank[0];
            unset($best['order']);
            $user->recommendations()->create($best + ['status' => 'pending']);
        }
    }
}
