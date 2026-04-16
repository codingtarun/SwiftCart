/**
 * MobileNav — slide-in drawer for small screens
 * Reads:  #mobile-nav-open, #mobile-nav-close, #mobile-nav-backdrop, #mobile-nav
 */
const MobileNav = {

    _drawer:   null,
    _backdrop: null,

    init() {
        this._drawer   = document.getElementById('mobile-nav');
        this._backdrop = document.getElementById('mobile-nav-backdrop');

        if (!this._drawer) return;

        const openBtn  = document.getElementById('mobile-nav-open');
        const closeBtn = document.getElementById('mobile-nav-close');

        openBtn?.addEventListener('click', () => this.open());
        closeBtn?.addEventListener('click', () => this.close());
        this._backdrop?.addEventListener('click', () => this.close());

        // Close on Escape
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && this._isOpen()) this.close();
        });
    },

    open() {
        this._drawer.classList.add('is-open');
        document.body.classList.add('nav-open');
        this._drawer.querySelector('.mobile-nav__panel')?.setAttribute('aria-hidden', 'false');
        // Focus first link inside panel
        this._drawer.querySelector('.mobile-nav__link')?.focus();
    },

    close() {
        this._drawer.classList.remove('is-open');
        document.body.classList.remove('nav-open');
        this._drawer.querySelector('.mobile-nav__panel')?.setAttribute('aria-hidden', 'true');
        document.getElementById('mobile-nav-open')?.focus();
    },

    _isOpen() {
        return this._drawer?.classList.contains('is-open') ?? false;
    },
};

export default MobileNav;
