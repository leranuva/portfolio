<?php

namespace App\Services;

use App\Models\BlogPost;
use App\Models\Counter;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Skill;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class PortfolioDataService
{
    public function getHeroData(): array
    {
        $cvUrl = SiteSetting::get('hero_cv_url');
        if ($cvUrl && ! str_starts_with((string) $cvUrl, 'http')) {
            $cvUrl = $this->publicFileUrl($cvUrl);
        }

        $image = SiteSetting::get('hero_image');
        if ($image && ! str_starts_with((string) $image, 'http')) {
            $image = $this->publicFileUrl($image);
        }

        return [
            'name' => SiteSetting::get('hero_name', ''),
            'title' => SiteSetting::get('hero_title', ''),
            'subtitle' => SiteSetting::get('hero_subtitle', ''),
            'image' => $image,
            'cvUrl' => $cvUrl,
        ];
    }

    public function getAboutData(): array
    {
        return [
            'text' => SiteSetting::get('about_text', ''),
            'counters' => Counter::ordered()->get(),
        ];
    }

    public function getSkillsGroupedByCategory(): Collection
    {
        $categoryOrder = [
            'Fundamentals',
            'Frontend',
            'Backend',
            'Databases',
            'DevOps & Cloud',
            'Testing',
            'AI Integration',
            'Tools',
            'Architecture',
        ];
        $grouped = Skill::ordered()->get()->groupBy(fn (Skill $skill) => trim($skill->category ?? '') ?: __('portfolio.skills.other'));

        return collect($categoryOrder)
            ->filter(fn (string $cat) => $grouped->has($cat))
            ->mapWithKeys(fn (string $cat) => [$cat => $grouped->get($cat)])
            ->union($grouped);
    }

    public function getServices(): Collection
    {
        return Service::ordered()->get();
    }

    public function getProjects(): Collection
    {
        return Project::published()->ordered()->with('category')->get();
    }

    public function getProjectCategories(): Collection
    {
        return ProjectCategory::ordered()->get();
    }

    public function getBlogPosts(int $limit = 6): Collection
    {
        return BlogPost::published()->latest('published_at')->limit($limit)->get();
    }

    public function getContactData(): array
    {
        $cvUrl = SiteSetting::get('hero_cv_url');
        if ($cvUrl && ! str_starts_with((string) $cvUrl, 'http')) {
            $cvUrl = $this->publicFileUrl($cvUrl);
        }

        return [
            'email' => SiteSetting::get('contact_email', ''),
            'github' => SiteSetting::get('contact_github'),
            'twitter' => SiteSetting::get('contact_twitter'),
            'cvUrl' => $cvUrl,
            'calendlyUrl' => $this->calendlyUrl(SiteSetting::get('calendly_url')),
        ];
    }

    private function calendlyUrl(?string $url): ?string
    {
        if (! $url || ! filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        $parts = parse_url($url);
        if (($parts['scheme'] ?? null) !== 'https' || ! in_array(strtolower($parts['host'] ?? ''), config('portfolio.calendly_hosts'), true) || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])) {
            return null;
        }

        return $url;
    }

    /**
     * Resolve URL for files: public disk (blog/profile/cv) or legacy storage.
     */
    private function publicFileUrl(string $path): string
    {
        $path = ltrim($path, '/');
        if (file_exists(public_path($path))) {
            return asset($path);
        }

        return Storage::url($path);
    }
}
