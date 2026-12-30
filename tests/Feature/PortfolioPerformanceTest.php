<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Vite;
use Tests\TestCase;

class PortfolioPerformanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_layout_preloads_the_local_primary_font_without_external_font_requests(): void
    {
        $font = Vite::asset('node_modules/@fontsource-variable/plus-jakarta-sans/files/plus-jakarta-sans-latin-wght-normal.woff2');

        foreach (['/', '/demos', '/recursos/auditoria'] as $path) {
            $this->get($path)->assertOk()
                ->assertSee('href="'.$font.'" as="font" type="font/woff2" crossorigin', false)
                ->assertDontSee('fonts.bunny.net', false);
        }

        $manifest = json_decode(file_get_contents(public_path('build/manifest.json')), true, flags: JSON_THROW_ON_ERROR);
        $css = file_get_contents(public_path('build/'.$manifest['resources/css/app.css']['file']));
        $this->assertStringContainsString('font-display:optional', $css);
        $this->assertStringNotContainsString('fonts.bunny.net', $css);
    }
}
