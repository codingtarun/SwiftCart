<?php
declare(strict_types=1);

/**
 * Store configuration
 *
 * Currency symbol and code follow ISO 4217.
 * tax_rate is a decimal — 0.18 means 18% GST.
 */
return [
    'name' => 'My SwiftCart Store',
    'currency_symbol' => '₹',
    'currency_code' => 'INR',
    'tax_rate' => 0.18,
    'per_page' => 12,        // products per page on catalogue
];
