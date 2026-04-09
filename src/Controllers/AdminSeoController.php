<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\SeoSetting;

class AdminSeoController
{
    private function blockStrangers()
    {
        // Index ja providencia sessão, lemos o superglobal da blindagem habitual
        if (!isset($_SESSION['user_id'])) {
            http_response_code(302);
            header('Location: /admin/login');
            exit;
        }
    }

    public function index()
    {
        $this->blockStrangers();
        
        $pixel = SeoSetting::get('facebook_pixel');
        
        View::setTitle("Injector de SEO Global (Config)");
        View::render('admin/seo', ['facebook_pixel' => $pixel], 'admin');
    }

    public function store()
    {
        $this->blockStrangers();
        
        $facebookPixel = trim($_POST['facebook_pixel'] ?? '');
        
        SeoSetting::set('facebook_pixel', $facebookPixel);

        header('Location: /admin/seo');
        exit;
    }
}
