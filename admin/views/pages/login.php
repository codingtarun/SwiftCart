<div class="sc-login-page">
    <div class="sc-login-card">

        <!-- Logo -->
        <a href="/admin" class="sc-login-card__logo">
            <img src="/assets/images/brand/swiftcart-wordmark.svg"
                 alt="SwiftCart" width="140" height="28" class="sc-topbar__logo-img">
        </a>

        <h1 class="sc-login-card__title">Admin Sign In</h1>
        <p class="sc-login-card__sub">Enter your credentials to access the dashboard</p>

        <form action="/admin?action=login" method="POST" class="sc-login-form" data-validate>

            <div class="sc-field">
                <label class="sc-label sc-label--required" for="admin-email">Email Address</label>
                <div class="sc-input-wrap">
                    <svg class="sc-input-wrap__icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                        <rect x="1" y="3" width="14" height="10" rx="2"/>
                        <path d="M1 3l7 5 7-5"/>
                    </svg>
                    <input type="email" id="admin-email" name="email" class="sc-input"
                           placeholder="admin@swiftcart.com" required autocomplete="email">
                </div>
            </div>

            <div class="sc-field">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <label class="sc-label sc-label--required" for="admin-password" style="margin-bottom:0;">Password</label>
                    <a href="#" class="sc-login-card__forgot">Forgot password?</a>
                </div>
                <div class="sc-input-wrap sc-password-field">
                    <svg class="sc-input-wrap__icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                        <rect x="3" y="7" width="10" height="7" rx="1.5"/>
                        <path d="M5 7V5a3 3 0 016 0v2"/>
                    </svg>
                    <input type="password" id="admin-password" name="password" class="sc-input"
                           placeholder="Enter your password" required autocomplete="current-password"
                           style="padding-right:44px;">
                    <button type="button" class="sc-password-toggle" aria-label="Show password">
                        <svg class="sc-eye-open" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75">
                            <path d="M1 10s3.5-6 9-6 9 6 9 6-3.5 6-9 6-9-6-9-6z"/>
                            <circle cx="10" cy="10" r="3"/>
                        </svg>
                        <svg class="sc-eye-closed" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" style="display:none;">
                            <path d="M2 2l16 16"/>
                            <path d="M6.5 6.5A7.5 7.5 0 001 10s3.5 6 9 6c1.5 0 3-.4 4.2-1"/>
                            <path d="M10 4c5 0 9 6 9 6s-1.2 2-3.3 3.8"/>
                        </svg>
                    </button>
                </div>
            </div>

            <label class="sc-check" style="margin-bottom: var(--space-5);">
                <input type="checkbox" name="remember" value="1">
                Keep me signed in
            </label>

            <button type="submit" class="sc-btn sc-btn--primary sc-btn--lg" style="width:100%; justify-content:center;">
                Sign In
            </button>
        </form>

        <div class="sc-login-card__footer">
            <a href="/" class="sc-login-card__back">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M10 3L5 8l5 5"/>
                </svg>
                Back to store
            </a>
        </div>

    </div>
</div>
