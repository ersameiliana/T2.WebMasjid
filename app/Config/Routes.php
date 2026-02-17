<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/tes', 'Home::tes');
$routes->get('form', 'Home::form');
$routes->post('form', 'Home::form');
$routes->get('WEB1', 'Home::WEB1');