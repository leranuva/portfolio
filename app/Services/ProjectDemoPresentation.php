<?php

namespace App\Services;

use App\Models\ProjectDemo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProjectDemoPresentation
{
    public static function launchUrl(?string $url): ?string
    {
        if (! $url || ! filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        $parts = parse_url($url);

        return ($parts['scheme'] ?? null) === 'https' && ! isset($parts['user']) && ! isset($parts['pass'])
            ? $url : null;
    }

    public static function imageMime(?string $path): ?string
    {
        if (! $path || ! preg_match('~^project-demos/[A-Za-z0-9_-]+\.(?:jpe?g|png|webp)$~D', $path)) {
            return null;
        }

        $disk = Storage::disk('local');
        if (! $disk->exists($path)) {
            return null;
        }

        $mime = $disk->mimeType($path);

        return in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true) ? $mime : null;
    }

    public static function imageDimensions(?string $path): ?array
    {
        if (! self::imageMime($path)) {
            return null;
        }

        $size = @getimagesize(Storage::disk('local')->path($path));

        return $size ? ['width' => $size[0], 'height' => $size[1]] : null;
    }

    public static function mediaPath(ProjectDemo $demo, string $slot): ?string
    {
        return $slot === 'cover' ? $demo->cover : ($demo->screenshots[$slot] ?? null);
    }

    public static function previewFile(?ProjectDemo $record, string $file): ?array
    {
        if (! $record || ! ($mime = self::imageMime($file))) {
            return null;
        }

        $slot = $record->cover === $file ? 'cover' : array_search($file, $record->screenshots ?? [], true);

        if ($slot === false) {
            return null;
        }

        return [
            'name' => basename($file),
            'size' => Storage::disk('local')->size($file),
            'type' => $mime,
            'url' => route('admin.demo-preview', [$record, $slot], false),
        ];
    }

    public static function validatePublication(ProjectDemo $demo): void
    {
        $errors = [];
        if (! in_array($demo->type, ProjectDemo::TYPES, true)) {
            $errors['type'] = __('project_demos.invalid_type');
        }

        if ($demo->published_at) {
            if (in_array($demo->type, ['interactive', 'external'], true) && ! self::launchUrl($demo->url)) {
                $errors['url'] = __('project_demos.invalid_url');
            }
            if ($demo->type === 'interactive' && ! $demo->isolated_verified) {
                $errors['isolated_verified'] = __('project_demos.isolation_required');
            }
            if ($demo->type === 'video' && ! (new PortfolioProjectPresentation)->videoEmbed($demo->video_url)) {
                $errors['video_url'] = __('project_demos.invalid_video');
            }
            if ($demo->type === 'gallery' && ! self::imageMime($demo->cover)
                && ! collect($demo->screenshots ?? [])->contains(fn ($path) => self::imageMime($path) !== null)) {
                $errors['screenshots'] = __('project_demos.image_required');
            }
        }

        if ($errors) {
            throw ValidationException::withMessages(collect($errors)->mapWithKeys(fn ($message, $field) => ['data.'.$field => $message])->all());
        }
    }

    public function detail(ProjectDemo $demo): array
    {
        $screenshots = [];
        foreach (array_keys($demo->screenshots ?? []) as $index) {
            if ($image = ProjectDemoMedia::image($demo, (string) $index)) {
                $screenshots[] = $image;
            }
        }

        $cover = ProjectDemoMedia::image($demo, 'cover');

        return [
            'video' => (new PortfolioProjectPresentation)->videoEmbed($demo->video_url),
            'image' => $cover['url'] ?? null,
            'media' => $cover,
            'image_sizes' => ProjectDemoMedia::DETAIL_SIZES,
            'screenshots' => $screenshots,
            'screenshot_sizes' => ProjectDemoMedia::CARD_SIZES,
            'launch' => in_array($demo->type, ['interactive', 'external'], true)
                && ($demo->type !== 'interactive' || $demo->isolated_verified) ? self::launchUrl($demo->url) : null,
            'features' => array_values(array_filter(array_map('trim', preg_split('/\\R/', $demo->features ?? '')))),
        ];
    }
}
