<?php

use App\Core\Env;
use App\Core\Router;

// Definições de caminhos base
define('BASE_PATH', dirname(__DIR__));

// Carregar o Autoloader gerado pelo Composer
require BASE_PATH . '/vendor/autoload.php';

// Carregar Variáveis de ambiente
Env::load(BASE_PATH . '/.env');

// Instanciar o Router
$router = new Router();

// Definir Rotas
$router->get('/', ['App\Controllers\HomeController', 'index']);
$router->get('/teste/{name}', ['App\Controllers\HomeController', 'test']);

// Dispatch (pegar o URI da request)
$uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

$router->dispatch($uri, $method);
