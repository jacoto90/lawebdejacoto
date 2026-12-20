(() => {
    'use strict';
    const hero = document.querySelector('.hero');
    if (!hero) return;
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
    const replay = hero.querySelector('.hero-replay');
    const portrait = hero.querySelector('.hero-portrait');
    const controls = portrait.querySelector('.slide-controls');
    if (controls) {
        const slides = portrait.querySelectorAll('.showcase-slide');
        const reel = portrait.querySelector('.reel');
        const buttons = controls.querySelectorAll('.reel-step');
        const toggle = controls.querySelector('.reel-toggle');
        const hover = window.matchMedia('(hover: hover)');
        let current = 0;
        let paused = reduced.matches;
        let visible = true;
        let timer;
        function schedule() {
            clearTimeout(timer);
            const manual = paused || reel.matches(':focus-within');
            reel.classList.toggle('is-paused', manual);
            toggle.textContent = paused ? '▶' : 'Ⅱ';
            toggle.setAttribute('aria-label', paused ? toggle.dataset.play : toggle.dataset.pause);
            reel.setAttribute('aria-live', manual ? 'polite' : 'off');
            if (!manual && visible && !document.hidden && !(hover.matches && reel.matches(':hover'))) {
                timer = setTimeout(() => show((current + 1) % slides.length), 4600);
            }
        }
        function show(index) {
            slides.forEach((slide, i) => {
                const leaving = !reduced.matches && current !== index && i === current;
                slide.classList.toggle('leaving', leaving);
                slide.hidden = i !== index && !leaving;
                slide.inert = i !== index;
                buttons[i].setAttribute('aria-pressed', String(i === index));
            });
            current = index;
            schedule();
        }
        reel.addEventListener('animationend', event => {
            if (event.animationName === 'reel-exit' && event.target.classList.contains('leaving')) {
                event.target.hidden = true;
            }
        });
        buttons.forEach((button, index) => button.addEventListener('click', () => {
            paused = true;
            show(index);
        }));
        toggle.addEventListener('click', () => { paused = !paused; schedule(); });
        reel.addEventListener('mouseenter', schedule);
        reel.addEventListener('mouseleave', schedule);
        reel.addEventListener('focusin', schedule);
        reel.addEventListener('focusout', () => queueMicrotask(schedule));
        document.addEventListener('visibilitychange', schedule);
        reduced.addEventListener('change', () => { paused = reduced.matches; show(current); });
        if ('IntersectionObserver' in window) {
            new IntersectionObserver(([entry]) => {
                visible = entry.isIntersecting;
                schedule();
            }, { threshold: .25 }).observe(reel);
        }
        controls.hidden = false;
        schedule();
    }
    let entranceTimer;
    let photoTimer;
    let photoObserver;
    const clearEntrance = () => {
        clearTimeout(entranceTimer);
        clearTimeout(photoTimer);
        hero.classList.remove('is-cinema-entering', 'is-photo-entering', 'is-photo-pending');
        photoObserver?.disconnect();
    };
    const revealPhoto = () => {
        if (reduced.matches) return;
        hero.classList.remove('is-photo-pending');
        hero.classList.add('is-photo-entering');
        photoTimer = setTimeout(() => hero.classList.remove('is-photo-entering'), 2300);
    };
    const enter = () => {
        clearEntrance();
        if (reduced.matches) return;
        // Flush only on explicit replay; the default page is readable without JS.
        void hero.offsetWidth;
        hero.classList.add('is-cinema-entering', 'is-photo-pending');
        entranceTimer = setTimeout(() => hero.classList.remove('is-cinema-entering'), 2600);
        if ('IntersectionObserver' in window) {
            photoObserver = new IntersectionObserver(entries => {
                if (!entries[0].isIntersecting) return;
                revealPhoto();
                photoObserver.disconnect();
            }, { threshold: .15 });
            photoObserver.observe(portrait);
        } else revealPhoto();
    };
    replay.hidden = reduced.matches;
    replay.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'instant' });
        enter();
    });
    reduced.addEventListener('change', () => {
        replay.hidden = reduced.matches;
        clearEntrance();
    });
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) clearEntrance();
    });
    window.addEventListener('pagehide', clearEntrance);
    // Clean section URLs should open directly at their destination.
    if ((!document.body.dataset.scrollTarget || document.body.dataset.scrollTarget === 'top') && !location.hash) enter();
})();
