<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\Menu;

class AdminMenuController
{
    private function block()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /admin/login');
            exit;
        }
    }

    public function index()
    {
        $this->block();
        View::setTitle("Construtor de Menu Principal");
        View::render('admin/menus/index', ['menus' => Menu::allSorted()], 'admin');
    }

    public function create()
    {
        $this->block();
        View::setTitle("Criar Link");
        View::render('admin/menus/form', ['menu' => []], 'admin');
    }

    public function store()
    {
        $this->block();
        Menu::create([
            'name' => trim($_POST['name']),
            'url' => trim($_POST['url']),
            'sort_order' => (int)($_POST['sort_order'] ?? 0)
        ]);
        header('Location: /admin/menus');
        exit;
    }

    public function edit(string $id)
    {
        $this->block();
        $menu = Menu::find((int)$id);
        if (!$menu) {
            header('Location: /admin/menus');
            exit;
        }
        View::setTitle("Editar Link");
        View::render('admin/menus/form', ['menu' => $menu], 'admin');
    }

    public function update(string $id)
    {
        $this->block();
        Menu::update((int)$id, [
            'name' => trim($_POST['name']),
            'url' => trim($_POST['url']),
            'sort_order' => (int)($_POST['sort_order'] ?? 0)
        ]);
        header('Location: /admin/menus');
        exit;
    }

    public function delete(string $id)
    {
        $this->block();
        Menu::delete((int)$id);
        header('Location: /admin/menus');
        exit;
    }
}
