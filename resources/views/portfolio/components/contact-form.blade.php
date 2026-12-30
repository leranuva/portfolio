<div class="portfolio-work-card portfolio-contact-panel">
    @if(session('contact_success'))
        <div class="portfolio-feedback portfolio-feedback--success" role="status">
            <h3 class="portfolio-work-card__title">{{ __('portfolio.contact.success') }}</h3>
            <p>{{ __('portfolio.contact.success_detail') }}</p>
        </div>
    @else
        @if(session('contact_error'))
            <p class="portfolio-feedback portfolio-feedback--error" role="alert">{{ session('contact_error') }}</p>
        @endif
        @if($errors->any())
            <p class="portfolio-feedback portfolio-feedback--error" role="alert">{{ __('portfolio.contact.errors') }}</p>
        @endif
        <form method="POST" action="{{ route('contact.form.submit') }}" class="portfolio-contact-form">
            @csrf
            @if($inquiryContext)
                <input type="hidden" name="inquiry_context" value="{{ $inquiryContext }}">
            @endif
            @foreach($contactTracking as $field => $value)
                <input type="hidden" name="{{ $field }}" value="{{ $value }}">
            @endforeach
            <div hidden>
                <label for="contact-company-website">{{ __('portfolio.contact.honeypot') }}</label>
                <input type="text" id="contact-company-website" name="company_website" tabindex="-1" autocomplete="off">
            </div>
            <p class="portfolio-editorial-copy">{{ __('portfolio.contact.required') }}</p>
            <div class="portfolio-field-row">
                <x-portfolio.contact-field name="name" id="contact-name" :label="__('portfolio.contact.name')" autocomplete="name" :maxlength="255" :required="true" />
                <x-portfolio.contact-field name="email" id="contact-email" :label="__('portfolio.contact.email')" kind="email" autocomplete="email" :maxlength="254" :required="true" />
            </div>
            <x-portfolio.contact-field name="project_type" id="contact-project-type" :label="__('portfolio.contact.project_type')" :default="$inquiryPrefill" :maxlength="255" :required="true" />
            <x-portfolio.contact-field name="what_to_automate" id="contact-what-automate" :label="__('portfolio.contact.automation')" kind="textarea" :maxlength="1000" />
            <div class="portfolio-field-row">
                <x-portfolio.contact-field name="budget_range" id="contact-budget" :label="__('portfolio.contact.budget')" kind="select" :options="__('portfolio.contact.budgets')" :required="true" />
                <x-portfolio.contact-field name="urgency" id="contact-urgency" :label="__('portfolio.contact.urgency')" kind="select" :options="__('portfolio.contact.urgencies')" :required="true" />
            </div>
            <x-portfolio.contact-field name="message" id="contact-message" :label="__('portfolio.contact.message')" kind="textarea" :maxlength="5000" :rows="4" />
            @if(config('contact.turnstile.enabled'))
                <div class="cf-turnstile" data-sitekey="{{ config('contact.turnstile.site_key') }}" data-action="{{ \App\Rules\TurnstileToken::ACTION }}"></div>
                @error('cf-turnstile-response')
                    <p class="portfolio-field-error" role="alert">{{ $message }}</p>
                @enderror
                @pushOnce('scripts')
                    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
                @endPushOnce
            @endif
            <button type="submit" class="portfolio-button portfolio-button--primary">{{ __('portfolio.contact.submit') }}</button>
        </form>
    @endif
</div>
