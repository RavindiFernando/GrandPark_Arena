function createBanner(mediaItems = [], sameText = true) {
    const banner = document.createElement('div');
    banner.classList.add('banner-container');

    const overlay = document.createElement('div');
    overlay.classList.add('banner-overlay');
    banner.appendChild(overlay);

    const content = document.createElement('div');
    content.classList.add('banner-content');
    banner.appendChild(content);

    const slideContainer = document.createElement('div');
    slideContainer.classList.add('banner-slides');
    banner.appendChild(slideContainer);

    mediaItems.forEach((item, index) => {
        const slide = document.createElement(item.type === 'image' ? 'img' : 'video');
        slide.classList.add('banner-slide');
        slide.src = item.src;
        slide.dataset.text = item.text;
        slide.dataset.type = item.type;
        if (item.type === 'video') {
            slide.autoplay = false;
            slide.loop = false;
            slide.muted = true;
        }
        if (index === 0) slide.classList.add('active');
        if (item.type === 'image') {
            slide.classList.add('banner-image'); // Add class for zoom animation
        } else if (item.type === 'video') {
            slide.classList.add('banner-video'); // Ensure full width video
        }
        slideContainer.appendChild(slide);
    });

    content.innerHTML = `<div class="banner-text">${mediaItems[0].text}</div>`;

    const prevArrow = document.createElement('div');
    prevArrow.classList.add('banner-arrow', 'prev-arrow');
    prevArrow.innerHTML = '&#10094;';
    banner.appendChild(prevArrow);

    const nextArrow = document.createElement('div');
    nextArrow.classList.add('banner-arrow', 'next-arrow');
    nextArrow.innerHTML = '&#10095;';
    banner.appendChild(nextArrow);

    let currentIndex = 0;
    let autoSlideTimeout;

    const changeSlide = (index) => {
        const slides = slideContainer.children;
        slides[currentIndex].classList.remove('active');
        if (slides[currentIndex].classList.contains('animate')) {
            slides[currentIndex].classList.remove('animate'); // Remove animation class if present
        }
        currentIndex = (index + slides.length) % slides.length;
        const currentSlide = slides[currentIndex];
        currentSlide.classList.add('active');
        if (currentSlide.classList.contains('banner-image')) {
            currentSlide.classList.add('animate'); // Add animation class for the new active image
        }

        if (!sameText) {
            content.innerHTML = `<div class="banner-text">${currentSlide.dataset.text}</div>`;
        }

        clearTimeout(autoSlideTimeout);
        if (currentSlide.dataset.type === 'image') {
            autoSlideTimeout = setTimeout(() => changeSlide(currentIndex + 1), 4000);
        } else if (currentSlide.dataset.type === 'video') {
            currentSlide.play();
            currentSlide.onended = () => changeSlide(currentIndex + 1);
        }
    };

    changeSlide(0);

    prevArrow.addEventListener('click', () => changeSlide(currentIndex - 1));
    nextArrow.addEventListener('click', () => changeSlide(currentIndex + 1));

    return banner;
}
