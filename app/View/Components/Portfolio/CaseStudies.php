<?php

namespace App\View\Components\Portfolio;

use Illuminate\Support\Collection;
use Illuminate\View\Component;
use Illuminate\View\View;

class CaseStudies extends Component
{
    public array $cases;

    public function __construct(Collection $projects)
    {
        $published = $projects->keyBy('slug');

        $this->cases = collect(__('portfolio.case_studies.items'))
            ->map(function (array $case, string $slug) use ($published): array {
                $case['href'] = $published->has($slug) ? route('projects.show', $slug) : null;

                return $case;
            })
            ->all();
    }

    public function render(): View
    {
        return view('portfolio.components.case-studies');
    }
}
