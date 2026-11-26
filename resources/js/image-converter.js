const imageTypes = {
    jpg: 'image/jpeg', png: 'image/png', webp: 'image/webp', svg: 'image/svg+xml',
    heic: 'image/heic', avif: 'image/avif', bmp: 'image/bmp', gif: 'image/gif',
    tiff: 'image/tiff', ico: 'image/x-icon',
};
const maxBytes = 20 * 1024 * 1024;
const textDecoder = new TextDecoder();

function identify(bytes) {
    const ascii = (start, end) => String.fromCharCode(...bytes.subarray(start, end));
    const starts = (...signature) => signature.every((byte, index) => bytes[index] === byte);
    if (starts(0xff, 0xd8, 0xff)) return 'jpg';
    if (starts(0x89, 0x50, 0x4e, 0x47, 0x0d, 0x0a, 0x1a, 0x0a)) return 'png';
    if (ascii(0, 4) === 'RIFF' && ascii(8, 12) === 'WEBP') return 'webp';
    if (['GIF87a', 'GIF89a'].includes(ascii(0, 6))) return 'gif';
    if (ascii(0, 2) === 'BM') return 'bmp';
    if (starts(0, 0, 1, 0)) return 'ico';
    if (starts(0x49, 0x49, 42, 0) || starts(0x4d, 0x4d, 0, 42) || starts(0x49, 0x49, 43, 0) || starts(0x4d, 0x4d, 0, 43)) return 'tiff';
    if (ascii(4, 8) === 'ftyp') {
        const brands = [ascii(8, 12)];
        const boxLength = new DataView(bytes.buffer, bytes.byteOffset, bytes.byteLength).getUint32(0);
        for (let index = 16; index + 4 <= Math.min(boxLength, bytes.length, 256); index += 4) {
            brands.push(ascii(index, index + 4));
        }
        if (brands.some((brand) => ['avif', 'avis'].includes(brand))) return 'avif';
        if (brands.some((brand) => ['heic', 'heix', 'hevc', 'hevx', 'mif1', 'msf1', 'heim', 'heis'].includes(brand))) return 'heic';
    }
    if (/^<(?:\?xml|!--|svg\b)/i.test(textDecoder.decode(bytes.subarray(0, 1024)).trimStart())) return 'svg';
    return null;
}

function validatedSvg(bytes) {
    const text = textDecoder.decode(bytes);
    if (/<!DOCTYPE/i.test(text)) {
        throw new Error('SVG files with a document type declaration are unsupported.');
    }
    const root = new DOMParser().parseFromString(text, 'image/svg+xml').documentElement;
    if (root.localName !== 'svg' || root.namespaceURI !== 'http://www.w3.org/2000/svg' || root.querySelector('parsererror')) {
        throw new Error('Choose a valid SVG file.');
    }
    return new Blob([bytes], { type: imageTypes.svg });
}

async function decodeImage(blob) {
    const url = URL.createObjectURL(blob);
    try {
        const image = new Image();
        image.src = url;
        await image.decode();
        if (!image.naturalWidth || !image.naturalHeight || image.naturalWidth > 8192
            || image.naturalHeight > 8192 || image.naturalWidth * image.naturalHeight > 24_000_000) {
            throw new Error('Choose an image up to 8192 pixels on either side and 24 megapixels.');
        }
        return image;
    } finally {
        URL.revokeObjectURL(url);
    }
}

async function canvasBlob(canvas, format) {
    const type = imageTypes[format];
    const blob = await new Promise((resolve) => canvas.toBlob(resolve, type, 0.92));
    if (blob?.type !== type) {
        throw new Error('The image could not be exported in that format.');
    }
    return blob;
}

async function rasterizeSvg(bytes, target) {
    const image = await decodeImage(validatedSvg(bytes));
    const canvas = document.createElement('canvas');
    canvas.width = image.naturalWidth;
    canvas.height = image.naturalHeight;
    const context = canvas.getContext('2d');
    if (target === 'jpg') {
        context.fillStyle = '#fff';
        context.fillRect(0, 0, canvas.width, canvas.height);
    }
    context.drawImage(image, 0, 0);
    return canvasBlob(canvas, target);
}

function dataUrl(blob) {
    return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.onload = () => resolve(reader.result);
        reader.onerror = () => reject(new Error('The file could not be read.'));
        reader.readAsDataURL(blob);
    });
}

function decodeBase64(input) {
    if (input.length > (maxBytes * 4 / 3) + 4096) {
        throw new Error('The decoded image must be 20 MB or smaller.');
    }
    const value = input.trim();
    const payload = /^data:image\/[^;,]+;base64,/i.test(value) ? value.slice(value.indexOf(',') + 1) : value;
    try {
        return Uint8Array.from(atob(payload.replace(/\s/g, '')), (character) => character.charCodeAt(0));
    } catch {
        throw new Error('Enter valid Base64 or an image data URL.');
    }
}

function magick(jobs) {
    return new Promise((resolve, reject) => {
        const worker = new Worker(new URL('./image-converter-worker.js', import.meta.url), { type: 'module' });
        const complete = (callback, value) => {
            clearTimeout(timeout);
            worker.terminate();
            callback(value);
        };
        const timeout = setTimeout(() => complete(reject, new Error('Conversion took too long. Try a smaller file.')), 45000);
        worker.onmessage = ({ data }) => data.error ? complete(reject, new Error(data.error)) : complete(resolve, data.files);
        worker.onerror = () => complete(reject, new Error('The image converter could not start.'));
        worker.postMessage(jobs, jobs.map(({ bytes }) => bytes.buffer));
    });
}

