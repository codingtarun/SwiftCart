// Maison Èden — theme JS. PHP renders everything; this file only enhances.
// Cart drawer open/close, search toggle placeholder, announce marquee is pure CSS.

const Drawer = {
    els() {
        return {
            aside: document.querySelector('aside.drawer'),
            shade: document.querySelector('.drawer-shade'),
        };
    },
    open() {
        const { aside, shade } = this.els();
        if (!aside) return;
        aside.classList.add('is-open');
        if (shade) shade.classList.add('is-open');
        document.body.classList.add('drawer-open');
        aside.setAttribute('aria-hidden', 'false');
    },
    close() {
        const { aside, shade } = this.els();
        if (!aside) return;
        aside.classList.remove('is-open');
        if (shade) shade.classList.remove('is-open');
        document.body.classList.remove('drawer-open');
        aside.setAttribute('aria-hidden', 'true');
    },
    init() {
        document.addEventListener('click', (e) => {
            if (e.target.closest('[data-open-drawer]'))  { e.preventDefault(); this.open();  return; }
            if (e.target.closest('[data-close-drawer]')) { e.preventDefault(); this.close(); return; }
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') this.close();
        });
    },
};

const SwiftCart = {
    csrf() {
        return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    },
    init() {
        Drawer.init();
        this.Drawer = Drawer;
    },
};

document.addEventListener('DOMContentLoaded', () => SwiftCart.init());
window.SwiftCart = SwiftCart;
