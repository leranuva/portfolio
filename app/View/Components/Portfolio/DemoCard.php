<?php

namespace App\View\Components\Portfolio;

use App\Models\ProjectDemo;
use App\Services\PortfolioProjectPresentation;
use App\Services\ProjectDemoMedia;
use Illuminate\View\Component;
use Illuminate\View\View;

class DemoCard extends Component
{
    public ?array $cover;

    public string $heading;

    public string $summary;

    public string $sizes = ProjectDemoMedia::CARD_SIZES;

    public function __construct(public ProjectDemo $demo, bool $standalone = false, public bool $priority = false)
    {
        $this->cover = ProjectDemoMedia::image($demo, 'cover');
        $this->summary = PortfolioProjectPresentation::summary($demo->description);
        $this->heading = $standalone ? 'h2' : 'h3';
    }

    public function render(): View
    {
        return view('components.portfolio.demo-card');
    }
}
