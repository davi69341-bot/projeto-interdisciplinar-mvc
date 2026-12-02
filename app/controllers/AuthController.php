<?php

namespace App\Controllers;

use App\Models\User;

/** Gerencia a entrada e a saída de usuários da aplicação. */
class AuthController extends Controller
{
    /** Encaminha a rota-base de autenticação para o formulário de login. */
    public function index(): void
    {
        header('Location: ' . url('auth/login'));
        exit;
    }

    /** Exibe o login e, em POST, valida as credenciais e inicia a sessão do usuário. */
    public function login(): void
    {
        $this->startSession();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrf();

            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $user = is_string($email) && is_string($password)
                ? User::findByEmail(trim($email))
                : null;

            if (
                !$user || empty($user['password_hash']) || strlen($password) > 72
                || !password_verify($password, $user['password_hash'])
            ) {
                http_response_code(422);
                $this->render('auth/login', [
                    'title' => 'Entrar',
                    'isLogin' => true,
                    'errors' => ['login' => 'E-mail ou senha incorretos.'],
                    'registered' => false,
                ]);
                return;
            }

            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['csrf'] = bin2hex(random_bytes(32));

            header('Location: ' . url('home/index'));
            exit;
        }

        if (isset($_SESSION['user_id'])) {
            header('Location: ' . url('home/index'));
            exit;
        }

        $this->render('auth/login', [
            'title' => 'Entrar',
            'isLogin' => true,
            'errors' => [],
            'registered' => isset($_GET['registered']),
        ]);
    }

    /** Encerra a sessão por POST protegido por CSRF e remove o cookie correspondente. */
    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido');
        }

        $this->checkCsrf();
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }

        session_destroy();
        header('Location: ' . url('home/index'));
        exit;
    }
}
