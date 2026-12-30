<?php

namespace App\View\Components\Portfolio;

use Illuminate\View\Component;
use Illuminate\View\View;

class ContactField extends Component
{
    public readonly string $value;

    public function __construct(
        public string $name,
        public string $id,
        public string $label,
        public string $kind = 'text',
        public array $options = [],
        public bool $required = false,
        public ?string $autocomplete = null,
        public ?int $maxlength = null,
        public int $rows = 3,
        public string $default = '',
    ) {
        $value = old($this->name, $this->default);
        $this->value = is_string($value) ? $value : '';
    }

    public function render(): View
    {
        return view('components.portfolio.contact-field');
    }
}
