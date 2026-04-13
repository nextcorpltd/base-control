<?php

namespace App\Controllers;

use App\Core\View;

class AdminMediaController
{
    private string $uploadDir = __DIR__ . '/../../public/uploads/';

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
        
        $files = [];
        if (is_dir($this->uploadDir)) {
            $scanned = scandir($this->uploadDir);
            foreach ($scanned as $f) {
                if ($f !== '.' && $f !== '..' && $f !== '.gitignore') {
                    $files[] = [
                        'name' => $f,
                        'url' => '/uploads/' . $f,
                        'size' => round(filesize($this->uploadDir . $f) / 1024, 2) . ' KB', // Converter bytes para KB visualmente
                        'date' => filemtime($this->uploadDir . $f)
                    ];
                }
            }
        }
        
        // Ordenação Inversa a partir da Metadata nativa do tempo do OS C:\
        usort($files, fn($a, $b) => $b['date'] <=> $a['date']);

        View::setTitle("Biblioteca Multimédia Local");
        View::render('admin/media/index', ['files' => $files], 'admin');
    }

    public function upload()
    {
        $this->block();
        
        // Defesa: Constrói a sandbox directory caso ela não exista de antemão
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }

        if (isset($_FILES['media_file']) && $_FILES['media_file']['error'] === UPLOAD_ERR_OK) {
            $tmpNode = $_FILES['media_file']['tmp_name'];
            $name = basename($_FILES['media_file']['name']);
            
            // Defesa 2: Escudo rígido anti-executáveis para Uploads via MIME do conteudo puro do ficheiro
            $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml'];
            $mime = mime_content_type($tmpNode);
            
            if (in_array($mime, $allowedMimes)) {
                // Name cleaner para abater perigos de path traversal em nomes corrompidos
                $safeName = preg_replace('/[^a-zA-Z0-9.\-_]/', '', $name);
                $finalName = time() . '_' . $safeName;
                move_uploaded_file($tmpNode, $this->uploadDir . $finalName);
            }
        }
        header('Location: /admin/media');
        exit;
    }

    public function delete(string $filename)
    {
        $this->block();
        
        // Forçar basename() impede travessias de pasta ex: delete/../../../senha-secreta.txt
        $safeName = basename($filename); 
        $path = $this->uploadDir . $safeName;
        
        if (file_exists($path) && is_file($path)) {
            unlink($path);
        }
        header('Location: /admin/media');
        exit;
    }

    public function api()
    {
        $this->block();
        header('Content-Type: application/json');
        
        $files = [];
        if (is_dir($this->uploadDir)) {
            $scanned = scandir($this->uploadDir);
            foreach ($scanned as $f) {
                if ($f !== '.' && $f !== '..' && $f !== '.gitignore') {
                    $files[] = [
                        'name' => $f,
                        'url' => '/uploads/' . $f,
                        'date' => filemtime($this->uploadDir . $f)
                    ];
                }
            }
        }
        
        usort($files, fn($a, $b) => $b['date'] <=> $a['date']);
        echo json_encode(['data' => $files]);
        exit;
    }
}

