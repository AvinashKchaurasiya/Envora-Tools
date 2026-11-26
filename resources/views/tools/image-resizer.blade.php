<section class="container pt-5" aria-label="Image resizer workspace" data-image-resizer>
    <div class="image-editor">
        @include('tools.image-upload')
        <noscript>Enable JavaScript to resize images.</noscript>
        <div class="image-editor-layout">
            <div class="image-editor-preview">
                <p data-empty class="text-muted mb-0">Choose an image to preview the resize.</p>
                <div class="image-editor-stage" hidden>
                    <canvas role="img" aria-label="Resized image preview"></canvas>
                </div>
                <output data-dimensions class="image-editor-dimensions" aria-live="polite"></output>
            </div>
            <fieldset class="image-editor-controls" disabled>
                <h2>Resize image</h2>
                <p class="small text-muted" data-original-dimensions></p>
                <div class="image-editor-actions">
                    <label for="resize-width">Width (px)
                        <input id="resize-width" class="form-control" type="number" min="1" max="8192" step="1">
                    </label>
                    <label for="resize-height">Height (px)
                        <input id="resize-height" class="form-control" type="number" min="1" max="8192" step="1">
                    </label>
                </div>
                <div class="form-check mt-3">
                    <input type="checkbox" class="form-check-input" id="resize-lock" checked>
                    <label for="resize-lock" class="form-check-label">Keep aspect ratio</label>
                </div>
                <p class="small text-muted mt-3 mb-0" data-size-status></p>
                <button type="button" class="btn btn-light mt-3" data-reset-size>Reset dimensions</button>
                <div class="image-editor-export">
                    <label for="resize-format" class="form-label">Download format</label>
                    <div class="image-editor-actions">
                        <select id="resize-format" class="form-select">
                            <option value="image/png">PNG</option>
                            <option value="image/jpeg">JPEG</option>
                            <option value="image/webp">WebP</option>
                        </select>
                        <button type="button" class="btn btn-primary" data-resize-download>Download image</button>
                    </div>
                </div>
            </fieldset>
        </div>
    </div>
</section>
