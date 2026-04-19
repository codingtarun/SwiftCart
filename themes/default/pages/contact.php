<!-- ── CONTACT ─────────────────────────────────────────────────────────────── -->
<div class="page-hero page-hero--light">
    <div class="container">
        <h1 class="page-hero__title">Get in Touch</h1>
        <p class="page-hero__sub">We're here to help. Send us a message and we'll get back to you within one business day.</p>
    </div>
</div>

<div class="container contact-layout">

    <!-- Contact form -->
    <div class="contact-form-col">
        <h2>Send a Message</h2>

        <?php if (isset($_GET['sent'])): ?>
        <div class="alert alert--success" style="margin-bottom:24px;">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 8l4 4 8-8"/></svg>
            Message sent! We'll get back to you within 24 hours.
        </div>
        <?php endif ?>

        <form action="<?= url('contact') ?>" method="POST" class="contact-form" data-validate>
            <input type="hidden" name="_csrf" value="">

            <div class="form-row form-row--2">
                <div class="form-group">
                    <label class="form-label" for="name">Full Name <span class="required">*</span></label>
                    <input type="text" id="name" name="name" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="email">Email Address <span class="required">*</span></label>
                    <input type="email" id="email" name="email" class="form-input" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="subject">Subject <span class="required">*</span></label>
                <select id="subject" name="subject" class="form-select" required>
                    <option value="">Choose a topic</option>
                    <option>Order issue</option>
                    <option>Shipping query</option>
                    <option>Return / Refund</option>
                    <option>Product question</option>
                    <option>Account help</option>
                    <option>Partnership / Business</option>
                    <option>Other</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="message">Message <span class="required">*</span></label>
                <textarea id="message" name="message" class="form-textarea" rows="5" required
                          placeholder="Tell us how we can help…"></textarea>
            </div>

            <button type="submit" class="btn btn--primary btn--lg">Send Message</button>
        </form>
    </div>

    <!-- Contact info -->
    <div class="contact-info-col">
        <div class="contact-info-card">
            <h3>Contact Details</h3>

            <div class="contact-info-item">
                <div class="contact-info-item__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81 19.79 19.79 0 0116.12 6h1.77"/><path d="M22 8a4 4 0 00-8 0c0 4 8 8 8 8"/>
                    </svg>
                </div>
                <div>
                    <div class="contact-info-item__label">Phone</div>
                    <div class="contact-info-item__value">+91 1800-123-4567 (toll-free)</div>
                    <div class="contact-info-item__hint">Mon–Sat, 9AM – 7PM IST</div>
                </div>
            </div>

            <div class="contact-info-item">
                <div class="contact-info-item__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>
                    </svg>
                </div>
                <div>
                    <div class="contact-info-item__label">Email</div>
                    <div class="contact-info-item__value">support@swiftcart.in</div>
                    <div class="contact-info-item__hint">We reply within 24 hours</div>
                </div>
            </div>

            <div class="contact-info-item">
                <div class="contact-info-item__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/>
                    </svg>
                </div>
                <div>
                    <div class="contact-info-item__label">Address</div>
                    <div class="contact-info-item__value">SwiftCart Technologies Pvt. Ltd.</div>
                    <div class="contact-info-item__hint">4th Floor, Prestige Central, Brigade Road, Bengaluru 560001</div>
                </div>
            </div>
        </div>

        <div class="contact-info-card" style="margin-top:16px;">
            <h3>Quick Answers</h3>
            <a href="<?= url('faq') ?>" class="contact-quick-link">→ Frequently Asked Questions</a>
            <a href="<?= url('track') ?>" class="contact-quick-link">→ Track your order</a>
            <a href="<?= url('returns') ?>" class="contact-quick-link">→ Returns & Refunds policy</a>
            <a href="<?= url('shipping') ?>" class="contact-quick-link">→ Shipping information</a>
        </div>
    </div>

</div>
