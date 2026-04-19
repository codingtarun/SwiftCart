/**
 * Animations — section entrance reveals + header scroll shadow.
 *
 * Uses IntersectionObserver so no scroll listener overhead.
 * Respects prefers-reduced-motion — if reduced motion is requested
 * elements are made visible immediately without animating.
 */
const Animations = {

    init() {
        this._initEntranceObserver();
        this._initHeaderScroll();
        this._initPasswordToggles();
        this._initAccountDropdown();
    },

    /* ── Section entrance animations ──────────────────────────────── */

    _initEntranceObserver() {
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // If reduced motion: reveal everything immediately, no observer needed
        if (prefersReduced) {
            document.querySelectorAll('[data-animate], [data-animate-stagger]').forEach(el => {
                el.classList.add('is-visible');
            });
            return;
        }

        const observer = new IntersectionObserver(
            entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.1, rootMargin: '0px 0px -40px 0px' }
        );

        document.querySelectorAll('[data-animate], [data-animate-stagger]').forEach(el => {
            observer.observe(el);
        });
    },

    /* ── Header scroll shadow ──────────────────────────────────────── */

    _initHeaderScroll() {
        const header = document.querySelector('.site-header');
        if (!header) return;

        const update = () => {
            header.classList.toggle('is-scrolled', window.scrollY > 4);
        };

        // Run once immediately to set initial state
        update();

        window.addEventListener('scroll', update, { passive: true });
    },

    /* ── Password show/hide toggle ─────────────────────────────────── */

    _initPasswordToggles() {
        document.addEventListener('click', e => {
            const btn = e.target.closest('.password-toggle');
            if (!btn) return;

            const field = btn.closest('.password-field');
            if (!field) return;

            const input = field.querySelector('input');
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            // Swap icon
            btn.innerHTML = isPassword
                ? /* eye-slash */`<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" /></svg>`
                : /* eye */`<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>`;

            btn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');

            // Return focus to input so user can continue typing
            input.focus();
        });
    },

    /* ── Account dropdown toggle ───────────────────────────────── */

    _initAccountDropdown() {
        const toggle   = document.getElementById('account-toggle');
        const dropdown = document.getElementById('account-dropdown');
        if (!toggle || !dropdown) return;

        toggle.addEventListener('click', e => {
            e.stopPropagation();
            const isOpen = dropdown.classList.contains('is-open');
            dropdown.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', String(!isOpen));
        });

        // Close on click outside
        document.addEventListener('click', e => {
            if (!dropdown.contains(e.target) && e.target !== toggle) {
                dropdown.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });

        // Close on Escape
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && dropdown.classList.contains('is-open')) {
                dropdown.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
                toggle.focus();
            }
        });
    },
};

export default Animations;
