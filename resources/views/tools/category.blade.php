@extends('layouts.app')
@section('title',$category->meta_title ?: $category->name)
@section('meta_description',$category->meta_description ?: $category->description)
@section('canonical',route('tool-categories.show',$category))
@section('content')
<section class="tool-page-hero"><div class="container py-5"><span class="section-kicker">Tool category</span><h1>{{ $category->name }}</h1><p>{{ $category->description }}</p></div></section>
<section class="tools-section section-space"><div class="container"><div class="row g-4">@forelse($category->tools as $tool)<div class="col-md-6 col-lg-4"><a class="tool-card" href="{{ $tool->external_url ?: route('tools.show',$tool) }}"><span class="tool-icon">{{ $tool->icon ?: 'TL' }}</span><span><strong>{{ $tool->name }}</strong><small>{{ $tool->short_description }}</small></span><span class="tool-open">Open</span></a></div>@empty<div class="col-12 text-center text-muted py-5">No published tools in this category yet.</div>@endforelse</div></div></section>
@endsection
