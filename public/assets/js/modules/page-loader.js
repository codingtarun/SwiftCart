/**
 * PageLoader — thin progress bar at the top of the page during navigation.
 *
 * Shows when the user clicks a link that triggers a full page load.
 * Hides automatically when the next page starts rendering.
 *
 * Inspired by YouTube / GitHub page loading indicators.
 * CSS handles the animation — JS just adds/removes the element.
 */
const PageLoader = {

    _bar: null,

    init() {
        // Create the bar element (always in DOM, hidden by default)
        this._bar = document.createElement('div');
        this._bar.className = 'page-loader';
        this._bar.innerHTML = '<div class="page-loader__bar"></div>';
        document.body.prepend(this._bar);

        // Show loader on link clicks that cause navigation
        document.addEventListener('click', e => {
            const link = e.target.closest('a[href]');
            if (!link) return;

            const href = link.getAttribute('href');

            // Skip: external links, anchors, JS links, new tabs
            if (!href || href.startsWith('#') || href.startsWith('javascript') ||
                href.startsWith('mailto') || href.startsWith('tel') ||
                link.target === '_blank' || e.ctrlKey || e.metaKey || e.shiftKey) {
                return;
            }

            // Skip same-page links
            if (link.origin !== window.location.origin) return;

            this._show();
        });

        // Show on form submissions
        document.addEventListener('submit', () => this._show());
    },

    _show() {
        this._bar.classList.remove('is-done');
        // Force reflow to restart animation
        void this._bar.offsetWidth;
        this._bar.classList.add('is-loading');
    },

    // Called if navigation is cancelled (e.g. fetch-based routing)
    hide() {
        this._bar.classList.remove('is-loading');
        this._bar.classList.add('is-done');
    },
};

export default PageLoader;
