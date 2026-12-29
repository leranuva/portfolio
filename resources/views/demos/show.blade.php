@extends('layouts.portfolio')

@section('metaTitle', $demo->title.' — '.config('app.name'))
@section('metaDescription', \App\Services\PortfolioProjectPresentation::summary($demo->description, 160) ?: $demo->title)
@section('content')
    <article class="portfolio-detail portfolio-demo-detail">
        <div class="portfolio-container">
            <a class="portfolio-detail__back" href="{{ route('demos.index') }}">← {{ __('project_demos.all') }}</a>
            <header class="portfolio-detail__header">
                <p class="portfolio-work-label">{{ __('project_demos.types.'.$demo->type) }}</p>
                <h1 class="portfolio-detail__title">{{ $demo->title }}</h1>
                <a href="{{ route('projects.show', $demo->project->slug) }}">{{ $demo->project->title }}</a>
                <div class="portfolio-demo-intro">
                    @if($demo->description)
                        <p class="portfolio-demo-copy">{{ $demo->description }}</p>
                    @endif
                    @if($detail['launch'])
                        <x-portfolio.button :href="$detail['launch']" target="_blank" rel="noopener noreferrer">{{ __('project_demos.launch') }} ↗</x-portfolio.button>
                        @if($demo->type === 'interactive')
                            <p>{{ __('project_demos.synthetic') }}</p>
                        @endif
                    @endif
                </div>
            </header>
            <x-portfolio.project-media :detail="$detail" :title="$demo->title" :priority="true" />
            <div class="portfolio-detail__body">
                <section class="portfolio-detail__section portfolio-demo-guide">
                    @if($demo->instructions)
                        <h2 class="portfolio-detail__heading">{{ __('project_demos.instructions') }}</h2>
                        <p class="portfolio-demo-copy">{{ $demo->instructions }}</p>
                    @endif
                    @if($detail['features'])
                        <h2 class="portfolio-detail__heading">{{ __('project_demos.features') }}</h2>
                        <ul class="portfolio-detail__prose">
                            @foreach($detail['features'] as $feature)
                                <li>{{ $feature }}</li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </div>
            @if($detail['screenshots'])
                <section class="portfolio-demo-section" aria-label="{{ __('project_demos.screenshots') }}">
                    <h2 class="portfolio-detail__heading">{{ __('project_demos.screenshots') }}</h2>
                    <div class="portfolio-demo-grid portfolio-demo-screenshots">
                        @foreach($detail['screenshots'] as $screenshot)
                            <a href="{{ $screenshot['url'] }}"><img src="{{ $screenshot['url'] }}" width="{{ $screenshot['width'] }}" height="{{ $screenshot['height'] }}" alt="{{ __('project_demos.screenshot', ['title' => $demo->title, 'number' => $loop->iteration]) }}" loading="lazy" decoding="async"></a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </article>
@endsection
