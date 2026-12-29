<div id="problem" class="portfolio-value">
    <div>
        <x-portfolio.section-heading id="value-heading" :title="__('portfolio.services.value_title')" />
        <p class="portfolio-value__lead">{{ __('portfolio.services.value_lead') }}</p>
        <div class="portfolio-services__actions">
            <x-portfolio.button href="#contact">{{ __('portfolio.services.contact') }}</x-portfolio.button>
            <x-portfolio.button href="#case-studies" variant="secondary">{{ __('portfolio.services.work') }}</x-portfolio.button>
        </div>
    </div>
    <ul class="portfolio-value__outcomes">
        @foreach (__('portfolio.services.value_outcomes') as $outcome)
            <li>{{ $outcome }}</li>
        @endforeach
    </ul>
</div>
