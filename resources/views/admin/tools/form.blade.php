@extends('admin.layouts.app')
@section('title', $tool->exists ? 'Edit Tool' : 'Add Tool') @section('page_heading', $tool->exists ? 'Edit Tool' : 'Add Tool')
@section('content')
    <form method="post" enctype="multipart/form-data" data-tool-form
        action="{{ $tool->exists ? route('admin.tools.update', $tool) : route('admin.tools.store') }}">@csrf @if($tool->exists)
        @method('PUT') @endif
        @if ($errors->any())
            <div class="alert alert-danger" id="tool-save-errors" role="alert">
                <strong>Tool could not be saved.</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="card settings-section mb-4">
            <div class="card-body p-4">
                <h2 class="h5 mb-4">Tool details</h2>
                <div class="row g-4">
                    <div class="col-md-6"><label class="form-label">Name *</label><input
                            class="form-control @error('name') is-invalid @enderror" name="name"
                            value="{{ old('name', $tool->name) }}" required>@error('name')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6"><label class="form-label">Category *</label><select class="form-select"
                            name="tool_category_id" required>
                            <option value="">Select category</option>@foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected(old('tool_category_id', $tool->tool_category_id) == $category->id)>
                            {{ $category->name }}</option>@endforeach
                        </select></div>
                    <div class="col-md-6"><label class="form-label">Slug</label><input class="form-control" name="slug"
                            value="{{ old('slug', $tool->slug) }}" placeholder="auto-generated"></div>
                    <div class="col-md-3"><label class="form-label">Icon letters</label><input class="form-control"
                            name="icon" maxlength="10" value="{{ old('icon', $tool->icon) }}" placeholder="JS"></div>
                    <div class="col-md-3"><label class="form-label">Order</label><input type="number" min="0"
                            class="form-control" name="menu_order" value="{{ old('menu_order', $tool->menu_order ?? 0) }}">
                    </div>
                    <div class="col-12"><label class="form-label">Short description *</label><textarea class="form-control"
                            name="short_description" maxlength="255"
                            required>{{ old('short_description', $tool->short_description) }}</textarea></div>
                    @include('admin.tools.content-editor')
                    <div class="col-12"><label class="form-label">External tool URL <small class="text-muted">(leave empty
                                for internal page)</small></label><input type="url" class="form-control" name="external_url"
                            value="{{ old('external_url', $tool->external_url) }}"></div>
                    <div class="col-md-4"><input type="hidden" name="is_active" value="0">
                        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active"
                                value="1" @checked(old('is_active', $tool->is_active ?? true))><label
                                class="form-check-label">Published</label></div>
                    </div>
                    <div class="col-md-4"><input type="hidden" name="is_featured" value="0">
                        <div class="form-check form-switch"><input class="form-check-input" type="checkbox"
                                name="is_featured" value="1" @checked(old('is_featured', $tool->is_featured ?? false))><label
                                class="form-check-label">Featured on homepage</label></div>
                    </div>
                    <div class="col-md-4"><input type="hidden" name="allow_search_indexing" value="0">
                        <div class="form-check form-switch"><input class="form-check-input" type="checkbox"
                                name="allow_search_indexing" value="1"
                                @checked(old('allow_search_indexing', $tool->allow_search_indexing ?? true))><label
                                class="form-check-label">Allow indexing</label></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card settings-section">
            <div class="card-body p-4">
                <h2 class="h5 mb-4">Tool SEO</h2>
                <div class="row g-4">
                    <div class="col-md-6"><label class="form-label">Meta title</label><input class="form-control"
                            name="meta_title" maxlength="70" value="{{ old('meta_title', $tool->meta_title) }}"></div>
                    <div class="col-md-6"><label class="form-label">Canonical URL</label><input type="url"
                            class="form-control" name="canonical_url"
                            value="{{ old('canonical_url', $tool->canonical_url) }}"></div>
                    <div class="col-12"><label class="form-label">Meta description</label><textarea class="form-control"
                            name="meta_description"
                            maxlength="160">{{ old('meta_description', $tool->meta_description) }}</textarea></div>
                    <div class="col-12"><label class="form-label">Meta keywords</label><input class="form-control"
                            name="meta_keywords" value="{{ old('meta_keywords', $tool->meta_keywords) }}"></div>
                    <div class="col-12">
                        @if ($tool->og_image)
                            <div class="asset-preview"><img src="{{ asset('storage/' . $tool->og_image) }}" alt="Current OG image"></div>
                        @endif
                        @include('file-upload', [
                            'fileId' => 'og_image',
                            'fileName' => 'og_image',
                            'fileLabel' => 'OG image',
                            'fileAccept' => 'image/png,image/jpeg,image/webp',
                            'fileHelp' => 'PNG, JPEG or WebP',
                            'fileCompact' => true,
                            'fileError' => $errors->first('og_image'),
                        ])
                    </div>
                </div>
            </div>
        </div>
        <div class="save-bar mt-4">
            <a class="btn btn-light" href="{{ route('admin.tools.index') }}">Cancel</a>
            @if ($errors->any())
                <a class="small text-danger" href="#tool-save-errors">{{ $errors->first() }}</a>
            @endif
            <span class="small" data-tool-save-status role="status"></span>
            <button type="submit" class="btn btn-primary">Save tool</button>
        </div>
    </form>
@endsection
