@props(['card'])

<article class="portfolio-work-card portfolio-project-card">
    @if($card['image'])
        <div class="portfolio-project-card__media">
            <img src="{{ $card['image'] }}" alt="{{ $card['title'] }}" loading="lazy" decoding="async">
        </div>
    @endif
    <div class="portfolio-project-card__body">
        @if($card['category'])
            <p class="portfolio-work-label">{{ $card['category'] }}</p>
        @endif
        <h3 class="portfolio-work-card__title">
            <a href="{{ $card['href'] }}" class="portfolio-project-card__link">{{ $card['title'] }}</a>
        </h3>
        @if($card['description'])
            <p class="portfolio-project-card__description">{{ $card['description'] }}</p>
        @endif
        <span class="portfolio-project-card__action" aria-hidden="true">{{ __('portfolio.projects.detail') }} →</span>
    </div>
</article>
