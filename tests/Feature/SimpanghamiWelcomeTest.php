<?php

namespace Tests\Feature;

use Tests\TestCase;

class SimpanghamiWelcomeTest extends TestCase
{
    public function test_three_simulations_are_combined_into_one_card(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('data-play="mix"', false)
            ->assertSee('01 &nbsp; SIMULASI CERITA', false)
            ->assertSee('Pilih Keputusanmu', false)
            ->assertSee('Baca situasinya, pilih langkahmu', false)
            ->assertSee('02 &nbsp; GAME DETEKTIF', false)
            ->assertSee('Coba Jadi Detektif', false)
            ->assertSee('Coba sekarang', false)
            ->assertDontSee('Coba Cerita', false)
            ->assertDontSee('Tantangan Acak', false)
            ->assertDontSee('Tantangan Baru', false)
            ->assertDontSee('Beasiswa, magang, atau pesan kampus', false)
            ->assertDontSee('Simulasi yang muncul pilihan acak', false)
            ->assertDontSee('01–03', false)
            ->assertDontSee('04 &nbsp; GAME DETEKTIF', false);
    }

    public function test_single_coba_simulasi_button_scrolls_to_simulation_section(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('href="#misi"', false)
            ->assertSee('Coba simulasi', false)
            ->assertDontSee('data-play="0"', false)
            ->assertDontSee('Klik aku untuk mulai!', false);
    }

    public function test_hero_has_no_game_simulasi_button(): void
    {
        $html = $this->get('/')->getContent();
        preg_match('/<div class="actions">(.*?)<\/div>/s', $html, $m);

        $this->assertArrayHasKey(1, $m);
        $this->assertStringNotContainsString('Game Simulasi', $m[1]);
    }

    public function test_first_visit_guided_tour_is_rendered(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertStringContainsString('id="tour"', $html);
        $this->assertStringContainsString('class="tour-root"', $html);
        $this->assertStringContainsString('data-tour="hero-cta"', $html);
        $this->assertStringContainsString('data-tour="story-card"', $html);
        $this->assertStringContainsString('data-tour="detective-card"', $html);
        $this->assertStringContainsString('data-tour-next', $html);
        $this->assertStringContainsString('data-tour-skip-text', $html);
        $this->assertStringContainsString('data-tour-skip data-tour-skip-text', $html);
        $this->assertStringContainsString('simpanghami/tour.js', $html);
        $this->assertStringContainsString('simpanghami/tour.css', $html);
        $this->assertStringNotContainsString('id="intro-dialog"', $html);
    }
}
