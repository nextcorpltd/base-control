<?php

// Arranca motor de sessões nativo PHP
session_start();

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

// Definir Rotas Públicas
$router->get('/', ['App\Controllers\HomeController', 'index']);
$router->get('/teste/{name}', ['App\Controllers\HomeController', 'test']);

// Definir Rotas do Backend (Admin Panel)
$router->get('/admin/login', ['App\Controllers\AdminController', 'login']);
$router->post('/admin/login', ['App\Controllers\AdminController', 'authenticate']);
$router->get('/admin/logout', ['App\Controllers\AdminController', 'logout']);
$router->get('/admin', ['App\Controllers\AdminController', 'dashboard']);

// Rotas Base de Dados Frontais (CRUD Pages)
$router->get('/admin/pages', ['App\Controllers\AdminPageController', 'index']);
$router->get('/admin/pages/create', ['App\Controllers\AdminPageController', 'create']);
$router->post('/admin/pages/create', ['App\Controllers\AdminPageController', 'store']);
$router->get('/admin/pages/edit/{id}', ['App\Controllers\AdminPageController', 'edit']);
$router->post('/admin/pages/edit/{id}', ['App\Controllers\AdminPageController', 'update']);
$router->get('/admin/pages/delete/{id}', ['App\Controllers\AdminPageController', 'delete']);

// Rotas SEO Admin
$router->get('/admin/seo', ['App\Controllers\AdminSeoController', 'index']);
$router->post('/admin/seo', ['App\Controllers\AdminSeoController', 'store']);

// Catch-All Frontend (Gere Slugs dinâmicas lendo da BD. Mantém-se de propósito no Fim)
$router->get('/{slug}', ['App\Controllers\PageController', 'show']);

// Dispatch (pegar o URI da request)
$uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

$router->dispatch($uri, $method);
