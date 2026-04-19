<?php
$cartItems = [
    ['name'=>'Wireless Noise-Cancelling Headphones', 'price'=>4999, 'qty'=>1],
    ['name'=>'Stainless Steel Water Bottle 1L',      'price'=>599,  'qty'=>2],
    ['name'=>'Organic Green Tea 100g',               'price'=>349,  'qty'=>1],
];
$subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $cartItems));
$total    = $subtotal;
?>

<!-- Breadcrumb -->
<div class="breadcrumb-bar">
    <div class="container">
        <nav class="breadcrumb">
            <a href="<?= url() ?>">Home</a><span>/</span>
            <a href="<?= url('cart') ?>">Cart</a><span>/</span>
            <span>Checkout</span>
        </nav>
    </div>
</div>

<!-- Checkout Step Progress -->
<div class="container" style="padding-top: var(--space-6);">
    <div class="checkout-steps">
        <div class="checkout-step is-complete">
            <div class="checkout-step__circle">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M2 8l4 4 8-8"/></svg>
            </div>
            <span class="checkout-step__label">Cart</span>
        </div>
        <div class="checkout-step__line is-complete"></div>
        <div class="checkout-step is-active">
            <div class="checkout-step__circle">2</div>
            <span class="checkout-step__label">Details</span>
        </div>
        <div class="checkout-step__line"></div>
        <div class="checkout-step">
            <div class="checkout-step__circle">3</div>
            <span class="checkout-step__label">Payment</span>
        </div>
        <div class="checkout-step__line"></div>
        <div class="checkout-step">
            <div class="checkout-step__circle">4</div>
            <span class="checkout-step__label">Confirm</span>
        </div>
    </div>
</div>

<div class="container checkout-layout">

    <!-- ── FORM ─────────────────────────────────────────────────────────── -->
    <div class="checkout-form-col">

        <form action="<?= url('checkout/place') ?>" method="POST" data-validate>
            <input type="hidden" name="_csrf" value="">

            <!-- Contact -->
            <div class="checkout-section">
                <h2 class="checkout-section__title">Contact Information</h2>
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
                    <label class="form-label" for="email">Email Address <span class="required">*</span></label>
                    <input type="email" id="email" name="email" class="form-input" required autocomplete="email">
                </div>
                <div class="form-group">
                    <label class="form-label" for="phone">Phone Number <span class="required">*</span></label>
                    <input type="tel" id="phone" name="phone" class="form-input" required autocomplete="tel">
                </div>
            </div>

            <!-- Shipping address -->
            <div class="checkout-section">
                <h2 class="checkout-section__title">Shipping Address</h2>
                <div class="form-group">
                    <label class="form-label" for="address">Street Address <span class="required">*</span></label>
                    <input type="text" id="address" name="address" class="form-input" required autocomplete="street-address">
                </div>
                <div class="form-group">
                    <label class="form-label" for="address2">Apartment, suite, etc. (optional)</label>
                    <input type="text" id="address2" name="address2" class="form-input" autocomplete="address-line2">
                </div>
                <div class="form-row form-row--3">
                    <div class="form-group">
                        <label class="form-label" for="city">City <span class="required">*</span></label>
                        <input type="text" id="city" name="city" class="form-input" required autocomplete="address-level2">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="state">State <span class="required">*</span></label>
                        <select id="state" name="state" class="form-select" required>
                            <option value="">Select state</option>
                            <option>Delhi</option><option>Maharashtra</option><option>Karnataka</option>
                            <option>Tamil Nadu</option><option>Uttar Pradesh</option><option>Gujarat</option>
                            <option>West Bengal</option><option>Rajasthan</option><option>Madhya Pradesh</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="pincode">Pincode <span class="required">*</span></label>
                        <input type="text" id="pincode" name="pincode" class="form-input" pattern="[0-9]{6}" maxlength="6" required autocomplete="postal-code">
                    </div>
                </div>
            </div>

            <!-- Payment -->
            <div class="checkout-section">
                <h2 class="checkout-section__title">Payment Method</h2>
                <div class="payment-options">
                    <label class="payment-option is-selected">
                        <input type="radio" name="payment" value="upi" checked>
                        <div class="payment-option__inner">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <rect x="2" y="5" width="20" height="14" rx="2"/>
                                <path d="M2 10h20"/>
                            </svg>
                            <div>
                                <div class="payment-option__name">UPI</div>
                                <div class="payment-option__desc">GPay, PhonePe, Paytm, BHIM</div>
                            </div>
                        </div>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment" value="card">
                        <div class="payment-option__inner">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <rect x="2" y="5" width="20" height="14" rx="2"/>
                                <path d="M2 10h20M7 15h2M13 15h4"/>
                            </svg>
                            <div>
                                <div class="payment-option__name">Credit / Debit Card</div>
                                <div class="payment-option__desc">Visa, Mastercard, RuPay</div>
                            </div>
                        </div>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment" value="cod">
                        <div class="payment-option__inner">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M12 1v22M17 5H9.5a3.5 3.5 0 100 7h5a3.5 3.5 0 110 7H6"/>
                            </svg>
                            <div>
                                <div class="payment-option__name">Cash on Delivery</div>
                                <div class="payment-option__desc">Pay when you receive</div>
                            </div>
                        </div>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment" value="netbanking">
                        <div class="payment-option__inner">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                                <path d="M9 22V12h6v10"/>
                            </svg>
                            <div>
                                <div class="payment-option__name">Net Banking</div>
                                <div class="payment-option__desc">All major banks supported</div>
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn--primary btn--full btn--lg">
                Place Order · <?= money($total) ?>
            </button>
        </form>

    </div>

    <!-- ── ORDER SUMMARY SIDEBAR ─────────────────────────────────────────── -->
    <div class="checkout-summary-col">
        <div class="order-summary order-summary--sticky">
            <h2 class="order-summary__title">Order Summary</h2>

            <div class="checkout-items">
                <?php foreach ($cartItems as $item): ?>
                <div class="checkout-item">
                    <div class="checkout-item__name">
                        <?= e($item['name']) ?>
                        <span class="checkout-item__qty">× <?= $item['qty'] ?></span>
                    </div>
                    <span class="checkout-item__price"><?= money($item['price'] * $item['qty']) ?></span>
                </div>
                <?php endforeach ?>
            </div>

            <div class="order-summary__divider"></div>

            <div class="order-summary__row">
                <span>Subtotal</span>
                <span><?= money($subtotal) ?></span>
            </div>
            <div class="order-summary__row">
                <span>Shipping</span>
                <span class="text-green">Free</span>
            </div>

            <div class="order-summary__divider"></div>

            <div class="order-summary__row order-summary__row--total">
                <span>Total</span>
                <span><?= money($total) ?></span>
            </div>

            <div class="order-summary__trust" style="margin-top:16px;">
                <svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M8 1l1.5 3 3.5.5-2.5 2.4.6 3.4L8 9l-3.1 1.3.6-3.4L3 4.5 6.5 4z"/>
                </svg>
                Secure 256-bit SSL encryption
            </div>
        </div>
    </div>

</div>
