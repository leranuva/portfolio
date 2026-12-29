@props(['technologies'])

<div>
    <p class="portfolio-work-label">{{ __('portfolio.case_studies.technologies') }}</p>
    <ul class="portfolio-chip-list">
        @foreach($technologies as $technology)
            <li class="portfolio-chip">{{ $technology }}</li>
        @endforeach
    </ul>
</div>
