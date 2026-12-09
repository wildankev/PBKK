<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'HomeController::index');
$routes->get('/product/(:num)', 'HomeController::detail/$1');

$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::attemptLogin');
$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::attemptRegister');
$routes->get('/logout', 'AuthController::logout');

$routes->get('/cart', 'CartController::index');
$routes->post('/cart/add/(:num)', 'CartController::add/$1');
$routes->post('/cart/update/(:num)', 'CartController::update/$1');
$routes->get('/cart/remove/(:num)', 'CartController::remove/$1');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('checkout', 'CheckoutController::index');
    $routes->post('checkout', 'CheckoutController::placeOrder');
    $routes->get('orders', 'OrderController::myOrders');
});

$routes->group('admin', ['filter' => 'admin'], static function ($routes) {
    $routes->get('/', 'AdminController::dashboard');
    $routes->get('products', 'AdminProductController::index');
    $routes->get('products/create', 'AdminProductController::create');
    $routes->post('products/store', 'AdminProductController::store');
    $routes->get('products/edit/(:num)', 'AdminProductController::edit/$1');
    $routes->post('products/update/(:num)', 'AdminProductController::update/$1');
    $routes->get('products/delete/(:num)', 'AdminProductController::delete/$1');
    $routes->get('orders', 'AdminOrderController::index');
    $routes->post('orders/status/(:num)', 'AdminOrderController::updateStatus/$1');
});
