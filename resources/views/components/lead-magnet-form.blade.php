<?php

use App\Models\Lead;
use App\Models\LeadEvent;
use App\Services\LeadEventService;
use App\Services\LeadMagnetResource;
use App\Services\PublicSubmission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component
{
    public string $email = '';

    public string $website = '';

    public bool $success = false;

    #[Locked]
    public string $resourceSlug = '';

    public function mount(string $resourceSlug = 'auditoria'): void
    {
        abort_unless(LeadMagnetResource::supports($resourceSlug), 404);
        $this->resourceSlug = $resourceSlug;
    }

    protected function rules(): array
    {
        return [
            'email' => PublicSubmission::emailRules(),
            'website' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function submit(): void
    {
        if (! RateLimiter::attempt('lead-magnet:ip:'.request()->ip(), 5, fn () => true)
            || ! RateLimiter::attempt('lead-magnet:global', 30, fn () => true)) {
            $this->addError('email', __('portfolio.resource.rate_limit'));

            return;
        }

        $data = $this->validate();
        if (! RateLimiter::attempt('lead-magnet:recipient:'.PublicSubmission::recipientKey($data['email']), 3, fn () => true, 3600)) {
            $this->addError('email', __('portfolio.resource.rate_limit'));

            return;
        }

        PublicSubmission::once('lead-magnet', [...$data, 'resource' => $this->resourceSlug], function () use ($data): void {
            DB::transaction(function () use ($data): void {
                $lead = Lead::create([
                    'name' => explode('@', $data['email'])[0],
                    'email' => $data['email'],
                    'project_type' => 'Lead magnet: '.$this->resourceSlug,
                    'budget_range' => 'medio',
                    'urgency' => 'flexible',
                    'message' => filled($data['website']) ? 'Website: '.$data['website'] : null,
                    'score' => 0,
                    'status' => Lead::STATUS_NUEVO,
                    'source' => Lead::SOURCE_LEAD_MAGNET,
                    ...PublicSubmission::tracking(session()->only(PublicSubmission::TRACKING_FIELDS)),
                ]);

                app(LeadEventService::class)->record($lead, LeadEvent::TYPE_LEAD_CREATED, [
                    'resource' => $this->resourceSlug,
                ]);
            });
        });

        app(LeadMagnetResource::class)->grant($this->resourceSlug);
        $this->reset(['email', 'website']);
        $this->success = true;
    }
};
?>

<div class="portfolio-contact-panel">
    @if($success)
        <div role="status" class="portfolio-feedback portfolio-feedback--success">{{ __('portfolio.resource.success') }}</div>
        <x-portfolio.button :href="route('lead-magnet.download')">{{ __('portfolio.resource.download') }}</x-portfolio.button>
        <p class="portfolio-editorial-copy">{{ __('portfolio.resource.format') }}</p>
    @else
        <form wire:submit="submit" class="portfolio-contact-form">
            <div class="portfolio-field">
                <label for="lm-email">{{ __('portfolio.resource.email') }}</label>
                <input type="email" id="lm-email" wire:model="email" autocomplete="email" maxlength="254"
                       required @error('email') aria-invalid="true" aria-describedby="lm-email-error" @enderror>
                @error('email')
                    <p id="lm-email-error" class="portfolio-field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
            <div class="portfolio-field">
                <label for="lm-website">{{ __('portfolio.resource.website') }} <span class="portfolio-field__optional">({{ __('portfolio.contact.optional') }})</span></label>
                <input type="url" id="lm-website" wire:model="website" autocomplete="url" maxlength="255"
                       @error('website') aria-invalid="true" aria-describedby="lm-website-error" @enderror>
                @error('website')
                    <p id="lm-website-error" class="portfolio-field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" wire:loading.attr="disabled" wire:target="submit" class="portfolio-button portfolio-button--primary">
                <span wire:loading.remove wire:target="submit">{{ __('portfolio.resource.submit') }}</span>
                <span wire:loading wire:target="submit">{{ __('portfolio.resource.sending') }}</span>
            </button>
        </form>
    @endif
</div>
