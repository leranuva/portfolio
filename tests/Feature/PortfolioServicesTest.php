<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioServicesTest extends TestCase
{
    use RefreshDatabase;

    public function test_services_present_value_offers_and_native_navigation(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="problem"', false)
            ->assertSee('id="offers"', false)
            ->assertSee('id="services"', false)
            ->assertSeeInOrder([
                'Software built around the way your business works.',
                'Process automation',
                'Custom web systems',
                'Ongoing development',
                'Technical capabilities',
            ])
            ->assertSee('href="#contact"', false)
            ->assertSee('href="#case-studies"', false)
            ->assertDontSee('Most popular')
            ->assertSee('Discuss your technical requirements directly.');
    }

    public function test_capabilities_preserve_database_order_and_escape_content(): void
    {
        Service::create([
            'title' => 'Second capability',
            'description' => '<script>alert(1)</script>',
            'icon' => 'invalid-icon',
            'order' => 2,
        ]);
        Service::create([
            'title' => 'First capability',
            'description' => 'A managed technical service.',
            'order' => 1,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['First capability', 'A managed technical service.', 'Second capability'])
            ->assertSee('<script>alert(1)</script>')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('Discuss your technical requirements directly.');
    }
}
