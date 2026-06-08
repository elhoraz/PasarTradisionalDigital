<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =============================================
// PUBLIC ROUTES
// =============================================
$routes->get('/', 'Home::index');
$routes->get('filter/(:num)', 'Home::index/$1');
$routes->get('filter', 'Home::index'); // Route fallback jika tidak ada kategori yang dipilih

// Serve uploaded files
$routes->get('uploads/(:segment)/(:any)', 'Upload::serve/$1/$2');

// Auth routes
$routes->group('auth', function ($routes) {
    $routes->get('login', 'Auth\AuthController::login');
    $routes->post('login', 'Auth\AuthController::attemptLogin');
    $routes->get('register', 'Auth\AuthController::register');
    $routes->post('register', 'Auth\AuthController::attemptRegister');
    $routes->get('logout', 'Auth\AuthController::logout');
});

// =============================================
// ADMIN ROUTES
// =============================================
$routes->group('admin', ['filter' => 'role:admin'], function ($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');
    $routes->get('dashboard/export-excel', 'Admin\DashboardController::exportExcel');

    // Seller Verification
    $routes->get('sellers', 'Admin\SellerVerificationController::index');
    $routes->get('sellers/detail/(:num)', 'Admin\SellerVerificationController::detail/$1');
    $routes->post('sellers/verify/(:num)', 'Admin\SellerVerificationController::verify/$1');
    $routes->post('sellers/reject/(:num)', 'Admin\SellerVerificationController::reject/$1');

    // Category Management
    $routes->get('categories', 'Admin\CategoryController::index');
    $routes->get('categories/create', 'Admin\CategoryController::create');
    $routes->post('categories/store', 'Admin\CategoryController::store');
    $routes->get('categories/edit/(:num)', 'Admin\CategoryController::edit/$1');
    $routes->post('categories/update/(:num)', 'Admin\CategoryController::update/$1');
    $routes->post('categories/delete/(:num)', 'Admin\CategoryController::delete/$1');

    // Payment Method Management
    $routes->get('payment-methods', 'Admin\PaymentMethodController::index');
    $routes->get('payment-methods/create', 'Admin\PaymentMethodController::create');
    $routes->post('payment-methods/store', 'Admin\PaymentMethodController::store');
    $routes->get('payment-methods/edit/(:num)', 'Admin\PaymentMethodController::edit/$1');
    $routes->post('payment-methods/update/(:num)', 'Admin\PaymentMethodController::update/$1');
    $routes->post('payment-methods/delete/(:num)', 'Admin\PaymentMethodController::delete/$1');

    // Transaction Monitoring
    $routes->get('transactions', 'Admin\TransactionController::index');
    $routes->get('transactions/detail/(:num)', 'Admin\TransactionController::detail/$1');

    // User Management
    $routes->get('users', 'Admin\UserController::index');
    $routes->get('users/create', 'Admin\UserController::create');
    $routes->post('users/store', 'Admin\UserController::store');
    $routes->get('users/edit/(:num)', 'Admin\UserController::edit/$1');
    $routes->post('users/update/(:num)', 'Admin\UserController::update/$1');
    $routes->post('users/delete/(:num)', 'Admin\UserController::delete/$1');
});

// =============================================
// SELLER (PEDAGANG) ROUTES
// =============================================
$routes->group('seller', ['filter' => 'role:pedagang'], function ($routes) {
    $routes->get('dashboard', 'Seller\DashboardController::index');
    $routes->get('dashboard/export-excel', 'Seller\DashboardController::exportExcel');

    // Product Management
    $routes->get('products', 'Seller\ProductController::index');
    $routes->get('products/create', 'Seller\ProductController::create');
    $routes->post('products/store', 'Seller\ProductController::store');
    $routes->get('products/edit/(:num)', 'Seller\ProductController::edit/$1');
    $routes->post('products/update/(:num)', 'Seller\ProductController::update/$1');
    $routes->post('products/delete/(:num)', 'Seller\ProductController::delete/$1');

    // Transaction Management
    $routes->get('transactions', 'Seller\TransactionController::index');
    $routes->get('transactions/detail/(:num)', 'Seller\TransactionController::detail/$1');
    $routes->post('transactions/update-status/(:num)', 'Seller\TransactionController::updateStatus/$1');

    // Reviews
    $routes->get('reviews', 'Seller\ReviewController::index');

    // Profile & Bank Settings
    $routes->get('profile', 'Seller\ProfileController::index');
    $routes->post('profile/update', 'Seller\ProfileController::update');
});

// =============================================
// BUYER (PEMBELI) ROUTES
// =============================================
$routes->group('buyer', ['filter' => 'role:pembeli'], function ($routes) {
    $routes->get('dashboard', 'Buyer\DashboardController::index');
    
    // Profile
    $routes->get('profile', 'Buyer\ProfileController::index');
    $routes->post('profile/update', 'Buyer\ProfileController::update');

    // Browse Products
    $routes->get('products', 'Buyer\ProductController::index');
    $routes->get('products/detail/(:num)', 'Buyer\ProductController::detail/$1');

    // Cart
    $routes->get('cart', 'Buyer\CartController::index');
    $routes->post('cart/add', 'Buyer\CartController::add');
    $routes->post('cart/add_and_checkout', 'Buyer\CartController::addAndCheckout');
    $routes->post('cart/update/(:num)', 'Buyer\CartController::update/$1');
    $routes->post('cart/delete/(:num)', 'Buyer\CartController::delete/$1');

    // Checkout
    $routes->get('checkout', 'Buyer\CheckoutController::index');
    $routes->post('checkout/process', 'Buyer\CheckoutController::process');

    // Transactions
    $routes->get('transactions', 'Buyer\TransactionController::index');
    $routes->get('transactions/detail/(:num)', 'Buyer\TransactionController::detail/$1');
    $routes->post('transactions/upload-bukti/(:num)', 'Buyer\TransactionController::uploadBukti/$1');
    $routes->post('transactions/simulate-payment/(:num)', 'Buyer\TransactionController::simulatePayment/$1');
    $routes->post('transactions/confirm/(:num)', 'Buyer\TransactionController::confirmReceived/$1');
    $routes->post('transactions/cancel/(:num)', 'Buyer\TransactionController::cancel/$1');

    // Reviews
    $routes->get('reviews/create/(:num)/(:num)', 'Buyer\ReviewController::create/$1/$2');
    $routes->post('reviews/store', 'Buyer\ReviewController::store');
});

// Midtrans Webhook
$routes->post('api/midtrans/notification', 'MidtransController::notification');
