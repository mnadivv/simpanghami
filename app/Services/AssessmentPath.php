<?php

namespace App\Services;

use App\Models\{Mission, Question, User};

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
        $source = json_decode(file_get_contents(database_path('seeders/asesmen08.json')), true, 512, JSON_THROW_ON_ERROR);
        $texts = collect($source)->flatten(1)->filter(fn ($item) => $item[0] === $type)
            ->map(fn ($item) => $item[1])->values();
        $items = Question::where('type', $type)->whereIn('question_text', $texts->all())
            ->with('questionOptions')->orderBy('id')->get();
        if ($items->count() !== 10 || $items->pluck('question_text')->unique()->count() !== 10) {
            return [null, 0];
        }
        $test = $user->assessmentAttempts()->where('type', $type)->latest('id')->first();
        $answered = $test ? $test->assessmentAnswers()->pluck('question_id')->all() : [];
        return [$items->first(fn ($q) => ! in_array($q->id, $answered)), count($answered)];
    }
}
