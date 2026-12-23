<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Analitik12Test extends TestCase
{
    use RefreshDatabase;

    public function test_access_and_period_filter(): void
    {
        $url = route('admin.analitik12');
        $this->getJson($url)->assertUnauthorized();
        $this->actingAs(User::factory()->create(['role' => 'mahasiswa']))->get($url)->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        foreach ([0, 7, 30] as $days) {
            $this->get($url.'?hari='.$days)->assertOk()->assertSee('Analitik pembelajaran')
                ->assertViewHas('days', $days);
        }
        $this->getJson($url.'?hari=13')->assertStatus(422);
    }
}
