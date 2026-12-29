@props(['href', 'variant' => 'primary'])

<a href="{{ $href }}"
   {{ $attributes->class(['portfolio-button', 'portfolio-button--'.$variant]) }}>
    {{ $slot }}
</a>
