<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PortfolioLeadMagnetDeliveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_download_requires_a_successful_submission_in_the_session(): void
    {
        $this->get(route('lead-magnet.download'))->assertForbidden();

        Livewire::test('lead-magnet-form', ['resourceSlug' => 'auditoria'])
            ->call('submit')
            ->assertHasErrors('email');

        $this->get(route('lead-magnet.download'))->assertForbidden();

        Livewire::test('lead-magnet-form', ['resourceSlug' => 'auditoria'])
            ->set('email', 'checklist@example.test')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSee('Download checklist (CSV)');

        $this->assertDatabaseHas('leads', ['email' => 'checklist@example.test', 'source' => 'lead_magnet']);
        $this->get(route('lead-magnet.download'))
            ->assertOk()
            ->assertDownload('automation-audit-checklist.csv')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        $this->assertStringContainsString('Document exceptions', file_get_contents(resource_path('downloads/automation-audit-checklist.csv')));
    }

    public function test_resource_is_discoverable_and_unsupported_slugs_are_rejected(): void
    {
        $this->get(route('home'))->assertSee(route('lead-magnet.auditoria'));
        $this->get(route('lead-magnet.auditoria'))->assertOk()->assertSee('Download it immediately');
        Livewire::test('lead-magnet-form', ['resourceSlug' => 'unknown'])->assertStatus(404);
    }
}
