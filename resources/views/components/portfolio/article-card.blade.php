@props(['post'])

<article class="portfolio-work-card portfolio-article-card">
    @if($post->image)
        <img src="{{ $post->image_url }}" alt="" loading="lazy" decoding="async" class="portfolio-article-card__image">
    @endif
    <div class="portfolio-article-card__body">
        @if($post->published_at)
            <time class="portfolio-work-label" datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat('F j, Y') }}</time>
        @endif
        <h3 class="portfolio-work-card__title"><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h3>
        @if($post->excerpt)
            <p class="portfolio-editorial-copy">{{ $post->excerpt }}</p>
        @endif
    </div>
</article>
