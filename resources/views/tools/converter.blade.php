@php
    [$source, $target] = explode('-to-', $tool->editor, 2);
    $accept = match ($source) {
        'image' => '.jpg,.jpeg,.png,.webp,.svg,.heic,.heif,.avif,.bmp,.gif,.tiff,.tif,.ico',
        'jpg' => '.jpg,.jpeg',
        'tiff' => '.tif,.tiff',
        'heic' => '.heic,.heif',
        default => '.'.$source,
    };
@endphp
<section class="container pt-5" aria-label="{{ $tool->name }} workspace" data-converter="{{ $tool->editor }}">
    <form class="tool-content-card converter-workspace">
        <h2>{{ $tool->name }}</h2>
        @if ($source === 'base64')
            <label for="converter-text" class="form-label">Base64 input</label>
            <textarea id="converter-text" class="form-control" rows="5" placeholder="Paste Base64 or an image data URL" required></textarea>
        @else
            @include('file-upload', [
                'fileId' => 'converter-file',
                'fileLabel' => $target === 'pdf' ? 'Choose images' : 'Choose a file',
                'fileAccept' => $accept,
                'fileHelp' => ($target === 'pdf' ? 'Up to 10 images · ' : '').'Supported files: '.$accept,
                'fileMultiple' => $target === 'pdf',
                'fileRequired' => true,
            ])
        @endif
        @if ($source === 'pdf')
            <div class="converter-fields">
                <label for="converter-page">Page number
                    <input id="converter-page" class="form-control" type="number" min="1" step="1" value="1" required>
                </label>
                <label for="converter-format">Image format
                    <select id="converter-format" class="form-select">
                        <option value="png">PNG</option>
                        <option value="jpg">JPG</option>
                    </select>
                </label>
            </div>
        @endif
        @if ($target === 'ico')
            <label for="converter-icon-size">Icon size
                <select id="converter-icon-size" class="form-select">
                    @foreach ([16, 32, 48, 64, 128, 256] as $size)
                        <option value="{{ $size }}" @selected($size === 256)>{{ $size }} × {{ $size }} px</option>
                    @endforeach
                </select>
            </label>
        @endif
        <p class="small mb-0">Files are processed in your browser.@if ($target === 'svg') The original image is embedded inside the SVG.@elseif (in_array($source, ['gif', 'tiff', 'ico'], true) && $target !== 'webp') The first frame or page is converted.@endif</p>
        <div class="converter-actions">
            <button class="btn btn-primary" type="submit" disabled>Convert</button>
            <a class="btn btn-outline-primary" data-converter-download hidden>Download</a>
        </div>
        <p data-converter-status role="status" class="small mb-0"></p>
        @if ($target === 'base64')
            <div data-converter-text-result hidden>
                <label for="converter-result" class="form-label">Base64 data URL</label>
                <textarea id="converter-result" class="form-control" rows="5" readonly></textarea>
            </div>
        @endif
        <noscript>Enable JavaScript to convert files.</noscript>
    </form>
</section>
