@if($date)
    <time class="portfolio-work-label" datetime="{{ $date->toDateString() }}">{{ $date->translatedFormat('F j, Y') }}</time>
@endif
