<!-- ── LOGIN ────────────────────────────────────────────────────────────────── -->
<div class="auth-page">
    <div class="auth-card">

        <a href="<?= url() ?>" class="auth-card__logo">
            <img src="/assets/images/brand/swiftcart-wordmark.svg" alt="SwiftCart" width="130" height="26">
        </a>

        <h1 class="auth-card__title">Welcome back</h1>
        <p class="auth-card__sub">Sign in to your account to continue</p>

        <form action="<?= url('login') ?>" method="POST" class="auth-form" data-validate>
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
                <div class="password-field">
                    <input type="password" id="password" name="password" class="form-input"
                           placeholder="Enter your password" required autocomplete="current-password">
                    <button type="button" class="password-toggle" aria-label="Show password">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>
                    </button>
                </div>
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
