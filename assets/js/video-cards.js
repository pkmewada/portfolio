(function () {
    "use strict";

    const cards = document.querySelectorAll('.reel-card');
    if (!cards.length) return;

    let active = null; // the only card allowed to have sound

    function play(video) {
        const p = video.play();
        return p ? p : Promise.resolve();
    }

    function mute(card) {
        card.querySelector('video').muted = true;
        card.classList.remove('sound-on');
        if (active === card) active = null;
    }

    function unmute(card) {
        if (active && active !== card) mute(active);
        active = card;

        // Browsers block sound until the visitor has clicked somewhere on the page.
        // Unmuting before that would pause the video, so wait for the first click.
        if (navigator.userActivation && !navigator.userActivation.hasBeenActive) return;

        const video = card.querySelector('video');
        video.muted = false;
        play(video).then(() => {
            if (active === card) card.classList.add('sound-on');
        }).catch(() => {
            video.muted = true;
            play(video).catch(() => {});
        });
    }

    // Load and play only the cards on screen.
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(({ target, isIntersecting }) => {
            const video = target.querySelector('video');
            if (isIntersecting) {
                play(video).catch(() => {});
            } else {
                mute(target);
                video.pause();
            }
        });
    }, { rootMargin: '100px 0px' });

    cards.forEach((card) => {
        observer.observe(card);

        card.addEventListener('pointerenter', (e) => {
            if (e.pointerType === 'mouse') unmute(card);
        });
        card.addEventListener('pointerleave', (e) => {
            if (e.pointerType === 'mouse') mute(card);
        });

        // Touch and keyboard have no hover: tap / Enter toggles the sound.
        // With a mouse, a click only unlocks the sound of the hovered card.
        card.addEventListener('click', (e) => {
            const mouse = e.pointerType === 'mouse';
            if (!mouse && card.classList.contains('sound-on')) mute(card);
            else unmute(card);
        });
    });

    // First click anywhere unlocks the card under the cursor.
    document.addEventListener('pointerup', (e) => {
        if (e.pointerType === 'mouse' && active) unmute(active);
    });
})();
