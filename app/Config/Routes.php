<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/redeem', 'Redeem::index');
$routes->post('/savePayment', 'Redeem::save');
$routes->post('/validateGiftCard', 'Redeem::validateGiftCard');
$routes->post('/updateBalance', 'Redeem::updateBalance');
