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

    public function test_navigation_exposes_seven_primary_destinations_in_order_on_home_and_gallery(): void
    {
        $expected = [
            route('home').'#case-studies' => 'Work',
            route('home').'#portfolio' => 'Projects',
            route('demos.index') => 'Demos',
            route('home').'#offers' => 'Services',
            route('home').'#about' => 'About',
            route('home').'#blog' => 'Insights',
            route('home').'#contact' => 'Contact',
        ];

        foreach (['/', route('demos.index')] as $url) {
            $response = $this->get($url)->assertOk();
            $html = $response->getContent();
            $document = new \DOMDocument;
            @$document->loadHTML($html, LIBXML_NONET);
            $xpath = new \DOMXPath($document);
            $links = $xpath->query('//*[@id="portfolio-navigation-panel"]//ul/li/a');
            $actual = [];
            foreach ($links as $link) {
                $actual[$link->getAttribute('href')] = trim($link->textContent);
            }

            $this->assertCount(7, $links);
            $this->assertSame($expected, $actual);
            $this->assertSame(1, substr_count($html, 'id="portfolio-navigation-panel"'));
            $response->assertSee('aria-controls="portfolio-navigation-panel"', false);
        }
    }
}
