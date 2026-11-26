@extends('admin.layouts.app')
@section('title','Website Settings') @section('page_heading','Website Settings')
@section('content')
<form action="{{ route('admin.settings.update') }}" method="post" enctype="multipart/form-data">@csrf @method('PUT')
@if($errors->any())<div class="alert alert-danger">Please review the highlighted fields.</div>@endif
@php
$textFields=['website_name'=>'Website name *','tagline'=>'Tagline','default_meta_title'=>'Default meta title','canonical_url'=>'Canonical website URL','contact_email'=>'Contact email','contact_phone'=>'Contact phone','facebook_url'=>'Facebook URL','instagram_url'=>'Instagram URL','linkedin_url'=>'LinkedIn URL','youtube_url'=>'YouTube URL'];
@endphp
<section class="card settings-section mb-4"><div class="card-body p-4"><p class="eyebrow mb-1">General & SEO</p><h2 class="h5">Website identity</h2><div class="row g-4 mt-1">@foreach($textFields as $field=>$label)<div class="col-md-6"><label class="form-label" for="{{ $field }}">{{ $label }}</label><input class="form-control @error($field) is-invalid @enderror" id="{{ $field }}" name="{{ $field }}" value="{{ old($field,$setting->getAttribute($field)) }}" @required($field==='website_name')>@error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror</div>@endforeach<div class="col-12"><label class="form-label" for="default_meta_description">Meta description</label><textarea class="form-control" id="default_meta_description" name="default_meta_description" maxlength="160">{{ old('default_meta_description',$setting->default_meta_description) }}</textarea></div><div class="col-12"><label class="form-label" for="meta_keywords">Keywords</label><input class="form-control" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords',$setting->meta_keywords) }}"></div><div class="col-12"><input type="hidden" name="allow_search_indexing" value="0"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="allow_search_indexing" name="allow_search_indexing" value="1" @checked(old('allow_search_indexing',$setting->allow_search_indexing))><label class="form-check-label" for="allow_search_indexing">Allow search engine indexing</label></div></div></div></div></section>
<section class="card settings-section mb-4">
    <div class="card-body p-4">
        <p class="eyebrow mb-1">Branding</p>
        <h2 class="h5">Logos & browser icon</h2>
        <div class="row g-4 mt-1">
            @foreach (['header_logo' => 'Header logo', 'footer_logo' => 'Footer logo', 'favicon' => 'Favicon', 'og_image' => 'Social sharing image'] as $field => $label)
                <div class="col-md-6">
                    @if ($setting->getAttribute($field))
                        <div class="asset-preview"><img src="{{ asset('storage/'.$setting->getAttribute($field)) }}" alt="Current {{ strtolower($label) }}"></div>
                    @endif
                    @include('file-upload', [
                        'fileId' => $field,
                        'fileName' => $field,
                        'fileLabel' => $label,
                        'fileAccept' => $field === 'favicon' ? '.ico,.png' : 'image/png,image/jpeg,image/webp',
                        'fileHelp' => $field === 'favicon' ? 'ICO or PNG' : 'PNG, JPEG or WebP',
                        'fileCompact' => true,
                        'fileError' => $errors->first($field),
                    ])
                </div>
            @endforeach
        </div>
    </div>
</section>
<section class="card settings-section mb-4"><div class="card-body p-4"><p class="eyebrow mb-1">Public details</p><h2 class="h5">Contact & footer</h2><div class="row g-4"><div class="col-12"><label class="form-label" for="address">Address</label><textarea class="form-control" id="address" name="address">{{ old('address',$setting->address) }}</textarea></div><div class="col-12"><label class="form-label" for="footer_text">Footer text</label><textarea class="form-control" id="footer_text" name="footer_text">{{ old('footer_text',$setting->footer_text) }}</textarea></div></div></div></section>
<section class="card settings-section mb-4">
    <div class="card-body p-4">
        <h2 class="h5">All Tools page</h2>
        <label class="form-label" for="tools_intro">Short description</label>
        <textarea class="form-control @error('tools_intro') is-invalid @enderror" id="tools_intro" name="tools_intro"
            rows="2" maxlength="180" aria-describedby="tools-intro-help">{{ old('tools_intro', $setting->tools_intro) }}</textarea>
        <div id="tools-intro-help" class="form-text">Shown below the All Tools heading.</div>
        @error('tools_intro')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</section>
<section class="card settings-section mb-4">
    <div class="card-body p-4">
        <h2 class="h5 mb-3">Admin sidebar icons</h2>
        <div class="row g-3">
            @foreach (config('admin.sidebar') as $key => $item)
                <div class="col-md-6 col-xl-4">
                    <label class="form-label" for="menu-icon-{{ $key }}">{{ $item['label'] }}</label>
                    <select class="form-select @error('admin_menu_icons.'.$key) is-invalid @enderror" id="menu-icon-{{ $key }}" name="admin_menu_icons[{{ $key }}]">
                        <option value="">Default ({{ config('admin.sidebar_icons.'.$item['icon'].'.label') }})</option>
                        @foreach (config('admin.sidebar_icons') as $icon => $option)
                            <option value="{{ $icon }}" @selected(old('admin_menu_icons.'.$key, $setting->admin_menu_icons[$key] ?? null) === $icon)>
                                {{ $option['symbol'] }} {{ $option['label'] }}
                            </option>
                        @endforeach
                    </select>
                    @error('admin_menu_icons.'.$key)<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            @endforeach
        </div>
    </div>
</section>
<div class="save-bar"><span class="text-muted">Changes become live after saving.</span><button class="btn btn-primary btn-lg">Save settings</button></div></form>
@endsection
