<?php $title = 'Components'; ?>

<!-- ── BUTTONS ──────────────────────────────────────────────────── -->
<div class="sc-demo-section">
    <div class="sc-demo-section__title">Buttons</div>

    <div class="sc-demo-row">
        <button class="sc-btn sc-btn--primary">Primary</button>
        <button class="sc-btn sc-btn--secondary">Secondary</button>
        <button class="sc-btn sc-btn--ghost">Ghost</button>
        <button class="sc-btn sc-btn--danger">Danger</button>
        <button class="sc-btn sc-btn--success">Success</button>
    </div>

    <div class="sc-demo-row">
        <button class="sc-btn sc-btn--primary sc-btn--lg">Large</button>
        <button class="sc-btn sc-btn--primary">Default</button>
        <button class="sc-btn sc-btn--primary sc-btn--sm">Small</button>
        <button class="sc-btn sc-btn--primary" disabled>Disabled</button>
        <button class="sc-btn sc-btn--primary">
            <span class="sc-spinner"></span>
            Saving…
        </button>
    </div>

    <div class="sc-demo-row">
        <button class="sc-btn sc-btn--secondary sc-btn--icon" aria-label="Edit">
            <svg width="14" height="14" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M10.5 1.5l3 3L5 13H2v-3L10.5 1.5z"/>
            </svg>
        </button>
        <button class="sc-btn sc-btn--secondary sc-btn--icon" aria-label="Delete">
            <svg width="14" height="14" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M3 4h9M6 4V2h3v2M5 4l.5 8h4l.5-8"/>
            </svg>
        </button>
        <button class="sc-btn sc-btn--secondary sc-btn--icon" aria-label="More options">
            <svg width="14" height="14" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.5">
                <circle cx="7.5" cy="3" r="1" fill="currentColor" stroke="none"/>
                <circle cx="7.5" cy="7.5" r="1" fill="currentColor" stroke="none"/>
                <circle cx="7.5" cy="12" r="1" fill="currentColor" stroke="none"/>
            </svg>
        </button>
    </div>
</div>


<!-- ── BADGES ───────────────────────────────────────────────────── -->
<div class="sc-demo-section">
    <div class="sc-demo-section__title">Badges</div>
    <div class="sc-demo-row">
        <span class="sc-badge sc-badge--green">Paid</span>
        <span class="sc-badge sc-badge--amber">Pending</span>
        <span class="sc-badge sc-badge--red">Refunded</span>
        <span class="sc-badge sc-badge--gray">Draft</span>
    </div>
</div>


<!-- ── FORM ELEMENTS ────────────────────────────────────────────── -->
<div class="sc-demo-section">
    <div class="sc-demo-section__title">Form Elements</div>

    <div class="sc-form-grid">

        <!-- Text input -->
        <div class="sc-field">
            <label class="sc-label sc-label--required" for="demo-name">Full name</label>
            <input class="sc-input" id="demo-name" type="text" placeholder="Rahul Sharma">
        </div>

        <!-- Input with error -->
        <div class="sc-field">
            <label class="sc-label sc-label--required" for="demo-email">Email</label>
            <input class="sc-input sc-input--error" id="demo-email" type="email" value="rahul@">
            <span class="sc-field-error">Enter a valid email address.</span>
        </div>

        <!-- Input with icon -->
        <div class="sc-field">
            <label class="sc-label" for="demo-search">Search</label>
            <div class="sc-input-wrap">
                <svg class="sc-input-wrap__icon" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="6.5" cy="6.5" r="4.5"/>
                    <path d="M10 10l3.5 3.5"/>
                </svg>
                <input class="sc-input" id="demo-search" type="text" placeholder="Search products…">
            </div>
        </div>

        <!-- Select -->
        <div class="sc-field">
            <label class="sc-label" for="demo-status">Order status</label>
            <select class="sc-select" id="demo-status">
                <option>All statuses</option>
                <option>Paid</option>
                <option>Pending</option>
                <option>Shipped</option>
                <option>Refunded</option>
            </select>
        </div>

        <!-- Textarea -->
        <div class="sc-field" style="grid-column: span 2">
            <label class="sc-label" for="demo-note">Internal note</label>
            <textarea class="sc-textarea" id="demo-note" placeholder="Add a note about this order…"></textarea>
            <span class="sc-field-hint">Visible only to admins.</span>
        </div>

    </div>

    <!-- Checkboxes, radios, toggles -->
    <div class="sc-demo-row" style="flex-direction: column; align-items: flex-start; gap: 10px;">
        <label class="sc-check">
            <input type="checkbox" checked>
            Send confirmation email
        </label>
        <label class="sc-check">
            <input type="checkbox">
            Mark as featured
        </label>
        <label class="sc-check">
            <input type="radio" name="demo-radio" checked>
            Standard shipping
        </label>
        <label class="sc-check">
            <input type="radio" name="demo-radio">
            Express shipping
        </label>
        <label class="sc-toggle">
            <input type="checkbox" checked>
            <span class="sc-toggle__track">
                <span class="sc-toggle__thumb"></span>
            </span>
            Product is active
        </label>
        <label class="sc-toggle">
            <input type="checkbox">
            <span class="sc-toggle__track">
                <span class="sc-toggle__thumb"></span>
            </span>
            Accept backorders
        </label>
    </div>
