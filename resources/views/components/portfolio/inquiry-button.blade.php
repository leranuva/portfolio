<x-portfolio.button :href="$href" :variant="$variant" {{ $attributes }}>
    {{ $slot->isEmpty() ? __('portfolio.projects.contact') : $slot }}
</x-portfolio.button>
