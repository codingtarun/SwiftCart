<!-- ── FORGOT PASSWORD ──────────────────────────────────────────────────────── -->
<div class="auth-page">
    <div class="auth-card">

        <a href="<?= url() ?>" class="auth-card__logo">
            <img src="/assets/images/brand/swiftcart-wordmark.svg" alt="SwiftCart" width="130" height="26">
        </a>

        <div class="auth-card__icon">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/>
            </svg>
        </div>

        <h1 class="auth-card__title">Reset your password</h1>
        <p class="auth-card__sub">Enter your email and we'll send a reset link</p>

        <form action="<?= url('forgot-password') ?>" method="POST" class="auth-form" data-validate>
            <input type="hidden" name="_csrf" value="">

            <div class="form-group">
                <label class="form-label" for="email">Email address</label>
                <input type="email" id="email" name="email" class="form-input"
                       placeholder="you@example.com" required autocomplete="email">
            </div>

            <button type="submit" class="btn btn--primary btn--full btn--lg">Send Reset Link</button>
        </form>

        <p class="auth-card__switch">
            Remember your password? <a href="<?= url('login') ?>">Sign in</a>
        </p>
    </div>
</div>
