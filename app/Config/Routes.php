<?php

use CodeIgniter\Router\RouteCollection;

/**
<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'AuthController::login');

// Routes untuk autentikasi
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::login');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::register');
$routes->get('logout', 'AuthController::logout');

// Routes untuk tasks (dilindungi oleh auth filter)
$routes->group('tasks', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'TaskController::index');
    $routes->get('create', 'TaskController::create');
    $routes->post('create', 'TaskController::create');
    $routes->get('edit/(:num)', 'TaskController::update/$1');
    $routes->post('edit/(:num)', 'TaskController::update/$1');
    $routes->post('toggle/(:num)', 'TaskController::toggleStatus/$1');
    $routes->get('delete/(:num)', 'TaskController::delete/$1');
});

// Redirect ke login jika belum auth['filter' => 'auth']);