<?php

namespace App\Services;

use App\Models\SimulationAttempt;
use App\Models\User;

final class JejakMisi
{
    public function ringkas(User $user, iterable $missions): array
    {
        $rows = [];
        foreach ($missions as $mission) {
            $rows[$mission->id] = [
                'title' => $mission->title, 'count' => 0,
                'first' => null, 'last' => null, 'best' => null,
            ];
        }

        if (! $rows) {
            return [];
        }

        $attempts = SimulationAttempt::query()
            ->where('user_id', $user->getKey())
            ->whereIn('mission_id', array_keys($rows))
            ->whereNotNull('completed_at')
            ->whereNotNull('score')
            ->orderBy('completed_at')->orderBy('id')
            ->select(['id', 'mission_id', 'score', 'completed_at'])
            ->cursor();

        foreach ($attempts as $attempt) {
            $id = $attempt->mission_id;
            $score = (float) $attempt->score;
            $rows[$id]['count']++;
            $rows[$id]['first'] ??= $score;
            $rows[$id]['last'] = $score;
            $rows[$id]['best'] = max($score, $rows[$id]['best'] ?? $score);
        }

        return array_values($rows);
    }
}
