<?php

namespace Tests\Feature;

use App\Models\Competency;
use App\Models\DetectiveCase;
use App\Models\Mission;
use App\Models\User;
use Database\Seeders\SimpanghamiCompetencySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSoalTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_and_student_cannot_open_create_page(): void
    {
        $this->get(route('admin.soal.create'))->assertRedirect(route('login'));

        $student = User::factory()->create(['role' => 'mahasiswa']);
        $this->actingAs($student)->get(route('admin.soal.create'))->assertForbidden();
        $this->actingAs($student)->post(route('admin.soal.store'))->assertForbidden();
    }

    public function test_admin_create_page_renders_both_content_types(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.soal.create', ['jenis' => 'misi']))
            ->assertOk()
            ->assertSee('Kuis cerita')
            ->assertSee('Langkah 1')
            ->assertSee('Akhir cerita');

        $this->actingAs($admin)->get(route('admin.soal.create', ['jenis' => 'detektif']))
            ->assertOk()
            ->assertSee('Game detektif')
            ->assertSee('Pola temuan')
            ->assertSee('Tambah balasan');
    }

    public function test_admin_rejects_invalid_finding_regex(): void
    {
        $admin = $this->admin();
        $payload = $this->detectivePayload();
        $payload['finding_pattern'] = '[unclosed';

        $this->actingAs($admin)->get(route('admin.soal.create', ['jenis' => 'detektif']))->assertOk();
        $this->actingAs($admin)->post(route('admin.soal.store'), $payload)
            ->assertRedirect(route('admin.soal.create', ['jenis' => 'detektif']))
            ->assertSessionHasErrors('finding_pattern');

        $this->assertDatabaseCount('detective_cases', 0);
    }

    public function test_admin_rejects_invalid_source_regex(): void
    {
        $admin = $this->admin();
        $payload = $this->detectivePayload();
        $payload['sources'][0]['pattern'] = '[';

        $this->actingAs($admin)->get(route('admin.soal.create', ['jenis' => 'detektif']))->assertOk();
        $this->actingAs($admin)->post(route('admin.soal.store'), $payload)
            ->assertRedirect(route('admin.soal.create', ['jenis' => 'detektif']))
            ->assertSessionHasErrors('sources.0.pattern');

        $this->assertDatabaseCount('detective_cases', 0);
    }

    public function test_admin_can_create_playable_mission(): void
    {
        $this->seed(SimpanghamiCompetencySeeder::class);
        $competency = Competency::firstOrFail();

        $response = $this->actingAs($this->admin())->post(route('admin.soal.store'), $this->missionPayload($competency->id));

        $mission = Mission::where('title', 'Uji Misi Baru')->firstOrFail();
        $this->assertTrue($mission->is_active);
        $this->assertSame($competency->id, $mission->competency_id);
        $this->assertSame(4, $mission->scenarios()->count());
        $this->assertSame(1, $mission->scenarios()->where('is_start', true)->count());
        $this->assertSame(1, $mission->scenarios()->where('is_end', true)->count());

        $start = $mission->scenarios()->where('is_start', true)->firstOrFail();
        $this->assertSame(2, $start->choices()->count());
        $this->assertSame(2, $start->evidences()->count());
        $this->assertSame(1, $start->choices()->where('is_correct', true)->count());
        $this->assertSame(1, $start->evidences()->where('is_correct', true)->count());

        $correct = $start->choices()->where('is_correct', true)->firstOrFail();
        $wrong = $start->choices()->where('is_correct', false)->firstOrFail();
        $this->assertSame('Langkah 2', $correct->nextScenario->title);
        $this->assertSame('Langkah 3', $wrong->nextScenario->title);

        $end = $mission->scenarios()->where('is_end', true)->firstOrFail();
        $this->assertSame(0, $end->choices()->count());
        $this->assertSame(0, $end->evidences()->count());

        $user = User::factory()->create(['role' => 'mahasiswa']);
        $user->assessmentAttempts()->create(['type' => 'pre', 'score' => 100, 'completed_at' => now()]);

        $this->actingAs($user)->post(route('misi.start', $mission))->assertRedirect();
        $attempt = $user->simulationAttempts()->sole();
        $page = $this->actingAs($user)->get(route('misi.show', $attempt));
        $page->assertOk()->assertSee('Langkah 1');

        $node = $attempt->fresh()->currentScenario;
        $this->post(route('misi.answer', $attempt), [
            'node' => $node->id,
            'choice' => $node->choices()->where('is_correct', true)->firstOrFail()->id,
            'evidence' => $node->evidences()->where('is_correct', true)->firstOrFail()->id,
            'confidence' => 4,
        ])->assertRedirect();

        $node = $attempt->fresh()->currentScenario;
        $this->assertSame('Langkah 2', $node->title);
        $this->post(route('misi.answer', $attempt), [
            'node' => $node->id,
            'choice' => $node->choices()->where('is_correct', true)->firstOrFail()->id,
            'evidence' => $node->evidences()->where('is_correct', true)->firstOrFail()->id,
            'confidence' => 5,
        ])->assertRedirect();

        $attempt->refresh();
        $this->assertSame('completed', $attempt->status);
        $this->assertEquals(100, (float) $attempt->score);
        $this->assertSame(2, $attempt->decisions()->count());
    }

    public function test_admin_can_create_detective_case(): void
    {
        $payload = $this->detectivePayload();

        $response = $this->actingAs($this->admin())->post(route('admin.soal.store'), $payload);
        $response->assertRedirect(route('admin.soal.create'));
        $response->assertSessionHas('admin_soal_created');

        $case = DetectiveCase::where('slug', 'dokumen-palsu')->firstOrFail();
        $this->assertSame('hoax', $case->correct_verdict);
        $this->assertTrue($case->is_active);
        $this->assertSame('^DOK-2026$', $case->finding_pattern);
        $this->assertCount(2, $case->finding_options);
        $this->assertSame(1, $case->sources()->count());
        $this->assertSame(1, $case->tools()->count());
        $this->assertSame(2, $case->tools()->first()->options()->count());
        $this->assertSame(1, $case->chat()->count());
        $this->assertSame(2, $case->chat->replies()->count());

        $this->getJson(route('game-simulasi.data'))
            ->assertOk()
            ->assertJsonPath('cases.0.id', $case->id)
            ->assertJsonPath('cases.0.finding_options.0.value', 'DOK-2026');

        $user = User::factory()->create();
        $this->actingAs($user)->post(route('game-simulasi.result', $case), [
            'verdict' => 'hoax',
            'finding' => 'DOK-2026',
        ])->assertOk()->assertJson([
            'score' => 100,
            'verdict_correct' => true,
            'finding_correct' => true,
            'saved' => true,
        ]);
        $this->assertDatabaseHas('detective_attempts', [
            'user_id' => $user->id,
            'detective_case_id' => $case->id,
            'score' => 100,
        ]);
    }

    public function test_detective_pattern_must_match_exactly_one_finding_option(): void
    {
        $payload = $this->detectivePayload();
        $payload['finding_pattern'] = '^DOK';

        $this->actingAs($this->admin())->post(route('admin.soal.store'), $payload)
            ->assertSessionHasErrors('finding_pattern');

        $this->assertSame(0, DetectiveCase::count());
    }

    public function test_mission_structure_validation_rejects_wrong_branches(): void
    {
        $this->seed(SimpanghamiCompetencySeeder::class);
        $payload = $this->missionPayload(Competency::firstOrFail()->id);
        $payload['steps'][1]['actions'][0]['target'] = 'next';

        $this->actingAs($this->admin())->post(route('admin.soal.store'), $payload)
            ->assertSessionHasErrors('steps.1.actions');

        $this->assertSame(0, Mission::where('title', 'Uji Misi Baru')->count());
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function missionPayload(int $competencyId): array
    {
        return [
            'jenis' => 'misi',
            'title' => 'Uji Misi Baru',
            'description' => 'Deskripsi misi uji.',
            'difficulty' => 'mudah',
            'competency_id' => $competencyId,
            'is_active' => 1,
            'steps' => [
                [
                    'title' => 'Langkah 1',
                    'content' => 'Isi langkah 1.',
                    'why' => 'Pembahasan langkah 1.',
                    'actions' => [
                        ['text' => 'Tindakan benar', 'correct' => 1, 'target' => 'next', 'feedback' => 'Tindakan tepat.'],
                        ['text' => 'Tindakan salah', 'correct' => 0, 'target' => 'retry', 'feedback' => 'Perlu ditinjau.'],
                    ],
                    'evidences' => [
                        ['text' => 'Bukti benar', 'correct' => 1],
                        ['text' => 'Bukti salah', 'correct' => 0],
                    ],
                ],
                [
                    'title' => 'Langkah 2',
                    'content' => 'Isi langkah 2.',
                    'why' => 'Pembahasan langkah 2.',
                    'actions' => [
                        ['text' => 'Tindakan benar akhir', 'correct' => 1, 'target' => 'end', 'feedback' => 'Tindakan tepat.'],
                        ['text' => 'Tindakan salah akhir', 'correct' => 0, 'target' => 'end', 'feedback' => 'Perlu ditinjau.'],
                    ],
                    'evidences' => [
                        ['text' => 'Bukti benar akhir', 'correct' => 1],
                        ['text' => 'Bukti salah akhir', 'correct' => 0],
                    ],
                ],
                [
                    'title' => 'Langkah 3',
                    'content' => 'Isi langkah 3.',
                    'why' => 'Pembahasan langkah 3.',
                    'actions' => [
                        ['text' => 'Tindakan benar koreksi', 'correct' => 1, 'target' => 'end', 'feedback' => 'Tindakan tepat.'],
                        ['text' => 'Tindakan salah koreksi', 'correct' => 0, 'target' => 'end', 'feedback' => 'Perlu ditinjau.'],
                    ],
                    'evidences' => [
                        ['text' => 'Bukti benar koreksi', 'correct' => 1],
                        ['text' => 'Bukti salah koreksi', 'correct' => 0],
                    ],
                ],
            ],
            'ending' => ['title' => 'Akhir', 'content' => 'Cerita selesai.'],
        ];
    }

    private function detectivePayload(): array
    {
        return [
            'jenis' => 'detektif',
            'title' => 'Dokumen Palsu',
            'slug' => '',
            'message' => 'Kabar dokumen palsu beredar.',
            'image' => 'detective/berita.svg',
            'correct_verdict' => 'hoax',
            'question' => 'Nomor dokumen yang benar?',
            'finding_pattern' => '^DOK-2026$',
            'explanation' => 'Dokumen resmi memakai nomor DOK-2026.',
            'is_active' => 1,
            'sort_order' => '',
            'finding_options' => [
                ['value' => 'DOK-2026', 'label' => 'Dokumen resmi DOK-2026'],
                ['value' => 'DOK-2025', 'label' => 'Dokumen lama DOK-2025'],
            ],
            'sources' => [
                ['title' => 'Arsip', 'pattern' => 'dokumen|arsip', 'body' => 'Dokumen resmi nomor DOK-2026.'],
            ],
            'tool' => ['name' => 'Cek dokumen', 'prompt' => 'Ketik nomor dokumen', 'input_type' => 'text'],
            'tool_options' => [
                ['pattern' => 'DOK-2026', 'result' => 'Dokumen resmi.', 'fallback' => 0],
                ['pattern' => '.', 'result' => 'Dokumen tidak ditemukan.', 'fallback' => 1],
            ],
            'chat' => ['contact' => 'Petugas'],
            'chat_replies' => [
                ['pattern' => 'dokumen|nomor', 'answer' => 'Nomor resmi DOK-2026.', 'fallback' => 0],
                ['pattern' => '.', 'answer' => 'Maaf, maksudnya?', 'fallback' => 1],
            ],
        ];
    }
}
