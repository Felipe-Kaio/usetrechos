<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index', ['as' => 'home']);
$routes->get('produtos', 'Produtos::index', ['as' => 'produtos']);
$routes->get('produto/(:num)', 'Produtos::show/$1', ['as' => 'produto.show']);

$routes->get('carrinho', 'Carrinho::index', ['as' => 'carrinho']);
$routes->get('carrinho/adicionar/(:num)', 'Carrinho::adicionar/$1', ['as' => 'carrinho.adicionar']);
$routes->get('carrinho/aumentar/(:num)', 'Carrinho::aumentar/$1', ['as' => 'carrinho.aumentar']);
$routes->get('carrinho/diminuir/(:num)', 'Carrinho::diminuir/$1', ['as' => 'carrinho.diminuir']);
$routes->get('carrinho/remover/(:num)', 'Carrinho::remover/$1', ['as' => 'carrinho.remover']);
$routes->get('carrinho/limpar', 'Carrinho::limpar', ['as' => 'carrinho.limpar']);

$routes->get('checkout', 'Checkout::index', ['as' => 'checkout']);
