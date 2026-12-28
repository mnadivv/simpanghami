<?php

namespace App\Services;

use App\Models\Mission;
use App\Models\Question;
use App\Models\User;

class AssessmentPath
{
    public function state(User $user): array
    {
        $tests = $user->assessmentAttempts()->orderBy('id')->get()->keyBy('type');
        $pre = $tests->get('pre');
        $post = $tests->get('post');
        $ids = Mission::where('is_active', true)->pluck('id');
        $count = $user->simulationAttempts()->where('status', 'completed')
            ->whereIn('mission_id', $ids)->distinct()->count('mission_id');
        $ready = $ids->isNotEmpty() && $count === $ids->count();

        return [
            'pre' => $pre, 'post' => $post,
            'phase' => match (true) {
                (bool) $post?->completed_at => 'report',
                ! $pre?->completed_at => 'pre',
                $ready || $post !== null => 'post',
                default => 'train',
            },
        ];
    }

    public function pending(User $user, string $type): array
    {
        // Paket tetap berdasarkan tipe dan kompetensi, sehingga koreksi redaksi oleh admin
        // tidak mengeluarkan soal dari asesmen. ID soal dan kunci tetap dipertahankan.
        $items = Question::where('type', $type)
            ->with('questionOptions')->orderBy('id')->get();
        $groups = $items->groupBy('competency_id');
        if ($items->count() !== 10 || $groups->count() !== 5 ||
            $groups->contains(fn ($group) => $group->count() !== 2) ||
            $items->contains(fn ($q) => $q->questionOptions->count() !== 3 ||
                $q->questionOptions->where('is_correct', true)->count() !== 1)) {
            return [null, 0];
        }
        $test = $user->assessmentAttempts()->where('type', $type)->latest('id')->first();
        $answered = $test ? $test->assessmentAnswers()->pluck('question_id')->all() : [];

        return [$items->first(fn ($q) => ! in_array($q->id, $answered)), count($answered)];
    }
}
