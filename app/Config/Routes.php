<?php

use CodeIgniter\Router\RouteCollection;

$routes->get('/', 'Home::index');
$routes->get('/veiculo/(:num)', 'Home::detalhes/$1');
$routes->match(['get', 'post'], '/login', 'Login::index');
$routes->match(['get', 'post'], '/cadastrar', 'Login::cadastrar');
$routes->get('/logout', 'Login::logout');

$routes->get('/admin', 'Admin\Home::index', ['filter' => 'auth']);

$routes->get('/admin/veiculos', 'Admin\Veiculos::index', ['filter' => 'auth']);
$routes->match(['get', 'post'], '/admin/veiculos/novo', 'Admin\Veiculos::novo', ['filter' => 'auth']);
$routes->match(['get', 'post'], '/admin/veiculos/editar/(:num)', 'Admin\Veiculos::editar/$1', ['filter' => 'auth']);
$routes->get('/admin/veiculos/excluir/(:num)', 'Admin\Veiculos::excluir/$1', ['filter' => 'auth']);

$routes->get('/admin/marcas', 'Admin\Marcas::index', ['filter' => 'auth']);
$routes->match(['get', 'post'], '/admin/marcas/novo', 'Admin\Marcas::novo', ['filter' => 'auth']);
$routes->match(['get', 'post'], '/admin/marcas/editar/(:num)', 'Admin\Marcas::editar/$1', ['filter' => 'auth']);
$routes->get('/admin/marcas/excluir/(:num)', 'Admin\Marcas::excluir/$1', ['filter' => 'auth']);

$routes->get('/admin/categorias', 'Admin\Categorias::index', ['filter' => 'auth']);
$routes->match(['get', 'post'], '/admin/categorias/novo', 'Admin\Categorias::novo', ['filter' => 'auth']);
$routes->match(['get', 'post'], '/admin/categorias/editar/(:num)', 'Admin\Categorias::editar/$1', ['filter' => 'auth']);
$routes->get('/admin/categorias/excluir/(:num)', 'Admin\Categorias::excluir/$1', ['filter' => 'auth']);