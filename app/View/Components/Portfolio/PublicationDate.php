<?php

namespace App\View\Components\Portfolio;

use App\Models\BlogPost;
use Carbon\CarbonInterface;
use Illuminate\View\Component;
use Illuminate\View\View;

class PublicationDate extends Component
{
    public readonly ?CarbonInterface $date;

    public function __construct(BlogPost $post)
    {
        $this->date = $post->published_at?->copy()->setTimezone(config('portfolio.editorial_timezone'));
    }

    public function render(): View
    {
        return view('components.portfolio.publication-date');
    }
}
