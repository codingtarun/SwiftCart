<?php
declare(strict_types=1);

/**
 * Web Routes — return HTML pages
 *
 * $router is available in this file's scope from App::run()
 * Format: $router->get('pattern', 'Controller@method', [middleware])
 */

// ── HOME ─────────────────────────────────────────────────────────────────────
$router->get('/', 'HomeController@index');

// ── PRODUCTS & CATEGORIES ────────────────────────────────────────────────────
$router->get('/products',           'ProductController@index');
$router->get('/product/{slug}',     'ProductController@show');
$router->get('/categories',         'CategoryController@index');
$router->get('/category/{slug}',    'CategoryController@show');

// ── CART & CHECKOUT ──────────────────────────────────────────────────────────
$router->get('/cart',               'CartController@index');
$router->get('/checkout',           'CheckoutController@index');
$router->get('/order/confirmation', 'CheckoutController@confirmation');

// ── AUTH ─────────────────────────────────────────────────────────────────────
$router->get('/login',              'AuthController@login');
$router->get('/register',           'AuthController@register');
$router->get('/logout',             'AuthController@logout');
$router->post('/login',             'AuthController@handleLogin');
$router->post('/register',          'AuthController@handleRegister');
$router->get('/forgot-password',    'AuthController@forgotPassword');
$router->post('/forgot-password',   'AuthController@handleForgot');

// ── ACCOUNT ──────────────────────────────────────────────────────────────────
$router->get('/account',             'AccountController@index');
$router->get('/account/orders',      'AccountController@orders');
$router->get('/account/wishlist',    'AccountController@wishlist');
$router->get('/account/addresses',   'AccountController@addresses');
$router->get('/account/returns',     'AccountController@returns');

// ── STATIC / INFO PAGES ──────────────────────────────────────────────────────
$router->get('/about',    'StaticController@about');
$router->get('/contact',  'StaticController@contact');
$router->post('/contact', 'StaticController@handleContact');
$router->get('/faq',      'StaticController@faq');
$router->get('/shipping', 'StaticController@shipping');
$router->get('/returns',  'StaticController@returns');
$router->get('/track',    'StaticController@track');
$router->get('/privacy',  'StaticController@privacy');
$router->get('/terms',    'StaticController@terms');
$router->get('/sitemap',  'StaticController@sitemap');

// ── NEWSLETTER ───────────────────────────────────────────────────────────────
$router->post('/newsletter/subscribe', 'StaticController@newsletter');

// ── ADMIN ────────────────────────────────────────────────────────────────
$router->get('/admin',          'AdminController@index');
$router->get('/admin/login',    'AdminController@login');
$router->post('/admin/login',   'AdminController@handleLogin');
$router->get('/admin/logout',   'AdminController@logout');
