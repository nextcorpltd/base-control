<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\Post;

class BlogController
{
    /**
     * Reune as noticias publicadas (que têm data de pub) 
     * Rende uma galeria de grid card style
     */
    public function index()
    {
        $posts = Post::allPublishedSorted();
        
        View::setTitle("O Nosso Blog Recente");
        View::render('blog/index', ['posts' => $posts]);
    }

    /**
     * Entra num artigo especifico via /blog/nome-do-post
     */
    public function show(string $slug)
    {
        $post = Post::findBySlug($slug);
        
        // Bloqueador de 404 (Igual ao Pages System) e bloqueia rascunhos (sem data)
        if (!$post || empty($post['published_at'])) {
            http_response_code(404);
            View::setTitle("Artigo Indisponível");
            View::render('404', ['slug' => $slug]);
            return;
        }

        View::setTitle($post['title']);
        View::render('blog/show', ['post' => $post]);
    }
}
