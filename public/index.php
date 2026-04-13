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

// Rotas do Gestor de Menus
$router->get('/admin/menus', ['App\Controllers\AdminMenuController', 'index']);
$router->get('/admin/menus/create', ['App\Controllers\AdminMenuController', 'create']);
$router->post('/admin/menus/create', ['App\Controllers\AdminMenuController', 'store']);
$router->get('/admin/menus/edit/{id}', ['App\Controllers\AdminMenuController', 'edit']);
$router->post('/admin/menus/edit/{id}', ['App\Controllers\AdminMenuController', 'update']);
$router->get('/admin/menus/delete/{id}', ['App\Controllers\AdminMenuController', 'delete']);

// Rotas do Gestor de Blog (Notícias)
$router->get('/admin/posts', ['App\Controllers\AdminPostController', 'index']);
$router->get('/admin/posts/create', ['App\Controllers\AdminPostController', 'create']);
$router->post('/admin/posts/create', ['App\Controllers\AdminPostController', 'store']);
$router->get('/admin/posts/edit/{id}', ['App\Controllers\AdminPostController', 'edit']);
$router->post('/admin/posts/edit/{id}', ['App\Controllers\AdminPostController', 'update']);
$router->get('/admin/posts/delete/{id}', ['App\Controllers\AdminPostController', 'delete']);

// Rotas de File Explorer Multimédia
$router->get('/admin/media', ['App\Controllers\AdminMediaController', 'index']);
$router->post('/admin/media/upload', ['App\Controllers\AdminMediaController', 'upload']);
$router->get('/admin/media/delete/{filename}', ['App\Controllers\AdminMediaController', 'delete']);
$router->get('/admin/media/api', ['App\Controllers\AdminMediaController', 'api']);

// Rota de Blog Pública (Frontend)
$router->get('/blog', ['App\Controllers\BlogController', 'index']);
$router->get('/blog/{slug}', ['App\Controllers\BlogController', 'show']);

// Catch-All Frontend (Gere Slugs dinâmicas lendo da BD. Mantém-se no Fim)
$router->get('/{slug}', ['App\Controllers\PageController', 'show']);

// Dispatch (pegar o URI da request)
$uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

$router->dispatch($uri, $method);
