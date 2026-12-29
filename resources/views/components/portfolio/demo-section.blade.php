@props(['demos', 'standalone' => true])

<section class="portfolio-demo-section" aria-label="{{ __('project_demos.title') }}">
    <div @class(['portfolio-container' => $standalone])>
        <h2 class="portfolio-detail__heading">{{ __('project_demos.title') }}</h2>
        <p>{{ __('project_demos.intro') }}</p>
        @if($demos->isNotEmpty())
            <div class="portfolio-demo-grid">
                @foreach($demos as $demo)
                    <x-portfolio.demo-card :demo="$demo" />
                @endforeach
            </div>
        @endif
        <x-portfolio.button :href="route('demos.index')" variant="secondary">{{ __('project_demos.all') }}</x-portfolio.button>
    </div>
</section>
