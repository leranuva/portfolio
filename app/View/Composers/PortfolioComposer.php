<?php

namespace App\View\Composers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PortfolioComposer
{
    public function compose(View $view): void
    {
        $heroName = SiteSetting::get('hero_name', config('app.name'));
        $heroTitle = SiteSetting::get('hero_title', '');
        $subtitle = SiteSetting::get('hero_subtitle', '');
        $aboutText = SiteSetting::get('about_text', '');
        $heroImage = SiteSetting::get('hero_image');

        $metaTitle = SiteSetting::get('meta_title') ?: trim("{$heroName} - {$heroTitle}") ?: config('app.name');
        $metaDescription = SiteSetting::get('meta_description') ?: $this->excerpt($subtitle ?: $aboutText ?: '', 160);

        $ogImage = null;
        if ($heroImage && str_starts_with($heroImage, 'http') === false) {
            $path = ltrim($heroImage, '/');
            $ogImage = file_exists(public_path($path)) ? asset($path) : url(Storage::url($heroImage));
        } elseif ($heroImage) {
            $ogImage = $heroImage;
        }

        $navLinks = [];

        foreach (config('portfolio.navigation', []) as $label => $destination) {
            $href = route($destination['route'] ?? 'home');
            if (isset($destination['fragment'])) {
                $href .= '#'.$destination['fragment'];
            }
            $navLinks[$href] = __('portfolio.navigation.'.$label);
        }

        $pageSeo = $view->getData()['pageSeo'] ?? null;
        $schema = $pageSeo['schema'] ?? $this->siteSchema($heroName, $heroTitle, $metaTitle, $metaDescription, $ogImage);

        $view->with([
            'canonicalUrl' => $pageSeo['canonical'] ?? url()->current(),
            'robotsNoindex' => app()->environment('staging') || ($pageSeo['noindex'] ?? false),
            'seoSchema' => $schema,
            'heroName' => $heroName,
            'navLinks' => $navLinks,
            'metaTitle' => $metaTitle,
            'metaDescription' => $metaDescription,
            'ogImage' => $pageSeo ? $pageSeo['image'] : $ogImage,
        ]);
    }

    private function siteSchema(string $name, string $job, string $title, string $description, ?string $image): array
    {
        $person = ['@context' => 'https://schema.org', '@type' => 'Person', 'name' => $name, 'jobTitle' => $job, 'description' => $description, 'url' => route('home')];
        if ($image) {
            $person['image'] = $image;
        }
        if ($email = SiteSetting::get('contact_email')) {
            $person['email'] = $email;
        }

        return [$person, ['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => $title, 'description' => $description, 'url' => route('home')]];
    }

    private function excerpt(string $text, int $length = 160): string
    {
        $text = strip_tags($text);
        $text = preg_replace('/\s+/', ' ', $text);

        if (strlen($text) <= $length) {
            return trim($text) ?: config('app.name');
        }

        return trim(mb_substr($text, 0, $length - 3)).'...';
    }
}
