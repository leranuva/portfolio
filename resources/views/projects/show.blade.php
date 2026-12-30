@extends('layouts.portfolio')

@section('metaTitle', e($project->title.' — '.config('app.name')))
@section('metaDescription', e($detail['summary'] ?: $project->title))

@if($detail['image'])
    @section('ogImage')
        <meta property="og:image" content="{{ $detail['image'] }}">
    @endsection
@endif

@section('content')
    <article class="portfolio-detail">
        <div class="portfolio-container">
            <a href="{{ route('home').'#portfolio' }}" class="portfolio-detail__back">
                <span aria-hidden="true">←</span> {{ __('portfolio.projects.back') }}
            </a>

            <header class="portfolio-detail__header">
                @if($project->category)
                    <p class="portfolio-work-label">{{ $project->category->name }}</p>
                @endif
                <h1 class="portfolio-detail__title">{{ $project->title }}</h1>
                @if($detail['availability'])
                    <p class="portfolio-work-label">{{ $detail['availability'] }}</p>
                @endif
            </header>

            <x-portfolio.project-media :detail="$detail" :title="$project->title" />

            @if($detail['paragraphs'] || $detail['case'])
            <div class="portfolio-detail__body">
                @if($detail['paragraphs'])
                    <section class="portfolio-detail__section" aria-labelledby="project-overview">
                        <h2 id="project-overview" class="portfolio-detail__heading">{{ __('portfolio.projects.overview') }}</h2>
                        <div class="portfolio-detail__prose">
                            @foreach($detail['paragraphs'] as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </section>
                @endif

                @if($detail['case'])
                    <section class="portfolio-detail__case portfolio-work-card" aria-labelledby="project-case">
                        <h2 id="project-case" class="portfolio-detail__heading">{{ __('portfolio.projects.case') }}</h2>
                        <x-portfolio.case-facts :case="$detail['case']" />
                        <x-portfolio.technology-list :technologies="$detail['case']['technologies']" />
                    </section>
                @endif
            </div>
            @endif

            @if($demos->isNotEmpty())
                <x-portfolio.demo-section :demos="$demos" :standalone="false" />
            @endif

            <footer class="portfolio-detail__actions">
                @if($detail['liveUrl'])
                    <x-portfolio.button :href="$detail['liveUrl']" target="_blank" rel="noopener noreferrer">
                        {{ $detail['linkLabel'] }} <span aria-hidden="true">↗</span>
                    </x-portfolio.button>
                @endif
                <x-portfolio.inquiry-button context="project" :variant="$detail['liveUrl'] ? 'secondary' : 'primary'">
                    {{ __('portfolio.projects.contact') }}
                </x-portfolio.inquiry-button>
            </footer>
        </div>
    </article>
@endsection
