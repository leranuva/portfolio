<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Support\Str;

class PortfolioProjectPresentation
{
    public static function summary(?string $description, int $limit = 180): string
    {
        $text = Str::squish(strip_tags($description ?? ''));

        if (mb_strlen($text) <= $limit) {
            return $text;
        }

        // Prefer complete sentences, but never split a word.
        $sentences = preg_split('/(?<=[.!?])\s+/u', $text);
        $summary = '';

        foreach ($sentences as $sentence) {
            $candidate = trim($summary.' '.$sentence);

            if (mb_strlen($candidate) > $limit) {
                break;
            }

            $summary = $candidate;
        }

        if (mb_strlen($summary) >= min(75, $limit)) {
            return $summary;
        }

        $words = preg_split('/\s+/u', $text);
        $summary = '';

        foreach ($words as $word) {
            $candidate = trim($summary.' '.$word);

            if (mb_strlen($candidate) >= $limit) {
                break;
            }

            $summary = $candidate;
        }

        return $summary === '' ? '' : rtrim($summary, ',;:').'…';
    }

    public function detail(Project $project): array
    {
        $description = trim($project->description ?? '');
        $case = __('portfolio.case_studies.items.'.$project->slug);

        $url = $this->httpUrl($project->url);

        return [
            'paragraphs' => $description === '' ? [] : preg_split('/\R\s*\R/u', $description),
            'summary' => self::summary($description, 160),
            'case' => is_array($case) ? $case : null,
            'video' => $this->videoEmbed($project->video_url),
            'image' => $project->image_url,
            'media' => ['url' => $project->image_url],
            'liveUrl' => $url,
            'linkLabel' => $this->linkLabel($url),
            'availability' => $project->slug === 'e-commerce-platform' ? __('portfolio.projects.in_development') : null,
        ];
    }

    private function linkLabel(?string $url): string
    {
        $host = strtolower((string) parse_url($url ?? '', PHP_URL_HOST));

        if (in_array($host, ['github.com', 'www.github.com'], true)) {
            $segments = explode('/', trim((string) parse_url($url, PHP_URL_PATH), '/'));

            return __('portfolio.projects.'.(count($segments) === 1 ? 'github_profile' : 'github_link'));
        }

        return __('portfolio.projects.live');
    }

    private function httpUrl(?string $url): ?string
    {
        if (! $url || ! filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        $parts = parse_url($url);

        return in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)
            && ! isset($parts['user']) && ! isset($parts['pass']) ? $url : null;
    }

    public function videoEmbed(?string $url): ?string
    {
        $url = $this->httpUrl($url);

        if (! $url) {
            return null;
        }

        $parts = parse_url($url);
        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';

        if (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtu.be', 'www.youtube-nocookie.com', 'youtube-nocookie.com'], true)) {
            parse_str($parts['query'] ?? '', $query);
            $id = match (true) {
                $host === 'youtu.be' => trim($path, '/'),
                $path === '/watch' => $query['v'] ?? null,
                preg_match('~^/(?:embed|shorts)/([\w-]+)$~', $path, $matches) === 1 => $matches[1],
                default => null,
            };

            return is_string($id) && preg_match('/^[A-Za-z0-9_-]{11}$/D', $id)
                ? 'https://www.youtube-nocookie.com/embed/'.$id
                : null;
        }

        if (in_array($host, ['vimeo.com', 'www.vimeo.com', 'player.vimeo.com'], true)
            && preg_match('~^/(?:video/)?([0-9]+)/?$~D', $path, $matches)) {
            return 'https://player.vimeo.com/video/'.$matches[1];
        }

        return null;
    }
}
