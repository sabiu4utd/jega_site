<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('leaders', 'Home::leaders');
$routes->get('mission', 'Home::mission');
$routes->get('history', 'Home::history');
$routes->get('location', 'Home::location');
