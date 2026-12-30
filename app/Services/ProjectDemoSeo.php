<?php

namespace App\Services;

use App\Models\ProjectDemo;
use Illuminate\Pagination\LengthAwarePaginator;

class ProjectDemoSeo
{
    public function catalogue(LengthAwarePaginator $demos, ?string $type): array
    {
        $query = array_filter(['type' => $type, 'page' => $demos->currentPage() > 1 ? $demos->currentPage() : null]);
        $url = route('demos.index', $query);
        $title = __('project_demos.title');
        $description = __('project_demos.intro');

        return $this->page($url, $title, $description, 'CollectionPage', null, $type !== null || $demos->currentPage() > $demos->lastPage());
    }

    public function detail(ProjectDemo $demo, ?string $image): array
    {
        $description = PortfolioProjectPresentation::summary($demo->description, 160) ?: $demo->title;

        return $this->page(route('demos.show', $demo), $demo->title, $description, 'WebPage', $image);
    }

    private function page(string $url, string $name, string $description, string $type, ?string $image, bool $noindex = false): array
    {
        $schema = ['@context' => 'https://schema.org', '@type' => $type, 'name' => $name, 'description' => $description, 'url' => $url];
        if ($image) {
            $schema['image'] = $image;
        }

        return ['canonical' => $url, 'title' => $name.' - '.config('app.name'), 'description' => $description, 'image' => $image, 'noindex' => $noindex, 'schema' => [$schema]];
    }
}
