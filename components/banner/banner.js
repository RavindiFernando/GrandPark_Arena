/**
 * Creates a banner element with the specified options.
 * 
 * @param {string} text - The text to display on the banner.
 * @param {Array<string>} images - Array of image URLs for the banner (used for animation).
 * @param {string} videoSrc - The URL of the video for the banner.
 * @param {string} type - The type of banner ('single-image', 'image-carousel', 'video').
 * @returns {HTMLElement} - The created banner element.
 */
function createBanner(text, images = [], videoSrc = '', type = 'single-image') {
    const banner = document.createElement('div');
    banner.classList.add('banner-container');

    const overlay = document.createElement('div');
    overlay.classList.add('banner-overlay');
    banner.appendChild(overlay);

    const content = document.createElement('div');
    content.classList.add('banner-content');
    content.innerHTML = `<div class="banner-text">${text}</div>`;
    banner.appendChild(content);

    if (type === 'single-image' && images.length > 0) {
        const img = document.createElement('img');
        img.classList.add('banner-image');
        img.src = images[0];
        banner.appendChild(img);
    } else if (type === 'image-carousel' && images.length > 0) {
        images.forEach((src, index) => {
            const slide = document.createElement('img');
            slide.classList.add('banner-slide');
            if (index === 0) slide.classList.add('active');
            slide.src = src;
            banner.appendChild(slide);
        });
        banner.classList.add('banner-animation');
    } else if (type === 'video' && videoSrc) {
        const video = document.createElement('video');
        video.classList.add('banner-video');
        video.src = videoSrc;
        video.autoplay = true;
        video.loop = true;
        video.muted = true;
        banner.appendChild(video);
    }

    return banner;
}

// Export the createBanner function to be used in other scripts
export { createBanner };
