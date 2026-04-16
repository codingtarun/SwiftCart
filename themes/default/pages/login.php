<!-- ── LOGIN ────────────────────────────────────────────────────────────────── -->
<div class="auth-page">
    <div class="auth-card">

        <a href="<?= url() ?>" class="auth-card__logo">
            <img src="/assets/images/brand/swiftcart-wordmark.svg" alt="SwiftCart" width="130" height="26">
        </a>

        <h1 class="auth-card__title">Welcome back</h1>
        <p class="auth-card__sub">Sign in to your account to continue</p>

        <form action="<?= url('login') ?>" method="POST" class="auth-form">
            <input type="hidden" name="_csrf" value="">

            <div class="form-group">
                <label class="form-label" for="email">Email address</label>
                <input type="email" id="email" name="email" class="form-input"
                       placeholder="you@example.com" required autocomplete="email">
            </div>

            <div class="form-group">
                <label class="form-label" for="password">
                    Password
                    <a href="<?= url('forgot-password') ?>" class="form-label__link">Forgot?</a>
                </label>
                <input type="password" id="password" name="password" class="form-input"
                       placeholder="Enter your password" required autocomplete="current-password">
            </div>

            <label class="form-checkbox">
                <input type="checkbox" name="remember" value="1">
                <span>Keep me signed in</span>
            </label>

            <button type="submit" class="btn btn--primary btn--full btn--lg">Sign In</button>
        </form>

        <p class="auth-card__switch">
            Don't have an account?
            <a href="<?= url('register') ?>">Create one free</a>
        </p>

        <div class="auth-divider"><span>or continue with</span></div>

        <div class="auth-social">
            <a href="#" class="btn btn--secondary btn--full">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M21 10H3M16 2l-4 8-4-8M3 10l2 10h14l2-10"/>
                </svg>
                Google
            </a>
        </div>

    </div>
</div>
