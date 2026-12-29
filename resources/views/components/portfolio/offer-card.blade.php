@props(['offer'])

<article class="portfolio-work-card portfolio-offer">
    <h3 class="portfolio-work-card__title">{{ $offer['title'] }}</h3>
    <p class="portfolio-service-description">{{ $offer['description'] }}</p>
    <ul class="portfolio-offer__deliverables">
        @foreach ($offer['deliverables'] as $deliverable)
            <li>{{ $deliverable }}</li>
        @endforeach
    </ul>
</article>
