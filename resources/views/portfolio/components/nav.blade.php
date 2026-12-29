<nav class="portfolio-nav"
     aria-label="{{ __('portfolio.navigation.label') }}"
     x-data="portfolioNavigation"
     x-bind="rootAttributes">
    <div class="portfolio-container portfolio-nav__inner">
        <a href="{{ route('home') }}#home" class="portfolio-nav__brand">
            {{ $heroName ?? config('app.name') }}
        </a>

        <button type="button"
                class="portfolio-nav__icon portfolio-nav__toggle"
                aria-label="{{ __('portfolio.navigation.toggle_menu') }}"
                aria-controls="portfolio-navigation-panel"
                aria-expanded="false"
                x-ref="menuToggle"
                x-bind="toggleAttributes">
            <span class="portfolio-nav__icon-menu" aria-hidden="true">@include('portfolio.components.icons.menu')</span>
            <span class="portfolio-nav__icon-close" aria-hidden="true">@include('portfolio.components.icons.close')</span>
        </button>

        <div id="portfolio-navigation-panel" class="portfolio-nav__panel">
            <ul class="portfolio-nav__list">
                @foreach ($navLinks ?? [] as $href => $label)
                    <li>
                        <a href="{{ $href }}"
                           @class(['portfolio-nav__link', 'portfolio-nav__link--contact' => $loop->last])
                           x-on:click="close">
                            {{ $label }}
                        </a>
                    </li>
                @endforeach
            </ul>

            <button type="button"
                    class="portfolio-nav__icon portfolio-nav__theme"
                    aria-label="{{ __('portfolio.navigation.toggle_theme') }}"
                    aria-pressed="false"
                    x-data="portfolioThemeToggle"
                    x-bind="attributes">
                <span class="portfolio-nav__icon-sun" aria-hidden="true">@include('portfolio.components.icons.sun')</span>
                <span class="portfolio-nav__icon-moon" aria-hidden="true">@include('portfolio.components.icons.moon')</span>
            </button>
        </div>
    </div>
</nav>
