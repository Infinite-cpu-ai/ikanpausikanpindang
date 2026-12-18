const menu = document.querySelector('[data-menu]');
const menuToggle = document.querySelector('[data-menu-toggle]');
const menuLinks = document.querySelectorAll('[data-menu-link]');

if (menu instanceof HTMLElement && menuToggle instanceof HTMLButtonElement) {
    const closeMenu = () => {
        menu.classList.add('hidden');
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.setAttribute('aria-label', 'Buka menu');
    };

    menuToggle.addEventListener('click', () => {
        const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';

        menu.classList.toggle('hidden', isOpen);
        menuToggle.setAttribute('aria-expanded', String(!isOpen));
        menuToggle.setAttribute('aria-label', isOpen ? 'Buka menu' : 'Tutup menu');
    });

    menuLinks.forEach((link) => {
        link.addEventListener('click', closeMenu);
    });
}

const diveGauge = document.querySelector('[data-dive-gauge]');
const diveDepth = document.querySelector('[data-dive-depth]');

if (diveGauge && diveDepth) {
    const maxDepth = 30;
    let frame = 0;

    const update = () => {
        frame = 0;
        const scrollable = document.documentElement.scrollHeight - window.innerHeight;
        const progress = scrollable > 0 ? Math.min(1, Math.max(0, window.scrollY / scrollable)) : 0;

        diveDepth.textContent = String(Math.round(progress * maxDepth));
    };

    window.addEventListener(
        'scroll',
        () => {
            if (frame === 0) {
                frame = requestAnimationFrame(update);
            }
        },
        { passive: true },
    );
    update();
}
