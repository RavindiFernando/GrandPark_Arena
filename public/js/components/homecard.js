document.addEventListener('DOMContentLoaded', function () {
    const promoContainers = document.querySelectorAll('.promo-container');

    // Parallax scrolling effect
    window.addEventListener('scroll', () => {
        promoContainers.forEach((container) => {
            const speed = 0.3; // Adjust parallax speed
            const offset = window.scrollY * speed;
            container.style.transform = `translateY(${offset}px)`;
        });
    });

    // Reveal on scroll functionality
    const revealOnScroll = () => {
        const windowHeight = window.innerHeight;

        promoContainers.forEach((container) => {
            const containerTop = container.getBoundingClientRect().top;

            if (containerTop < windowHeight - 100) {
                container.style.opacity = '1';
                container.style.transform = 'translateY(0)';
            }
        });
    };

    window.addEventListener('scroll', revealOnScroll);

    // Initial reveal check
    revealOnScroll();
});
