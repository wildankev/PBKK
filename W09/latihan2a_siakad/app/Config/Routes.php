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

    $routes->get('mahasiswa', 'MahasiswaController::index');
    $routes->get('mahasiswa/create', 'MahasiswaController::create');
    $routes->post('mahasiswa/store', 'MahasiswaController::store');
    $routes->get('mahasiswa/edit/(:num)', 'MahasiswaController::edit/$1');
    $routes->post('mahasiswa/update/(:num)', 'MahasiswaController::update/$1');
    $routes->get('mahasiswa/delete/(:num)', 'MahasiswaController::delete/$1');

    $routes->get('dosen', 'DosenController::index');
    $routes->get('dosen/create', 'DosenController::create');
    $routes->post('dosen/store', 'DosenController::store');
    $routes->get('dosen/edit/(:num)', 'DosenController::edit/$1');
    $routes->post('dosen/update/(:num)', 'DosenController::update/$1');
    $routes->get('dosen/delete/(:num)', 'DosenController::delete/$1');

    $routes->get('matakuliah', 'MataKuliahController::index');
    $routes->get('matakuliah/create', 'MataKuliahController::create');
    $routes->post('matakuliah/store', 'MataKuliahController::store');
    $routes->get('matakuliah/edit/(:num)', 'MataKuliahController::edit/$1');
    $routes->post('matakuliah/update/(:num)', 'MataKuliahController::update/$1');
    $routes->get('matakuliah/delete/(:num)', 'MataKuliahController::delete/$1');

    $routes->get('krs', 'KrsController::index');
    $routes->post('krs/store', 'KrsController::store');
    $routes->get('krs/delete/(:num)', 'KrsController::delete/$1');

    $routes->get('nilai', 'NilaiController::index');
    $routes->get('nilai/create', 'NilaiController::create');
    $routes->post('nilai/store', 'NilaiController::store');
    $routes->get('nilai/edit/(:num)', 'NilaiController::edit/$1');
    $routes->post('nilai/update/(:num)', 'NilaiController::update/$1');
    $routes->get('nilai/delete/(:num)', 'NilaiController::delete/$1');

    $routes->get('transkrip', 'TranskripController::index');
    $routes->get('transkrip/(:num)', 'TranskripController::show/$1');
});
