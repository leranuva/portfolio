@extends('layouts.portfolio')

@section('metaTitle', e($post->title.' - '.config('app.name')))
@section('metaDescription', e($articleDescription))

@if($post->image)
    @section('ogImage')
        <meta property="og:image" content="{{ $post->image_url }}">
    @endsection
@endif

@section('content')
    <article class="portfolio-detail">
        <div class="portfolio-container">
            <a href="{{ route('home').'#blog' }}" class="portfolio-detail__back">{{ __('portfolio.blog.back') }}</a>
            <header class="portfolio-detail__header">
                @if($post->published_at)
                    <time class="portfolio-work-label" datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat('F j, Y') }}</time>
                @endif
                <h1 class="portfolio-detail__title">{{ $post->title }}</h1>
                @if($post->excerpt)
                    <p class="portfolio-editorial-copy">{{ $post->excerpt }}</p>
                @endif
            </header>
            @if($post->image)
                <div class="portfolio-detail__media portfolio-article-reading">
                    <img src="{{ $post->image_url }}" alt="" decoding="async">
                </div>
            @endif
            <div class="blog-content portfolio-article-reading">
                {!! $articleHtml !!}
            </div>
            @if($relatedPosts->isNotEmpty())
                <section class="portfolio-related-articles" aria-labelledby="related-heading">
                    <x-portfolio.section-heading id="related-heading" :title="__('portfolio.blog.related')" />
                    <ul class="portfolio-article-grid">
                        @foreach($relatedPosts as $related)
                            <li><x-portfolio.article-card :post="$related" /></li>
                        @endforeach
                    </ul>
                </section>
            @endif
            <footer class="portfolio-detail__actions">
                <x-portfolio.inquiry-button context="article" />
                <x-portfolio.button :href="route('lead-magnet.auditoria')" variant="secondary">{{ __('portfolio.resource.submit') }}</x-portfolio.button>
            </footer>
        </div>
    </article>
@endsection
