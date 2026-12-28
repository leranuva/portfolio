<?php

namespace Tests\Unit;

use App\Helpers\MarkdownHelper;
use Tests\TestCase;

class MarkdownHelperTest extends TestCase
{
    public function test_raw_html_and_unsafe_links_are_not_rendered(): void
    {
        $html = MarkdownHelper::toHtml(
            '<script>alert(1)</script>'."\n\n".
            '<img src="x" onerror="alert(1)">'."\n\n".
            '[Unsafe](javascript:alert%281%29)'
        );

        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('onerror=', $html);
        $this->assertStringNotContainsString('href="javascript:', strtolower($html));
    }

    public function test_normal_markdown_and_storage_images_still_render(): void
    {
        $html = MarkdownHelper::toHtml(
            '**Bold** and [Website](https://example.com)'."\n\n".
            '![Screenshot](/storage/projects/example.png)'
        );

        $this->assertStringContainsString('<strong>Bold</strong>', $html);
        $this->assertStringContainsString('href="https://example.com"', $html);
        $this->assertStringContainsString('src="'.asset('storage/projects/example.png').'"', $html);
    }
}
