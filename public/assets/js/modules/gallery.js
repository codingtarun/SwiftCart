/**
 * Gallery — PDP thumbnail switcher + touch swipe.
 *
 * HTML (Maison Eden PDP):
 *   .pdp-img-main  → main image div (background-image)
 *   .pdp-thumb     → thumbnail divs with [data-img] src + .active state
 */
const Gallery = {

    _main: null,
    _thumbs: [],
    _current: 0,
    _startX: 0,

    init() {
        this._main = document.querySelector('.pdp-img-main');
        if (!this._main) return;

        this._thumbs = Array.from(document.querySelectorAll('.pdp-thumb'));
        if (this._thumbs.length === 0) return;

        document.addEventListener('click', e => {
            const thumb = e.target.closest('.pdp-thumb');
            if (!thumb) return;
            const index = this._thumbs.indexOf(thumb);
            if (index !== -1) this._goTo(index);
        });

        document.addEventListener('keydown', e => {
            if (!e.target.matches('.pdp-thumb')) return;
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                const index = this._thumbs.indexOf(e.target);
                if (index !== -1) this._goTo(index);
            }
        });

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
    },

    _goTo(index) {
        this._thumbs.forEach((t, i) => t.classList.toggle('active', i === index));
        this._current = index;

        const src = this._thumbs[index]?.dataset.img;
        if (src) {
            this._main.style.backgroundImage = `url(${src})`;
        }
    },
};

export default Gallery;
