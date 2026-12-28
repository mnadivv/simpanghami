<?php

namespace App\Http\Controllers;

use App\Models\DetectiveCase;
use App\Models\Mission;
use App\Models\User;
use App\Services\AssessmentPath;
use App\Services\MissionCoach;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class MisiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $missions = Mission::with('competency')->where('is_active', true)->orderBy('id')->get();
        $ongoing = $user->simulationAttempts()->where('status', 'in_progress')->get()->keyBy('mission_id');
        $completed = $user->simulationAttempts()->where('status', 'completed');
        $finishedIds = (clone $completed)->whereIn('mission_id', $missions->modelKeys())->distinct()->pluck('mission_id');
        $state = app(AssessmentPath::class)->state($user);
        $detectiveAttempts = $user->detectiveAttempts()->with('case')->get();

        $done = $finishedIds->count();
        $caseIds = DetectiveCase::where('is_active', true)->pluck('id');
        $activityDone = $done
            + ($state['pre']?->completed_at ? 1 : 0)
            + ($state['post']?->completed_at ? 1 : 0)
            + $detectiveAttempts->whereIn('detective_case_id', $caseIds)->pluck('detective_case_id')->unique()->count();
        $activityTotal = $missions->count() + 2 + $caseIds->count();

        $missionAttempts = $completed->with('mission')->get();

        $assessmentAttempts = $user->assessmentAttempts()->whereNotNull('completed_at')->get();

        $assessmentItems = $assessmentAttempts->map(fn ($attempt) => [
            'type' => 'assessment',
            'id' => $attempt->id,
            'title' => $attempt->type === 'post' ? 'Post-test' : 'Pre-test',
            'meta' => ($attempt->type === 'post' ? 'Post-test' : 'Pre-test').' · '.$attempt->completed_at->format('d/m/Y'),
            'score' => (float) $attempt->score,
            'url' => route('asesmen.report'),
            'icon' => $attempt->type === 'post' ? '📈' : '📝',
            'completed_at' => $attempt->completed_at,
        ]);

        $historyItems = $missionAttempts->map(fn ($attempt) => [
            'type' => 'mission',
            'id' => $attempt->id,
            'title' => $attempt->mission->title,
            'meta' => 'Percobaan #'.$attempt->id.' · '.$attempt->completed_at->format('d/m/Y'),
            'score' => (float) $attempt->score,
            'url' => route('misi.show', $attempt->id),
            'icon' => '✓',
            'completed_at' => $attempt->completed_at,
        ])->concat($detectiveAttempts->map(fn ($attempt) => [
            'type' => 'detective',
            'id' => $attempt->id,
            'title' => $attempt->case->title,
            'meta' => 'Game Detektif · '.$attempt->completed_at->format('d/m/Y'),
            'score' => (float) $attempt->score,
            'url' => route('game-simulasi'),
            'icon' => '🕵️',
            'completed_at' => $attempt->completed_at,
        ]))->concat($assessmentItems)->sort(function ($a, $b) {
            $date = $b['completed_at']->getTimestamp() <=> $a['completed_at']->getTimestamp();

            return $date !== 0 ? $date : $b['id'] <=> $a['id'];
        })->values();

        $perPage = 6;
        $page = max(1, $request->integer('page'));
        $history = new LengthAwarePaginator(
            $historyItems->forPage($page, $perPage)->values(),
            $historyItems->count(),
            $perPage,
            $page,
            ['path' => url()->current()]
        );
        $next = $user->recommendations()->where('status', 'pending')->with('mission')
            ->whereHas('mission', fn ($q) => $q->where('is_active', true))->latest('id')->first();

        return view('simpanghami.student', compact('finishedIds', 'state', 'user', 'missions', 'ongoing', 'done', 'history', 'next', 'activityDone', 'activityTotal'));
    }

    public function start(Request $request, Mission $mission)
    {
        if (app(AssessmentPath::class)->state($request->user())['phase'] === 'pre') {
            return to_route('asesmen.show', 'pre');
        }
        abort_unless($mission->is_active, 404);

        return DB::transaction(function () use ($request, $mission) {
            $user = User::lockForUpdate()->findOrFail($request->user()->id);
            $first = $mission->scenarios()->where('is_start', true)->sole();
            $attempt = $user->simulationAttempts()->firstOrCreate(
                ['mission_id' => $mission->id, 'status' => 'in_progress'],
                ['current_scenario_id' => $first->id, 'started_at' => now()]
            );

            return to_route('misi.show', $attempt->id);
        });
    }

    public function show(Request $request, int $id)
    {
        $user = $request->user();
        $attempt = $user->simulationAttempts()->with('mission.competency')->findOrFail($id);
        $rows = $attempt->decisions()->with(['scenario', 'choice', 'evidence'])->orderBy('step_number')->get();
        if ($attempt->status === 'completed') {
            $next = $user->recommendations()->with('mission')->where('status', 'pending')
                ->whereHas('mission', fn ($q) => $q->where('is_active', true))->latest('id')->first();

            return view('simpanghami.result', compact('attempt', 'rows', 'next'));
        }

        if (app(AssessmentPath::class)->state($request->user())['phase'] === 'pre') {
            return to_route('asesmen.show', 'pre');
        }
        abort_unless($attempt->status === 'in_progress' && $attempt->mission->is_active, 404);
        $node = $attempt->mission->scenarios()->with(['choices', 'evidences'])->findOrFail($attempt->current_scenario_id);

        return view('simpanghami.play', compact('node', 'attempt', 'rows'));
    }

    public function answer(Request $request, int $id, MissionCoach $coach)
    {
        if (app(AssessmentPath::class)->state($request->user())['phase'] === 'pre') {
            return to_route('asesmen.show', 'pre');
        }
        $data = $request->validate([
            'node' => 'required|integer', 'choice' => 'required|integer',
            'evidence' => 'required|integer', 'confidence' => 'required|integer|between:1,5',
        ], ['required' => 'Lengkapi tindakan, bukti, dan tingkat keyakinan.', 'between' => 'Pilih keyakinan 1–5.']);

        return DB::transaction(function () use ($request, $data, $id, $coach) {
            $user = User::lockForUpdate()->findOrFail($request->user()->id);
            $attempt = $user->simulationAttempts()->lockForUpdate()->findOrFail($id);
            if ($attempt->status !== 'in_progress' || (int) $attempt->current_scenario_id !== (int) $data['node']) {
                return to_route('misi.show', $id);
            }

            $mission = $attempt->mission;
            abort_unless($mission->is_active, 404);
            $node = $mission->scenarios()->findOrFail($data['node']);
            $choice = $node->choices()->findOrFail($data['choice']);
            $proof = $node->evidences()->findOrFail($data['evidence']);
            $next = $mission->scenarios()->findOrFail($choice->next_scenario_id);
            $attempt->decisions()->create([
                'scenario_id' => $node->id, 'choice_id' => $choice->id, 'evidence_id' => $proof->id,
                'step_number' => $attempt->decisions()->count() + 1,
                'confidence_level' => $data['confidence'],
                'action_score' => $choice->is_correct, 'evidence_score' => $proof->is_correct,
            ]);

            if ($next->is_end) {
                $rows = $attempt->decisions()->get();
                $points = $rows->sum(fn ($r) => (int) $r->action_score + (int) $r->evidence_score);
                $attempt->update([
                    'status' => 'completed', 'completed_at' => now(), 'current_scenario_id' => null,
                    'score' => round(100 * $points / (2 * $rows->count()), 2),
                ]);
                $coach->refresh($user, $attempt);
            } else {
                $attempt->update(['current_scenario_id' => $next->id]);
            }

            return to_route('misi.show', $id);
        });
    }
}
