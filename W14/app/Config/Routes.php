<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'HomeController::index');
$routes->get('/events/(:segment)', 'HomeController::detail/$1');

$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::attemptLogin');
$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::attemptRegister');
$routes->get('/logout', 'AuthController::logout');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->post('bookings/store', 'BookingController::store');
    $routes->get('my-bookings', 'BookingController::myBookings');
    $routes->post('my-bookings/pay/(:num)', 'BookingController::pay/$1');
    $routes->get('my-tickets', 'BookingController::myTickets');
});

$routes->group('officer', ['filter' => ['auth', 'role:admin,officer']], static function ($routes) {
    $routes->get('validate', 'ValidationController::index');
    $routes->post('validate', 'ValidationController::verify');
});

$routes->group('admin', ['filter' => ['auth', 'role:admin']], static function ($routes) {
    $routes->get('/', 'AdminController::dashboard');

    $routes->get('events', 'AdminEventController::index');
    $routes->get('events/create', 'AdminEventController::create');
    $routes->post('events/store', 'AdminEventController::store');
    $routes->get('events/edit/(:num)', 'AdminEventController::edit/$1');
    $routes->post('events/update/(:num)', 'AdminEventController::update/$1');
    $routes->get('events/delete/(:num)', 'AdminEventController::delete/$1');

    $routes->get('bookings', 'AdminBookingController::index');
    $routes->post('bookings/status/(:num)', 'AdminBookingController::updateStatus/$1');
});
