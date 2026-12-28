<?php

namespace App\Http\Controllers;

use App\Models\TantanganAttempt;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class Tantangan11Controller extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user->role === 'mahasiswa', 403);
        $data = $request->validate([
            'submission' => ['required', 'uuid'],
            'answers' => ['required', 'array', 'list', 'size:3'],
            'answers.*' => ['required', 'array:choice,follow,sure'],
            'answers.*.choice' => ['required', 'integer', 'between:0,2'],
            'answers.*.follow' => ['required', 'integer', 'between:0,1'],
            'answers.*.sure' => ['required', 'boolean'],
        ]);

        $initial = $follow = $errors = 0;
        foreach ($data['answers'] as $i => $answer) {
            $right = (int) $answer['choice'] === [1, 2, 0][$i];
            $initial += (int) $right;
            $follow += (int) ((int) $answer['follow'] === [0, 1, 1][$i]);
            $errors += (int) (! $right && $answer['sure']);
        }

        TantanganAttempt::firstOrCreate([
            'user_id' => $user->getKey(),
            'submission' => $data['submission'],
        ], [
            'initial_correct' => $initial,
            'follow_correct' => $follow,
            'confident_errors' => $errors,
        ]);

        return response()->json(['rows' => TantanganAttempt::recentFor($user)]);
    }
}
