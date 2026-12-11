<?php

use CodeIgniter\Router\RouteCollection;

$routes->get('/', 'Home::index');
$routes->get('/veiculo/(:num)', 'Home::detalhes/$1');