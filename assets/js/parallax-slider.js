(function () {
    "use strict";

    const slider = document.querySelector('.parallax-sliders');
    if (!slider) return;

    const track = slider.closest('.parallax-slider-track');

    const EASE = 0.05;
    const PAN_SPEED = 500; // px per second while hovering a card

    let maxScroll = 0;
    let current = window.scrollY;

    // Track height is set so that the slider unpins exactly at the last card,
    // then the footer scrolls in.
    function updateLayout() {
        maxScroll = Math.max(0, slider.offsetWidth - document.documentElement.clientWidth);
        track.style.height = `${maxScroll + slider.parentElement.offsetHeight}px`;
    }

    // Distance each screenshot has to travel inside its card to show its bottom.
    function updatePan(img) {
        const distance = Math.max(0, img.offsetHeight - img.parentElement.clientHeight);
        img.style.setProperty('--pan', `${-distance}px`);
        img.style.setProperty('--pan-time', `${Math.max(2, distance / PAN_SPEED)}s`);
    }

    // Only the whole row moves, so card size and gaps stay constant.
    function animate() {
        current += (Math.min(window.scrollY, maxScroll) - current) * EASE;
        slider.style.transform = `translate3d(${-current.toFixed(2)}px, 0, 0)`;
        requestAnimationFrame(animate);
    }

    const images = slider.querySelectorAll('.parallax-img img');

    images.forEach((img) => {
        img.addEventListener('load', () => updatePan(img));
        updatePan(img);
    });

    window.addEventListener('resize', () => {
        updateLayout();
        images.forEach(updatePan);
    });

    updateLayout();
    animate();
})();
