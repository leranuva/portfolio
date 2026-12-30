<?php

namespace App\Services;

use App\Models\ProjectDemo;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class ProjectDemoMedia
{
    public const WIDTHS = [480, 768, 1200, 1600];

    public const CARD_SIZES = '(max-width: 640px) 92vw, (max-width: 960px) 45vw, 340px';

    public const DETAIL_SIZES = '(max-width: 1152px) 92vw, 1056px';

    public static function image(ProjectDemo $demo, string $slot): ?array
    {
        $path = ProjectDemoPresentation::mediaPath($demo, $slot);
        $dimensions = ProjectDemoPresentation::imageDimensions($path);
        if (! $dimensions) {
            return null;
        }

        $url = route('demos.media', [$demo, $slot]);
        $variants = [];
        if (self::canResize($dimensions) && Storage::disk('local')->size($path) <= 4 * 1024 * 1024) {
            foreach (self::WIDTHS as $width) {
                if ($width < $dimensions['width']) {
                    $variants[] = route('demos.media', [$demo, $slot, 'width' => $width]).' '.$width.'w';
                }
            }
            $variants[] = $url.' '.$dimensions['width'].'w';
        }

        return ['url' => $url, ...$dimensions, 'srcset' => count($variants) > 1 ? implode(', ', $variants) : null];
    }

    public function serve(ProjectDemo $demo, string $slot, mixed $width = null): Response
    {
        $path = ProjectDemoPresentation::mediaPath($demo, $slot);
        $mime = ProjectDemoPresentation::imageMime($path);
        abort_unless($mime, 404);
        abort_unless($width === null || (is_string($width) && in_array($width, array_map('strval', self::WIDTHS), true)), 404);

        $file = Storage::disk('local')->path($path);
        $headers = [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ];
        if ($width !== null && ($size = @getimagesize($file))) {
            $dimensions = ['width' => $size[0], 'height' => $size[1]];
            if ((int) $width < $size[0] && self::canResize($dimensions) && filesize($file) <= 4 * 1024 * 1024) {
                $variant = $this->variant($file, (int) $width, $dimensions);
                if ($variant !== null) {
                    $headers['Content-Type'] = 'image/webp';

                    return response($variant, 200, $headers);
                }
            }
        }

        return response()->file($file, $headers);
    }

    private static function canResize(array $dimensions): bool
    {
        return function_exists('imagewebp') && $dimensions['width'] * $dimensions['height'] <= 8_000_000;
    }

    private function variant(string $file, int $width, array $dimensions): ?string
    {
        // Bounded private cache: a fixed key per source path and allowlisted width.
        // A content fingerprint invalidates replacements without serving stale bytes.
        $key = 'demo-webp-v1-'.hash('sha256', $file.'|'.$width);
        $fingerprint = hash_file('sha256', $file);
        $cache = Cache::store('file');
        $cached = $cache->get($key);
        if (is_array($cached) && ($cached['hash'] ?? null) === $fingerprint && is_string($cached['bytes'] ?? null)) {
            return $cached['bytes'];
        }

        $contents = file_get_contents($file);
        if ($contents === false) {
            return null;
        }
        $source = @imagecreatefromstring($contents);
        if (! $source) {
            return null;
        }
        $height = max(1, (int) round($dimensions['height'] * $width / $dimensions['width']));
        $target = imagecreatetruecolor($width, $height);
        if (! $target) {
            return null;
        }
        imagealphablending($target, false);
        imagesavealpha($target, true);
        imagecopyresampled($target, $source, 0, 0, 0, 0, $width, $height, $dimensions['width'], $dimensions['height']);
        ob_start();
        $success = imagewebp($target, null, 82);
        $bytes = ob_get_clean();
        if (! $success || ! is_string($bytes) || $bytes === '') {
            return null;
        }
        $cache->put($key, ['hash' => $fingerprint, 'bytes' => $bytes], now()->addDay());

        return $bytes;
    }
}
