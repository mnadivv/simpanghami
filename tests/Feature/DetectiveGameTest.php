<?php

namespace Tests\Feature;

use App\Models\DetectiveCase;
use App\Models\DetectiveAttempt;
use App\Models\DetectiveSource;
use App\Models\User;
use Database\Seeders\DetectiveGameSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DetectiveGameTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DetectiveGameSeeder::class);
    }

    public function test_game_page_loads_with_seven_cases(): void
    {
        $this->get(route('game-simulasi'))
            ->assertOk()
            ->assertSee('Game Simulasi Digital')
            ->assertDontSee('Meja Detektif')
            ->assertSee('Banjir Rektorat');
    }

    public function test_correct_answer_scores_full_and_is_saved_for_signed_in_user(): void
    {
        $user = User::factory()->create();
        $case = DetectiveCase::where('slug', 'banjir-rektorat')->firstOrFail();

        $response = $this->actingAs($user)->post(route('game-simulasi.result', $case), [
            'verdict' => 'hoax',
            'finding' => '2021',
        ]);

        $response->assertOk()
            ->assertJson([
                'ok' => true,
                'score' => 100,
                'verdict_correct' => true,
                'finding_correct' => true,
                'saved' => true,
            ]);

        $this->assertDatabaseHas('detective_attempts', [
            'user_id' => $user->id,
            'detective_case_id' => $case->id,
            'verdict' => 'hoax',
            'score' => 100,
        ]);
    }

    public function test_partial_answer_scores_fifty(): void
    {
        $user = User::factory()->create();
        $case = DetectiveCase::where('slug', 'banjir-rektorat')->firstOrFail();

        $response = $this->actingAs($user)->post(route('game-simulasi.result', $case), [
            'verdict' => 'hoax',
            'finding' => '2022',
        ]);

        $response->assertOk()
            ->assertJsonPath('score', 50)
            ->assertJsonPath('verdict_correct', true)
            ->assertJsonPath('finding_correct', false);
    }

    public function test_wrong_verdict_scores_fifty(): void
    {
        $user = User::factory()->create();
        $case = DetectiveCase::where('slug', 'banjir-rektorat')->firstOrFail();

        $response = $this->actingAs($user)->post(route('game-simulasi.result', $case), [
            'verdict' => 'fact',
            'finding' => '2021',
        ]);

        $response->assertOk()
            ->assertJsonPath('score', 50)
            ->assertJsonPath('verdict_correct', false)
            ->assertJsonPath('finding_correct', true);
    }

    public function test_guest_can_play_without_saving(): void
    {
        $case = DetectiveCase::where('slug', 'donor-darah')->firstOrFail();

        $response = $this->post(route('game-simulasi.result', $case), [
            'verdict' => 'fact',
            'finding' => '29 Desember 2026',
        ]);

        $response->assertOk()
            ->assertJsonPath('score', 100)
            ->assertJsonPath('saved', false);
    }

    public function test_finding_must_be_one_of_the_choices(): void
    {
        $user = User::factory()->create();
        $case = DetectiveCase::where('slug', 'banjir-rektorat')->firstOrFail();

        $response = $this->actingAs($user)->postJson(route('game-simulasi.result', $case), [
            'verdict' => 'hoax',
            'finding' => 'tahun 2021',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('finding');
    }

    public function test_seeder_has_seven_complete_cases(): void
    {
        $this->assertSame(7, DetectiveCase::where('is_active', true)->count());
        $this->assertSame(7, DetectiveCase::whereHas('chat')->count());
        $this->assertSame(7, DetectiveCase::whereHas('tools')->count());
        $this->assertGreaterThan(7, DetectiveSource::count());

        $cases = DetectiveCase::where('is_active', true)->get();
        $cases->each(function ($case) {
            $this->assertCount(4, $case->finding_options);
            foreach ($case->finding_options as $option) {
                $this->assertArrayHasKey('value', $option);
                $this->assertArrayHasKey('label', $option);
            }
        });
    }

    public function test_top_sequence_has_game_before_demo(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $response = $this->actingAs($user)->get('/mahasiswa');
        $response->assertOk();
        $html = $response->getContent();

        preg_match('/<div class="actions sh-header-actions">(.*?)<\/div>/s', $html, $matches);
        $this->assertNotEmpty($matches, 'Header actions tidak ditemukan.');

        $header = $matches[1];
        $this->assertStringContainsString('Game Simulasi', $header);
        $this->assertStringContainsString('Demo simulasi', $header);
        $this->assertLessThan(strpos($header, 'Demo simulasi'), strpos($header, 'Game Simulasi'));

        $this->assertStringContainsString('sh-mobile-context', $html);
        $this->assertStringContainsString('Ringkasan', $html);
        $this->assertStringContainsString('Misi belajar', $html);
        $this->assertStringContainsString('Riwayat', $html);
    }

    public function test_footer_has_game_simulation_section(): void
    {
        $response = $this->get(route('game-simulasi'));
        $response->assertOk();
        $response->assertSee('Coba jadi detektif hoaks');
        $response->assertSee('Mainkan Game Simulasi');
        $response->assertSee(route('game-simulasi'));
    }
}