<section id="problem" class="portfolio-work-section" aria-labelledby="value-heading">
    <div id="offers" class="portfolio-container">
        @include('portfolio.components.problem')

        <div class="portfolio-offers">
            <x-portfolio.section-heading id="offers-heading" :title="__('portfolio.services.offers_title')" />
            <ul class="portfolio-offers__grid" aria-labelledby="offers-heading">
                @foreach (__('portfolio.services.offers') as $key => $offer)
                    <li>
                        <x-portfolio.offer-card :offer="$offer" :context="'offer-'.$key" />
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
