<?php

namespace App\View\Components\Portfolio;

use App\Services\PortfolioInquiry;
use Illuminate\View\Component;
use Illuminate\View\View;

class InquiryButton extends Component
{
    public readonly string $href;

    public function __construct(public string $context, public string $variant = 'primary')
    {
        $this->href = PortfolioInquiry::url($context);
    }

    public function render(): View
    {
        return view('components.portfolio.inquiry-button');
    }
}
