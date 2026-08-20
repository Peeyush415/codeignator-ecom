<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('cart', 'CartController::index');

$routes->group('api', static function (RouteCollection $routes) {
    $routes->get('orders', 'Api\OrdersController::index');
    $routes->get('orders/(:num)', 'Api\OrdersController::show/$1');
});
