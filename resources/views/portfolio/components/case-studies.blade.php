<section id="case-studies" class="portfolio-work-section" aria-labelledby="case-studies-title">
    <div class="portfolio-container">
        <x-portfolio.section-heading id="case-studies-title" :title="__('portfolio.case_studies.title')" />

        <div class="portfolio-case-list">
            @foreach($cases as $case)
                <x-portfolio.case-card :case="$case" />
            @endforeach
        </div>
    </div>
</section>
