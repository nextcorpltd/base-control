<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\Post;

class AdminPostController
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
        View::setTitle("Gestão de Notícias e Blog");
        View::render('admin/posts/index', ['posts' => Post::all()], 'admin');
    }

    public function create()
    {
        $this->block();
        View::setTitle("Novo Artigo Científico");
        View::render('admin/posts/form', ['post' => []], 'admin');
    }

    public function store()
    {
        $this->block();
        
        $published_at = !empty($_POST['published_at']) ? $_POST['published_at'] : null;

        Post::create([
            'title' => trim($_POST['title']),
            'slug' => strtolower(preg_replace('/[^a-z0-9\-]+/', '-', trim($_POST['slug']))),
            'content' => $_POST['content'] ?? '',
            'published_at' => $published_at
        ]);
        
        header('Location: /admin/posts');
        exit;
    }

    public function edit(string $id)
    {
        $this->block();
        $post = Post::find((int)$id);
        
        if (!$post) {
            header('Location: /admin/posts');
            exit;
        }
        
        View::setTitle("Editor de Artigo");
        View::render('admin/posts/form', ['post' => $post], 'admin');
    }

    public function update(string $id)
    {
        $this->block();
        
        $published_at = !empty($_POST['published_at']) ? $_POST['published_at'] : null;

        Post::update((int)$id, [
            'title' => trim($_POST['title']),
            'slug' => strtolower(preg_replace('/[^a-z0-9\-]+/', '-', trim($_POST['slug']))),
            'content' => $_POST['content'] ?? '',
            'published_at' => $published_at,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        
        header('Location: /admin/posts');
        exit;
    }

    public function delete(string $id)
    {
        $this->block();
        Post::delete((int)$id);
        header('Location: /admin/posts');
        exit;
    }
}
