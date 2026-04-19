/**
 * Toast — Android Material Snackbar-style notifications.
 *
 * Usage:
 *   Toast.show('Item added to cart', 'success')
 *   Toast.show('Removed from cart', 'info', 4000, { label: 'Undo', fn: () => ... })
 *   Toast.show('Something went wrong', 'error')
 *   Toast.show('Only 2 left in stock', 'warn')
 *
 * Types: 'success' | 'error' | 'info' | 'warn'
 * Action: optional object { label: string, fn: Function }
 */
const Toast = {

    _container: null,

    init() {
        this._container = document.createElement('div');
        this._container.className = 'toast-container';
        this._container.setAttribute('aria-live', 'polite');
        this._container.setAttribute('aria-atomic', 'false');
        document.body.appendChild(this._container);
    },

    /**
     * @param {string}  message
     * @param {'success'|'error'|'info'|'warn'} type
     * @param {number}  duration  ms before auto-dismiss (0 = sticky)
     * @param {{ label: string, fn: Function }|null} action  optional action button
     */
    show(message, type = 'info', duration = 3500, action = null) {
        const toast = document.createElement('div');
        toast.className = `toast toast--${type}`;
        toast.setAttribute('role', 'status');
        toast.setAttribute('aria-live', 'polite');

        const actionHTML = action
            ? `<button class="toast__action" type="button">${this._escape(action.label)}</button>`
            : '';

        toast.innerHTML = `
            <span class="toast__icon-wrap toast__icon-wrap--${type}" aria-hidden="true">
                ${this._icon(type)}
            </span>
            <span class="toast__msg">${this._escape(message)}</span>
            ${actionHTML}
        `;

        // Action button callback
        if (action) {
            toast.querySelector('.toast__action').addEventListener('click', () => {
                action.fn?.();
                this._dismiss(toast);
            });
        }

        // Tap anywhere on toast to dismiss
        toast.addEventListener('click', e => {
            if (!e.target.closest('.toast__action')) {
                this._dismiss(toast);
            }
        });

        this._container.prepend(toast);

        // Trigger enter animation on next frame
        requestAnimationFrame(() => {
            requestAnimationFrame(() => toast.classList.add('toast--visible'));
        });

        // Auto-dismiss
        let timer;
        if (duration > 0) {
            timer = setTimeout(() => this._dismiss(toast), duration);
        }

        // Pause timer on hover/focus (accessibility)
        toast.addEventListener('mouseenter', () => clearTimeout(timer));
        toast.addEventListener('mouseleave', () => {
            if (duration > 0) timer = setTimeout(() => this._dismiss(toast), 1500);
        });

        return toast;
    },

    /** Convenience shorthands */
    success(message, action = null) { return this.show(message, 'success', 3500, action); },
    error(message, action = null)   { return this.show(message, 'error',   5000, action); },
    info(message, action = null)    { return this.show(message, 'info',    3500, action); },
    warn(message, action = null)    { return this.show(message, 'warn',    4000, action); },

    _dismiss(toast) {
        if (toast._dismissed) return;
        toast._dismissed = true;
        toast.classList.remove('toast--visible');
        toast.classList.add('toast--exit');
        toast.addEventListener('transitionend', () => toast.remove(), { once: true });
    },

    _icon(type) {
        const paths = {
            success: `<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 10l4.5 4.5L16 6"/>
                      </svg>`,
            error:   `<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <path d="M5 5l10 10M15 5L5 15"/>
                      </svg>`,
            info:    `<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <circle cx="10" cy="10" r="7.5"/>
                        <path d="M10 9.5v4M10 7h.01"/>
                      </svg>`,
            warn:    `<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 3L18.5 17H1.5L10 3z"/>
                        <path d="M10 9v3.5M10 14.5h.01"/>
                      </svg>`,
        };
        return paths[type] ?? paths.info;
    },

    _escape(str) {
        const d = document.createElement('div');
        d.textContent = str;
        return d.innerHTML;
    },
};

export default Toast;
