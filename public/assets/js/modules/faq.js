/**
 * FAQ — accordion open/close
 * Works on any page with .faq-item elements.
 */
const FAQ = {
    init() {
        document.addEventListener('click', e => {
            const btn = e.target.closest('.faq-item__question');
            if (!btn) return;

            const item   = btn.closest('.faq-item');
            const answer = item.querySelector('.faq-item__answer');
            const isOpen = btn.getAttribute('aria-expanded') === 'true';

            // Close all others in same list
            const list = item.closest('.faq-list');
            if (list) {
                list.querySelectorAll('.faq-item__question[aria-expanded="true"]').forEach(q => {
                    if (q !== btn) {
                        q.setAttribute('aria-expanded', 'false');
                        q.closest('.faq-item').querySelector('.faq-item__answer').hidden = true;
                    }
                });
            }

            btn.setAttribute('aria-expanded', String(!isOpen));
            answer.hidden = isOpen;
        });
    },
};

export default FAQ;
