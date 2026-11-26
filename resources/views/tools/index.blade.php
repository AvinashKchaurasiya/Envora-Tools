@extends('layouts.app')

@section('title', 'All Tools')
@section('meta_description', 'Browse all available tools by category.')
@section('canonical', route('tools.index'))

@section('content')
    <div class="tools-catalog py-4 py-lg-5">
        <div class="container">
            <header class="tools-catalog-intro">
                <h1>All Tools</h1>
                @if ($websiteSetting?->tools_intro)
                    <p>{{ $websiteSetting->tools_intro }}</p>
                @endif
            </header>
            <div class="d-grid gap-4">
            @forelse ($groups as $tools)
                @php($category = $tools->first()->category)
                <section class="tools-catalog-category">
                    <header class="tools-catalog-category-header">
                        <h2><a href="{{ route('tool-categories.show', $category) }}">{{ $category->name }}</a></h2>
                        @if ($category->description)
                            <p>{{ $category->description }}</p>
                        @endif
                    </header>
                    <div class="tools-catalog-grid">
                        @foreach ($tools as $tool)
                            <a class="tools-catalog-card" href="{{ route('tools.show', $tool) }}">
                                <span class="tools-catalog-icon" aria-hidden="true">{{ $tool->icon ?: 'TL' }}</span>
                                <h3>{{ $tool->name }}</h3>
                                <p>{{ $tool->short_description }}</p>
                                <span class="tools-catalog-action" aria-hidden="true">Open tool <span>&rarr;</span></span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @empty
                <p class="text-center text-muted">No published tools yet.</p>
            @endforelse
            </div>
        </div>
    </div>
@endsection
