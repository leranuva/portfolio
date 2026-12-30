<?php

namespace App\Services;

class PortfolioInquiry
{
    public const CONTEXTS = ['offer-automation', 'offer-web', 'offer-maintenance', 'project', 'demo', 'article'];

    public static function context(mixed $value): ?string
    {
        return is_string($value) && in_array($value, self::CONTEXTS, true) ? $value : null;
    }

    public static function prefill(?string $context): string
    {
        return match ($context) {
            'offer-automation' => __('portfolio.services.offers.automation.title'),
            'offer-web' => __('portfolio.services.offers.web.title'),
            'offer-maintenance' => __('portfolio.services.offers.maintenance.title'),
            default => '',
        };
    }

    public static function url(string $context): string
    {
        return route('home', ['inquiry' => $context]).'#contact';
    }
}
