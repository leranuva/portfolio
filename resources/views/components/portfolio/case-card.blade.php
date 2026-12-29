@props(['case'])

<article class="portfolio-work-card portfolio-case">
    <header class="portfolio-case__identity">
        <h3 class="portfolio-work-card__title">{{ $case['title'] }}</h3>
        <div>
            <p class="portfolio-work-label">{{ __('portfolio.case_studies.technologies') }}</p>
            <ul class="portfolio-chip-list">
                @foreach($case['technologies'] as $technology)
                    <li class="portfolio-chip">{{ $technology }}</li>
                @endforeach
            </ul>
        </div>
        @if($case['href'])
            <x-portfolio.button :href="$case['href']" variant="secondary" :aria-label="__('portfolio.case_studies.detail').' — '.$case['title']">
                {{ __('portfolio.case_studies.detail') }}
                <span aria-hidden="true">→</span>
            </x-portfolio.button>
        @endif
    </header>

    <dl class="portfolio-case__details">
        @foreach(['problem', 'solution', 'impact'] as $field)
            @if(!empty($case[$field]))
                <div class="portfolio-case__detail">
                    <dt class="portfolio-work-label">{{ __('portfolio.case_studies.'.$field) }}</dt>
                    <dd>{{ $case[$field] }}</dd>
                </div>
            @endif
        @endforeach
    </dl>
</article>
