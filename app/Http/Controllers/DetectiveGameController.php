<?php

namespace App\Http\Controllers;

use App\Models\DetectiveAttempt;
use App\Models\DetectiveCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DetectiveGameController extends Controller
{
    public function index()
    {
        $data = $this->gameData();

        return view('simpanghami.detective.index', [
            'cases' => $data['cases'],
            'scores' => $data['scores'],
            'completed' => $data['completed'],
        ]);
    }

    public function data(): JsonResponse
    {
        return response()->json($this->gameData());
    }

    private function gameData(): array
    {
        $cases = DetectiveCase::with(['sources', 'tools.options', 'chat.replies'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $payload = $cases->map(fn (DetectiveCase $case) => [
            'id' => $case->id,
            'title' => $case->title,
            'message' => $case->message,
            'image_url' => asset('simpanghami/'.$case->image),
            'question' => $case->question,
            'correct_verdict' => $case->correct_verdict,
            'finding_pattern' => $case->finding_pattern,
            'finding_options' => $case->finding_options ?? [],
            'explanation' => $case->explanation,
            'sources' => $case->sources->map(fn ($source) => [
                'pattern' => $source->match_pattern,
                'title' => $source->title,
                'body' => $source->body,
            ])->values(),
            'tools' => $case->tools->map(fn ($tool) => [
                'name' => $tool->name,
                'prompt' => $tool->prompt,
                'type' => $tool->input_type,
                'options' => $tool->options->map(fn ($option) => [
                    'pattern' => $option->match_pattern,
                    'result' => $option->result,
                    'fallback' => $option->is_fallback,
                ])->values(),
            ])->values(),
            'chat' => $case->chat ? [
                'contact' => $case->chat->contact,
                'replies' => $case->chat->replies->map(fn ($reply) => [
                    'pattern' => $reply->match_pattern,
                    'answer' => $reply->answer,
                    'fallback' => $reply->is_fallback,
                ])->values(),
            ] : null,
        ])->values();

        $scores = auth()->check()
            ? DetectiveAttempt::query()
                ->where('user_id', auth()->id())
                ->whereIn('detective_case_id', $cases->pluck('id'))
                ->get()
                ->groupBy('detective_case_id')
                ->map(fn ($group) => $group->max('score'))
                ->all()
            : [];

        $completed = auth()->check()
            ? DetectiveAttempt::query()
                ->where('user_id', auth()->id())
                ->whereIn('detective_case_id', $cases->pluck('id'))
                ->pluck('detective_case_id')
                ->all()
            : [];

        return [
            'cases' => $payload,
            'scores' => $scores,
            'completed' => $completed,
            'authenticated' => auth()->check(),
            'login_url' => route('login'),
        ];
    }

    public function storeResult(Request $request, DetectiveCase $case): JsonResponse
    {
        abort_unless($case->is_active, 404);

        $allowedFindings = collect($case->finding_options ?? [])
            ->map(fn ($option) => is_array($option) ? ($option['value'] ?? null) : $option)
            ->filter()
            ->all();

        $data = $request->validate([
            'verdict' => ['required', 'in:fact,hoax'],
            'finding' => ['required', 'string', 'min:1', 'max:500', Rule::in($allowedFindings)],
        ]);

        $verdictScore = $data['verdict'] === $case->correct_verdict ? 50 : 0;
        $findingScore = preg_match('~'.$case->finding_pattern.'~i', $data['finding']) ? 50 : 0;
        $score = $verdictScore + $findingScore;

        $attempt = null;

        if ($request->user()) {
            $attempt = DetectiveAttempt::create([
                'user_id' => $request->user()->id,
                'detective_case_id' => $case->id,
                'verdict' => $data['verdict'],
                'finding' => $data['finding'],
                'score' => $score,
                'completed_at' => now(),
            ]);
        }

        return response()->json([
            'ok' => true,
            'score' => $score,
            'verdict_correct' => $verdictScore === 50,
            'finding_correct' => $findingScore === 50,
            'saved' => $attempt !== null,
            'best_score' => $request->user()
                ? DetectiveAttempt::query()
                    ->where('user_id', $request->user()->id)
                    ->where('detective_case_id', $case->id)
                    ->max('score')
                : null,
        ]);
    }
}
