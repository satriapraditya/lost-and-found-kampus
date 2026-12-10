function showImageFallback(image) {
    image.classList.add('hidden');

    const frame = image.closest('[data-image-frame]');
    const placeholder = frame?.querySelector('[data-image-placeholder]');

    if (placeholder) {
        placeholder.classList.remove('hidden');
        placeholder.classList.add('flex');
    } else if (frame?.tagName === 'BUTTON') {
        frame.classList.add('hidden');
    }
}

export function initImageFallbacks(root = document) {
    root.querySelectorAll('img[data-image-fallback]').forEach((image) => {
        image.addEventListener('error', () => showImageFallback(image), { once: true });

        if (image.complete && image.currentSrc && image.naturalWidth === 0) {
            showImageFallback(image);
        }
    });
}
