<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('profile', 'ProfileController::index');
$routes->post('profile/upload', 'ProfileController::upload');
