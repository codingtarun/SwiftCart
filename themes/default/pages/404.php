<div class="error-page">
    <div class="error-page__inner">
        <div class="error-page__code">404</div>
        <h1 class="error-page__title">Page not found</h1>
        <p class="error-page__text">
            Sorry, we couldn't find the page you're looking for. It might have been
            moved, deleted, or never existed in the first place.
        </p>
        <div class="error-page__actions">
            <a href="<?= url() ?>" class="btn btn--primary btn--lg">Go to homepage</a>
            <a href="<?= url('products') ?>" class="btn btn--secondary btn--lg">Browse products</a>
        </div>
        <div class="error-page__illustration">
            <svg viewBox="0 0 320 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="60" y="20" width="200" height="140" rx="12" fill="#F3F4F6" stroke="#E5E7EB" stroke-width="1.5"/>
                <circle cx="130" cy="80" r="24" fill="#E5E7EB"/>
                <circle cx="190" cy="80" r="24" fill="#E5E7EB"/>
                <circle cx="130" cy="80" r="6" fill="#D1D5DB"/>
                <circle cx="190" cy="80" r="6" fill="#D1D5DB"/>
                <path d="M135 120 Q160 105 185 120" stroke="#D1D5DB" stroke-width="3" stroke-linecap="round" fill="none"/>
                <rect x="100" y="170" width="120" height="8" rx="4" fill="#E5E7EB"/>
            </svg>
        </div>
    </div>
</div>
