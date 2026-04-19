/**
 * AnnounceBar — Maison Eden uses a CSS marquee (.announce-track) so this
 * module is a no-op. Kept for legacy themes that may use the old JS rotation.
 */
const AnnounceBar = {
    init() {
        // CSS animation handles the marquee; nothing to do for Maison Eden.
        // Legacy: if old .announce-bar__inner structure is present, activate first item.
        const container = document.querySelector('.announce-bar__inner');
        if (!container) return;
        const first = container.firstElementChild;
        if (first) first.classList.add('is-active');
    },
};

export default AnnounceBar;
