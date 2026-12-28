<?php

namespace Tests\Feature;

use App\Models\DetectiveCase;
use App\Models\DetectiveSource;
use App\Models\User;
use Database\Seeders\DetectiveGameSeeder;
use Database\Seeders\SimpanghamiCompetencySeeder;
use Database\Seeders\SimpanghamiMissionSeeder;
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
        $user = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($user)->get(route('game-simulasi'))
            ->assertOk()
            ->assertSee('Game Detektif')
            ->assertDontSee('Meja Detektif')
            ->assertSee('Banjir Rektorat');
    }

    public function test_guest_is_redirected_to_login_from_game_page(): void
    {
        $this->get(route('game-simulasi'))
            ->assertRedirect(route('login', ['redirect' => '/game-simulasi']));
    }

    public function test_guest_data_endpoint_returns_empty_state(): void
    {
        $response = $this->getJson(route('game-simulasi.data'));

        $response->assertOk()
            ->assertJsonCount(7, 'cases')
            ->assertJsonPath('authenticated', false)
            ->assertJsonPath('scores', [])
            ->assertJsonPath('completed', []);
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

        $this->assertDatabaseMissing('detective_attempts', [
            'detective_case_id' => $case->id,
        ]);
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

    public function test_header_game_button_is_removed(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $response = $this->actingAs($user)->get('/mahasiswa');
        $response->assertOk();
        $html = $response->getContent();

        preg_match('/<div class="actions sh-header-actions">(.*?)<\/div>/s', $html, $matches);
        $this->assertNotEmpty($matches, 'Header actions tidak ditemukan.');

        $header = $matches[1];
        $this->assertStringContainsString('Demo simulasi', $header);
        $this->assertStringNotContainsString('Game Detektif', $header);

        $this->assertStringContainsString('sh-mobile-context', $html);
        $this->assertStringContainsString('Ringkasan', $html);
        $this->assertStringContainsString('Misi belajar', $html);
        $this->assertStringContainsString('Riwayat', $html);
    }

    public function test_footer_game_section_is_hidden_on_game_page(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $response = $this->actingAs($user)->get(route('game-simulasi'));
        $response->assertOk();
        $response->assertDontSee('Coba jadi detektif hoaks');
        $response->assertDontSee('Mainkan Game Detektif');
    }

    public function test_game_page_header_has_return_instead_of_game_link(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $this->actingAs($user)->get(route('game-simulasi'))
            ->assertOk()
            ->assertSee('sh-back-context', false)
            ->assertSee('Kembali', false);
    }

    public function test_footer_game_banner_is_hidden_for_guests(): void
    {
        $response = $this->get('/');
        $response->assertOk();
        $response->assertDontSee('Coba jadi detektif hoaks');
        $response->assertDontSee('Mainkan Game Detektif');
    }

    public function test_site_footer_game_banner_is_hidden_for_logged_in_users(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $response = $this->actingAs($user)->get('/mahasiswa');
        $response->assertOk();
        $response->assertSee('sh-site-footer', false);
        $response->assertDontSee('Coba jadi detektif hoaks');
        $response->assertDontSee('Mainkan Game Detektif');
    }

    public function test_detective_attempt_appears_in_student_history(): void
    {
        $this->seed(SimpanghamiCompetencySeeder::class);
        $this->seed(SimpanghamiMissionSeeder::class);

        $user = User::factory()->create(['role' => 'mahasiswa']);
        $case = DetectiveCase::where('slug', 'banjir-rektorat')->firstOrFail();

        $this->actingAs($user)->post(route('game-simulasi.result', $case), [
            'verdict' => 'hoax',
            'finding' => '2021',
        ])->assertOk();

        $response = $this->actingAs($user)->get('/mahasiswa');
        $response->assertOk();
        $response->assertSee('Banjir Rektorat');
        $response->assertSee('Game Detektif');
    }

    public function test_homepage_has_detective_game_card(): void
    {
        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('Coba Jadi Detektif');
        $response->assertSee('GAME DETEKTIF');
        $response->assertSee('data-detective-game', false);
        $response->assertSee('id="detective-dialog"', false);
        $response->assertSee('detective/detective.css', false);
        $response->assertDontSee('class="card card-game" href', false);
    }

    public function test_guest_login_prompt_after_answer_redirects_to_login_with_return(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $this->actingAs($user)->get('/mahasiswa')->assertOk();

        $response = $this->get('/');
        $response->assertOk();
        $this->assertStringContainsString('Game Detektif', $response->getContent());
        $this->assertStringNotContainsString('login-prompt', $response->getContent(), 'Prompt login hanya muncul setelah menjawab, bukan saat halaman dimuat.');
    }

    public function test_detective_game_data_endpoint_returns_cases(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $response = $this->actingAs($user)->getJson(route('game-simulasi.data'));

        $response->assertOk()
            ->assertJsonCount(7, 'cases')
            ->assertJsonPath('authenticated', true)
            ->assertJsonPath('scores', [])
            ->assertJsonPath('completed', [])
            ->assertJsonStructure([
                'cases' => [
                    '*' => ['id', 'title', 'sources', 'tools', 'chat', 'finding_options', 'correct_verdict'],
                ],
                'scores',
                'completed',
                'authenticated',
                'login_url',
            ]);

        $cases = $response->json('cases');
        $this->assertCount(7, $cases);
        foreach ($cases as $case) {
            $this->assertNotEmpty($case['tools'], "Kasus {$case['title']} harus punya alat.");
            $this->assertNotNull($case['chat'], "Kasus {$case['title']} harus punya chat.");
        }
    }
}
