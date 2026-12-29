@props(['detail', 'title'])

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
        <img src="{{ $detail['image'] }}" alt="{{ $title }}" decoding="async">
    </figure>
@endif