</div>


<!-- ── CARDS ────────────────────────────────────────────────────── -->
<div class="sc-demo-section">
    <div class="sc-demo-section__title">Cards</div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-5);">

        <div class="sc-card">
            <div class="sc-card__header">
                <span class="sc-card__title">Order summary</span>
                <span class="sc-badge sc-badge--green">Paid</span>
            </div>
            <div class="sc-card__body">
                <p style="font-size:13.5px; color:var(--text-secondary); margin-bottom:var(--space-3);">
                    3 items · ₹4,299
                </p>
                <p style="font-size:13px; color:var(--text-muted);">Placed on 16 Apr 2026</p>
            </div>
            <div class="sc-card__footer">
                <button class="sc-btn sc-btn--primary sc-btn--sm">View order</button>
                <button class="sc-btn sc-btn--ghost sc-btn--sm">Print invoice</button>
            </div>
        </div>

        <div class="sc-card">
            <div class="sc-card__header">
                <span class="sc-card__title">Quick stats</span>
            </div>
            <div class="sc-card__body">
                <div style="display:flex; flex-direction:column; gap:var(--space-3);">
                    <div style="display:flex; justify-content:space-between; font-size:13.5px;">
                        <span style="color:var(--text-secondary)">Total orders</span>
                        <strong>348</strong>
                    </div>
                    <div style="display:flex; justify-content:space-between; font-size:13.5px;">
                        <span style="color:var(--text-secondary)">Revenue</span>
                        <strong>₹1,24,580</strong>
                    </div>
                    <div style="display:flex; justify-content:space-between; font-size:13.5px;">
                        <span style="color:var(--text-secondary)">Avg. order value</span>
                        <strong>₹358</strong>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>


