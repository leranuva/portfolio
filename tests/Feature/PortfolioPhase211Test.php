<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Counter;
use App\Models\SiteSetting;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class PortfolioPhase211Test extends TestCase
{
    use RefreshDatabase;

    public function test_editorial_content_is_visible_without_javascript_and_only_published_articles_appear(): void
    {
        SiteSetting::set('about_text', "Developer profile\nSecond paragraph");
        Counter::create(['label' => 'Projects', 'value' => 12, 'suffix' => '+']);
        Skill::create(['name' => 'Laravel', 'category' => 'Backend']);
        Skill::create(['name' => 'Custom tool', 'category' => 'Custom category']);
        Skill::create(['name' => 'Uncategorised tool']);
        $post = BlogPost::create(['title' => 'Published article', 'excerpt' => 'Article summary', 'published_at' => now()]);
        BlogPost::create(['title' => 'Unpublished article', 'published_at' => null]);
        BlogPost::create(['title' => 'Future article', 'published_at' => now()->addDay()]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Developer profile')
            ->assertSee('12+')
            ->assertSee('Custom category')
            ->assertSee('Uncategorised tool')
            ->assertSee('Published article')
            ->assertSee(route('blog.show', $post->slug))
            ->assertDontSee('Unpublished article')
            ->assertDontSee('Future article')
            ->assertDontSee('x-intersect', false)
            ->assertDontSee('animation-delay', false);

        $this->get(route('blog.show', $post->slug))
            ->assertOk()
            ->assertSee('Published article')
            ->assertSee(route('home').'#blog');
    }

    public function test_editorial_date_is_local_without_changing_publication_instant(): void
    {
        $this->travelTo(Carbon::parse('2026-12-30 04:00:00', 'UTC'));
        $post = BlogPost::create([
            'title' => 'Editorial midnight test',
            'published_at' => '2026-12-30 03:30:00',
        ]);
        $future = BlogPost::create([
            'title' => 'Scheduled article',
            'published_at' => '2026-12-30 05:30:00',
        ]);

        $this->assertSame('2026-12-30 03:30:00', $post->fresh()->published_at->toDateTimeString());

        $this->get('/')->assertOk()
            ->assertSee('datetime="2026-12-29"', false)
            ->assertSee('December 29, 2026')
            ->assertDontSee($future->title);

        $this->get(route('blog.show', $post->slug))->assertOk()
            ->assertSee('datetime="2026-12-29"', false)
            ->assertSee('December 29, 2026');

        $this->get(route('blog.show', $future->slug))->assertNotFound();
    }

    public function test_empty_editorial_sections_and_safe_calendly_link(): void
    {
        $this->get('/')->assertOk()
            ->assertSee(__('portfolio.blog.empty'))
            ->assertSee(__('portfolio.skills.empty'))
            ->assertDontSee('id="calendly"', false);

        SiteSetting::set('calendly_url', 'https://calendly.com/example/consultation');
        $this->get('/')->assertOk()
            ->assertSee('href="https://calendly.com/example/consultation"', false)
            ->assertSee('id="calendly"', false)
            ->assertDontSee('<iframe', false);

        foreach (['https://calendly.com.evil.example/calendar', 'http://calendly.com/example', 'https://user@calendly.com/example'] as $url) {
            SiteSetting::set('calendly_url', $url);
            $this->get('/')->assertOk()->assertDontSee('id="calendly"', false);
        }
    }

    public function test_contact_accessibility_validation_and_success_preserve_submission_contract(): void
    {
        Mail::fake();
        Queue::fake();
        $this->get('/?utm_source=synthetic')->assertOk()
            ->assertSee('autocomplete="name"', false)
            ->assertSee('autocomplete="email"', false)
            ->assertSee('name="utm_source" value="synthetic"', false)
            ->assertSee('name="company_website"', false);

        $this->post('/contact-form', ['name' => ['invalid'], 'email' => 'invalid', 'project_type' => 'Retained project'])
            ->assertRedirect(route('home').'#contact')
            ->assertSessionHasErrors(['name', 'email', 'budget_range', 'urgency']);

        $this->get('/')->assertOk()
            ->assertSee('role="alert"', false)
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('aria-describedby="contact-name-error"', false)
            ->assertSee('id="contact-name-error"', false)
            ->assertSee('value="Retained project"', false);

        $this->post('/contact-form', [
            'name' => 'Synthetic lead',
            'email' => 'lead@example.test',
            'project_type' => 'Custom system',
            'budget_range' => 'medio',
            'urgency' => 'flexible',
        ])->assertSessionHas('contact_success');

        $this->get('/')->assertOk()
            ->assertSee('role="status"', false)
            ->assertSee(__('portfolio.contact.success'))
            ->assertDontSee('id="contact-name"', false);
        $this->assertDatabaseCount('leads', 1);
        Mail::assertNothingOutgoing();
        Queue::assertNothingPushed();
    }
}
