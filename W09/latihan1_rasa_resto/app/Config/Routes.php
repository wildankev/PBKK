<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::attemptLogin');
$routes->get('/logout', 'AuthController::logout');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'DashboardController::index');
    $routes->get('dashboard', 'DashboardController::index');

    $routes->get('menu', 'MenuController::index');
    $routes->get('menu/create', 'MenuController::create');
    $routes->post('menu/store', 'MenuController::store');
    $routes->get('menu/edit/(:num)', 'MenuController::edit/$1');
    $routes->post('menu/update/(:num)', 'MenuController::update/$1');
    $routes->get('menu/delete/(:num)', 'MenuController::delete/$1');
});
