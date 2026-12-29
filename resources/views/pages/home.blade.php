@extends('layouts.portfolio')

@section('content')
    @include('portfolio.components.hero', $hero)
    <x-portfolio.case-studies :projects="$projects" />
    <x-portfolio.project-grid :projects="$projects" :categories="$categories" />
    <x-portfolio.demo-section :demos="$featuredDemos" />
    @include('portfolio.components.offers')
    @include('portfolio.components.services', ['services' => $services])
    @include('portfolio.components.about', $about)
    @include('portfolio.components.skills', ['skillsGrouped' => $skillsGrouped])
    @include('portfolio.components.blog', ['blogPosts' => $blogPosts])
    @include('portfolio.components.contact', $contact)
    @include('portfolio.components.calendly', ['calendlyUrl' => $contact['calendlyUrl'] ?? null])
@endsection
