<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\SimpanghamiCompetencySeeder;
use Database\Seeders\SimpanghamiMissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class Konten13Test extends TestCase
{
    use RefreshDatabase;

    public function test_student_cannot_view_or_write(): void
    {
        $this->getJson(route('konten13.index'))->assertUnauthorized();
        $this->actingAs(User::factory()->create(['role' => 'mahasiswa']));
        $this->get(route('konten13.index'))->assertForbidden();
        $this->post(route('konten13.save', ['misi', 1]))->assertForbidden();
        $this->post(route('konten13.restore', ['misi', 1, 1]))->assertForbidden();
    }

    public function test_admin_can_edit_and_restore_seeded_mission(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->get(route('konten13.index'))->assertOk();
        $this->get(route('konten13.edit', ['users', 1]))->assertNotFound();
        $this->seed(SimpanghamiCompetencySeeder::class);
        $this->seed(SimpanghamiMissionSeeder::class);
        $m = DB::table('missions')->first();
        if (! $m) {
            $this->markTestSkipped('Isi misi contoh di database tes terlebih dahulu.');
        }
        $args = ['misi', $m->id];
        $edit = route('konten13.edit', $args);
        $save = route('konten13.save', $args);
        $view = $this->get($edit)->assertOk();
        $fields = $view->viewData('values');
        $fields['title'] = 'Uji revisi 13';
        $payload = ['fields' => $fields, 'version' => $view->viewData('version'), 'confirm' => 1];
        $bad = $payload;
        $bad['fields']['id'] = 999;
        $this->postJson($save, $bad)->assertStatus(422);
        $this->post($save, $payload)->assertRedirect($edit);
        $this->assertDatabaseHas('missions', ['id' => $m->id, 'title' => $fields['title']]);
        $payload['fields']['title'] = 'Versi usang';
        $this->post($save, $payload)->assertRedirect($edit);
        $this->assertDatabaseHas('missions', ['id' => $m->id, 'title' => $fields['title']]);
        $rev = DB::table('sh_content_revisions')->where('kind', 'misi')->where('record_id', $m->id)->max('id');
        $fresh = $this->get($edit)->assertOk()->viewData('version');
        $this->post(route('konten13.restore', ['misi', $m->id, $rev]), ['version' => $fresh, 'confirm' => 1])->assertRedirect($edit);
        $this->assertDatabaseHas('missions', ['id' => $m->id, 'title' => $m->title]);
    }
}