async function makePdf(images) {
    const { imagesToPdf } = await import('./pdf-converter');
    const prepared = [];
    for (const image of images) {
        if (image.source === 'svg') {
            prepared.push(new Uint8Array(await (await rasterizeSvg(image.bytes, 'png')).arrayBuffer()));
        } else {
            prepared.push(null);
        }
    }
    const jobs = images.filter((_, index) => prepared[index] === null).map((image) => ({ ...image, target: 'png' }));
    if (jobs.length) {
        const converted = await magick(jobs);
        let current = 0;
        for (const [index, image] of prepared.entries()) {
            if (image === null) prepared[index] = converted[current++];
        }
    }
    return new Blob([await imagesToPdf(prepared)], { type: 'application/pdf' });
}

async function convert(files, source, target, options) {
    if (source === 'base64') {
        const bytes = decodeBase64(options.text);
        const format = identify(bytes);
        if (!format || bytes.length > maxBytes) throw new Error('Enter Base64 for a supported image up to 20 MB.');
        if (format === 'svg') {
            return { blob: await rasterizeSvg(bytes, 'png'), extension: 'png' };
        }
        const blob = new Blob([bytes], { type: imageTypes[format] });
        if (['heic', 'tiff'].includes(format)) {
            await magick([{ bytes, source: format }]);
        } else {
            await decodeImage(blob);
        }
        return { blob, extension: format };
    }
    if (!files.length || files.length > 10 || files.reduce((total, file) => total + file.size, 0) > maxBytes) {
        throw new Error('Choose up to 10 files, with a combined size of 20 MB or less.');
    }
    const bytes = new Uint8Array(await files[0].arrayBuffer());
    if (source === 'pdf') {
        const { pdfPageToCanvas } = await import('./pdf-converter');
        const canvas = await pdfPageToCanvas(bytes, options.page);
        return { blob: await canvasBlob(canvas, options.format), extension: options.format };
    }

    const actual = identify(bytes);
    if (!actual || (source !== 'image' && actual !== source)) {
        throw new Error(source === 'image' ? 'Choose a supported image file.' : `Choose a valid ${source.toUpperCase()} file.`);
    }
    if (target === 'base64') {
        const text = await dataUrl(actual === 'svg' ? validatedSvg(bytes) : new Blob([bytes], { type: imageTypes[actual] }));
        return { blob: new Blob([text], { type: 'text/plain' }), extension: 'txt', text };
    }
    if (target === 'pdf') {
        const images = [{ bytes, source: actual }];
        for (const file of files.slice(1)) {
            const bytes = new Uint8Array(await file.arrayBuffer());
            const source = identify(bytes);
            if (!source) throw new Error('Every selected file must be a supported image.');
            images.push({ bytes, source });
        }
        return { blob: await makePdf(images), extension: 'pdf' };
    }
    if (source === 'svg') {
        return { blob: await rasterizeSvg(bytes, target), extension: target };
    }
    if (target === 'svg') {
        const raster = new Blob([bytes], { type: imageTypes[actual] });
        const [image, url] = await Promise.all([decodeImage(raster), dataUrl(raster)]);
        const { naturalWidth: width, naturalHeight: height } = image;
        const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="${width}" height="${height}" viewBox="0 0 ${width} ${height}"><image width="${width}" height="${height}" href="${url}"/></svg>`;
        return { blob: new Blob([svg], { type: imageTypes.svg }), extension: 'svg' };
    }

    const [output] = await magick([{ bytes, source, target, iconSize: options.iconSize }]);
    return { blob: new Blob([output], { type: imageTypes[target] }), extension: target };
}

export function initializeImageConverter(root) {
    const find = (selector) => root.querySelector(selector);
    const form = find('form');
    const button = find('button[type="submit"]');
    const status = find('[data-converter-status]');
    const download = find('[data-converter-download]');
    const textResult = find('[data-converter-text-result]');
    const [source, target] = root.dataset.converter.split('-to-');
    let resultUrl;
    button.disabled = false;

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (button.disabled) return;
        if (resultUrl) URL.revokeObjectURL(resultUrl);
        download.hidden = true;
        if (textResult) textResult.hidden = true;
        status.classList.remove('text-danger');
        status.textContent = 'Converting…';
        button.disabled = true;
        const files = [...(find('#converter-file')?.files ?? [])];
        const pageNumber = find('#converter-page')?.valueAsNumber;
        try {
            const { blob, extension, text } = await convert(files, source, target, {
                text: find('#converter-text')?.value,
                page: pageNumber,
                format: find('#converter-format')?.value,
                iconSize: Number(find('#converter-icon-size')?.value),
            });
            resultUrl = URL.createObjectURL(blob);
            const name = files[0]?.name.replace(/\.[^.]+$/, '') || 'image';
            const page = source === 'pdf' ? `-page-${pageNumber}` : '';
            download.href = resultUrl;
            download.download = `${name}${page}.${extension}`;
            download.textContent = `Download ${extension.toUpperCase()}`;
            download.hidden = false;
            if (textResult) {
                find('#converter-result').value = text;
                textResult.hidden = false;
            }
            status.textContent = 'Conversion complete.';
        } catch (error) {
            status.textContent = error instanceof Error ? error.message : 'The file could not be converted.';
            status.classList.add('text-danger');
        } finally {
            button.disabled = false;
        }
    });
}
