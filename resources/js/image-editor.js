export function initializeImageEditor(editor) {
    const find = (selector) => editor.querySelector(selector);
    const fileInput = find('#editor-file');
    const canvas = find('canvas');
    const context = canvas.getContext('2d');
    const stage = find('.image-editor-stage');
    const controls = find('fieldset');
    const selection = find('.image-editor-selection');
    const cropPanel = find('#editor-crop');
    const cropButton = find('[data-action="crop"]');
    const applyCrop = find('[data-action="apply-crop"]');
    const downloadButton = find('[data-action="download"]');
    const format = find('#editor-format');
    const error = find('[role="alert"]');
    const filters = [...editor.querySelectorAll('[data-filter]')];
    const cropInputs = [...editor.querySelectorAll('[data-crop]')];
    const extensions = { 'image/png': 'png', 'image/jpeg': 'jpg', 'image/webp': 'webp' };
    let original;
    let filename;
    let loadVersion = 0;
    let drag;

    function showError(message = '') {
        error.textContent = message;
        error.hidden = !message;
    }

    function updatePreviewSize(width, height) {
        stage.style.width = `min(100%, ${width}px, ${60 * width / height}vh)`;
        find('[data-dimensions]').textContent = `${width} × ${height} px`;
    }

    function replacePreview(image, width, height) {
        canvas.width = width;
        canvas.height = height;
        context.drawImage(image, 0, 0);
        updatePreviewSize(width, height);
    }

    function filterStyle() {
        return filters.map(({ dataset, value }) => `${dataset.filter}(${value}%)`).join(' ');
    }

    function updateFilters() {
        for (const slider of filters) {
            slider.previousElementSibling.textContent = `${slider.value}%`;
        }
        canvas.style.filter = filterStyle();
    }

    function cropRectangle() {
        return Object.fromEntries(cropInputs.map((input) => [input.dataset.crop, input.valueAsNumber]));
    }

    function updateSelection() {
        const { x, y, width, height } = cropRectangle();
        const valid = [x, y, width, height].every(Number.isInteger)
            && x >= 0 && y >= 0 && width > 0 && height > 0
            && x + width <= canvas.width && y + height <= canvas.height;

        selection.hidden = !valid;
        applyCrop.disabled = !valid;
        if (valid) {
            selection.style.left = `${100 * x / canvas.width}%`;
            selection.style.top = `${100 * y / canvas.height}%`;
            selection.style.width = `${100 * width / canvas.width}%`;
            selection.style.height = `${100 * height / canvas.height}%`;
        }

        return valid;
    }

    function setCropRectangle(rectangle) {
        for (const input of cropInputs) {
            input.value = rectangle[input.dataset.crop];
        }
        updateSelection();
    }

    function toggleCrop(active) {
        cropPanel.hidden = !active;
        cropButton.setAttribute('aria-expanded', String(active));
        stage.classList.toggle('is-cropping', active);
        drag = undefined;
        selection.hidden = true;
        if (active) {
            setCropRectangle({ x: 0, y: 0, width: canvas.width, height: canvas.height });
        }
    }

    function resetEdits() {
        toggleCrop(false);
        replacePreview(original, original.naturalWidth, original.naturalHeight);
        for (const slider of filters) {
            slider.value = slider.defaultValue;
        }
        updateFilters();
    }

    fileInput.addEventListener('change', async () => {
        const file = fileInput.files[0];
        if (!file) {
            return;
        }

        fileInput.value = '';
        const version = ++loadVersion;
        showError();
        if (file.type && !Object.hasOwn(extensions, file.type)) {
            showError('Choose a PNG, JPEG or WebP image.');
            return;
        }

        const source = URL.createObjectURL(file);
        const image = new Image();
        try {
            image.src = source;
            await image.decode();
            if (version !== loadVersion) {
                return;
            }
            if (!context || image.naturalWidth > 8192 || image.naturalHeight > 8192
                || image.naturalWidth * image.naturalHeight > 24_000_000) {
                showError('Choose an image up to 24 megapixels and 8192 pixels on either side.');
                return;
            }

            original = image;
            filename = file.name.replace(/\.[^.]+$/, '') || 'image';
            resetEdits();
            find('[data-filename]').textContent = file.name;
            stage.hidden = false;
            find('[data-empty]').hidden = true;
            controls.disabled = false;
        } catch {
            if (version === loadVersion) {
                showError('The image could not be opened. Choose another image.');
            }
        } finally {
            URL.revokeObjectURL(source);
        }
    });

    function transform(action) {
        const width = canvas.width;
        const height = canvas.height;
        const rotating = action.startsWith('rotate');
        const transformed = document.createElement('canvas');
        transformed.width = rotating ? height : width;
        transformed.height = rotating ? width : height;
        const transformedContext = transformed.getContext('2d');
        transformedContext.translate(transformed.width / 2, transformed.height / 2);
        if (rotating) {
            transformedContext.rotate(action === 'rotate-right' ? Math.PI / 2 : -Math.PI / 2);
        } else {
            transformedContext.scale(action === 'flip-horizontal' ? -1 : 1, action === 'flip-vertical' ? -1 : 1);
        }
        transformedContext.drawImage(canvas, -width / 2, -height / 2);
        toggleCrop(false);
        replacePreview(transformed, transformed.width, transformed.height);
    }

    function crop() {
        if (!updateSelection()) {
            return;
        }

        const { x, y, width, height } = cropRectangle();
        const cropped = document.createElement('canvas');
        cropped.width = width;
        cropped.height = height;
        cropped.getContext('2d').drawImage(canvas, x, y, width, height, 0, 0, width, height);
        toggleCrop(false);
        replacePreview(cropped, width, height);
        cropButton.focus();
    }

    function previewPoint(event) {
        const bounds = canvas.getBoundingClientRect();
        const x = Math.round((event.clientX - bounds.left) * canvas.width / bounds.width);
        const y = Math.round((event.clientY - bounds.top) * canvas.height / bounds.height);
        return {
            x: Math.max(0, Math.min(canvas.width, x)),
            y: Math.max(0, Math.min(canvas.height, y)),
        };
    }

    stage.addEventListener('pointerdown', (event) => {
        if (cropPanel.hidden || drag || event.button !== 0) {
            return;
        }
        stage.setPointerCapture(event.pointerId);
        const handle = event.target.closest('[data-crop-handle]')?.dataset.cropHandle;
        drag = {
            ...previewPoint(event),
            pointerId: event.pointerId,
            handle,
            rectangle: selection.contains(event.target) ? cropRectangle() : null,
        };
    });

    function updateDrag(event) {
        if (drag?.pointerId !== event.pointerId) {
            return;
        }
        const point = previewPoint(event);
        if (drag.rectangle) {
            const { x, y, width, height } = drag.rectangle;
            const deltaX = point.x - drag.x;
            const deltaY = point.y - drag.y;
            const clamp = (value, min, max) => Math.min(max, Math.max(min, value));

            if (!drag.handle) {
                setCropRectangle({
                    x: clamp(x + deltaX, 0, canvas.width - width),
                    y: clamp(y + deltaY, 0, canvas.height - height),
                    width,
                    height,
                });
                return;
            }

            const right = x + width;
            const bottom = y + height;
            const leftEdge = drag.handle.includes('w') ? clamp(x + deltaX, 0, right - 1) : x;
            const topEdge = drag.handle.includes('n') ? clamp(y + deltaY, 0, bottom - 1) : y;
            const rightEdge = drag.handle.includes('e') ? clamp(right + deltaX, x + 1, canvas.width) : right;
            const bottomEdge = drag.handle.includes('s') ? clamp(bottom + deltaY, y + 1, canvas.height) : bottom;
            setCropRectangle({ x: leftEdge, y: topEdge, width: rightEdge - leftEdge, height: bottomEdge - topEdge });
            return;
        }

        if (point.x === drag.x && point.y === drag.y) {
            return;
        }
        setCropRectangle({
            x: Math.min(point.x, drag.x),
            y: Math.min(point.y, drag.y),
            width: Math.abs(point.x - drag.x),
            height: Math.abs(point.y - drag.y),
        });
    }

    stage.addEventListener('pointermove', updateDrag);
    stage.addEventListener('pointerup', (event) => {
        updateDrag(event);
        if (drag?.pointerId === event.pointerId) {
            drag = undefined;
        }
    });
    stage.addEventListener('lostpointercapture', (event) => {
        if (drag?.pointerId === event.pointerId) {
            drag = undefined;
        }
    });

    function applyPixelAdjustments(exportContext) {
        const [brightness, contrast, saturation] = filters.map((slider) => Number(slider.value) / 100);
        const pixels = exportContext.getImageData(0, 0, canvas.width, canvas.height);
        const { data } = pixels;
        const adjust = (value) => Math.max(0, Math.min(255, (Math.min(255, value * brightness) - 127.5) * contrast + 127.5));

        for (let index = 0; index < data.length; index += 4) {
            const red = adjust(data[index]);
            const green = adjust(data[index + 1]);
            const blue = adjust(data[index + 2]);
            const luminance = 0.213 * red + 0.715 * green + 0.072 * blue;
            data[index] = luminance + (red - luminance) * saturation;
            data[index + 1] = luminance + (green - luminance) * saturation;
            data[index + 2] = luminance + (blue - luminance) * saturation;
        }
        exportContext.putImageData(pixels, 0, 0);
    }

    async function download() {
        const mime = format.value;
        const downloadName = `${filename}-edited.${extensions[mime]}`;
        downloadButton.disabled = true;
        try {
            const output = document.createElement('canvas');
            output.width = canvas.width;
            output.height = canvas.height;
            const exportContext = output.getContext('2d');
            if ('filter' in exportContext) {
                exportContext.filter = filterStyle();
                exportContext.drawImage(canvas, 0, 0);
                exportContext.filter = 'none';
            } else {
                exportContext.drawImage(canvas, 0, 0);
                applyPixelAdjustments(exportContext);
            }
            if (mime === 'image/jpeg') {
                exportContext.globalCompositeOperation = 'destination-over';
                exportContext.fillStyle = '#fff';
                exportContext.fillRect(0, 0, output.width, output.height);
            }

            const blob = await new Promise((resolve) => output.toBlob(resolve, mime, 0.92));
            if (blob?.type !== mime) {
                showError('This browser could not export that format. Try PNG.');
                return;
            }

            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            link.href = url;
            link.download = downloadName;
            document.body.append(link);
            link.click();
            link.remove();
            setTimeout(() => URL.revokeObjectURL(url), 1000);
        } catch {
            showError('The image could not be downloaded. Please try again.');
        } finally {
            downloadButton.disabled = false;
        }
    }

    for (const input of cropInputs) {
        input.addEventListener('input', updateSelection);
    }
    for (const slider of filters) {
        slider.addEventListener('input', updateFilters);
    }

    controls.addEventListener('click', (event) => {
        const action = event.target.closest('[data-action]')?.dataset.action;
        if (!action || !original) {
            return;
        }

        showError();
        switch (action) {
            case 'crop':
                toggleCrop(cropPanel.hidden);
                break;
            case 'apply-crop':
                crop();
                break;
            case 'cancel-crop':
                toggleCrop(false);
                cropButton.focus();
                break;
            case 'reset':
                resetEdits();
                break;
            case 'download':
                download();
                break;
            default:
                transform(action);
        }
    });
}
