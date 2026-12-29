<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioWorkTest extends TestCase
{
    use RefreshDatabase;

    public function test_work_sections_show_native_links_and_only_published_projects(): void
    {
        $category = ProjectCategory::create(['name' => 'Web App', 'slug' => 'web-app', 'order' => 1]);
        ProjectCategory::create(['name' => 'Empty category', 'slug' => 'empty-category', 'order' => 2]);

        $project = Project::create([
            'title' => 'Blue Draft Project',
            'slug' => 'blue-draft-project',
            'description' => 'A published project.',
            'project_category_id' => $category->id,
            'published_at' => now(),
            'order' => 1,
        ]);

        Project::create([
            'title' => 'Hidden draft',
            'slug' => 'flat-rate-imports-quoting-system',
            'description' => 'Unpublished project.',
            'project_category_id' => $category->id,
            'order' => 2,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSeeInOrder(['Case studies', 'BlueDraft', 'Flat Rate Imports', 'Featured projects'])
            ->assertSee('href="'.route('projects.show', $project->slug).'"', false)
            ->assertSee('data-project-category="'.$category->id.'"', false)
            ->assertSee('aria-pressed="true"', false)
            ->assertSee('aria-controls="project-grid"', false)
            ->assertSee('A published project.')
            ->assertDontSee('Empty category')
            ->assertDontSee('Hidden draft')
            ->assertDontSee('href="'.route('projects.show', 'flat-rate-imports-quoting-system').'"', false)
            ->assertDontSee('window.location.href', false);
    }

    public function test_empty_project_grid_preserves_case_studies_without_dead_links(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('No projects are currently published.')
            ->assertSee('BlueDraft')
            ->assertDontSee('aria-controls="project-grid"', false)
            ->assertDontSee('href="'.route('projects.show', 'blue-draft-project').'"', false);
    }
}
