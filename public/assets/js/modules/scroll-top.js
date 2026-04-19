/**
 * ScrollTop — shows a floating button after scrolling 400px.
 * Smooth-scrolls back to the top on click.
 */
const ScrollTop = {

    _btn: null,

    init() {
        // Create the button
        this._btn = document.createElement('button');
        this._btn.className = 'scroll-top-btn';
        this._btn.setAttribute('aria-label', 'Scroll to top');
        this._btn.innerHTML = `
            <svg width="18" height="18" viewBox="0 0 20 20" fill="none"
                 stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10 16V4"/>
                <path d="M4 10l6-6 6 6"/>
            </svg>`;
        document.body.appendChild(this._btn);

        // Show / hide on scroll
        const update = () => {
            this._btn.classList.toggle('is-visible', window.scrollY > 400);
        };
        window.addEventListener('scroll', update, { passive: true });
        update();

        // Scroll to top on click
        this._btn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    },
};

export default ScrollTop;
