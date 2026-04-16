/**
 * Toast — lightweight notification system
 * Usage: Toast.show('Message', 'success' | 'error' | 'info')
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
     * @param {string} message
     * @param {'success'|'error'|'info'} type
     * @param {number} duration ms before auto-dismiss
     */
    show(message, type = 'info', duration = 4000) {
        const toast = document.createElement('div');
        toast.className = `toast toast--${type}`;
        toast.setAttribute('role', 'status');

        const icon = this._icon(type);
        toast.innerHTML = `
            ${icon}
            <span class="toast__msg">${this._escape(message)}</span>
            <button class="toast__close" aria-label="Dismiss">
                <svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 3l10 10M13 3L3 13"/>
                </svg>
            </button>
        `;

        // Dismiss on close button
        toast.querySelector('.toast__close').addEventListener('click', () => {
            this._dismiss(toast);
        });

        this._container.appendChild(toast);

        // Trigger enter animation
        requestAnimationFrame(() => toast.classList.add('toast--visible'));

        // Auto-dismiss
        if (duration > 0) {
            setTimeout(() => this._dismiss(toast), duration);
        }

        return toast;
    },

    _dismiss(toast) {
        toast.classList.remove('toast--visible');
        toast.addEventListener('transitionend', () => toast.remove(), { once: true });
    },

    _icon(type) {
        const icons = {
            success: '<svg class="toast__icon" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 8l4 4 8-8"/></svg>',
            error:   '<svg class="toast__icon" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3l10 10M13 3L3 13"/></svg>',
            info:    '<svg class="toast__icon" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><circle cx="8" cy="8" r="6"/><path d="M8 7v4M8 5v.5"/></svg>',
        };
        return icons[type] ?? icons.info;
    },

    _escape(str) {
        const d = document.createElement('div');
        d.textContent = str;
        return d.innerHTML;
    },
};

export default Toast;
