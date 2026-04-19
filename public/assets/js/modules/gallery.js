/**
 * Gallery — PDP thumbnail switcher + touch swipe.
 *
 * HTML structure (Maison Eden PDP):
 *   [data-pdp-main]   → main image container
 *   [data-pdp-thumb]  → thumbnail buttons, each with [data-img] src
 */
const Gallery = {

    _main: null,
    _thumbs: [],
    _current: 0,
    _startX: 0,

    init() {
        this._main = document.querySelector('[data-pdp-main]');
        if (!this._main) return;

        this._thumbs = Array.from(document.querySelectorAll('[data-pdp-thumb]'));
        if (this._thumbs.length === 0) return;

        document.addEventListener('click', e => {
            const thumb = e.target.closest('[data-pdp-thumb]');
            if (!thumb) return;
            const index = this._thumbs.indexOf(thumb);
            if (index !== -1) this._goTo(index);
        });

        // Touch swipe on main image
        this._main.addEventListener('touchstart', e => {
            this._startX = e.touches[0].clientX;
        }, { passive: true });

        this._main.addEventListener('touchend', e => {
            const diff = this._startX - e.changedTouches[0].clientX;
            if (Math.abs(diff) < 40) return;
            if (diff > 0 && this._current < this._thumbs.length - 1) {
                this._goTo(this._current + 1);
            } else if (diff < 0 && this._current > 0) {
                this._goTo(this._current - 1);
            }
        }, { passive: true });

        // Keyboard navigation when main is focused
        this._main.setAttribute('tabindex', '0');
        this._main.addEventListener('keydown', e => {
            if (e.key === 'ArrowRight' && this._current < this._thumbs.length - 1) {
                this._goTo(this._current + 1);
            } else if (e.key === 'ArrowLeft' && this._current > 0) {
                this._goTo(this._current - 1);
            }
        });
    },

    _goTo(index) {
        this._thumbs.forEach((t, i) => {
            t.classList.toggle('is-active', i === index);
            t.setAttribute('aria-pressed', i === index ? 'true' : 'false');
        });
        this._current = index;

        // Swap main image if real src is present
        const src = this._thumbs[index]?.dataset.img;
        if (src) {
            let img = this._main.querySelector('img');
            if (!img) {
                img = document.createElement('img');
                img.loading = 'lazy';
                this._main.prepend(img);
            }
            img.src = src;
            img.alt = '';
        }

        this._main.setAttribute('aria-label', `Image ${index + 1} of ${this._thumbs.length}`);
    },
};

export default Gallery;
