(function () {
    "use strict";

    const slider = document.querySelector('.parallax-sliders');
    if (!slider) return;

    const EASE = 0.05;
    const PAN_SPEED = 500; // px per second while hovering a card

    let current = window.scrollY;

    // Page height is set so that vertical scrolling ends exactly at the last card.
    function updateLayout() {
        const maxScroll = Math.max(0, slider.offsetWidth - document.documentElement.clientWidth);
        document.body.style.height = `${maxScroll + window.innerHeight}px`;
    }

    // Distance each screenshot has to travel inside its card to show its bottom.
    function updatePan(img) {
        const distance = Math.max(0, img.offsetHeight - img.parentElement.clientHeight);
        img.style.setProperty('--pan', `${-distance}px`);
        img.style.setProperty('--pan-time', `${Math.max(2, distance / PAN_SPEED)}s`);
    }

    // Only the whole row moves, so card size and gaps stay constant.
    function animate() {
        current += (window.scrollY - current) * EASE;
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
