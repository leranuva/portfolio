<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioPhase210Test extends TestCase
{
    use RefreshDatabase;

    public function test_responsive_images_are_bounded_and_never_bypass_publication(): void
    {
        Storage::fake('local');
        $cover = UploadedFile::fake()->image('cover.png', 1280, 720)->store('project-demos', 'local');
        $project = Project::create(['title' => 'Public project', 'published_at' => now()]);
        $demo = $project->demos()->create(['title' => 'Responsive demo', 'type' => 'gallery', 'cover' => $cover, 'published_at' => now()]);
        $original = route('demos.media', [$demo, 'cover']);
        $variant = route('demos.media', [$demo, 'cover', 'width' => 480]);
        $this->get(route('demos.index'))->assertOk()->assertSee('srcset="', false)->assertSee($variant.' 480w');
        $this->get(route('demos.show', $demo))->assertOk()->assertSee($variant.' 480w');
        $this->get($original)->assertOk()->assertHeader('Content-Type', 'image/png');
        $response = $this->get($variant)->assertOk()->assertHeader('Content-Type', 'image/webp')->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $bytes = $response->getContent();
        $size = getimagesizefromstring($bytes);
        $this->assertSame([480, 270], array_slice($size, 0, 2));
        $this->assertSame($bytes, $this->get($variant)->assertOk()->getContent());
        $this->get($original.'?width=20000')->assertNotFound();
        $this->get($original.'?width=0480')->assertNotFound();
        $this->get(route('admin.demo-preview', [$demo, 'cover']))->assertForbidden();
        $demo->update(['published_at' => null]);
        $this->get($variant)->assertNotFound();
        $demo->update(['published_at' => now()]);
        $project->update(['published_at' => null]);
        $this->get($variant)->assertNotFound();
    }

    public function test_sitemap_and_demo_metadata_only_expose_published_records(): void
    {
        $project = Project::create(['title' => 'Public project', 'published_at' => now()]);
        $hidden = Project::create(['title' => 'Hidden project']);
        $public = $project->demos()->create(['title' => 'Public demo', 'description' => 'A clear demo summary.', 'type' => 'external', 'url' => 'https://example.com', 'published_at' => now()]);
        $draft = $project->demos()->create(['title' => 'Draft demo', 'type' => 'external']);
        $future = $project->demos()->create(['title' => 'Future demo', 'type' => 'external', 'url' => 'https://example.com', 'published_at' => now()->addDay()]);
        $unlisted = $hidden->demos()->create(['title' => 'Unlisted demo', 'type' => 'external', 'url' => 'https://example.com', 'published_at' => now()]);
        $sitemap = $this->get(route('sitemap'))->assertOk();
        $xml = simplexml_load_string($sitemap->getContent());
        $this->assertNotFalse($xml);
        $urls = array_map('strval', $xml->xpath('//*[local-name()="loc"]'));
        $this->assertContains(route('demos.index'), $urls);
        $this->assertContains(route('demos.show', $public), $urls);
        foreach ([$draft, $future, $unlisted] as $demo) {
            $this->assertNotContains(route('demos.show', $demo), $urls);
        }
        $this->get(route('demos.show', $public).'?utm_source=test')->assertOk()
            ->assertSee('<link rel="canonical" href="'.route('demos.show', $public).'">', false)
            ->assertSee('"@type":"WebPage"', false)
            ->assertSee('A clear demo summary.');
        $this->get(route('demos.index', ['type' => 'external']))->assertOk()->assertSee('content="noindex, follow"', false);
        $this->get(route('demos.index'))->assertOk()->assertSee('"@type":"CollectionPage"', false)->assertDontSee('content="noindex, follow"', false);
        $this->app->instance('env', 'staging');
        $this->get(route('demos.index'))->assertOk()->assertSee('content="noindex, follow"', false);
    }
}
