// assets/js/main.js
function toggleSearch() {
    document.getElementById('searchWrapper').classList.toggle('active');
    if(document.getElementById('searchWrapper').classList.contains('active')) {
        document.getElementById('searchInput').focus();
    }
}

function scrollProductShelf(trackId, direction) {
    const track = document.getElementById(trackId);
    if (!track) {
        return;
    }

    const distance = Math.max(track.clientWidth * 0.8, 180);
    track.scrollBy({ left: distance * direction, behavior: 'smooth' });
}

function updateProductShelfControls() {
    document.querySelectorAll('.product-shelf-track-wrap').forEach(wrapper => {
        const track = wrapper.querySelector('.product-shelf-track');
        const arrows = wrapper.querySelector('.shelf-arrows');
        if (!track || !arrows) {
            return;
        }

        const canScroll = track.scrollWidth > track.clientWidth + 1;
        const atStart = track.scrollLeft <= 1;
        const atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 1;
        arrows.hidden = !canScroll;

        arrows.querySelectorAll('button[data-direction]').forEach(button => {
            const direction = Number(button.dataset.direction);
            button.disabled = !canScroll || (direction < 0 ? atStart : atEnd);
        });
    });
}

function initializeHeroProductShowcase() {
    const showcase = document.getElementById('homeHeroShowcase');
    if (!showcase) {
        return;
    }

    const slides = Array.from(showcase.querySelectorAll('[data-hero-slide]'));
    if (slides.length < 2) {
        return;
    }

    const dots = Array.from(showcase.querySelectorAll('[data-hero-index]'));
    const previousButton = showcase.querySelector('[data-hero-previous]');
    const nextButton = showcase.querySelector('[data-hero-next]');
    const toggleButton = showcase.querySelector('[data-hero-toggle]');
    const motionPreference = window.matchMedia
        ? window.matchMedia('(prefers-reduced-motion: reduce)')
        : null;
    let activeIndex = Math.max(0, slides.findIndex(slide => slide.classList.contains('is-active')));
    let userPaused = Boolean(motionPreference && motionPreference.matches);
    let hovered = false;
    let focused = false;
    let timer = null;

    function setActiveSlide(index) {
        activeIndex = (index + slides.length) % slides.length;
        slides.forEach((slide, slideIndex) => {
            const isActive = slideIndex === activeIndex;
            slide.classList.toggle('is-active', isActive);
            slide.setAttribute('aria-hidden', String(!isActive));
            slide.inert = !isActive;
        });
        dots.forEach((dot, dotIndex) => {
            const isActive = dotIndex === activeIndex;
            dot.classList.toggle('is-active', isActive);
            dot.setAttribute('aria-current', String(isActive));
        });
    }

    function updateToggleButton() {
        if (!toggleButton) {
            return;
        }
        toggleButton.setAttribute('aria-label', userPaused ? 'Play product slideshow' : 'Pause product slideshow');
        const icon = toggleButton.querySelector('i');
        if (icon) {
            icon.className = userPaused ? 'fas fa-play' : 'fas fa-pause';
        }
    }

    function updateTimer() {
        if (timer !== null) {
            window.clearInterval(timer);
            timer = null;
        }
        if (!userPaused && !hovered && !focused && !document.hidden) {
            timer = window.setInterval(() => setActiveSlide(activeIndex + 1), 7000);
        }
    }

    if (previousButton) {
        previousButton.addEventListener('click', () => {
            setActiveSlide(activeIndex - 1);
            updateTimer();
        });
    }
    if (nextButton) {
        nextButton.addEventListener('click', () => {
            setActiveSlide(activeIndex + 1);
            updateTimer();
        });
    }
    dots.forEach(dot => {
        dot.addEventListener('click', () => {
            setActiveSlide(Number(dot.dataset.heroIndex));
            updateTimer();
        });
    });
    if (toggleButton) {
        toggleButton.addEventListener('click', () => {
            userPaused = !userPaused;
            updateToggleButton();
            updateTimer();
        });
    }

    showcase.addEventListener('mouseenter', () => {
        hovered = true;
        updateTimer();
    });
    showcase.addEventListener('mouseleave', () => {
        hovered = false;
        updateTimer();
    });
    showcase.addEventListener('focusin', () => {
        focused = true;
        updateTimer();
    });
    showcase.addEventListener('focusout', event => {
        if (!showcase.contains(event.relatedTarget)) {
            focused = false;
            updateTimer();
        }
    });
    document.addEventListener('visibilitychange', updateTimer);
    if (motionPreference) {
        motionPreference.addEventListener('change', event => {
            if (event.matches) {
                userPaused = true;
                updateToggleButton();
                updateTimer();
            }
        });
    }

    setActiveSlide(activeIndex);
    updateToggleButton();
    updateTimer();
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.product-shelf-track').forEach(track => {
        track.addEventListener('scroll', updateProductShelfControls, { passive: true });
    });
    updateProductShelfControls();
    initializeHeroProductShowcase();
});

window.addEventListener('resize', updateProductShelfControls);

function openModal(id) {
    if(id === 'cartDrawer') {
        document.getElementById(id).classList.add('open');
        if (typeof refreshCart === 'function') {
            refreshCart(true).catch(() => {});
        }
    } else {
        document.getElementById(id).style.display = 'block';
    }
}

function closeModal(id) {
    if(id === 'cartDrawer') {
        document.getElementById(id).classList.remove('open');
    } else {
        document.getElementById(id).style.display = 'none';
    }
}

function selectLocation(id, name) {
    const headerLocationName = document.getElementById('headerLocationName');
    const pickupLocationName = document.getElementById('pickupLocationName');

    fetch('/supermarket_project/api/set_location.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `location_id=${id}`
    })
        .then(response => {
            if (!response.ok) {
                throw new Error('The location could not be saved.');
            }
            return response.json();
        })
        .then(data => {
            if (!data.success) {
                throw new Error('Please select an active supermarket location.');
            }
            if (headerLocationName) {
                headerLocationName.innerText = data.name;
            }
            if (pickupLocationName) {
                pickupLocationName.innerText = data.name;
            }
            closeModal('locationModal');
            showNotification(`${data.name} selected for pickup and delivery.`, 'success');
        })
        .catch(error => {
            showNotification(error.message || 'The location could not be saved. Please try again.', 'error');
        });
}
