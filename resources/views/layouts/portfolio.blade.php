<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <script src="{{ asset('js/portfolio-theme-init.js') }}"></script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('metaDescription', $metaDescription ?? config('app.name'))">

    <title>@yield('metaTitle', $metaTitle ?? config('app.name'))</title>

    <link rel="canonical" href="{{ $canonicalUrl }}">
    @if($robotsNoindex)
        <meta name="robots" content="noindex, follow">
    @endif
    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:title" content="@yield('metaTitle', $metaTitle ?? config('app.name'))">
    <meta property="og:description" content="@yield('metaDescription', $metaDescription ?? config('app.name'))">
    <meta property="og:locale" content="{{ str_replace('_', '-', app()->getLocale()) }}">
    @hasSection('ogImage')
        @yield('ogImage')
    @elseif($ogImage ?? null)
        <meta property="og:image" content="{{ $ogImage }}">
    @endif

    <meta name="csrf-token" content="{{ csrf_token() }}">

    @include('portfolio.components.seo-schema')

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&family=cormorant-garamond:400,500,600,700" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/portfolio.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="portfolio-page font-sans antialiased">
    <a href="#main-content" class="portfolio-skip-link">{{ __('portfolio.navigation.skip') }}</a>
    @include('portfolio.components.nav')

    <main id="main-content" tabindex="-1">
        @yield('content')
    </main>

    @stack('scripts')
    @livewireScriptConfig
</body>
</html>
