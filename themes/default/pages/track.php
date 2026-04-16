<div class="page-hero page-hero--light">
    <div class="container">
        <h1 class="page-hero__title">Track Your Order</h1>
        <p class="page-hero__sub">Enter your order number and email to see real-time delivery status.</p>
    </div>
</div>

<div class="container" style="max-width:560px; padding:48px var(--gutter);">

    <div class="track-card">
        <form class="track-form" action="<?= url('track') ?>" method="GET">
            <div class="form-group">
                <label class="form-label" for="order-id">Order Number <span class="required">*</span></label>
                <input type="text" id="order-id" name="order_id" class="form-input"
                       placeholder="e.g. #ORD-2847"
                       value="<?= e($_GET['order_id'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="track-email">Email Address <span class="required">*</span></label>
                <input type="email" id="track-email" name="email" class="form-input"
                       placeholder="The email used when ordering"
                       value="<?= e($_GET['email'] ?? '') ?>" required autocomplete="email">
            </div>
            <button type="submit" class="btn btn--primary btn--full btn--lg">Track Order</button>
        </form>
    </div>

    <?php if (isset($_GET['order_id']) && isset($_GET['email'])): ?>
    <!-- Dummy tracking result -->
    <div class="track-result">
        <div class="track-result__header">
            <div>
                <div class="track-result__id"><?= e($_GET['order_id']) ?></div>
                <div class="track-result__meta">Estimated delivery: <strong>April 17, 2026</strong></div>
            </div>
            <span class="status-badge status-badge--shipped">Shipped</span>
        </div>

        <div class="track-timeline">
            <div class="track-event track-event--done">
                <div class="track-event__dot"></div>
                <div class="track-event__content">
                    <div class="track-event__status">Order Placed</div>
                    <div class="track-event__date">April 15, 2026 · 10:42 AM</div>
                </div>
            </div>
            <div class="track-event track-event--done">
                <div class="track-event__dot"></div>
                <div class="track-event__content">
                    <div class="track-event__status">Order Confirmed & Packed</div>
                    <div class="track-event__date">April 15, 2026 · 2:15 PM</div>
                </div>
            </div>
            <div class="track-event track-event--active">
                <div class="track-event__dot"></div>
                <div class="track-event__content">
                    <div class="track-event__status">Shipped — In Transit</div>
                    <div class="track-event__date">April 16, 2026 · 8:00 AM · Bengaluru Hub</div>
                </div>
            </div>
            <div class="track-event">
                <div class="track-event__dot"></div>
                <div class="track-event__content">
                    <div class="track-event__status">Out for Delivery</div>
                    <div class="track-event__date">Expected: April 17, 2026</div>
                </div>
            </div>
            <div class="track-event">
                <div class="track-event__dot"></div>
                <div class="track-event__content">
                    <div class="track-event__status">Delivered</div>
                    <div class="track-event__date">—</div>
                </div>
            </div>
        </div>
    </div>
    <?php endif ?>

    <p class="track-help">
        Need help? <a href="<?= url('contact') ?>">Contact our support team</a>
    </p>
</div>
