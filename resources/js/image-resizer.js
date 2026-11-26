const maxSide = 8192;
const maxPixels = 24_000_000;
const formats = { 'image/png': 'png', 'image/jpeg': 'jpg', 'image/webp': 'webp' };
const validSide = (value) => Number.isInteger(value) && value >= 1 && value <= maxSide;
const validSize = (width, height) => validSide(width) && validSide(height) && width * height <= maxPixels;

function drawImage(canvas, image, width, height, background = null) {
    canvas.width = width;
    canvas.height = height;
    const context = canvas.getContext('2d');
    if (background) {
        context.fillStyle = background;
        context.fillRect(0, 0, width, height);
    }
    context.imageSmoothingQuality = 'high';
    context.drawImage(image, 0, 0, width, height);
}

export function initializeImageResizer(root) {
    const find = (selector) => root.querySelector(selector);
    const fileInput = find('#editor-file');
    const widthInput = find('#resize-width');
    const heightInput = find('#resize-height');
    const lock = find('#resize-lock');
    const preview = find('canvas');
    const stage = find('.image-editor-stage');
    const download = find('[data-resize-download]');
    const status = find('[data-size-status]');
    const dimensions = find('[data-dimensions]');
    const empty = find('[data-empty]');
    const alert = find('[role="alert"]');
    let original;
    let filename;
    let fileVersion = 0;
    let exporting = false;
    let lastEdited = widthInput;

    function showError(message = '') {
        alert.textContent = message;
        alert.hidden = !message;
    }

    function updatePreview() {
        const width = widthInput.valueAsNumber;
        const height = heightInput.valueAsNumber;
        const valid = validSize(width, height);
        download.disabled = !valid || exporting;
        stage.hidden = !valid;
        empty.hidden = valid;
        dimensions.textContent = valid ? `${width} × ${height} px` : '';
        status.textContent = valid ? '' : 'Enter whole pixel values up to 8192 per side and 24 megapixels total.';
        if (!valid) {
            empty.textContent = 'Enter valid dimensions to preview the resize.';
            return;
        }

        const scale = Math.min(1, 960 / Math.max(width, height));
        drawImage(preview, original, Math.max(1, Math.round(width * scale)), Math.max(1, Math.round(height * scale)));
        stage.style.width = `min(100%, ${width}px, ${60 * width / height}vh)`;
    }

    function resetDimensions() {
        widthInput.value = original.naturalWidth;
        heightInput.value = original.naturalHeight;
        lastEdited = widthInput;
        updatePreview();
    }

    function updateDimensions(changed) {
        lastEdited = changed;
        if (lock.checked && validSide(changed.valueAsNumber)) {
            const ratio = original.naturalWidth / original.naturalHeight;
            if (changed === widthInput) {
                heightInput.value = Math.max(1, Math.round(widthInput.valueAsNumber / ratio));
            } else {
                widthInput.value = Math.max(1, Math.round(heightInput.valueAsNumber * ratio));
            }
        }
        updatePreview();
    }

    fileInput.addEventListener('change', async () => {
        const file = fileInput.files[0];
        if (!file) {
            return;
        }
        fileInput.value = '';
        const version = ++fileVersion;
        showError();
        if (file.type && !Object.hasOwn(formats, file.type)) {
            showError('Choose a PNG, JPEG or WebP image.');
            return;
        }

        const source = URL.createObjectURL(file);
        try {
            const image = new Image();
            image.src = source;
            await image.decode();
            if (version !== fileVersion) {
                return;
            }
            if (!validSize(image.naturalWidth, image.naturalHeight)) {
                showError('Choose an image up to 8192 pixels per side and 24 megapixels total.');
                return;
            }
            if (!preview.getContext('2d')) {
                showError('This browser could not initialize the image preview.');
                return;
            }

            original = image;
            filename = file.name.replace(/\.[^.]+$/, '') || 'image';
            find('[data-filename]').textContent = file.name;
            find('[data-original-dimensions]').textContent = `Original: ${image.naturalWidth} × ${image.naturalHeight} px`;
            find('fieldset').disabled = false;
            resetDimensions();
        } catch {
            if (version === fileVersion) {
                showError('The image could not be opened. Choose another image.');
            }
        } finally {
            URL.revokeObjectURL(source);
        }
    });

    widthInput.addEventListener('input', () => updateDimensions(widthInput));
    heightInput.addEventListener('input', () => updateDimensions(heightInput));
    lock.addEventListener('change', () => updateDimensions(lastEdited));
    find('[data-reset-size]').addEventListener('click', resetDimensions);

    download.addEventListener('click', async () => {
        const width = widthInput.valueAsNumber;
        const height = heightInput.valueAsNumber;
        if (!original || exporting || !validSize(width, height)) {
            return;
        }
        showError();
        const mime = find('#resize-format').value;
        const name = `${filename}-${width}x${height}.${formats[mime]}`;
        exporting = true;
        download.disabled = true;
        try {
            const output = document.createElement('canvas');
            drawImage(output, original, width, height, mime === 'image/jpeg' ? '#fff' : null);
            const blob = await new Promise((resolve) => output.toBlob(resolve, mime, 0.92));
            if (blob?.type !== mime) {
                showError('This browser could not export that format. Try PNG.');
                return;
            }

            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = name;
            document.body.append(link);
            link.click();
            link.remove();
            setTimeout(() => URL.revokeObjectURL(url), 1000);
        } catch {
            showError('The resized image could not be downloaded. Please try again.');
        } finally {
            exporting = false;
            download.disabled = !validSize(widthInput.valueAsNumber, heightInput.valueAsNumber);
        }
    });
}
