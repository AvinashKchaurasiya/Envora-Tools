import {
    AlphaAction, Gravity, ImageMagick, MagickColors, MagickFormat, MagickReadSettings, ResourceLimits, initializeImageMagick,
} from '@imagemagick/magick-wasm';
import wasmUrl from '@imagemagick/magick-wasm/magick.wasm?url';

const formats = {
    jpg: MagickFormat.Jpeg, png: MagickFormat.Png, webp: MagickFormat.WebP, heic: MagickFormat.Heic,
    avif: MagickFormat.Avif, bmp: MagickFormat.Bmp, gif: MagickFormat.Gif, tiff: MagickFormat.Tiff, ico: MagickFormat.Ico,
};

function convert({ bytes, source, target, iconSize }) {
    if (source === 'gif' && target === 'webp') {
        return ImageMagick.readCollection(bytes, formats.gif, (frames) => {
            frames.coalesce();
            for (const frame of frames) {
                frame.quality = 88;
            }
            return frames.write(formats.webp, (output) => output.slice());
        });
    }

    const settings = new MagickReadSettings({ format: formats[source], frameIndex: 0, frameCount: 1 });
    return ImageMagick.read(bytes, settings, (image) => {
        if (!target) return new Uint8Array();
        image.autoOrient();
        if (target === 'jpg' && image.hasAlpha) {
            image.backgroundColor = MagickColors.White;
            image.alpha(AlphaAction.Remove);
        }
        if (target === 'ico') {
            const scale = iconSize / Math.max(image.width, image.height);
            image.resize(Math.max(1, Math.round(image.width * scale)), Math.max(1, Math.round(image.height * scale)));
            image.extent(iconSize, iconSize, Gravity.Center, MagickColors.Transparent);
        }
        image.quality = target === 'avif' ? 65 : 90;
        return image.write(formats[target], (output) => output.slice());
    });
}

self.addEventListener('message', async ({ data }) => {
    try {
        await initializeImageMagick(new URL(wasmUrl, import.meta.url));
        ResourceLimits.width = 8192n;
        ResourceLimits.height = 8192n;
        ResourceLimits.listLength = 150n;
        ResourceLimits.memory = 192n * 1024n * 1024n;
        ResourceLimits.disk = 0n;
        const files = data.map(convert);
        self.postMessage({ files }, files.map((file) => file.buffer));
    } catch {
        self.postMessage({ error: 'This image could not be converted. Check its format and try a smaller image or animation.' });
    }
}, { once: true });
