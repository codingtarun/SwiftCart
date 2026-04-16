<!-- ── REGISTER ──────────────────────────────────────────────────────────────── -->
<div class="auth-page">
    <div class="auth-card">

        <a href="<?= url() ?>" class="auth-card__logo">
            <img src="/assets/images/brand/swiftcart-wordmark.svg" alt="SwiftCart" width="130" height="26">
        </a>

        <h1 class="auth-card__title">Create your account</h1>
        <p class="auth-card__sub">Get 20% off your first order when you sign up</p>

        <form action="<?= url('register') ?>" method="POST" class="auth-form">
            <input type="hidden" name="_csrf" value="">

            <div class="form-row form-row--2">
                <div class="form-group">
                    <label class="form-label" for="first-name">First Name <span class="required">*</span></label>
                    <input type="text" id="first-name" name="first_name" class="form-input" required autocomplete="given-name">
                </div>
                <div class="form-group">
                    <label class="form-label" for="last-name">Last Name <span class="required">*</span></label>
                    <input type="text" id="last-name" name="last_name" class="form-input" required autocomplete="family-name">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email address <span class="required">*</span></label>
                <input type="email" id="email" name="email" class="form-input"
                       placeholder="you@example.com" required autocomplete="email">
            </div>

            <div class="form-group">
                <label class="form-label" for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" class="form-input" autocomplete="tel">
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password <span class="required">*</span></label>
                <input type="password" id="password" name="password" class="form-input"
                       placeholder="At least 8 characters" required autocomplete="new-password" minlength="8">
                <span class="form-hint">Must be at least 8 characters</span>
            </div>

            <div class="form-group">
                <label class="form-label" for="password-confirm">Confirm Password <span class="required">*</span></label>
                <input type="password" id="password-confirm" name="password_confirm" class="form-input"
                       required autocomplete="new-password">
            </div>

            <label class="form-checkbox">
                <input type="checkbox" name="newsletter" value="1" checked>
                <span>Subscribe to deals &amp; updates</span>
            </label>

            <label class="form-checkbox">
                <input type="checkbox" name="terms" value="1" required>
                <span>I agree to the <a href="<?= url('terms') ?>">Terms of Use</a> and <a href="<?= url('privacy') ?>">Privacy Policy</a></span>
            </label>

            <button type="submit" class="btn btn--primary btn--full btn--lg">Create Account</button>
        </form>

        <p class="auth-card__switch">
            Already have an account?
            <a href="<?= url('login') ?>">Sign in</a>
        </p>

    </div>
</div>
