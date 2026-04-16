<?php
$faqs = [
    'Orders & Delivery' => [
        ['q'=>'How long does delivery take?', 'a'=>'Standard delivery takes 3–5 business days. Express delivery (1–2 days) is available for an additional ₹149. Same-day delivery is available in select metros for orders placed before 2 PM.'],
        ['q'=>'How can I track my order?', 'a'=>'Once your order is shipped, you\'ll receive an email and SMS with your tracking number. You can also visit our <a href="'.url('track').'">Track Order</a> page and enter your order number.'],
        ['q'=>'Can I change or cancel my order?', 'a'=>'Orders can be cancelled or modified within 2 hours of placing them. After that, the order goes into processing and cannot be changed. Contact our support team immediately if you need help.'],
        ['q'=>'Do you offer free shipping?', 'a'=>'Yes! Orders above ₹999 qualify for free standard shipping. Orders below ₹999 have a flat ₹99 shipping fee.'],
    ],
    'Returns & Refunds' => [
        ['q'=>'What is your return policy?', 'a'=>'We accept returns within 7 days of delivery for most products. Items must be unused, in original packaging, with all tags intact. Some categories like groceries and personal care items are non-returnable.'],
        ['q'=>'How long does a refund take?', 'a'=>'Once we receive and inspect the returned item, refunds are processed within 5–7 business days. The amount appears in your original payment method within 3 working days after approval.'],
        ['q'=>'What if I receive a damaged product?', 'a'=>'Please take photos of the damaged item and packaging, then contact us within 48 hours of delivery. We\'ll arrange a replacement or full refund immediately — no questions asked.'],
    ],
    'Account & Payments' => [
        ['q'=>'Which payment methods do you accept?', 'a'=>'We accept UPI (GPay, PhonePe, Paytm, BHIM), credit/debit cards (Visa, Mastercard, RuPay), net banking, and Cash on Delivery. All online payments are secured with 256-bit SSL encryption.'],
        ['q'=>'Is my payment information safe?', 'a'=>'Yes. We never store your card details. All transactions are processed through PCI-DSS compliant payment gateways. We use 256-bit SSL encryption for all data transmission.'],
        ['q'=>'Can I shop without creating an account?', 'a'=>'Yes, you can checkout as a guest. However, creating a free account lets you track orders, save addresses, manage returns, and access exclusive member pricing.'],
        ['q'=>'I forgot my password. What should I do?', 'a'=>'Click "Forgot Password" on the login page and enter your registered email. You\'ll receive a reset link within 5 minutes. Check your spam folder if you don\'t see it.'],
    ],
    'Products' => [
        ['q'=>'Are all products genuine?', 'a'=>'Yes. We source products directly from verified manufacturers and authorised distributors. Every product listing includes authenticity guarantees, and we have a strict supplier vetting process.'],
        ['q'=>'How do I know if a product is in stock?', 'a'=>'Each product page shows real-time stock availability. If an item is out of stock, you can click "Notify me" to get an email when it\'s back.'],
    ],
];
?>

<div class="page-hero page-hero--light">
    <div class="container">
        <h1 class="page-hero__title">Frequently Asked Questions</h1>
        <p class="page-hero__sub">Everything you need to know about SwiftCart.</p>
    </div>
</div>

<div class="container faq-layout">
    <div class="faq-content">
        <?php foreach ($faqs as $section => $questions): ?>
        <div class="faq-section">
            <h2 class="faq-section__title"><?= e($section) ?></h2>
            <div class="faq-list">
                <?php foreach ($questions as $i => $faq): ?>
                <div class="faq-item" id="faq-<?= md5($faq['q']) ?>">
                    <button class="faq-item__question" aria-expanded="false" aria-controls="faq-ans-<?= $i ?>">
                        <?= e($faq['q']) ?>
                        <svg class="faq-item__chevron" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M4 6l4 4 4-4"/>
                        </svg>
                    </button>
                    <div class="faq-item__answer" id="faq-ans-<?= $i ?>" hidden>
                        <p><?= $faq['a'] ?></p>
                    </div>
                </div>
                <?php endforeach ?>
            </div>
        </div>
        <?php endforeach ?>

        <div class="faq-cta">
            <h3>Still have questions?</h3>
            <p>Can't find the answer you're looking for? Our support team is here to help.</p>
            <a href="<?= url('contact') ?>" class="btn btn--primary">Contact Support</a>
        </div>
    </div>
</div>
