/**
 * ProductTabs — tab switching on the product detail page.
 */
const ProductTabs = {
    init() {
        document.addEventListener('click', e => {
            const tab = e.target.closest('.product-tabs__tab');
            if (!tab) return;

            const tabs    = tab.closest('.product-tabs__nav');
            const panels  = tab.closest('.product-tabs').querySelector('.product-tabs__body');
            const target  = tab.dataset.tab;

            // Update tab active state
            tabs.querySelectorAll('.product-tabs__tab').forEach(t => t.classList.remove('is-active'));
            tab.classList.add('is-active');

            // Show matching panel
            panels.querySelectorAll('.product-tabs__panel').forEach(p => {
                p.hidden = (p.id !== `tab-${target}`);
                p.classList.toggle('is-active', p.id === `tab-${target}`);
            });
        });
    },
};

export default ProductTabs;
