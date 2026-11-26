@extends('layouts.app')
@section('title',$tool->meta_title ?: $tool->name)
@section('meta_description',$tool->meta_description ?: $tool->short_description)
@section('meta_keywords', $tool->meta_keywords ?? '')
@section('robots',$tool->allow_search_indexing ? 'index,follow' : 'noindex,nofollow')
@if($tool->og_image) @section('og_image',asset('storage/'.$tool->og_image)) @endif
@section('canonical',$tool->canonical_url ?: route('tools.show',$tool))
@section('content')
    <h1 class="visually-hidden">{{ $tool->name }}</h1>

    @if ($tool->editor === \App\Models\Tool::IMAGE_EDITOR)
        @include('tools.image-editor')
    @elseif ($tool->editor === \App\Models\Tool::IMAGE_RESIZER)
        @include('tools.image-resizer')
    @elseif (in_array($tool->editor, config('converters.tools'), true))
        @include('tools.converter')
    @endif

    <section class="py-4 py-lg-5">
        <div class="container">
            <div class="tool-content-card">
                @if ($tool->external_url)
                    <a class="btn btn-primary mb-4" href="{{ $tool->external_url }}" target="_blank" rel="noopener">Open tool</a>
                @endif
                @forelse ($tool->content_blocks ?? [] as $block)
                    @switch($block['type'])
                        @case('heading')
                            <h2>{{ $block['data']['text'] }}</h2>
                            @break
                        @case('paragraph')
                            <p>{{ $block['data']['text'] }}</p>
                            @break
                        @case('faq')
                            <details class="tool-faq">
                                <summary>{{ $block['data']['question'] }}</summary>
                                <p>{{ $block['data']['answer'] }}</p>
                            </details>
                            @break
                    @endswitch
                @empty
                    <h2>About this tool</h2>
                    <p>{{ ($tool->content_blocks === null ? $tool->description : null) ?: $tool->short_description }}</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
