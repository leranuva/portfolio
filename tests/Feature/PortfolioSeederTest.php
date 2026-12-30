<?php

namespace Tests\Feature;

use App\Models\Counter;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Skill;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use LogicException;
use Tests\TestCase;

class PortfolioSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeder_preserves_existing_content_and_can_be_rerun(): void
    {
        $this->seed(PortfolioSeeder::class);

        $blueDraft = Project::where('slug', 'blue-draft-project')->firstOrFail();
        $this->assertSame('https://bluedraft.cc/', $blueDraft->url);
        $blueDraft->update(['url' => 'https://example.com/editorial']);

        $project = Project::where('slug', 'e-commerce-platform')->firstOrFail();
        $project->update(['description' => 'Edited project', 'published_at' => null]);
        $category = ProjectCategory::where('slug', 'ecommerce')->firstOrFail();
        $category->update(['name' => 'Edited category']);
        $skill = Skill::where('name', 'Semantic HTML5')->firstOrFail();
        $skill->update(['percentage' => 50]);
        $service = Service::where('title', 'Web Development')->firstOrFail();
        $service->update(['description' => 'Edited service']);
        $counter = Counter::where('label', 'Years of experience')->firstOrFail();
        $counter->update(['value' => 10]);
        SiteSetting::set('hero_name', 'Edited name');
        SiteSetting::set('hero_cv_url', null);

        $custom = Project::create([
            'title' => 'Custom project',
            'slug' => 'custom-project',
            'project_category_id' => $category->id,
        ]);

        $tables = ['projects', 'project_categories', 'skills', 'services', 'counters', 'site_settings'];
        $counts = collect($tables)->mapWithKeys(fn (string $table): array => [
            $table => DB::table($table)->count(),
        ]);

        $this->seed(PortfolioSeeder::class);

        foreach ($counts as $table => $count) {
            $this->assertDatabaseCount($table, $count);
        }

        $this->assertSame('https://example.com/editorial', $blueDraft->fresh()->url);
        $this->assertSame('Edited project', $project->fresh()->description);
        $this->assertNull($project->fresh()->published_at);
        $this->assertSame('Edited category', $category->fresh()->name);
        $this->assertSame(50, $skill->fresh()->percentage);
        $this->assertSame('Edited service', $service->fresh()->description);
        $this->assertSame(10, $counter->fresh()->value);
        $this->assertSame('Edited name', SiteSetting::get('hero_name'));
        $this->assertNull(SiteSetting::get('hero_cv_url'));
        $this->assertSame($category->id, $custom->fresh()->project_category_id);
        $this->assertDatabaseEmpty('users');
    }

    public function test_demo_seeder_cannot_run_in_production(): void
    {
        $previousEnvironment = $this->app->environment();
        $this->app->instance('env', 'production');

        try {
            $this->expectException(LogicException::class);

            $this->seed(PortfolioSeeder::class);
        } finally {
            $this->app->instance('env', $previousEnvironment);
            $this->assertDatabaseEmpty('projects');
            $this->assertDatabaseEmpty('skills');
        }
    }
}
