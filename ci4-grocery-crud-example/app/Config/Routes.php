<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('examples', 'ExamplesController::index');
$routes->get('examples/products_management', 'ExamplesController::products_management');
$routes->get('examples/products_full', 'ExamplesController::products_full');
$routes->get('examples/custom_model', 'ExamplesController::custom_model');

$routes->match(['get', 'post'], 'examples/products_management/(:any)', 'ExamplesController::products_management/$1');
$routes->match(['get', 'post'], 'examples/products_full/(:any)', 'ExamplesController::products_full/$1');
$routes->match(['get', 'post'], 'examples/custom_model/(:any)', 'ExamplesController::custom_model/$1');
