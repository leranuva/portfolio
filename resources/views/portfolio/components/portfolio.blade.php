<section id="portfolio" class="portfolio-work-section" aria-labelledby="projects-title"
         x-data="portfolioProjects"
         data-count="{{ __('portfolio.projects.result_count', ['count' => ':count']) }}"
         data-single="{{ __('portfolio.projects.single_result') }}"
         data-empty="{{ __('portfolio.projects.no_results') }}">
    <div class="portfolio-container">
        <x-portfolio.section-heading id="projects-title" :title="__('portfolio.projects.title')" />

        @if(count($filters) > 1)
            <div class="portfolio-project-filters" role="group" aria-label="{{ __('portfolio.projects.filter') }}" x-bind="filterEvents">
                @foreach($filters as $filter)
                    <button type="button" class="portfolio-filter"
                            data-filter="{{ $filter['key'] }}"
                            aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                            aria-controls="project-grid">{{ $filter['label'] }}</button>
                @endforeach
            </div>
            <p class="portfolio-filter-status" role="status" data-filter-status></p>
        @endif

        @if($cards->isEmpty())
            <p class="portfolio-work-empty">{{ __('portfolio.projects.empty') }}</p>
        @else
            <ul class="portfolio-project-grid" id="project-grid">
                @foreach($cards as $card)
                    <li data-project-category="{{ $card['filter'] }}">
                        <x-portfolio.project-card :card="$card" />
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
