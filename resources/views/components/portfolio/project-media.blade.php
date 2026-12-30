@props(['detail', 'title', 'priority' => false])

@if($detail['video'])
    <div class="portfolio-detail__media portfolio-detail__media--video">
        <iframe src="{{ $detail['video'] }}"
                title="{{ __('portfolio.projects.video_title', ['title' => $title]) }}"
                loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin"
                allow="encrypted-media; picture-in-picture; fullscreen"
                allowfullscreen></iframe>
    </div>
@elseif($detail['image'])
    <figure class="portfolio-detail__media">
        <x-portfolio.responsive-image :image="$detail['media']" :alt="$title" :sizes="$detail['image_sizes'] ?? null" :priority="$priority" :eager="true" />
    </figure>
@endif
