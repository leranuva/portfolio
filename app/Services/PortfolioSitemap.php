<?php

namespace App\Services;

use App\Models\BlogPost;
use App\Models\Project;
use App\Models\ProjectDemo;

class PortfolioSitemap
{
    public function urls(): array
    {
        $urls = [
            $this->entry(route('home'), null, 'weekly', '1.0'),
            $this->entry(route('lead-magnet.auditoria'), null, 'monthly', '0.7'),
            $this->entry(route('demos.index'), null, 'weekly', '0.8'),
        ];

        foreach (Project::published()->cursor() as $project) {
            $urls[] = $this->entry(route('projects.show', $project->slug), $project->updated_at);
        }
        foreach (BlogPost::published()->cursor() as $post) {
            $urls[] = $this->entry(route('blog.show', $post->slug), $post->updated_at);
        }
        foreach (ProjectDemo::published()->cursor() as $demo) {
            $urls[] = $this->entry(route('demos.show', $demo), $demo->updated_at);
        }

        return $urls;
    }

    private function entry(string $url, ?\DateTimeInterface $updated, string $frequency = 'monthly', string $priority = '0.8'): array
    {
        return ['loc' => $url, 'lastmod' => $updated?->format(DATE_ATOM), 'changefreq' => $frequency, 'priority' => $priority];
    }
}
