<?php

namespace Tests\Feature;

use App\Filament\Resources\ProjectDemos\Pages\CreateProjectDemo;
use App\Filament\Resources\ProjectDemos\Pages\EditProjectDemo;
use App\Filament\Resources\ProjectDemos\ProjectDemoResource;
use App\Models\Project;
use App\Models\ProjectDemo;
use App\Models\User;
use App\Services\ProjectDemoPresentation;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class ProjectDemoTest extends TestCase
{
    use RefreshDatabase;

    private function project(): Project
    {
        return Project::create(['title' => 'Test project', 'published_at' => now()]);
    }

    public function test_gallery_filters_featured_and_project_links(): void
    {
        $project = $this->project();
        $video = $project->demos()->create([
            'title' => 'Published walkthrough', 'type' => 'video', 'video_url' => 'https://youtu.be/abcdefghijk',
            'published_at' => now(), 'featured' => true,
        ]);
        $project->demos()->create(['title' => 'Hidden draft', 'type' => 'video']);
        $project->demos()->create([
            'title' => 'Public site', 'type' => 'external', 'url' => 'https://example.com', 'published_at' => now(),
        ]);

        $this->get(route('demos.index'))->assertOk()->assertSee('Published walkthrough')->assertSee('Public site')->assertDontSee('Hidden draft');
        $this->get(route('demos.index', ['type' => 'video']))->assertOk()->assertSee('Published walkthrough')->assertDontSee('Public site');
        $this->get(route('demos.show', $video))->assertOk()->assertSee('https://www.youtube-nocookie.com/embed/abcdefghijk');
        $this->get(route('projects.show', $project->slug))->assertOk()->assertSee('Published walkthrough');
        $this->get(route('home'))->assertOk()->assertSee('Published walkthrough')->assertDontSee('Hidden draft');
    }

    public function test_media_is_private_until_both_records_are_published(): void
    {
        Storage::fake('local');
        $path = UploadedFile::fake()->image('cover.png')->store('project-demos', 'local');
        $project = $this->project();
        $demo = $project->demos()->create(['title' => 'Gallery', 'type' => 'gallery', 'cover' => $path]);
        $this->get(route('demos.show', $demo))->assertNotFound();
        $this->get(route('demos.media', [$demo, 'cover']))->assertNotFound();

        $demo->update(['published_at' => now()->addDay()]);
        $this->get(route('demos.media', [$demo, 'cover']))->assertNotFound();
        $demo->update(['published_at' => now()]);
        $this->get(route('demos.media', [$demo, 'cover']))->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->get(route('demos.media', [$demo, '0']))->assertNotFound();

        $project->update(['published_at' => null]);
        $this->get(route('demos.show', $demo))->assertNotFound();
        $this->get(route('demos.media', [$demo, 'cover']))->assertNotFound();
        $this->get(route('demos.index'))->assertDontSee('Gallery');
    }

    public function test_private_preview_requires_admin_and_a_media_slot_on_the_record(): void
    {
        Storage::fake('local');
        $cover = UploadedFile::fake()->image('cover.png', 640, 360)->store('project-demos', 'local');
        $shot = UploadedFile::fake()->image('screen.png', 300, 600)->store('project-demos', 'local');
        $other = UploadedFile::fake()->image('other.png')->store('project-demos', 'local');
        $demo = $this->project()->demos()->create([
            'title' => 'Draft preview', 'type' => 'gallery', 'cover' => $cover, 'screenshots' => [$shot],
        ]);
        $coverUrl = route('admin.demo-preview', [$demo, 'cover']);
        $screenUrl = route('admin.demo-preview', [$demo, '0']);

        $this->get($coverUrl)->assertForbidden();
        $user = User::factory()->create();
        $this->actingAs($user)->get($coverUrl)->assertForbidden();
        config(['auth.admin_emails' => [strtolower($user->email)]]);

        $this->get($coverUrl)->assertOk()->assertHeader('Content-Type', 'image/png')->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->get($screenUrl)->assertOk();
        $this->get(route('admin.demo-preview', [$demo, '1']))->assertNotFound();
        $this->get(route('demos.media', [$demo, 'cover']))->assertNotFound();

        $metadata = ProjectDemoPresentation::previewFile($demo, $shot);
        $this->assertSame(route('admin.demo-preview', [$demo, '0'], false), $metadata['url']);
        $this->assertSame('image/png', $metadata['type']);
        $this->assertSame(Storage::disk('local')->size($shot), $metadata['size']);
        $this->assertNull(ProjectDemoPresentation::previewFile($demo, $other));
        $this->assertNull(ProjectDemoPresentation::previewFile(null, $cover));
    }

    public function test_demo_images_reserve_space_and_catalogue_uses_h2(): void
    {
        Storage::fake('local');
        $cover = UploadedFile::fake()->image('cover.png', 640, 360)->store('project-demos', 'local');
        $shot = UploadedFile::fake()->image('screen.png', 300, 600)->store('project-demos', 'local');
        $project = $this->project();
        $demo = $project->demos()->create([
            'title' => 'Real image shape', 'type' => 'external', 'url' => 'https://example.com',
            'cover' => $cover, 'screenshots' => [$shot], 'published_at' => now(), 'featured' => true,
        ]);

        $this->get(route('demos.index'))->assertOk()
            ->assertSee('<h2 class="portfolio-work-card__title">Real image shape</h2>', false)
            ->assertSee('width="640" height="360"', false)
            ->assertSee('fetchpriority="high"', false);
        $this->get(route('projects.show', $project->slug))->assertOk()
            ->assertSee('<h3 class="portfolio-work-card__title">Real image shape</h3>', false);
        $this->get(route('demos.show', $demo))->assertOk()
            ->assertSeeInOrder(['Open application', route('demos.media', [$demo, 'cover'])])
            ->assertSee('width="640" height="360"', false)
            ->assertSee('width="300" height="600"', false);
    }

    public function test_interactive_publication_requires_https_and_attestation(): void
    {
        $project = $this->project();
        $demo = $project->demos()->create(['title' => 'Interactive test', 'type' => 'interactive', 'url' => 'http://example.com']);
        try {
            $demo->update(['published_at' => now()]);
            $this->fail('Invalid publication was accepted.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('data.url', $exception->errors());
            $this->assertArrayHasKey('data.isolated_verified', $exception->errors());
        }
        $demo->update(['url' => 'https://example.com', 'isolated_verified' => true]);
        $this->get(route('demos.show', $demo))->assertOk()->assertSee('rel="noopener noreferrer"', false);
    }

    public function test_filament_demos_use_existing_admin_allowlist(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get(ProjectDemoResource::getUrl('index', panel: 'admin'))->assertForbidden();
        config(['auth.admin_emails' => [strtolower($user->email)]]);
        $this->get(ProjectDemoResource::getUrl('index', panel: 'admin'))->assertOk();
        $this->get(ProjectDemoResource::getUrl('create', panel: 'admin'))->assertOk();
    }

    public function test_filament_can_create_and_publish_a_demo(): void
    {
        $user = User::factory()->create();
        config(['auth.admin_emails' => [strtolower($user->email)]]);
        $this->actingAs($user);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $project = $this->project();

        Livewire::test(CreateProjectDemo::class)
            ->fillForm([
                'project_id' => $project->id,
                'title' => 'Admin-created demo',
                'type' => 'interactive',
                'url' => 'https://example.com',
            ])->call('create')->assertHasNoFormErrors();

        $demo = ProjectDemo::where('title', 'Admin-created demo')->firstOrFail();
        $this->get(route('demos.show', $demo))->assertNotFound();

        Livewire::test(EditProjectDemo::class, ['record' => $demo->getRouteKey()])
            ->fillForm(['isolated_verified' => true, 'published_at' => now()->format('Y-m-d H:i:s')])
            ->call('save')->assertHasNoFormErrors();

        $this->get(route('demos.show', $demo))->assertOk();
    }
}
