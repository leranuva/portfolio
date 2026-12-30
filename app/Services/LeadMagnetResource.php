<?php

namespace App\Services;

class LeadMagnetResource
{
    private const SLUG = 'auditoria';

    private const SESSION_KEY = 'portfolio.resources.auditoria';

    public static function supports(string $slug): bool
    {
        return $slug === self::SLUG;
    }

    public function grant(string $slug): void
    {
        abort_unless(self::supports($slug), 404);

        session()->put(self::SESSION_KEY, true);
    }

    public function authorized(): bool
    {
        return session()->get(self::SESSION_KEY) === true;
    }

    public function path(): string
    {
        return resource_path('downloads/automation-audit-checklist.csv');
    }
}
