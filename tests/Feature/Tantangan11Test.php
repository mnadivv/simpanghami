<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class Tantangan11Test extends TestCase
{
    use RefreshDatabase;

    public function test_results_are_scored_once_and_private(): void
    {
        $url = route('tantangan11.store');
        $answers = [
            ['choice' => 1, 'follow' => 0, 'sure' => true],
            ['choice' => 2, 'follow' => 0, 'sure' => false],
            ['choice' => 1, 'follow' => 1, 'sure' => true],
        ];
        $payload = ['submission' => (string) Str::uuid(), 'answers' => $answers, 'initial_correct' => 3];
        $this->postJson($url, $payload)->assertUnauthorized();
        $a = User::factory()->create(['role' => 'mahasiswa']);
        $b = User::factory()->create(['role' => 'mahasiswa']);
        $this->actingAs($a)->postJson($url, ['answers' => []])->assertStatus(422);
        for ($i = 0; $i < 2; $i++) {
            $this->postJson($url, $payload)->assertOk()->assertJsonCount(1, 'rows')
                ->assertJsonPath('rows.0.initial', 2)->assertJsonPath('rows.0.follow', 2)
                ->assertJsonPath('rows.0.errors', 1);
        }
        $this->actingAs($b)->postJson($url, $payload)->assertOk()->assertJsonCount(1, 'rows');
        $this->assertDatabaseHas('tantangan_attempts', ['user_id' => $b->id, 'submission' => $payload['submission']]);
    }
}
