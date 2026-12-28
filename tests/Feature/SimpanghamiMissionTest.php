<?php

namespace Tests\Feature;

use App\Models\Mission;
use App\Models\User;
use Database\Seeders\SimpanghamiCompetencySeeder;
use Database\Seeders\SimpanghamiMissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SimpanghamiMissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_branch_score_resume_and_access(): void
    {
        $this->seed(SimpanghamiCompetencySeeder::class);
        $this->seed(SimpanghamiMissionSeeder::class);
        $this->seed(SimpanghamiMissionSeeder::class);
        $this->assertSame(1, Mission::where('title', 'Beasiswa Impian')->count());
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $other = User::factory()->create(['role' => 'mahasiswa']);
        $admin = User::factory()->create(['role' => 'admin']);
        $mission = Mission::where('title', 'Beasiswa Impian')->firstOrFail();
        $start = route('misi.start', $mission->id);
        $this->actingAs($admin)->post($start)->assertForbidden();
        $this->actingAs($user)->get('/mahasiswa')->assertOk();
        $this->post($start)->assertRedirect(route('asesmen.show', 'pre'));
        $user->assessmentAttempts()->create(['type' => 'pre', 'score' => 50, 'completed_at' => now()]);
        $this->post($start)->assertRedirect();
        $attempt = $user->simulationAttempts()->sole();
        $url = route('misi.show', $attempt->id);
        $this->post($start)->assertRedirect($url);
        $this->assertSame(1, $user->simulationAttempts()->count());
        $this->actingAs($other)->get($url)->assertNotFound();
        $this->actingAs($user)->get($url)->assertOk();
        foreach ([false, true] as $correct) {
            $node = $attempt->refresh()->currentScenario;
            $choice = $node->choices()->where('is_correct', $correct)->sole();
            $payload = [
                'node' => $node->id, 'choice' => $choice->id,
                'evidence' => $node->evidences()->where('is_correct', true)->sole()->id,
                'confidence' => 5, 'score' => 100,
            ];
            $this->post($url, array_replace($payload, ['confidence' => 6]))->assertSessionHasErrors('confidence');
            $this->actingAs($other)->post($url, $payload)->assertNotFound();
            $this->actingAs($user)->post($url, $payload)->assertRedirect($url);
            $this->post($url, $payload)->assertRedirect($url);
            $this->get($url)->assertOk();
        }
        $this->assertSame(2, $attempt->decisions()->count());
        $this->assertEquals(75, $attempt->refresh()->score);
        $this->assertSame('completed', $attempt->status);
        $this->assertSame(1, $user->recommendations()->where('status', 'pending')->count());
        $this->get('/mahasiswa')->assertOk();
    }
}
