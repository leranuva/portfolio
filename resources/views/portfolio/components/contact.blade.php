<section id="contact" class="portfolio-work-section" aria-labelledby="contact-heading">
    <div class="portfolio-container portfolio-editorial-grid portfolio-contact">
        <div>
            <x-portfolio.section-heading id="contact-heading" :title="__('portfolio.contact.title')" />
            <p class="portfolio-editorial-copy">{{ __('portfolio.contact.lead') }}</p>
            <ul class="portfolio-contact-links">
                @if($email ?? null)
                    <li><a href="mailto:{{ $email }}">{{ $email }}</a></li>
                @endif
                @if($github ?? null)
                    <li><a href="{{ $github }}" target="_blank" rel="noopener noreferrer">{{ __('portfolio.contact.github') }}</a></li>
                @endif
                @if($cvUrl ?? null)
                    <li><a href="{{ $cvUrl }}" target="_blank" rel="noopener noreferrer">{{ __('portfolio.hero.cv') }}</a></li>
                @endif
            </ul>
        </div>
        @include('portfolio.components.contact-form')
    </div>
</section>
