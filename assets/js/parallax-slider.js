(function () {
    "use strict";

    const slider = document.querySelector('.parallax-sliders');
    if (!slider) return;

    const track = slider.closest('.parallax-slider-track');

    const EASE = 0.05;
    const SWIPE_EASE = 0.16; // quicker, so a swiped card settles right away
    const MIN_SWIPE = 40; // px
    const PAN_SPEED = 500; // px per second while hovering a card

    let maxScroll = 0;
    let current = window.scrollY;
    let ease = EASE;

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
        current += (Math.min(window.scrollY, maxScroll) - current) * ease;
        slider.style.transform = `translate3d(${-current.toFixed(2)}px, 0, 0)`;
        requestAnimationFrame(animate);
    }

    // Touch screens: a sideways swipe moves one card. It drives the page scroll,
    // so swiping and normal up/down scrolling always stay in step.
    function setupSwipe() {
        const items = [...slider.querySelectorAll('.parallax-item')];
        let startX, startY, startScroll, swiping = false, ignore = true;

        const scrollToX = (x) => window.scrollTo({
            top: Math.max(0, Math.min(maxScroll, x)),
            behavior: 'instant'
        });

        // Scroll position that puts each card in the middle of the screen
        const cardStops = () => items.map((item) => {
            const centre = item.offsetLeft + item.offsetWidth / 2;
            return Math.max(0, Math.min(maxScroll, centre - document.documentElement.clientWidth / 2));
        });

        function settle(dx) {
            const stops = cardStops();
            let stop;
            if (dx <= -MIN_SWIPE) stop = stops.find((x) => x > startScroll + 10);
            else if (dx >= MIN_SWIPE) stop = stops.reverse().find((x) => x < startScroll - 10);
            else stop = startScroll;
            if (stop === undefined) stop = dx < 0 ? maxScroll : 0;
            ease = SWIPE_EASE;
            scrollToX(stop);
        }

        slider.addEventListener('touchstart', (e) => {
            if (swiping) return;
            ignore = e.touches.length > 1;
            startX = e.touches[0].clientX;
            startY = e.touches[0].clientY;
            startScroll = Math.min(window.scrollY, maxScroll);
        }, { passive: true });

        slider.addEventListener('touchmove', (e) => {
            if (ignore) return;
            const dx = e.touches[0].clientX - startX;
            const dy = e.touches[0].clientY - startY;

            if (!swiping) {
                if (Math.max(Math.abs(dx), Math.abs(dy)) < 8) return;
                if (Math.abs(dy) >= Math.abs(dx)) {
                    ignore = true; // up/down: leave it to the browser
                    ease = EASE;
                    return;
                }
                swiping = true;
            }

            if (e.cancelable) e.preventDefault();
            ease = 1; // follow the finger
            scrollToX(startScroll - dx);
        }, { passive: false });

        const end = (e) => {
            if (!swiping || e.touches.length) return;
            swiping = false;
            settle(e.changedTouches[0].clientX - startX);
        };
        slider.addEventListener('touchend', end);
        slider.addEventListener('touchcancel', end);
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
    setupSwipe();
    animate();
})();
