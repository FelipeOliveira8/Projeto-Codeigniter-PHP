<?php

use CodeIgniter\Router\RouteCollection;

$routes->get('/', 'Home::index');
$routes->get('/veiculo/(:num)', 'Home::detalhes/$1');

$routes->match(['get', 'post'], '/login', 'Login::index');
$routes->match(['get', 'post'], '/cadastrar', 'Login::cadastrar');
$routes->get('/logout', 'Login::logout');

$routes->get('/admin', 'Admin\Home::index', ['filter' => 'auth']);