<?php
/**
 * Majdoors.com Unified Single-Codebase Front Controller
 */

declare(strict_types=1);

$config = require __DIR__ . '/config/bootstrap.php';
date_default_timezone_set($config['app']['timezone'] ?? 'Asia/Kolkata');

if (!empty($config['app']['debug'])) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    $logDir = __DIR__ . '/storage/logs';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0755, true);
    }
    ini_set('error_log', $logDir . '/php-error.log');
}

// Secure session cookies
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

session_name($config['session']['name'] ?? 'MAJDOORS_SESSID');
session_set_cookie_params([
    'lifetime' => $config['session']['lifetime'] ?? 604800,
    'path' => '/',
    'domain' => '',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Core & DB
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/Core/Helpers.php';
require_once __DIR__ . '/app/Core/Response.php';
require_once __DIR__ . '/app/Core/Mailer.php';
require_once __DIR__ . '/app/Core/CSRF.php';
require_once __DIR__ . '/app/Core/View.php';
require_once __DIR__ . '/app/Core/Auth.php';
require_once __DIR__ . '/app/Core/Router.php';

// Controllers
require_once __DIR__ . '/app/Controllers/HomeController.php';
require_once __DIR__ . '/app/Controllers/CatalogController.php';
require_once __DIR__ . '/app/Controllers/AuthController.php';
require_once __DIR__ . '/app/Controllers/AccountController.php';
require_once __DIR__ . '/app/Controllers/CartController.php';
require_once __DIR__ . '/app/Controllers/ApiController.php';
require_once __DIR__ . '/app/Controllers/AdminController.php';

$router = new Router();

// Public Storefront
$router->get('/', [HomeController::class, 'index']);
$router->get('/about', fn() => View::render('pages/about', ['metaTitle' => 'About Us — Majdoors']));
$router->get('/contact', fn() => View::render('pages/contact', ['metaTitle' => 'Contact Us — Majdoors']));
$router->get('/interiors', fn() => View::render('pages/interiors', ['metaTitle' => 'Interiors & Renovation — Majdoors']));
$router->get('/category/{slug}', [CatalogController::class, 'category']);
$router->get('/product/{slug}', [CatalogController::class, 'product']);
$router->get('/services', [CatalogController::class, 'servicesIndex']);
$router->get('/services/{slug}', [CatalogController::class, 'servicesCategory']);
$router->get('/service/{slug}', [CatalogController::class, 'serviceDetail']);
$router->get('/search', [CatalogController::class, 'search']);

// Unified Auth (Customer + Admin via same /login page)
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'handleLogin']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'handleRegister']);
$router->get('/verify-otp', [AuthController::class, 'showVerifyOtp']);
$router->post('/verify-otp', [AuthController::class, 'handleVerifyOtp']);
$router->get('/forgot-password', [AuthController::class, 'showForgotPassword']);
$router->post('/forgot-password', [AuthController::class, 'handleForgotPassword']);
$router->get('/reset-password', [AuthController::class, 'showResetPassword']);
$router->post('/reset-password', [AuthController::class, 'handleResetPassword']);
$router->post('/otp/resend', [AuthController::class, 'resendOtp']);
$router->post('/logout', [AuthController::class, 'logout']);
$router->get('/logout', [AuthController::class, 'logout']);

// Customer Account
$router->get('/account', [AccountController::class, 'index']);
$router->post('/account/profile', [AccountController::class, 'updateProfile']);
$router->get('/account/orders', [AccountController::class, 'orders']);
$router->get('/account/bookings', [AccountController::class, 'bookings']);
$router->get('/account/addresses', [AccountController::class, 'addresses']);
$router->post('/account/addresses', [AccountController::class, 'saveAddress']);
$router->post('/account/addresses/delete', [AccountController::class, 'deleteAddress']);

// Checkout
$router->get('/checkout', [CartController::class, 'checkout']);
$router->post('/checkout', [CartController::class, 'placeOrder']);
$router->get('/order/success/{order_number}', [CartController::class, 'orderSuccess']);

// Blinkit-style AJAX JSON API
$router->get('/api/search', [ApiController::class, 'search']);
$router->get('/api/cart', [ApiController::class, 'getCart']);
$router->post('/api/cart/add', [ApiController::class, 'addToCart']);
$router->post('/api/cart/update', [ApiController::class, 'updateCart']);
$router->post('/api/cart/coupon', [ApiController::class, 'applyCoupon']);
$router->post('/api/cart/coupon/remove', [ApiController::class, 'removeCoupon']);
$router->post('/api/pincode', [ApiController::class, 'setPincode']);

// Protected Admin Panel (strict server-side role === 'admin')
$router->get('/admin', [AdminController::class, 'dashboard']);
$router->get('/admin/categories', [AdminController::class, 'categories']);
$router->post('/admin/categories', [AdminController::class, 'saveCategory']);
$router->post('/admin/categories/delete', [AdminController::class, 'deleteCategory']);
$router->post('/admin/subcategories', [AdminController::class, 'saveSubcategory']);
$router->post('/admin/subcategories/delete', [AdminController::class, 'deleteSubcategory']);

$router->get('/admin/products', [AdminController::class, 'products']);
$router->post('/admin/products', [AdminController::class, 'saveProduct']);
$router->post('/admin/products/delete', [AdminController::class, 'deleteProduct']);

$router->get('/admin/services', [AdminController::class, 'services']);
$router->post('/admin/services', [AdminController::class, 'saveService']);
$router->post('/admin/services/delete', [AdminController::class, 'deleteService']);

$router->get('/admin/orders', [AdminController::class, 'orders']);
$router->get('/admin/orders/{id}', [AdminController::class, 'orderDetail']);
$router->post('/admin/orders/status', [AdminController::class, 'updateOrderStatus']);

$router->get('/admin/coupons', [AdminController::class, 'coupons']);
$router->post('/admin/coupons', [AdminController::class, 'saveCoupon']);
$router->post('/admin/coupons/delete', [AdminController::class, 'deleteCoupon']);

$router->get('/admin/pincodes', [AdminController::class, 'pincodes']);
$router->post('/admin/pincodes', [AdminController::class, 'savePincode']);
$router->post('/admin/pincodes/delete', [AdminController::class, 'deletePincode']);

$router->get('/admin/users', [AdminController::class, 'users']);
$router->post('/admin/users/toggle-block', [AdminController::class, 'toggleBlockUser']);

$router->get('/admin/settings', [AdminController::class, 'settings']);
$router->post('/admin/settings', [AdminController::class, 'saveSettings']);

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
