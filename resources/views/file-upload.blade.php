<div @class(['file-upload', 'file-upload-compact' => $fileCompact ?? false, 'file-upload-invalid' => $fileError ?? false]) data-file-upload>
    <div class="file-upload-info">
        <span class="file-upload-icon" aria-hidden="true">&uarr;</span>
        <div class="file-upload-copy">
            <strong id="{{ $fileId }}-label">{{ $fileLabel }}</strong>
            @if (!empty($fileHelp))
                <p id="{{ $fileId }}-help">{{ $fileHelp }}</p>
            @endif
            <p class="file-upload-selection" @if ($fileManaged ?? false) data-filename @else data-file-upload-status @endif role="status"></p>
        </div>
    </div>
    <label class="file-upload-button">
        Browse files
        <input type="file" id="{{ $fileId }}" @if (!empty($fileName)) name="{{ $fileName }}" @endif
            accept="{{ $fileAccept }}" aria-labelledby="{{ $fileId }}-label"
            @if (!empty($fileHelp) || !empty($fileError)) aria-describedby="{{ trim((!empty($fileHelp) ? $fileId.'-help ' : '').(!empty($fileError) ? $fileId.'-error' : '')) }}" @endif
            @if (!empty($fileError)) aria-invalid="true" @endif
            @if ($fileMultiple ?? false) multiple @endif @required($fileRequired ?? false)>
    </label>
</div>
@if (!empty($fileError))
    <p class="small text-danger mt-2 mb-0" id="{{ $fileId }}-error">{{ $fileError }}</p>
@endif
