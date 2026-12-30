@extends('layouts.portfolio')

@section('metaTitle', __('portfolio.resource.title').' — '.config('app.name'))
@section('metaDescription', __('portfolio.resource.description'))

@section('content')
    <article class="portfolio-detail">
        <div class="portfolio-container portfolio-article-reading">
            <a href="{{ route('home').'#offers' }}" class="portfolio-detail__back">{{ __('portfolio.projects.back') }}</a>
            <header class="portfolio-detail__header">
                <h1 class="portfolio-detail__title">{{ __('portfolio.resource.title') }}</h1>
                <p class="portfolio-editorial-copy">{{ __('portfolio.resource.description') }}</p>
            </header>
            <div class="portfolio-work-card portfolio-contact-panel">
                <p class="portfolio-editorial-copy">{{ __('portfolio.resource.intro') }}</p>
                @livewire('lead-magnet-form', ['resourceSlug' => 'auditoria'])
            </div>
        </div>
    </article>
@endsection
