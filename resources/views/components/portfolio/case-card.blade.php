@props(['case'])

<article class="portfolio-work-card portfolio-case">
    <header class="portfolio-case__identity">
        <h3 class="portfolio-work-card__title">{{ $case['title'] }}</h3>
        <x-portfolio.technology-list :technologies="$case['technologies']" />
        @if($case['href'])
            <x-portfolio.button :href="$case['href']" variant="secondary" :aria-label="__('portfolio.case_studies.detail').' — '.$case['title']">
                {{ __('portfolio.case_studies.detail') }}
                <span aria-hidden="true">→</span>
            </x-portfolio.button>
        @endif
    </header>

    <x-portfolio.case-facts :case="$case" />
</article>
