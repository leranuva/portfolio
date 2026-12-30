<section id="services" class="portfolio-work-section" aria-labelledby="services-heading">
    <div class="portfolio-container portfolio-capabilities">
        <div>
            <x-portfolio.section-heading id="services-heading" :title="__('portfolio.services.capabilities_title')" />
            @if ($services->isNotEmpty())
                <p class="portfolio-service-description">{{ __('portfolio.services.capabilities_lead') }}</p>
            @else
                <p class="portfolio-service-description">{{ __('portfolio.services.capabilities_empty') }}</p>
            @endif
            <div class="portfolio-services__actions">
                <x-portfolio.button href="#contact" variant="secondary">{{ __('portfolio.services.contact') }}</x-portfolio.button>
                <x-portfolio.button :href="route('lead-magnet.auditoria')" variant="secondary">{{ __('portfolio.resource.title') }}</x-portfolio.button>
            </div>
        </div>

        @if ($services->isNotEmpty())
            <ul class="portfolio-capabilities__list">
                @foreach ($services as $service)
                    <li>
                        <h3 class="portfolio-work-card__title">{{ $service->title }}</h3>
                        @if ($service->description)
                            <p class="portfolio-service-description">{{ $service->description }}</p>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
