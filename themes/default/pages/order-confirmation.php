<!-- ── ORDER CONFIRMATION ────────────────────────────────────────────────────── -->
<div class="auth-page" style="padding: 64px var(--gutter);">
    <div class="auth-card" style="max-width: 560px; text-align: center;">

        <div class="confirm-icon">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <circle cx="12" cy="12" r="10"/>
                <path d="M7 12l3 3 7-7"/>
            </svg>
        </div>

        <h1 class="auth-card__title" style="margin-top: 16px;">Order Confirmed!</h1>
        <p class="auth-card__sub">Thank you for your purchase. We've received your order and will send you a confirmation email shortly.</p>

        <div class="confirm-details">
            <div class="confirm-detail-row">
                <span>Order Number</span>
                <strong>#ORD-2848</strong>
            </div>
            <div class="confirm-detail-row">
                <span>Estimated Delivery</span>
                <strong>April 19–21, 2026</strong>
            </div>
            <div class="confirm-detail-row">
                <span>Email Confirmation</span>
                <strong>hello@example.com</strong>
            </div>
        </div>

        <div style="display:flex; gap:12px; flex-wrap:wrap; justify-content:center; margin-top:24px;">
            <a href="<?= url('account/orders') ?>" class="btn btn--primary">Track Order</a>
            <a href="<?= url('products') ?>" class="btn btn--secondary">Continue Shopping</a>
        </div>

    </div>
</div>
