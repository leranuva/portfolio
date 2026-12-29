@props(['case'])

<dl {{ $attributes->class(['portfolio-case__details']) }}>
    @foreach(['problem', 'solution', 'impact'] as $field)
        @if(!empty($case[$field]))
            <div class="portfolio-case__detail">
                <dt class="portfolio-work-label">{{ __('portfolio.case_studies.'.$field) }}</dt>
                <dd>{{ $case[$field] }}</dd>
            </div>
        @endif
    @endforeach
</dl>
