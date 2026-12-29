<section id="home" class="portfolio-hero">
    <div @class(['portfolio-container', 'portfolio-hero__inner', 'portfolio-hero__inner--portrait' => !empty($image)])>
        <div class="portfolio-hero__content">
            @if(!empty($title))
                <p class="portfolio-hero__identity">{{ $name ?: config('app.name') }}</p>
            @endif
            <h1 class="portfolio-hero__title">{{ $title ?: ($name ?: config('app.name')) }}</h1>

            @if($subtitle ?? null)
                <p class="portfolio-hero__lead">{{ $subtitle }}</p>
            @endif

            <div class="portfolio-hero__actions">
                <x-portfolio.button href="#contact">
                    {{ __('portfolio.hero.contact') }}
                </x-portfolio.button>
                <x-portfolio.button href="#case-studies" variant="secondary">
                    {{ __('portfolio.hero.work') }}
                </x-portfolio.button>

                @if($cvUrl ?? null)
                    <a href="{{ $cvUrl }}" target="_blank" rel="noopener noreferrer" class="portfolio-hero__cv">
                        {{ __('portfolio.hero.cv') }}
                    </a>
                @endif
            </div>
        </div>

        @if($image ?? null)
            <figure class="portfolio-hero__portrait">
                <img src="{{ $image }}" alt="{{ $name ?: config('app.name') }}" width="320" height="400"
                     fetchpriority="high" decoding="async">
            </figure>
        @endif
    </div>
</section>
