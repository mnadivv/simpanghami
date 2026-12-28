<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

final class Konten13Controller extends Controller
{
    private const LOG = 'sh_content_revisions';

    private const TYPES = [
        'misi' => ['missions', 'Misi', 'title description summary'],
        'skenario' => ['scenarios', 'Skenario', 'title narrative story description content scenario_text body prompt situation context text'],
        'pilihan' => ['choices', 'Pilihan misi', 'label choice_text text description feedback consequence explanation'],
        'bukti' => ['evidences', 'Bukti', 'title label description content evidence_text text'],
        'soal' => ['questions', 'Soal', 'question_text question prompt text body content explanation rationale'],
        'opsi' => ['question_options', 'Opsi jawaban', 'option_text text label content explanation'],
    ];

    private function admin(Request $request): void
    {
        abort_unless($request->user()?->role === 'admin', 403);
    }

    private function meta(string $kind): array
    {
        abort_unless(isset(self::TYPES[$kind]), 404);
        [$table, $label, $allowed] = self::TYPES[$kind];
        $columns = Schema::hasTable($table) ? array_column(Schema::getColumns($table), null, 'name') : [];
        $limits = [];
        foreach (explode(' ', $allowed) as $field) {
            $col = $columns[$field] ?? null;
            if (! $col || ! in_array(strtolower($col['type_name']), ['varchar', 'char', 'text', 'longtext', 'mediumtext', 'tinytext', 'character varying'], true) || ! empty($col['generation'])) {
                continue;
            }
            $limits[$field] = preg_match('/\((\d+)\)/', $col['type'], $matches)
                ? min(12000, (int) $matches[1]) : ($col['type_name'] === 'tinytext' ? 60 : 12000);
        }
        $context = array_values(array_intersect(['mission_id', 'scenario_id', 'question_id', 'competency_id', 'phase', 'type', 'difficulty', 'is_active'], array_keys($columns)));

        return compact('table', 'label', 'limits', 'context') + ['timestamp' => isset($columns['updated_at'])];
    }

    private function snapshot(object $item, array $meta): array
    {
        $values = [];
        foreach ($meta['limits'] as $key => $limit) {
            $values[$key] = $item->$key;
        }

        return $values;
    }

    private function version(array $values): string
    {
        return hash('sha256', json_encode($values, JSON_THROW_ON_ERROR));
    }

    public function index(Request $request)
    {
        $this->admin($request);
        $request->validate(['jenis' => 'sometimes|required|string|max:32', 'q' => 'nullable|string|max:100']);
        $kind = $request->query('jenis', 'misi');
        $query = trim((string) $request->query('q', ''));
        $meta = $this->meta($kind);
        $rows = null;
        if ($meta['limits']) {
            $rows = DB::table($meta['table'])->when($query !== '', function ($builder) use ($meta, $query) {
                $builder->where(function ($sub) use ($meta, $query) {
                    foreach ($meta['limits'] as $key => $_) {
                        $sub->orWhere($key, 'like', '%'.$query.'%');
                    }
                    if (ctype_digit($query)) {
                        $sub->orWhere('id', (int) $query);
                    }
                });
            })->orderBy('id')->simplePaginate(12)->withQueryString();
        }

        return response()->view('simpanghami.konten13', compact('meta', 'kind', 'query', 'rows') + [
            'types' => self::TYPES, 'ready' => Schema::hasTable(self::LOG),
        ])->header('Cache-Control', 'private, no-store');
    }

    public function edit(Request $request, string $kind, int $id)
    {
        $this->admin($request);
        $meta = $this->meta($kind);
        abort_unless($meta['limits'], 404);
        $item = DB::table($meta['table'])->find($id);
        abort_unless($item, 404);
        $values = $this->snapshot($item, $meta);
        $version = $this->version($values);
        $ready = Schema::hasTable(self::LOG);
        $revisions = $ready ? DB::table(self::LOG)->where(['kind' => $kind, 'record_id' => $id])
            ->latest('id')->limit(5)->get() : collect();

        return response()->view('simpanghami.konten13', compact('kind', 'meta', 'item', 'values', 'version', 'ready', 'revisions'))
            ->header('Cache-Control', 'private, no-store');
    }

    public function save(Request $request, string $kind, int $id)
    {
        return $this->write($request, $kind, $id, null);
    }

    public function restore(Request $request, string $kind, int $id, int $revision)
    {
        return $this->write($request, $kind, $id, $revision);
    }

    private function write(Request $request, string $kind, int $id, ?int $revision)
    {
        $this->admin($request);
        $meta = $this->meta($kind);
        abort_unless($meta['limits'], 404);
        abort_unless(Schema::hasTable(self::LOG), 503, 'Jalankan migrasi Tahap 13.');
        $request->validate(['version' => 'required|string|size:64', 'confirm' => 'accepted']);
        $notice = DB::transaction(function () use ($request, $kind, $id, $meta, $revision) {
            $row = DB::table($meta['table'])->where('id', $id)->lockForUpdate()->first();
            abort_unless($row, 404);
            $before = $this->snapshot($row, $meta);
            if ($request->input('version') !== $this->version($before)) {
                return 'Belum disimpan. Konten berubah sejak halaman dibuka. Tinjau versi terbaru di bawah.';
            }
            $after = $before;
            if ($revision !== null) {
                $log = DB::table(self::LOG)->where(['id' => $revision, 'kind' => $kind, 'record_id' => $id])->first();
                abort_unless($log, 404);
                $after = json_decode($log->before_json, true, 512, JSON_THROW_ON_ERROR);
                abort_unless(array_keys($before) === array_keys($after), 409, 'Struktur kolom telah berubah.');
            } else {
                $rules = ['fields' => 'required|array:'.implode(',', array_keys($before))];
                foreach ($meta['limits'] as $key => $limit) {
                    $rules['fields.'.$key] = ['present', 'nullable', 'string', 'max:'.$limit];
                }
                $fields = $request->validate($rules)['fields'];
                foreach ($fields as $key => $value) {
                    if ($value === null || trim($value) === '') {
                        if (trim((string) $before[$key]) !== '') {
                            throw ValidationException::withMessages(['fields.'.$key => 'Teks yang sudah terisi tidak boleh dikosongkan.']);
                        }

                        continue;
                    }
                    if (str_replace("\r\n", "\n", $value) !== str_replace("\r\n", "\n", (string) $before[$key])) {
                        if (strip_tags($value) !== $value) {
                            throw ValidationException::withMessages(['fields.'.$key => 'Gunakan teks biasa tanpa HTML.']);
                        }
                        $after[$key] = $value;
                    }
                }
            }
            if ($before === $after) {
                return 'Tidak ada perubahan.';
            }
            DB::table(self::LOG)->insert([
                'kind' => $kind, 'record_id' => $id, 'editor_id' => $request->user()->getKey(),
                'before_json' => json_encode($before, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'after_json' => json_encode($after, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'created_at' => now(),
            ]);
            if ($meta['timestamp']) {
                $after['updated_at'] = now();
            }
            DB::table($meta['table'])->where('id', $id)->update($after);

            return $revision === null ? 'Konten berhasil disimpan.' : 'Versi sebelumnya berhasil dipulihkan.';
        });

        return redirect()->route('konten13.edit', [$kind, $id])->with('konten13', $notice);
    }
}
