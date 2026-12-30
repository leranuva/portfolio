@props(['image', 'alt', 'sizes' => null, 'priority' => false, 'eager' => false])

<img src="{{ $image['url'] }}" alt="{{ $alt }}"
    @if(isset($image['width'], $image['height'])) width="{{ $image['width'] }}" height="{{ $image['height'] }}" @endif
    @if($image['srcset'] ?? null) srcset="{{ $image['srcset'] }}" sizes="{{ $sizes }}" @endif
    loading="{{ $priority || $eager ? 'eager' : 'lazy' }}" fetchpriority="{{ $priority ? 'high' : 'auto' }}" decoding="async" {{ $attributes }}>
