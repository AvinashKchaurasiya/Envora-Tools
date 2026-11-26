@include('file-upload', [
    'fileId' => 'editor-file',
    'fileLabel' => 'Choose an image',
    'fileAccept' => 'image/png,image/jpeg,image/webp',
    'fileHelp' => 'PNG, JPEG or WebP. Your image stays in your browser.',
    'fileManaged' => true,
])
<p class="image-editor-error text-danger" role="alert" hidden></p>
