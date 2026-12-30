<section id="skills" class="portfolio-work-section" aria-labelledby="skills-heading">
    <div class="portfolio-container portfolio-editorial-grid">
        <div>
            <x-portfolio.section-heading id="skills-heading" :title="__('portfolio.skills.title')" />
            <p class="portfolio-editorial-copy">{{ __('portfolio.skills.lead') }}</p>
        </div>
        @if($skillsGrouped->isNotEmpty())
            <ul class="portfolio-skill-groups">
                @foreach($skillsGrouped as $categoryName => $categorySkills)
                    <li>
                        <h3>{{ $categoryName }}</h3>
                        <ul class="portfolio-chip-list">
                            @foreach($categorySkills as $skill)
                                <li class="portfolio-chip">{{ $skill->name }}</li>
                            @endforeach
                        </ul>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="portfolio-editorial-copy">{{ __('portfolio.skills.empty') }}</p>
        @endif
    </div>
</section>
