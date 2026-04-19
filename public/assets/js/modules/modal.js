/**
 * Modal — reusable confirmation dialog.
 *
 * Usage:
 *   SwiftCart.Modal.confirm({
 *       title:   'Remove item?',
 *       body:    'This will remove the item from your cart.',
 *       icon:    'danger',            // 'danger' | 'warn' | 'info'
 *       confirm: 'Remove',            // confirm button label
 *       cancel:  'Keep',              // cancel button label (optional)
 *       danger:  true,                // red confirm button
 *   }).then(confirmed => { ... });
 *
 * Or via data attributes on buttons:
 *   <button data-confirm="Remove this item?"
 *           data-confirm-title="Remove from cart?"
 *           data-confirm-icon="danger"
 *           data-confirm-action="remove"
 *           data-remove-from-cart="42">Remove</button>
 */
const Modal = {

    _backdrop: null,

    init() {
        // Create the backdrop + modal shell once
        this._backdrop = document.createElement('div');
        this._backdrop.className = 'modal-backdrop';
        this._backdrop.innerHTML = `
            <div class="modal" role="dialog" aria-modal="true">
                <div class="modal__icon"></div>
                <div class="modal__title"></div>
                <div class="modal__body"></div>
                <div class="modal__actions">
                    <button class="btn btn--secondary modal__cancel-btn" type="button"></button>
                    <button class="btn modal__confirm-btn" type="button"></button>
                </div>
            </div>
        `;
        document.body.appendChild(this._backdrop);

        // Close on backdrop click
        this._backdrop.addEventListener('click', e => {
            if (e.target === this._backdrop) this._resolve?.(false);
        });

        // Close on Escape
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && this._backdrop.classList.contains('is-open')) {
                this._resolve?.(false);
            }
        });

        // Cancel button
        this._backdrop.querySelector('.modal__cancel-btn').addEventListener('click', () => {
            this._resolve?.(false);
        });

        // Confirm button
        this._backdrop.querySelector('.modal__confirm-btn').addEventListener('click', () => {
            this._resolve?.(true);
        });
    },

    /**
     * Show a confirm dialog. Returns a promise that resolves to true/false.
     */
    confirm({ title = 'Are you sure?', body = '', icon = 'warn', confirm = 'Confirm', cancel = 'Cancel', danger = false } = {}) {
        const modal = this._backdrop.querySelector('.modal');

        // Icon
        const iconEl = modal.querySelector('.modal__icon');
        iconEl.className = `modal__icon modal__icon--${icon}`;
        iconEl.innerHTML = this._iconSvg(icon);

        // Text
        modal.querySelector('.modal__title').textContent = title;
        modal.querySelector('.modal__body').textContent = body;

        // Buttons
        const cancelBtn  = modal.querySelector('.modal__cancel-btn');
        const confirmBtn = modal.querySelector('.modal__confirm-btn');
        cancelBtn.textContent  = cancel;
        confirmBtn.textContent = confirm;
        confirmBtn.className   = danger ? 'btn btn--danger modal__confirm-btn' : 'btn btn--primary modal__confirm-btn';

        // Show
        this._backdrop.classList.add('is-open');
        confirmBtn.focus();

        return new Promise(resolve => {
            this._resolve = (value) => {
                this._backdrop.classList.remove('is-open');
                this._resolve = null;
                resolve(value);
            };
        });
    },

    _iconSvg(type) {
        const svgs = {
            danger: `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <circle cx="12" cy="12" r="10"/><path d="M15 9l-6 6M9 9l6 6"/>
                     </svg>`,
            warn:   `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3L21.5 20H2.5L12 3z"/><path d="M12 10v4M12 17h.01"/>
                     </svg>`,
            info:   `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <circle cx="12" cy="12" r="10"/><path d="M12 11v5M12 8h.01"/>
                     </svg>`,
        };
        return svgs[type] ?? svgs.warn;
    },
};

export default Modal;
