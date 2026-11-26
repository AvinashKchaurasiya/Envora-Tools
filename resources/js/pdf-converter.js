const assets = import.meta.glob('../../node_modules/pdfjs-dist/{cmaps,standard_fonts,wasm,iccs}/*.{bcmap,pfb,ttf,wasm,icc}', {
    query: '?url', import: 'default', eager: true,
});
const folders = { cMapUrl: 'cmaps', standardFontDataUrl: 'standard_fonts', wasmUrl: 'wasm', iccUrl: 'iccs' };

class PdfAssets {
    async fetch({ kind, filename }) {
        const url = assets[`../../node_modules/pdfjs-dist/${folders[kind]}/${filename}`];
        if (!url) {
            throw new Error('PDF resource unavailable.');
        }
        const response = await fetch(url);
        if (!response.ok) {
            throw new Error('PDF resource unavailable.');
        }
        return new Uint8Array(await response.arrayBuffer());
    }
}

export async function pdfPageToCanvas(bytes, pageNumber) {
    const [{ getDocument, GlobalWorkerOptions }, { default: workerUrl }] = await Promise.all([
        import('pdfjs-dist'),
        import('pdfjs-dist/build/pdf.worker.min.mjs?url'),
    ]);
    GlobalWorkerOptions.workerSrc = workerUrl;
    const task = getDocument({
        data: bytes,
        useWorkerFetch: false,
        BinaryDataFactory: PdfAssets,
        cMapUrl: './cmaps/',
        standardFontDataUrl: './standard_fonts/',
        wasmUrl: './wasm/',
        iccUrl: './iccs/',
        maxImageSize: 24_000_000,
    });
    try {
        const pdf = await task.promise;
        if (!Number.isInteger(pageNumber) || pageNumber < 1 || pageNumber > pdf.numPages) {
            throw new Error(`Choose a page from 1 to ${pdf.numPages}.`);
        }
        const page = await pdf.getPage(pageNumber);
        const original = page.getViewport({ scale: 1 });
        const viewport = page.getViewport({ scale: Math.min(2, 4096 / Math.max(original.width, original.height)) });
        const canvas = document.createElement('canvas');
        canvas.width = Math.max(1, Math.ceil(viewport.width));
        canvas.height = Math.max(1, Math.ceil(viewport.height));
        await page.render({ canvas, viewport, background: '#fff' }).promise;
        return canvas;
    } finally {
        await task.destroy();
    }
}

export async function imagesToPdf(images) {
    const { PDFDocument } = await import('pdf-lib');
    const pdf = await PDFDocument.create();
    for (const bytes of images) {
        const image = await pdf.embedPng(bytes);
        const scale = Math.min(1, 1440 / Math.max(image.width, image.height));
        const { width, height } = image.scale(scale);
        const page = pdf.addPage([width, height]);
        page.drawImage(image, { x: 0, y: 0, width, height });
    }
    return pdf.save();
}
