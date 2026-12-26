export function initMenu() {
    const header = document.getElementById('site-header');
    const panel = document.getElementById('panel');
    const backdrop = document.getElementById('backdrop');

    // Guard agar tidak error di halaman yang tidak merender #site-header
    if (!header || !panel || !backdrop) return;

    // Cegah double-binding event listener jika dipanggil ulang
    if (header.dataset.menuInitialized === 'true') return;
    header.dataset.menuInitialized = 'true';

    const triggers = [...header.querySelectorAll('[data-trigger]')];
    const menus = [...header.querySelectorAll('[data-menu]')];
    const links = [...header.querySelectorAll('[data-link]')];

    let current = null;

    function open(name) {
        current = name;
        header.dataset.open = '';
        backdrop.dataset.open = '';

        triggers.forEach((t) =>
            t.setAttribute('aria-expanded', String(t.dataset.trigger === name))
        );

        menus.forEach((m) => {
            const active = m.dataset.menu === name;
            m.toggleAttribute('data-active', active);
            m.inert = !active;
        });

        const active = menus.find((m) => m.dataset.menu === name);
        if (active) {
            panel.style.height = `${active.offsetHeight}px`;
        }
    }

    function close() {
        current = null;
        delete header.dataset.open;
        delete backdrop.dataset.open;
        panel.style.height = '0px';

        triggers.forEach((t) => t.setAttribute('aria-expanded', 'false'));
        menus.forEach((m) => {
            m.removeAttribute('data-active');
            m.inert = true;
        });
    }

    triggers.forEach((t) => {
        t.addEventListener('mouseenter', () => open(t.dataset.trigger));
        t.addEventListener('click', () =>
            current === t.dataset.trigger ? close() : open(t.dataset.trigger)
        );
    });

    links.forEach((l) => l.addEventListener('mouseenter', close));
    header.addEventListener('mouseleave', close);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && current) close();
    });

    header.addEventListener('focusout', (e) => {
        if (!header.contains(e.relatedTarget)) close();
    });

    window.addEventListener('resize', () => {
        if (current) open(current);
    });
}