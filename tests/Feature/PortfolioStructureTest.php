<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioStructureTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_prioritizes_work_and_preserves_legacy_section_anchors(): void
    {
        SiteSetting::set('hero_name', 'Example Developer');
        SiteSetting::set('hero_title', 'Full-Stack Developer');

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder([
                'id="home"',
                'id="case-studies"',
                'id="portfolio"',
                'id="problem"',
                'id="offers"',
                'id="services"',
                'id="about"',
                'id="skills"',
                'id="blog"',
                'id="contact"',
            ], false)
            ->assertSee('Full-Stack Developer')
            ->assertSee('Example Developer')
            ->assertSee('href="#main-content"', false)
            ->assertSee('href="#contact"', false)
            ->assertSee('href="#case-studies"', false);
    }

    public function test_navigation_exposes_five_primary_destinations_once(): void
    {
        $response = $this->get('/')->assertOk();
        $html = $response->getContent();

        foreach (config('portfolio.navigation') as $anchor => $label) {
            $this->assertStringContainsString('href="'.route('home').'#'.$anchor.'"', $html);
            $response->assertSee(__('portfolio.navigation.'.$label));
        }

        $this->assertCount(5, config('portfolio.navigation'));
        $this->assertSame(1, substr_count($html, 'id="portfolio-navigation-panel"'));
        $response->assertSee('aria-controls="portfolio-navigation-panel"', false);
    }
}
