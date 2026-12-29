@extends('layouts.portfolio')

@section('metaTitle', __('project_demos.title').' — '.config('app.name'))
@section('metaDescription', __('project_demos.intro'))

@section('content')
    <section class="portfolio-detail">
        <div class="portfolio-container">
            <a class="portfolio-detail__back" href="{{ route('home').'#portfolio' }}">← {{ __('portfolio.projects.back') }}</a>
            <header class="portfolio-detail__header">
                <h1 class="portfolio-detail__title">{{ __('project_demos.title') }}</h1>
                <p>{{ __('project_demos.intro') }}</p>
            </header>
            <nav class="portfolio-demo-filters" aria-label="{{ __('project_demos.filter') }}">
                <a href="{{ route('demos.index') }}" @if(!$type) aria-current="page" @endif>{{ __('project_demos.all') }}</a>
                @foreach(\App\Models\ProjectDemo::TYPES as $option)
                    <a href="{{ route('demos.index', ['type' => $option]) }}" @if($type === $option) aria-current="page" @endif>{{ __('project_demos.types.'.$option) }}</a>
                @endforeach
            </nav>
            @if($demos->isEmpty())
                <p>{{ __('project_demos.empty') }}</p>
            @else
                <div class="portfolio-demo-grid">
                    @foreach($demos as $demo)
                        <x-portfolio.demo-card :demo="$demo" :standalone="true" :priority="$loop->first" />
                    @endforeach
                </div>
                @if($demos->hasPages())
                    <nav class="portfolio-demo-pagination" aria-label="{{ __('project_demos.pagination') }}">
                        @if($demos->previousPageUrl())
                            <a href="{{ $demos->previousPageUrl() }}">{{ __('pagination.previous') }}</a>
                        @endif
                        @if($demos->nextPageUrl())
                            <a href="{{ $demos->nextPageUrl() }}">{{ __('pagination.next') }}</a>
                        @endif
                    </nav>
                @endif
            @endif
        </div>
    </section>
@endsection