<!-- ── ALERTS ───────────────────────────────────────────────────── -->
<div class="sc-demo-section">
    <div class="sc-demo-section__title">Alerts</div>

    <div style="display: flex; flex-direction: column; gap: var(--space-3);">

        <div class="sc-alert sc-alert--info">
            <svg viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.5">
                <circle cx="7.5" cy="7.5" r="6.5"/>
                <path d="M7.5 5v1M7.5 7.5v3"/>
            </svg>
            <div class="sc-alert__body">
                <div class="sc-alert__title">New update available</div>
                SwiftCart 1.2.0 is ready to install.
            </div>
        </div>

        <div class="sc-alert sc-alert--success">
            <svg viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.5">
                <circle cx="7.5" cy="7.5" r="6.5"/>
                <path d="M4.5 7.5l2 2 4-4"/>
            </svg>
            <div class="sc-alert__body">
                <div class="sc-alert__title">Order fulfilled</div>
                Order #1048 has been marked as shipped.
            </div>
        </div>

        <div class="sc-alert sc-alert--warning">
            <svg viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M7.5 1.5l6.5 12H1L7.5 1.5z"/>
                <path d="M7.5 6v3M7.5 11v.5"/>
            </svg>
            <div class="sc-alert__body">
                <div class="sc-alert__title">Low stock</div>
                3 products have fewer than 5 units remaining.
            </div>
        </div>

        <div class="sc-alert sc-alert--danger">
            <svg viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.5">
                <circle cx="7.5" cy="7.5" r="6.5"/>
                <path d="M5 5l5 5M10 5l-5 5"/>
            </svg>
            <div class="sc-alert__body">
                <div class="sc-alert__title">Payment failed</div>
                Order #1049 could not be processed. Review the payment details.
            </div>
        </div>

    </div>
</div>


<!-- ── EMPTY STATE ──────────────────────────────────────────────── -->
<div class="sc-demo-section">
    <div class="sc-demo-section__title">Empty State</div>

    <div class="sc-card">
        <div class="sc-empty">
            <svg class="sc-empty__icon" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.5">
                <rect x="6" y="10" width="28" height="24" rx="2"/>
                <path d="M14 10V7a6 6 0 0 1 12 0v3"/>
                <circle cx="20" cy="22" r="3"/>
            </svg>
            <div class="sc-empty__title">No orders yet</div>
            <p class="sc-empty__text">Orders will appear here once customers start placing them.</p>
            <button class="sc-btn sc-btn--primary sc-btn--sm">Add test order</button>
        </div>
    </div>
</div>


<!-- ── MODAL DEMO ────────────────────────────────────────────────── -->
<div class="sc-demo-section">
    <div class="sc-demo-section__title">Modal</div>

    <div class="sc-demo-row">
        <button class="sc-btn sc-btn--secondary" id="demo-modal-open">Open modal</button>
    </div>

    <!-- Modal markup — hidden until opened -->
    <div class="sc-modal-overlay" id="demo-modal" role="dialog" aria-modal="true" aria-labelledby="demo-modal-title">
        <div class="sc-modal">
            <div class="sc-modal__header">
                <span class="sc-modal__title" id="demo-modal-title">Confirm delete</span>
                <button class="sc-modal__close" id="demo-modal-close" aria-label="Close">
                    <svg width="14" height="14" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M2 2l11 11M13 2L2 13"/>
                    </svg>
                </button>
            </div>
            <div class="sc-modal__body">
                <p style="font-size:13.5px; color:var(--text-secondary); line-height:1.6;">
                    Are you sure you want to delete this product? This action cannot be undone and will remove all associated data.
                </p>
            </div>
            <div class="sc-modal__footer">
                <button class="sc-btn sc-btn--ghost" id="demo-modal-cancel">Cancel</button>
                <button class="sc-btn sc-btn--danger">Delete product</button>
            </div>
        </div>
    </div>
</div>


<!-- ── LOADING ───────────────────────────────────────────────────── -->
<div class="sc-demo-section">
    <div class="sc-demo-section__title">Loading</div>
    <div class="sc-demo-row">
        <span class="sc-spinner-lg"></span>
    </div>
</div>


<script>
// Modal demo — open / close
(function () {
    const overlay = document.getElementById('demo-modal');
    const open    = document.getElementById('demo-modal-open');
    const close   = document.getElementById('demo-modal-close');
    const cancel  = document.getElementById('demo-modal-cancel');

    function openModal()  { overlay.classList.add('is-open'); }
    function closeModal() { overlay.classList.remove('is-open'); }

    open.addEventListener('click', openModal);
    close.addEventListener('click', closeModal);
    cancel.addEventListener('click', closeModal);
    overlay.addEventListener('click', e => { if (e.target === overlay) closeModal(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
})();
</script>
