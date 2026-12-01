import { animate, createTimeline, stagger, onScroll, splitText } from 'animejs';

const prefersReduced = () =>
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const isInViewport = (el) => el.getBoundingClientRect().top < window.innerHeight * 0.95;

// jalankan animasi langsung jika sudah terlihat, atau tunggu saat di-scroll
const animateOnVisible = (target, triggerEl, options) => {
    if (!isInViewport(triggerEl)) {
        options.autoplay = onScroll({ target: triggerEl, repeat: false });
    }
    return animate(target, options);
};

// animasi elemen hero saat halaman beranda dibuka
export function initHero() {
    const heroTitle = document.querySelector('[data-hero-title]');
    const heroItems = document.querySelectorAll('[data-hero-item]');

    if (!heroTitle && !heroItems.length) return;

    if (prefersReduced()) {
        heroItems.forEach((el) => {
            el.style.opacity = '1';
        });
        return;
    }

    const tl = createTimeline({ defaults: { ease: 'outCubic', duration: 540 } });

    if (heroTitle) {
        const split = splitText(heroTitle, { words: true });
        if (split.words.length) {
            tl.add(split.words, { y: [20, 0], opacity: [0, 1], delay: stagger(35) });
        }
    }

    if (heroItems.length) {
        tl.add(heroItems, { y: [16, 0], opacity: [0, 1], delay: stagger(70) }, '-=280');
    }
}

// animasi muncul pada badge status
export function initStamps() {
    const stamps = document.querySelectorAll('[data-stamp-slam]');
    if (!stamps.length) return;

    if (prefersReduced()) {
        stamps.forEach((el) => {
            el.style.opacity = '1';
        });
        return;
    }

    animate(stamps, { scale: [0.92, 1], opacity: [0, 1], duration: 380, ease: 'outCubic', delay: 240 });
}

// animasi hitung angka statistik
export function initCountUp() {
    const counters = document.querySelectorAll('[data-countup]');
    if (!counters.length) return;

    counters.forEach((el) => {
        const target = parseInt(el.dataset.countup || '0', 10);
        if (prefersReduced() || Number.isNaN(target)) {
            el.textContent = Number.isNaN(target) ? '0' : target.toLocaleString('id-ID');
            return;
        }

        const state = { value: 0 };
        el.textContent = '0';

        animateOnVisible(state, el, {
            value: target,
            duration: 1050,
            ease: 'outExpo',
            onUpdate: () => {
                el.textContent = Math.round(state.value).toLocaleString('id-ID');
            },
        });
    });
}

// animasi elemen muncul bertahap saat masuk viewport
export function initReveal() {
    const groups = document.querySelectorAll('[data-reveal-group]');
    const items = document.querySelectorAll('[data-reveal]');

    if (prefersReduced()) {
        items.forEach((el) => {
            el.style.opacity = '1';
        });
        return;
    }

    groups.forEach((group) => {
        const children = group.querySelectorAll('[data-reveal]');
        if (children.length) {
            animateOnVisible(children, group, { y: [18, 0], opacity: [0, 1], duration: 500, ease: 'outCubic', delay: stagger(65) });
        }
    });

    items.forEach((el) => {
        if (!el.closest('[data-reveal-group]')) {
            animateOnVisible(el, el, { y: [18, 0], opacity: [0, 1], duration: 500, ease: 'outCubic' });
        }
    });
}

//notif
export function initToast() {
    const toasts = document.querySelectorAll('[data-toast]');
    if (!toasts.length || prefersReduced()) return;

    animate(toasts, { y: [-14, 0], opacity: [0, 1], duration: 420, ease: 'outCubic', delay: stagger(70) });
}

export function initAnimations() {
    initHero();
    initStamps();
    initCountUp();
    initReveal();
    initToast();
}
