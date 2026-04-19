<?php
declare(strict_types=1);

/**
 * Application configuration
 *
 * This file is git-ignored in production — never commit real credentials.
 * Copy config/app.example.php and fill in your values.
 */
return [
    'name' => 'SwiftCart',
    'url' => 'http://127.0.0.1:8000',
    'debug' => true,              // set to false in production — NEVER true on a live store
    'timezone' => 'Asia/Kolkata',
    'theme' => 'default',
];
