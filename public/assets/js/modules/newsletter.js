/**
 * Newsletter — intercepts the footer subscribe form,
 * shows success feedback without a page reload.
 *
 * In production, this would POST to /newsletter/subscribe.
 * For now it simulates a brief delay then shows a success state.
 */
const Newsletter = {

    init() {
        const form = document.querySelector('.site-footer__newsletter-form');
        if (!form) return;

        form.addEventListener('submit', e => {
            e.preventDefault();
            this._handleSubmit(form);
        });
    },

    async _handleSubmit(form) {
        const btn   = form.querySelector('button[type="submit"]');
        const input = form.querySelector('input[type="email"]');
        const email = input?.value?.trim();

        if (!email) return;

        // Show loading state
        const originalText = btn.textContent;
        btn.classList.add('btn--loading');
        btn.disabled = true;

        try {
            // In production, this would be:
            // await fetch('/newsletter/subscribe', { method: 'POST', ... })
            // For now, simulate a network delay
            await new Promise(r => setTimeout(r, 800));

            // Success state — swap form to confirmation message
            form.innerHTML = `
                <div class="newsletter-success">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 10l4.5 4.5L16 6"/>
                    </svg>
                    <span>You're subscribed! Check your inbox.</span>
                </div>
            `;
        } catch {
            // Reset on error
            btn.classList.remove('btn--loading');
            btn.disabled = false;
            btn.textContent = originalText;
            window.SwiftCart?.Toast.error('Could not subscribe. Please try again.');
        }
    },
};

export default Newsletter;
