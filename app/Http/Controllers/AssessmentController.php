<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AssessmentPath;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssessmentController extends Controller
{
    public function show(Request $request, string $type, AssessmentPath $path)
    {
        $user = $request->user();
        $state = $path->state($user);
        if ($state['phase'] !== $type) {
            return to_route('mahasiswa.dashboard')->with('notice', 'Lihat tahapan yang tersedia di dasbor.');
        }
        [$question, $done] = $path->pending($user, $type);
        if (! $question) {
            return to_route('mahasiswa.dashboard')->with('notice', 'Paket soal belum lengkap. Hubungi pengelola.');
        }

        return view('simpanghami.quiz', compact('question', 'type', 'done'));
    }

    public function save(Request $request, string $type, AssessmentPath $path)
    {
        $input = $request->validate(['question' => 'required|integer', 'option' => 'required|integer'],
            ['required' => 'Pilih satu jawaban terlebih dahulu.']);

        return DB::transaction(function () use ($request, $input, $path, $type) {
            $user = User::lockForUpdate()->findOrFail($request->user()->id);
            $state = $path->state($user);
            if ($state['phase'] !== $type) {
                return to_route('mahasiswa.dashboard');
            }
            [$question, $done] = $path->pending($user, $type);
            if (! $question || (int) $input['question'] !== (int) $question->id) {
                return to_route('asesmen.show', $type);
            }
            $option = $question->questionOptions->firstWhere('id', (int) $input['option']);
            abort_unless($option, 422, 'Pilihan tidak sesuai dengan soal.');
            $test = $state[$type] ?? $user->assessmentAttempts()->create(['type' => $type, 'started_at' => now()]);
            $test->assessmentAnswers()->create([
                'question_id' => $question->id, 'question_option_id' => $option->id,
                'is_correct' => $option->is_correct,
            ]);
            if ($done < 9) {
                return to_route('asesmen.show', $type);
            }
            $score = $test->assessmentAnswers()->where('is_correct', true)->count() * 10;
            $test->update(['completed_at' => now(), 'score' => $score]);
            if ($type === 'post') {
                return to_route('asesmen.report');
            }

            return to_route('mahasiswa.dashboard')->with('notice', "Pre-test selesai. Skor awalmu {$score}/100.");
        });
    }

    public function report(Request $request, AssessmentPath $path)
    {
        $user = $request->user();
        $state = $path->state($user);
        if ($state['phase'] !== 'report') {
            return to_route('mahasiswa.dashboard');
        }
        $pre = $state['pre'];
        $post = $state['post'];
        $early = $user->simulationAttempts()->where('started_at', '<', $pre->completed_at)->exists();
        $skills = [];
        foreach (['pre', 'post'] as $type) {
            $answers = $state[$type]->assessmentAnswers()->with('question.competency', 'question.questionOptions', 'questionOption')->orderBy('id')->get();
            foreach ($answers->groupBy('question.competency.name') as $name => $group) {
                $skills[$name][$type] = $group->where('is_correct', true)->count();
            }
            $reviews[$type] = $answers;
        }

        return view('simpanghami.report', compact('pre', 'post', 'skills', 'reviews', 'early'));
    }
}
