<?php

namespace App\View\Components\Portfolio;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\View;

class ProjectGrid extends Component
{
    public array $filters;

    public Collection $cards;

    public function __construct(Collection $projects, Collection $categories)
    {
        $this->filters = [['key' => 'all', 'label' => __('portfolio.projects.all')]];

        foreach ($categories->whereIn('id', $projects->pluck('project_category_id')) as $category) {
            $this->filters[] = ['key' => (string) $category->id, 'label' => $category->name];
        }

        $this->cards = $projects->map(fn ($project) => [
            'title' => $project->title,
            'description' => Str::limit(Str::squish(strip_tags($project->description ?? '')), 155),
            'category' => $project->category?->name,
            'filter' => (string) $project->project_category_id,
            'image' => $project->image_url,
            'href' => route('projects.show', $project->slug),
        ]);
    }

    public function render(): View
    {
        return view('portfolio.components.portfolio');
    }
}
