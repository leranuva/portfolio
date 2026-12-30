<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Services\PortfolioProjectPresentation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioProjectDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_known_case_reuses_facts_and_preserves_description_and_links(): void
    {
        $project = Project::create([
            'title' => 'Blue Draft Project',
            'slug' => 'blue-draft-project',
            'description' => "Original project overview.\n\nSecond paragraph <script>alert(1)</script>.",
            'url' => 'https://example.com/project',
            'published_at' => now(),
        ]);

        $this->get(route('projects.show', $project->slug))
            ->assertOk()
            ->assertSeeInOrder(['Back to portfolio', 'Blue Draft Project', 'Project overview', 'Original project overview.', 'Second paragraph', 'Case study', 'Client problem', 'Solution delivered', 'Technologies', 'Laravel 12', 'View live project', 'Discuss a project'])
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('rel="noopener noreferrer"', false)
            ->assertSee('href="'.route('home').'#portfolio"', false)
            ->assertSee('href="'.route('home', ['inquiry' => 'project']).'#contact"', false)
            ->assertDontSee('embedUrl', false);
    }

    public function test_github_profile_is_not_presented_as_a_live_project(): void
    {
        $project = Project::create([
            'title' => 'E-commerce Platform',
            'slug' => 'e-commerce-platform',
            'url' => 'https://github.com/leranuva',
            'published_at' => now(),
        ]);

        $this->get(route('projects.show', $project->slug))
            ->assertOk()
            ->assertSee('In development')
            ->assertSee('View developer GitHub profile')
            ->assertDontSee('View live project');
    }

    public function test_generic_detail_omits_empty_sections_and_untrusted_media_and_links(): void
    {
        $project = Project::create([
            'title' => 'Minimal project',
            'slug' => 'minimal-project',
            'video_url' => 'https://youtube.com.evil.example/watch?v=abcdefghijk',
            'url' => 'javascript:alert(1)',
            'published_at' => now(),
        ]);

        $this->get(route('projects.show', $project->slug))
            ->assertOk()
            ->assertSee('Minimal project')
            ->assertSee('Discuss a project')
            ->assertDontSee('Project overview')
            ->assertDontSee('Case study')
            ->assertDontSee('View live project')
            ->assertDontSee('<iframe', false);
    }

    public function test_video_and_image_render_without_inline_javascript(): void
    {
        $project = Project::create([
            'title' => 'Media project',
            'slug' => 'media-project',
            'description' => 'A real description.',
            'video_url' => 'https://youtu.be/abcdefghijk',
            'image' => 'projects/example.png',
            'published_at' => now(),
        ]);

        $this->get(route('projects.show', $project->slug))
            ->assertOk()
            ->assertSee('src="https://www.youtube-nocookie.com/embed/abcdefghijk"', false)
            ->assertSee('title="Project video — Media project"', false);

        $project->update(['video_url' => 'https://example.com/video']);

        $this->get(route('projects.show', $project->slug))
            ->assertOk()
            ->assertSee('src="'.$project->image_url.'"', false)
            ->assertDontSee('<iframe', false);
    }

    public function test_unpublished_or_future_projects_are_not_accessible(): void
    {
        foreach ([null, now()->addDay()] as $index => $date) {
            $project = Project::create([
                'title' => 'Hidden project '.$index,
                'slug' => 'hidden-project-'.$index,
                'published_at' => $date,
            ]);

            $this->get(route('projects.show', $project->slug))->assertNotFound();
        }
    }

    public function test_summary_preserves_complete_words_and_prefers_complete_sentences(): void
    {
        $sentence = 'A comprehensive application featuring responsive design and interactive functionality.';
        $this->assertSame($sentence, PortfolioProjectPresentation::summary($sentence.' '.str_repeat('More details ', 20)));
        $this->assertSame('A modern platform…', PortfolioProjectPresentation::summary('A modern platform designed for multiple teams.', 22));
        $this->assertSame('Short description.', PortfolioProjectPresentation::summary('  <p>Short description.</p>  '));
        $this->assertSame('', PortfolioProjectPresentation::summary(null));
        $this->assertSame('', PortfolioProjectPresentation::summary(str_repeat('a', 181)));
    }

    public function test_video_allowlist_accepts_only_valid_provider_ids(): void
    {
        $presentation = new PortfolioProjectPresentation;

        $this->assertSame('https://player.vimeo.com/video/12345', $presentation->videoEmbed('https://vimeo.com/12345'));
        $this->assertSame('https://www.youtube-nocookie.com/embed/abcdefghijk', $presentation->videoEmbed('https://www.youtube.com/watch?v=abcdefghijk&other=1'));
        $this->assertNull($presentation->videoEmbed('https://youtube.com/watch?v[]=abcdefghijk'));
        $this->assertNull($presentation->videoEmbed('https://youtu.be/short'));
        $this->assertNull($presentation->videoEmbed('https://youtube.com@evil.example/watch?v=abcdefghijk'));
        $this->assertNull($presentation->videoEmbed('javascript:alert(1)'));
    }
}
