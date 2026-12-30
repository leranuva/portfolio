<section id="about" class="portfolio-work-section" aria-labelledby="about-heading">
    <div class="portfolio-container portfolio-editorial-grid">
        <div>
            <x-portfolio.section-heading id="about-heading" :title="__('portfolio.about.title')" />
            @if($text ?? null)
                <p class="portfolio-editorial-copy portfolio-about-text">{{ $text }}</p>
            @else
                <p class="portfolio-editorial-copy">{{ __('portfolio.about.empty') }}</p>
            @endif
        </div>
        @if($counters->isNotEmpty())
            <dl class="portfolio-counter-grid">
                @foreach($counters as $counter)
                    <div class="portfolio-work-card portfolio-counter">
                        <dt>{{ $counter->label }}</dt>
                        <dd>{{ $counter->value }}{{ $counter->suffix }}</dd>
                    </div>
                @endforeach
            </dl>
        @endif
    </div>
</section>
