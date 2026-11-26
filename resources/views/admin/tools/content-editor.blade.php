@php
    $contentBlocks = old('content_blocks', $tool->content_blocks);
    if (!is_array($contentBlocks) || !array_is_list($contentBlocks)) {
        $contentBlocks = $tool->content_blocks;
    }
    $legacyDescription = old('description', $tool->description);
@endphp
<section class="col-12" aria-labelledby="tool-content-label" data-tool-content>
    <h3 class="form-label fw-semibold" id="tool-content-label">Tool page content</h3>
    <p class="small text-muted mb-2">Use headings, paragraphs and FAQ blocks to explain how to use this tool. Use the +
        menu to add a block.</p>
    <input type="hidden" name="content_blocks" value="{{ json_encode($contentBlocks ?? []) }}" disabled>
    <div class="tool-content-editor rounded border" data-editor-holder aria-labelledby="tool-content-label" hidden>
    </div>
    @if ($contentBlocks === null)
        <textarea class="form-control" name="description" aria-labelledby="tool-content-label" rows="5"
            maxlength="5000">{{ $legacyDescription }}</textarea>
    @endif
    <p class="text-danger small mt-2 mb-0" role="alert" data-editor-status hidden></p>
    @error('content_blocks')
        <p class="text-danger small mt-2 mb-0">{{ $message }}</p>
    @enderror
    @foreach ($errors->get('content_blocks.*') as $messages)
        @foreach ($messages as $message)
            <p class="text-danger small mt-2 mb-0">{{ $message }}</p>
        @endforeach
    @endforeach
</section>