<section class="container pt-5" aria-label="Cropper workspace" data-image-editor>
    <div class="image-editor">
        @include('tools.image-upload')
        <noscript>Enable JavaScript to edit images.</noscript>
        <div class="image-editor-layout">
            <div class="image-editor-preview">
                <p data-empty class="text-muted mb-0">Choose an image to start editing.</p>
                <div class="image-editor-stage" hidden>
                    <canvas role="img" aria-label="Image preview"></canvas>
                    <div class="image-editor-selection" aria-hidden="true" hidden>
                        @foreach (['nw', 'n', 'ne', 'e', 'se', 's', 'sw', 'w'] as $handle)
                            <span data-crop-handle="{{ $handle }}"></span>
                        @endforeach
                    </div>
                </div>
                <output data-dimensions class="image-editor-dimensions" aria-live="polite"></output>
            </div>
            <fieldset class="image-editor-controls" disabled>
                <h2>Transform</h2>
                <div class="image-editor-actions">
                    <button type="button" class="btn btn-light" data-action="rotate-left">Rotate left</button>
                    <button type="button" class="btn btn-light" data-action="rotate-right">Rotate right</button>
                    <button type="button" class="btn btn-light" data-action="flip-horizontal">Flip horizontal</button>
                    <button type="button" class="btn btn-light" data-action="flip-vertical">Flip vertical</button>
                    <button type="button" class="btn btn-light" data-action="crop" aria-expanded="false" aria-controls="editor-crop">Crop</button>
                    <button type="button" class="btn btn-light" data-action="reset">Reset edits</button>
                </div>

                <div id="editor-crop" class="image-editor-crop" hidden>
                    <p class="small mb-2">Drag the handles to resize the crop box or drag inside it to move it. You can also enter exact values in pixels.</p>
                    <div class="image-editor-actions mb-2">
                        @foreach (['x' => 'Left', 'y' => 'Top', 'width' => 'Width', 'height' => 'Height'] as $key => $label)
                            <label class="small">{{ $label }}
                                <input type="number" min="{{ in_array($key, ['x', 'y']) ? 0 : 1 }}" step="1" class="form-control" data-crop="{{ $key }}">
                            </label>
                        @endforeach
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" data-action="apply-crop">Apply crop</button>
                    <button type="button" class="btn btn-light btn-sm" data-action="cancel-crop">Cancel</button>
                </div>

                <h2>Adjustments</h2>
                @foreach (['brightness' => 'Brightness', 'contrast' => 'Contrast', 'saturate' => 'Saturation'] as $filter => $label)
                    <div class="image-editor-slider">
                        <label for="editor-{{ $filter }}">{{ $label }}</label>
                        <output for="editor-{{ $filter }}">100%</output>
                        <input type="range" id="editor-{{ $filter }}" class="form-range" min="0" max="200" value="100" data-filter="{{ $filter }}">
                    </div>
                @endforeach

                <div class="image-editor-export">
                    <label for="editor-format" class="form-label">Download format</label>
                    <div class="image-editor-actions">
                        <select id="editor-format" class="form-select">
                            <option value="image/png">PNG</option>
                            <option value="image/jpeg">JPEG</option>
                            <option value="image/webp">WebP</option>
                        </select>
                        <button type="button" class="btn btn-primary" data-action="download">Download image</button>
                    </div>
                </div>
            </fieldset>
        </div>
    </div>
</section>
