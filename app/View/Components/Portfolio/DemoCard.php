<?php

namespace App\View\Components\Portfolio;

use App\Models\ProjectDemo;
use App\Services\ProjectDemoPresentation;
use Illuminate\View\Component;
use Illuminate\View\View;

class DemoCard extends Component
{
    public ?array $cover;

    public string $heading;

    public function __construct(public ProjectDemo $demo, bool $standalone = false, public bool $priority = false)
    {
        $this->cover = ProjectDemoPresentation::imageDimensions($demo->cover);
        $this->heading = $standalone ? 'h2' : 'h3';
    }

    public function render(): View
    {
        return view('components.portfolio.demo-card');
    }
}
