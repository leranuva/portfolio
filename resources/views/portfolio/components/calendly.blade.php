@if($calendlyUrl ?? null)
    <section id="calendly" class="portfolio-work-section" aria-labelledby="calendly-heading">
        <div class="portfolio-container portfolio-editorial-grid">
            <div>
                <x-portfolio.section-heading id="calendly-heading" :title="__('portfolio.calendly.title')" />
                <p class="portfolio-editorial-copy">{{ __('portfolio.calendly.lead') }}</p>
            </div>
            <div>
                <x-portfolio.button :href="$calendlyUrl" target="_blank" rel="noopener noreferrer">{{ __('portfolio.calendly.action') }}</x-portfolio.button>
                <p class="portfolio-editorial-copy portfolio-booking-note">{{ __('portfolio.calendly.note') }}</p>
            </div>
        </div>
    </section>
@endif
