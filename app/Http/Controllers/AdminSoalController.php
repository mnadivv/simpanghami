<?php

namespace App\Http\Controllers;

use App\Models\Competency;
use App\Models\DetectiveCase;
use App\Models\Mission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminSoalController extends Controller
{
    private const IMAGES = [
        'detective/banjir.svg' => 'Banjir',
        'detective/berita.svg' => 'Berita',
        'detective/chat.svg' => 'Chat',
        'detective/portal.svg' => 'Portal',
        'detective/poster.svg' => 'Poster',
        'detective/surat.svg' => 'Surat',
        'detective/surel.svg' => 'Surel',
    ];

    public function create(Request $request)
    {
        $this->admin($request);

        $jenis = old('jenis', $request->query('jenis', 'misi'));
        if (! in_array($jenis, ['misi', 'detektif'], true)) {
            $jenis = 'misi';
        }

        return response()->view('simpanghami.admin-soal', [
            'jenis' => $jenis,
            'competencies' => Competency::orderBy('name')->get(),
            'images' => self::IMAGES,
            'maxSort' => (int) DetectiveCase::max('sort_order'),
            'steps' => $this->stepsForForm(),
            'findingOptions' => $this->rowsForForm('finding_options', 2),
            'sources' => $this->rowsForForm('sources', 1),
            'toolOptions' => $this->rowsForForm('tool_options', 2, true),
            'chatReplies' => $this->rowsForForm('chat_replies', 2, true),
        ])->header('Cache-Control', 'private, no-store');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->admin($request);

        if ($request->input('jenis') === 'detektif') {
            $case = $this->createDetective($request);

            return redirect()->route('admin.soal.create')
                ->with('admin_soal_created', [
                    'type' => 'detektif',
                    'title' => $case->title,
                    'url' => route('game-simulasi'),
                ]);
        }

        $mission = $this->createMission($request);

        return redirect()->route('admin.soal.create')
            ->with('admin_soal_created', [
                'type' => 'misi',
                'title' => $mission->title,
                'url' => route('konten13.index', ['jenis' => 'misi', 'q' => $mission->title]),
            ]);
    }

    private function createMission(Request $request): Mission
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:1000'],
            'difficulty' => ['required', 'in:mudah,sedang,sulit'],
            'competency_id' => ['required', 'integer', 'exists:competencies,id'],
            'is_active' => ['sometimes', 'boolean'],
            'steps' => ['required', 'array', 'size:3'],
            'steps.*.title' => ['required', 'string', 'max:120'],
            'steps.*.content' => ['required', 'string', 'max:5000'],
            'steps.*.why' => ['required', 'string', 'max:2000'],
            'steps.*.actions' => ['required', 'array', 'size:2'],
            'steps.*.actions.*.text' => ['required', 'string', 'max:500'],
            'steps.*.actions.*.correct' => ['required', 'boolean'],
            'steps.*.actions.*.target' => ['required', 'in:next,retry,end'],
            'steps.*.actions.*.feedback' => ['required', 'string', 'max:500'],
            'steps.*.evidences' => ['required', 'array', 'size:2'],
            'steps.*.evidences.*.text' => ['required', 'string', 'max:500'],
            'steps.*.evidences.*.correct' => ['required', 'boolean'],
            'ending.title' => ['required', 'string', 'max:120'],
            'ending.content' => ['required', 'string', 'max:5000'],
        ], [
            'required' => 'Lengkapi bagian ini.',
            'size' => 'Jumlah item tidak sesuai. Pastikan ada 2 tindakan dan 2 bukti untuk setiap langkah.',
            'boolean' => 'Nilai benar/salah tidak valid.',
            'exists' => 'Pilih kompetensi yang tersedia.',
        ]);

        $steps = $data['steps'];
        foreach ($steps as $index => $step) {
            $correctActions = collect($step['actions'])->where('correct', true)->count();
            $correctEvidences = collect($step['evidences'])->where('correct', true)->count();
            if ($correctActions !== 1 || $correctEvidences !== 1) {
                throw ValidationException::withMessages([
                    "steps.$index.actions" => 'Setiap langkah butuh tepat satu tindakan benar dan satu bukti benar.',
                ]);
            }
        }

        $first = collect($steps[0]['actions']);
        if ($first->where('correct', true)->first()['target'] !== 'next'
            || $first->where('correct', false)->first()['target'] !== 'retry') {
            throw ValidationException::withMessages([
                'steps.0.actions' => 'Pada langkah pertama, tindakan benar harus menuju langkah 2 dan tindakan salah menuju langkah 3.',
            ]);
        }
        foreach ([1, 2] as $index) {
            if (collect($steps[$index]['actions'])->where('target', 'end')->count() !== 2) {
                throw ValidationException::withMessages([
                    "steps.$index.actions" => 'Tindakan pada langkah ini harus menuju akhir cerita.',
                ]);
            }
        }

        $active = $request->boolean('is_active');

        return DB::transaction(function () use ($data, $active) {
            $mission = Mission::create([
                'competency_id' => $data['competency_id'],
                'title' => $data['title'],
                'description' => $data['description'],
                'difficulty' => $data['difficulty'],
                'is_active' => $active,
            ]);

            $end = $mission->scenarios()->create([
                'competency_id' => $data['competency_id'],
                'title' => $data['ending']['title'],
                'content' => $data['ending']['content'],
                'is_start' => false,
                'is_end' => true,
            ]);

            $scenarios = [];
            foreach ($data['steps'] as $index => $step) {
                $scenarios[$index] = $mission->scenarios()->create([
                    'competency_id' => $data['competency_id'],
                    'title' => $step['title'],
                    'content' => $step['content'],
                    'is_start' => $index === 0,
                    'is_end' => false,
                ]);
            }

            foreach ($data['steps'] as $index => $step) {
                $scenario = $scenarios[$index];
                foreach ($step['actions'] as $action) {
                    $nextId = match ($action['target']) {
                        'next' => $scenarios[1]->id,
                        'retry' => $scenarios[2]->id,
                        'end' => $end->id,
                    };
                    $scenario->choices()->create([
                        'next_scenario_id' => $nextId,
                        'choice_text' => $action['text'],
                        'is_correct' => (bool) $action['correct'],
                        'consequence' => $action['feedback'],
                        'explanation' => $step['why'],
                    ]);
                }
                foreach ($step['evidences'] as $evidence) {
                    $scenario->evidences()->create([
                        'evidence_text' => $evidence['text'],
                        'is_correct' => (bool) $evidence['correct'],
                        'explanation' => $step['why'],
                    ]);
                }
            }

            return $mission;
        });
    }

    private function createDetective(Request $request): DetectiveCase
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:120', 'alpha_dash'],
            'message' => ['required', 'string', 'max:2000'],
            'image' => ['required', 'string', 'max:200'],
            'correct_verdict' => ['required', 'in:fact,hoax'],
            'question' => ['required', 'string', 'max:500'],
            'finding_pattern' => ['required', 'string', 'max:500'],
            'explanation' => ['required', 'string', 'max:2000'],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'finding_options' => ['required', 'array', 'min:2', 'max:4'],
            'finding_options.*.value' => ['required', 'string', 'max:200'],
            'finding_options.*.label' => ['required', 'string', 'max:200'],
            'sources' => ['required', 'array', 'min:1', 'max:3'],
            'sources.*.title' => ['required', 'string', 'max:200'],
            'sources.*.pattern' => ['required', 'string', 'max:500'],
            'sources.*.body' => ['required', 'string', 'max:2000'],
            'tool' => ['required', 'array'],
            'tool.name' => ['required', 'string', 'max:120'],
            'tool.prompt' => ['required', 'string', 'max:200'],
            'tool.input_type' => ['required', 'in:text,date'],
            'tool_options' => ['required', 'array', 'min:2', 'max:3'],
            'tool_options.*.pattern' => ['required', 'string', 'max:500'],
            'tool_options.*.result' => ['required', 'string', 'max:1000'],
            'tool_options.*.fallback' => ['sometimes', 'boolean'],
            'chat' => ['required', 'array'],
            'chat.contact' => ['required', 'string', 'max:120'],
            'chat_replies' => ['required', 'array', 'min:2', 'max:3'],
            'chat_replies.*.pattern' => ['required', 'string', 'max:500'],
            'chat_replies.*.answer' => ['required', 'string', 'max:1000'],
            'chat_replies.*.fallback' => ['sometimes', 'boolean'],
        ], [
            'required' => 'Lengkapi bagian ini.',
            'max' => 'Isian terlalu panjang.',
            'alpha_dash' => 'Slug hanya boleh huruf, angka, tanda hubung, dan garis bawah.',
            'min' => 'Tambah lebih banyak item.',
            'max' => 'Terlalu banyak item.',
            'in' => 'Pilih nilai yang tersedia.',
        ]);

        $values = array_map(fn ($option) => trim((string) $option['value']), $data['finding_options']);
        $data['finding_options'] = array_map(fn ($option) => [
            'value' => trim((string) $option['value']),
            'label' => trim((string) $option['label']),
        ], $data['finding_options']);
        if (count(array_unique($values)) !== count($values)) {
            throw ValidationException::withMessages([
                'finding_options' => 'Nilai temuan tidak boleh duplikat.',
            ]);
        }

        $this->ensureRegex($data['finding_pattern'], 'finding_pattern', 'temuan', true);
        $matches = 0;
        foreach ($data['finding_options'] as $option) {
            if (@preg_match($this->regexPattern($data['finding_pattern'], true), $option['value']) === 1) {
                $matches++;
            }
        }
        if ($matches !== 1) {
            throw ValidationException::withMessages([
                'finding_pattern' => 'Tepat satu opsi temuan harus cocok dengan pola ini.',
            ]);
        }

        foreach ($data['sources'] as $index => $source) {
            $this->ensureRegex($source['pattern'], "sources.$index.pattern", 'sumber');
        }
        foreach ($data['tool_options'] as $index => $option) {
            $this->ensureRegex($option['pattern'], "tool_options.$index.pattern", 'alat');
        }
        foreach ($data['chat_replies'] as $index => $reply) {
            $this->ensureRegex($reply['pattern'], "chat_replies.$index.pattern", 'chat');
        }

        $toolFallbacks = array_map(fn ($option) => (bool) ($option['fallback'] ?? false), $data['tool_options']);
        if (! end($toolFallbacks) || ! in_array(false, $toolFallbacks, true)) {
            throw ValidationException::withMessages([
                'tool_options' => 'Tambahkan opsi alat: yang terakhir ditandai Fallback dan ada juga opsi biasa.',
            ]);
        }
        $chatFallbacks = array_map(fn ($reply) => (bool) ($reply['fallback'] ?? false), $data['chat_replies']);
        if (! end($chatFallbacks) || ! in_array(false, $chatFallbacks, true)) {
            throw ValidationException::withMessages([
                'chat_replies' => 'Tambahkan balasan chat: yang terakhir ditandai Fallback dan ada juga balasan biasa.',
            ]);
        }

        $slug = trim((string) $request->input('slug'));
        $slug = $slug === '' ? Str::slug($data['title']) : Str::slug($slug);
        if ($slug === '') {
            $slug = 'kasus';
        }
        $base = $slug;
        $suffix = 2;
        while (DetectiveCase::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        $sort = $request->input('sort_order');
        $sort = $sort === null || $sort === '' ? (int) DetectiveCase::max('sort_order') + 1 : (int) $sort;

        return DB::transaction(function () use ($data, $slug, $sort, $request) {
            $case = DetectiveCase::create([
                'slug' => $slug,
                'title' => $data['title'],
                'message' => $data['message'],
                'image' => $data['image'],
                'correct_verdict' => $data['correct_verdict'],
                'finding_pattern' => $data['finding_pattern'],
                'finding_options' => array_values($data['finding_options']),
                'question' => $data['question'],
                'explanation' => $data['explanation'],
                'is_active' => $request->boolean('is_active'),
                'sort_order' => $sort,
            ]);

            foreach ($data['sources'] as $index => $source) {
                $case->sources()->create([
                    'match_pattern' => $source['pattern'],
                    'title' => $source['title'],
                    'body' => $source['body'],
                    'sort_order' => $index,
                ]);
            }

            $tool = $case->tools()->create([
                'name' => $data['tool']['name'],
                'prompt' => $data['tool']['prompt'],
                'input_type' => $data['tool']['input_type'],
                'sort_order' => 0,
            ]);
            foreach ($data['tool_options'] as $index => $option) {
                $tool->options()->create([
                    'match_pattern' => $option['pattern'],
                    'result' => $option['result'],
                    'is_fallback' => (bool) ($option['fallback'] ?? false),
                    'sort_order' => $index,
                ]);
            }

            $chat = $case->chat()->create(['contact' => $data['chat']['contact']]);
            foreach ($data['chat_replies'] as $index => $reply) {
                $chat->replies()->create([
                    'match_pattern' => $reply['pattern'],
                    'answer' => $reply['answer'],
                    'is_fallback' => (bool) ($reply['fallback'] ?? false),
                    'sort_order' => $index,
                ]);
            }

            return $case;
        });
    }

    private function ensureRegex(string $pattern, string $key, string $label, bool $ignoreCase = false): void
    {
        if (@preg_match($this->regexPattern($pattern, $ignoreCase), '') === false) {
            throw ValidationException::withMessages([
                $key => "Pola {$label} bukan regex valid.",
            ]);
        }
    }

    private function regexPattern(string $pattern, bool $ignoreCase = false): string
    {
        return '~'.str_replace('~', '\~', $pattern).'~'.($ignoreCase ? 'i' : '');
    }

    private function stepsForForm(): array
    {
        $old = old('steps');
        $steps = [];

        for ($index = 0; $index < 3; $index++) {
            $step = is_array($old[$index] ?? null) ? $old[$index] : [];
            $actions = [];
            for ($actionIndex = 0; $actionIndex < 2; $actionIndex++) {
                $action = is_array($step['actions'][$actionIndex] ?? null) ? $step['actions'][$actionIndex] : [];
                $actions[] = [
                    'text' => (string) ($action['text'] ?? ''),
                    'correct' => (string) ($action['correct'] ?? 0),
                    'target' => (string) ($action['target'] ?? ($index === 0 ? ($actionIndex === 0 ? 'next' : 'retry') : 'end')),
                    'feedback' => (string) ($action['feedback'] ?? ''),
                ];
            }

            $evidences = [];
            for ($evidenceIndex = 0; $evidenceIndex < 2; $evidenceIndex++) {
                $evidence = is_array($step['evidences'][$evidenceIndex] ?? null) ? $step['evidences'][$evidenceIndex] : [];
                $evidences[] = [
                    'text' => (string) ($evidence['text'] ?? ''),
                    'correct' => (string) ($evidence['correct'] ?? 0),
                ];
            }

            $steps[] = [
                'title' => (string) ($step['title'] ?? ''),
                'content' => (string) ($step['content'] ?? ''),
                'why' => (string) ($step['why'] ?? ''),
                'actions' => $actions,
                'evidences' => $evidences,
            ];
        }

        return $steps;
    }

    private function rowsForForm(string $key, int $min, bool $lastFallback = false): array
    {
        $old = old($key);
        $rows = is_array($old) && $old !== [] ? array_values($old) : [];

        $defaults = match ($key) {
            'finding_options' => ['value' => '', 'label' => ''],
            'sources' => ['title' => '', 'pattern' => '', 'body' => ''],
            'tool_options' => ['pattern' => '', 'result' => '', 'fallback' => 0],
            'chat_replies' => ['pattern' => '', 'answer' => '', 'fallback' => 0],
            default => [],
        };

        while (count($rows) < $min) {
            $rows[] = $defaults;
        }
        foreach ($rows as $index => $row) {
            $rows[$index] = array_merge($defaults, is_array($row) ? $row : []);
        }
        if ($lastFallback) {
            foreach ($rows as $index => $row) {
                $rows[$index]['fallback'] = $index === count($rows) - 1 ? 1 : 0;
            }
        }

        return $rows;
    }

    private function admin(Request $request): void
    {
        abort_unless($request->user()?->role === 'admin', 403);
    }
}
