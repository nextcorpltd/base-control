<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\Page;

class AdminPageController
{
    private function isAuthenticated(): bool
    {
        return isset($_SESSION['user_id']);
    }

    private function blockStrangers()
    {
        if (!$this->isAuthenticated()) {
            http_response_code(302);
            header('Location: /admin/login');
            exit;
        }
    }

    public function index()
    {
        $this->blockStrangers();
        $pages = Page::all();
        
        View::setTitle("Arquivos e Páginas");
        View::render('admin/pages/index', ['pages' => $pages], 'admin');
    }

    public function create()
    {
        $this->blockStrangers();
        View::setTitle("Nova Página Virtual");
        View::render('admin/pages/form', ['page' => []], 'admin');
    }

    public function store()
    {
        $this->blockStrangers();
        
        // Proteções e defaults vazios
        $title = trim($_POST['title'] ?? '');
        $slug = strtolower(trim($_POST['slug'] ?? ''));
        $slug = preg_replace('/[^a-z0-9\-]+/', '-', $slug); // Simples formatador slug-clean basic
        
        Page::create([
            'title' => $title,
            'slug' => $slug,
            'meta_description' => $_POST['meta_description'] ?? '',
            'custom_view' => !empty($_POST['custom_view']) ? strtolower(trim($_POST['custom_view'])) : null,
            'content' => $_POST['content'] ?? ''
        ]);
        header('Location: /admin/pages');
        exit;
    }

    public function edit(string $id)
    {
        $this->blockStrangers();
        $page = Page::find((int)$id);
        
        if (!$page) {
            header('Location: /admin/pages');
            exit;
        }
        
        View::setTitle("Edição Isolada de Base de Dados");
        View::render('admin/pages/form', ['page' => $page], 'admin');
    }

    public function update(string $id)
    {
        $this->blockStrangers();
        
        $title = trim($_POST['title'] ?? '');
        $slug = strtolower(trim($_POST['slug'] ?? ''));
        $slug = preg_replace('/[^a-z0-9\-]+/', '-', $slug);

        Page::update((int)$id, [
            'title' => $title,
            'slug' => $slug,
            'meta_description' => $_POST['meta_description'] ?? '',
            'custom_view' => !empty($_POST['custom_view']) ? strtolower(trim($_POST['custom_view'])) : null,
            'content' => $_POST['content'] ?? '',
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        
        header('Location: /admin/pages');
        exit;
    }

    public function delete(string $id)
    {
        $this->blockStrangers();
        Page::delete((int)$id);
        header('Location: /admin/pages');
        exit;
    }
}
