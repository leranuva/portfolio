@props(['offer', 'context'])

<article class="portfolio-work-card portfolio-offer">
    <h3 class="portfolio-work-card__title">{{ $offer['title'] }}</h3>
    <p class="portfolio-service-description">{{ $offer['description'] }}</p>
    <ul class="portfolio-offer__deliverables">
        @foreach ($offer['deliverables'] as $deliverable)
            <li>{{ $deliverable }}</li>
        @endforeach
    </ul>
    <x-portfolio.inquiry-button :context="$context" variant="secondary">{{ __('portfolio.services.offer_contact') }}</x-portfolio.inquiry-button>
</article>
