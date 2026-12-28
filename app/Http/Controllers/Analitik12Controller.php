<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

final class Analitik12Controller extends Controller
{
    public function __invoke(Request $request)
    {
        abort_unless($request->user()?->role === 'admin', 403);
        $request->validate(['hari' => ['sometimes', 'integer', 'in:0,7,30']]);
        $days = (int) $request->query('hari', 0);
        $now = now('Asia/Jakarta');
        $since = $days ? $now->copy()->startOfDay()->subDays($days - 1)->timezone(config('app.timezone')) : null;
        $students = DB::table('users')->where('role', 'mahasiswa')->count();

        $attempts = DB::table('simulation_attempts as a')
            ->join('users as u', 'u.id', '=', 'a.user_id')
            ->where('u.role', 'mahasiswa')->whereNotNull('a.completed_at')
            ->when($since, fn ($q) => $q->where('a.completed_at', '>=', $since));
        $active = (clone $attempts)->distinct()->count('a.user_id');
        $missions = $attempts->join('missions as m', 'm.id', '=', 'a.mission_id')
            ->groupBy('m.id', 'm.title')
            ->selectRaw('m.title, COUNT(*) AS attempts, COUNT(DISTINCT a.user_id) AS participants, AVG(a.score) AS average_score')
            ->orderByRaw('AVG(a.score) IS NULL, AVG(a.score) ASC')->orderBy('m.id')->get();

        $challenge = null;
        if (Schema::hasTable('tantangan_attempts')) {
            $challenge = DB::table('tantangan_attempts as t')
                ->join('users as u', 'u.id', '=', 't.user_id')->where('u.role', 'mahasiswa')
                ->when($since, fn ($q) => $q->where('t.created_at', '>=', $since))
                ->selectRaw('COUNT(*) AS attempts, COUNT(DISTINCT t.user_id) AS participants,
                    AVG(t.initial_correct + t.follow_correct) AS average_score, SUM(t.confident_errors) AS errors')->first();
        }

        $paired = $this->pairedScores($since);

        return response()->view('simpanghami.analitik12',
            compact('days', 'now', 'students', 'active', 'missions', 'challenge', 'paired'))
            ->header('Cache-Control', 'private, no-store');
    }

    private function pairedScores($since): ?object
    {
        $table = 'assessment_attempts';
        if (! Schema::hasTable($table)) {
            return null;
        }
        $cols = Schema::getColumnListing($table);
        $type = array_values(array_intersect(['phase', 'type', 'assessment_type', 'test_type', 'kind', 'stage'], $cols))[0] ?? null;
        $end = array_values(array_intersect(['completed_at', 'finished_at', 'submitted_at'], $cols))[0] ?? null;
        if (! $type || ! $end || array_diff(['user_id', 'score', 'id'], $cols)) {
            return null;
        }
        // Ambil satu percobaan selesai per mahasiswa dan jenis tes.
        $latest = function (array $types) use ($table, $type, $end) {
            return DB::table($table)->whereIn($type, $types)
                ->whereNotNull($end)->whereNotNull('score')
                ->selectRaw('user_id, MAX(id) AS attempt_id')->groupBy('user_id');
        };
        $pre = $latest(['pre', 'pretest', 'pre_test', 'pre-test']);
        $post = $latest(['post', 'posttest', 'post_test', 'post-test']);

        return DB::table('users as u')->where('u.role', 'mahasiswa')
            ->joinSub($pre, 'p', 'p.user_id', '=', 'u.id')
            ->joinSub($post, 'q', 'q.user_id', '=', 'u.id')
            ->join($table.' as a', 'a.id', '=', 'p.attempt_id')
            ->join($table.' as b', 'b.id', '=', 'q.attempt_id')
            ->whereColumn('b.'.$end, '>=', 'a.'.$end)
            ->when($since, fn ($q) => $q->where('b.'.$end, '>=', $since))
            ->selectRaw('COUNT(*) AS n, AVG(a.score) AS pre_score, AVG(b.score) AS post_score,
                AVG(1.0 * b.score - a.score) AS delta, SUM(CASE WHEN b.score > a.score THEN 1 ELSE 0 END) AS improved')
            ->first();
    }
}
