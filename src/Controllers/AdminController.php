<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\User;

class AdminController
{
    /**
     * Protege e confirma instâncias de sessões em abas restritas PHP
     */
    private function isAuthenticated(): bool
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * Renderiza o quadro de acessos (Login)
     */
    public function login(): void
    {
        if ($this->isAuthenticated()) {
            http_response_code(302);
            header('Location: /admin');
            exit;
        }

        View::setTitle("Portão de Acesso - CMS");
        View::render('admin/login', [
            'error' => $_SESSION['error'] ?? null
        ], 'admin_auth'); 

        // Limpa erro após ver renderizado
        unset($_SESSION['error']);
    }

    /**
     * Motor de validação das credenciais POST
     */
    public function authenticate(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = User::findByEmail($email);

        // Verificação encriptada 
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            
            http_response_code(302);
            header('Location: /admin');
            exit;
        }

        // Devolução em caso de falha de password/user
        $_SESSION['error'] = 'Credenciais incorretas ou acesso interdito.';
        http_response_code(302);
        header('Location: /admin/login');
        exit;
    }

    /**
     * Desliga as chaves de acesso PHP nativas e limpa o ecrã.
     */
    public function logout(): void
    {
        session_unset();
        session_destroy();
        http_response_code(302);
        header('Location: /admin/login');
        exit;
    }

    /**
     * Retorna a Dashboard administrativa após Login
     */
    public function dashboard(): void
    {
        // Guard Dog - Trava tentativas indevidas de acesso a root Admin
        if (!$this->isAuthenticated()) {
            http_response_code(302);
            header('Location: /admin/login');
            exit;
        }

        View::setTitle("Cockpit Geral");
        View::render('admin/dashboard', [
            'name' => $_SESSION['user_name']
        ], 'admin');
    }
}
