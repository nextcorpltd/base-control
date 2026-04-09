<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\Page;
use App\Models\SeoSetting;

class PageController
{
    /**
     * Tenta encontrar pelo Parametro extraído do URL e cospe para a interface.
     */
    public function show(string $slug): void
    {
        $page = Page::findBySlug($slug);

        // Dispara Erro Amigável Custom se Não encontrar URL na BD
        if (!$page) {
            http_response_code(404);
            View::setTitle("Página não Encontrada");
            View::render('404', ['slug' => $slug]);
            return;
        }

        /**
         * SEO Configs: 
         * Alavancando a fundação para títulos e pixel global.
         */
        View::setTitle($page['title']);
        if (!empty($page['meta_description'])) {
            View::setMetaDescription($page['meta_description']);
        }
        
        $fbPixel = SeoSetting::get('facebook_pixel');
        if ($fbPixel) {
            View::addPixelScript($fbPixel);
        }

        // Valida se o administrador determinou alguma vista exclusiva para além do esqueleto universal (page.php)
        $template = !empty($page['custom_view']) ? $page['custom_view'] : 'page';

        // Renderiza no layout padrão (main.php implicito na class core View) 
        View::render($template, [
            'content_html' => $page['content'],
            'page_data' => $page // passamos todo o payload também para flexibilidade extra de templates custom
        ]);
    }
}
