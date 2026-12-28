<?php

namespace Tests\Feature;

use App\Models\Mission;
use App\Models\Question;
use App\Models\User;
use App\Services\AssessmentPath;
use Database\Seeders\SimpanghamiAssessmentSeeder;
use Database\Seeders\SimpanghamiCompetencySeeder;
use Database\Seeders\SimpanghamiMissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SimpanghamiAssessmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_quiz_sequence_ownership_and_scoring(): void
    {
        $this->seed(SimpanghamiCompetencySeeder::class);
        $this->seed(SimpanghamiMissionSeeder::class);
        $this->seed(SimpanghamiAssessmentSeeder::class);
        $this->seed(SimpanghamiAssessmentSeeder::class);
        $this->assertSame(20, Question::count());
        $edited = Question::where('type', 'pre')->firstOrFail();
        $edited->update(['question_text' => $edited->question_text.' (redaksi uji)']);
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $other = User::factory()->create(['role' => 'mahasiswa']);
        $path = app(AssessmentPath::class);
        $this->actingAs($user)->get('/asesmen/post')->assertRedirect('/mahasiswa');
        $this->get('/asesmen/pre')->assertOk();
        [$first] = $path->pending($user, 'pre');
        [$foreign] = $path->pending($user, 'post');
        $this->post('/asesmen/pre', ['question' => $first->id, 'option' => $foreign->questionOptions->first()->id])->assertStatus(422);
        foreach (['pre' => 6, 'post' => 9] as $type => $correct) {
            $url = '/asesmen/'.$type;
            for ($i = 0; $i < 10; $i++) {
                [$question, $done] = $path->pending($user, $type);
                $this->assertSame($i, $done);
                $input = ['question' => $question->id, 'option' => $question->questionOptions->firstWhere('is_correct', $i < $correct)->id, 'score' => 100];
                $this->post($url, $input)->assertRedirect();
                $this->post($url, $input)->assertRedirect();
            }
            $test = $user->assessmentAttempts()->where('type', $type)->sole();
            $this->assertEquals($correct * 10, $test->score);
            $this->assertSame(10, $test->assessmentAnswers()->count());
            if ($type === 'pre') {
                $this->get('/asesmen/post')->assertRedirect('/mahasiswa');
                foreach (Mission::where('is_active', true)->get() as $mission) {
                    $user->simulationAttempts()->create(['mission_id' => $mission->id, 'status' => 'completed', 'completed_at' => now(), 'score' => 75]);
                }
                $this->get('/asesmen/post')->assertOk();
            }
        }
        $this->get('/asesmen/laporan')->assertOk()->assertSee('+30');
        $this->actingAs($other)->get('/asesmen/laporan')->assertRedirect('/mahasiswa');
    }
}
