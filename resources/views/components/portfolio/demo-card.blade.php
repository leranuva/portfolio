<article class="portfolio-work-card portfolio-demo-card">
    @if($cover)
        <img class="portfolio-demo-card__image" src="{{ route('demos.media', [$demo, 'cover']) }}" alt="{{ $demo->title }}" width="{{ $cover['width'] }}" height="{{ $cover['height'] }}" loading="{{ $priority ? 'eager' : 'lazy' }}" fetchpriority="{{ $priority ? 'high' : 'auto' }}" decoding="async">
    @endif
    <div class="portfolio-demo-card__content">
        <p class="portfolio-work-label">{{ __('project_demos.types.'.$demo->type) }} · {{ $demo->project->title }}</p>
        <{{ $heading }} class="portfolio-work-card__title">{{ $demo->title }}</{{ $heading }}>
        @if($demo->description)
            <p>{{ \App\Services\PortfolioProjectPresentation::summary($demo->description) }}</p>
        @endif
        <a class="portfolio-detail__back" href="{{ route('demos.show', $demo) }}">{{ __('project_demos.view') }} <span aria-hidden="true">→</span></a>
    </div>
</article>
