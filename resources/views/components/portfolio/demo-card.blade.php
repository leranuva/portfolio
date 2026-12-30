<article class="portfolio-work-card portfolio-demo-card">
    @if($cover)
        <x-portfolio.responsive-image :image="$cover" :alt="$demo->title" :sizes="$sizes" :priority="$priority" class="portfolio-demo-card__image" />
    @endif
    <div class="portfolio-demo-card__content">
        <p class="portfolio-work-label">{{ __('project_demos.types.'.$demo->type) }} · {{ $demo->project->title }}</p>
        <{{ $heading }} class="portfolio-work-card__title">{{ $demo->title }}</{{ $heading }}>
        @if($demo->description)
            <p>{{ $summary }}</p>
        @endif
        <a class="portfolio-detail__back" href="{{ route('demos.show', $demo) }}">{{ __('project_demos.view') }} <span aria-hidden="true">→</span></a>
    </div>
</article>
