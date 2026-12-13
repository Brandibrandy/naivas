// assets/js/back-to-top.js
const initializeBackToTop = () => {
    const backToTopButton = document.querySelector('.back-to-top');

    if (!backToTopButton) {
        return;
    }

    const updateVisibility = () => {
        const scrollableDistance = document.documentElement.scrollHeight - window.innerHeight;
        backToTopButton.hidden = scrollableDistance <= 0 || window.scrollY < scrollableDistance / 2;
    };

    window.addEventListener('scroll', updateVisibility, { passive: true });
    window.addEventListener('resize', updateVisibility);
    backToTopButton.addEventListener('click', () => {
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' });
    });

    updateVisibility();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeBackToTop, { once: true });
} else {
    initializeBackToTop();
}
