<section id="blog" class="portfolio-work-section" aria-labelledby="blog-heading">
    <div class="portfolio-container">
        <x-portfolio.section-heading id="blog-heading" :title="__('portfolio.blog.title')" />
        @if($blogPosts->isNotEmpty())
            <ul class="portfolio-article-grid">
                @foreach($blogPosts as $post)
                    <li><x-portfolio.article-card :post="$post" /></li>
                @endforeach
            </ul>
        @else
            <p class="portfolio-editorial-copy portfolio-work-card portfolio-empty-state">{{ __('portfolio.blog.empty') }}</p>
        @endif
    </div>
</section>
