<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Lead;
use App\Models\LeadEvent;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class PortfolioPhase32Test extends TestCase
{
    use RefreshDatabase;

    public function test_contextual_offer_prefill_is_allowlisted_and_preserves_campaign(): void
    {
        $this->get('/?utm_source=example')->assertOk()
            ->assertSee(route('home', ['inquiry' => 'offer-automation']).'#contact');
        $this->get('/?inquiry=offer-automation')->assertOk()
            ->assertSee('name="inquiry_context" value="offer-automation"', false)
            ->assertSee('value="Process automation"', false)
            ->assertSee('name="utm_source" value="example"', false);
        foreach (['unknown', 'invalid%3Cscript%3E', 'array'] as $value) {
            $this->get('/?inquiry='.$value)->assertOk()->assertDontSee('name="inquiry_context"', false);
        }
        $this->get('/?inquiry[]=offer-web')->assertOk()->assertDontSee('name="inquiry_context"', false);
    }

    public function test_invalid_context_and_corrected_form_preserve_valid_context(): void
    {
        Mail::fake();
        Queue::fake();
        $data = [
            'name' => 'Synthetic inquiry',
            'email' => 'inquiry@example.test',
            'project_type' => 'Custom system',
            'budget_range' => 'medio',
            'urgency' => 'flexible',
            'utm_source' => 'campaign',
        ];
        $this->post('/contact-form', [...$data, 'inquiry_context' => 'unknown'])
            ->assertSessionHasErrors('inquiry_context');
        $this->post('/contact-form', [...$data, 'name' => '', 'inquiry_context' => 'offer-web'])
            ->assertSessionHasErrors('name');
        $this->get('/')->assertOk()->assertSee('name="inquiry_context" value="offer-web"', false)
            ->assertSee('value="Custom system"', false);
    }

    public function test_context_is_recorded_without_affecting_deduplication(): void
    {
        Mail::fake();
        Queue::fake();
        $data = [
            'name' => 'Synthetic inquiry',
            'email' => 'inquiry@example.test',
            'project_type' => 'Custom system',
            'budget_range' => 'medio',
            'urgency' => 'flexible',
            'utm_source' => 'campaign',
        ];
        $this->post('/contact-form', [...$data, 'inquiry_context' => 'offer-web'])->assertSessionHas('contact_success');
        $this->post('/contact-form', [...$data, 'inquiry_context' => 'demo'])->assertSessionHas('contact_success');
        $this->assertDatabaseCount('leads', 1);
        $this->assertDatabaseCount('lead_events', 1);
        $this->assertSame('campaign', Lead::firstOrFail()->utm_source);
        $this->assertSame('offer-web', LeadEvent::firstOrFail()->metadata['inquiry_context']);
        Mail::assertNothingOutgoing();
        Queue::assertNothingPushed();
    }

    public function test_public_demo_and_article_offer_safe_next_steps(): void
    {
        $project = Project::create(['title' => 'Example project', 'published_at' => now()]);
        $demo = $project->demos()->create([
            'title' => 'Public example', 'type' => 'external', 'url' => 'https://example.com',
            'published_at' => now(),
        ]);
        $post = BlogPost::create(['title' => 'Example article', 'published_at' => now()]);
        $this->get(route('demos.show', $demo))->assertOk()
            ->assertSee(__('project_demos.external_notice'))
            ->assertSee(route('home', ['inquiry' => 'demo']).'#contact')
            ->assertSee(route('projects.show', $project->slug))
            ->assertDontSee('<iframe', false);
        $this->get(route('blog.show', $post->slug))->assertOk()
            ->assertSee(route('home', ['inquiry' => 'article']).'#contact')
            ->assertSee(route('lead-magnet.auditoria'));
    }
}
