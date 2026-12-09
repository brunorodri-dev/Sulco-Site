document.addEventListener('DOMContentLoaded', () => {
    const menuButton = document.querySelector('.mobile-menu');
    const nav = document.querySelector('.nav-links');

    if (menuButton && nav) {
        menuButton.addEventListener('click', () => {
            const open = nav.classList.toggle('menu-open');
            menuButton.classList.toggle('is-open', open);
            menuButton.setAttribute('aria-expanded', open ? 'true' : 'false');
        });

        nav.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                nav.classList.remove('menu-open');
                menuButton.classList.remove('is-open');
                menuButton.setAttribute('aria-expanded', 'false');
            });
        });
    }

    const slides = Array.from(document.querySelectorAll('.hero-slide'));

    if (slides.length > 0) {
        const dots = Array.from(document.querySelectorAll('[data-slide-dot]'));
        const next = document.querySelector('[data-slide-next]');
        const prev = document.querySelector('[data-slide-prev]');
        const hero = document.querySelector('.hero-dark');
        let current = Math.max(0, slides.findIndex((slide) => slide.classList.contains('active')));
        let timer = null;

        const show = (index) => {
            current = (index + slides.length) % slides.length;
            slides.forEach((slide, i) => slide.classList.toggle('active', i === current));
            dots.forEach((dot, i) => dot.classList.toggle('selected', i === current));
        };

        const stop = () => {
            if (timer) {
                window.clearInterval(timer);
                timer = null;
            }
        };

        const start = () => {
            stop();
            if (slides.length > 1) {
                timer = window.setInterval(() => show(current + 1), 6000);
            }
        };

        next?.addEventListener('click', () => {
            show(current + 1);
            start();
        });

        prev?.addEventListener('click', () => {
            show(current - 1);
            start();
        });

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                show(index);
                start();
            });
        });

        hero?.addEventListener('mouseenter', stop);
        hero?.addEventListener('mouseleave', start);

        start();
    }

    const toast = document.querySelector('.toast');

    if (toast && toast.dataset.message) {
        const message = toast.dataset.message;

        window.setTimeout(() => {
            toast.textContent = message;
            toast.classList.add('show');
            window.setTimeout(() => toast.classList.remove('show'), 3000);
        }, 200);
    }
});
