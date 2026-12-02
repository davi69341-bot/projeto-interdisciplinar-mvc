<?php

namespace App\Controllers;

use App\Models\User;

/**
 * Base comum dos controllers: sessão, autenticação, CSRF e renderização das views.
 */
abstract class Controller
{
    /** Inicia uma sessão com atributos de cookie seguros, sem reiniciar sessões existentes. */
    protected function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start([
                'cookie_httponly' => true,
                'cookie_samesite' => 'Lax',
                'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                'use_strict_mode' => true,
            ]);
        }
    }

    /** Redireciona visitantes não autenticados e devolve o ID do usuário conectado. */
    protected function requireAuthentication(): int
    {
        $this->startSession();

        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . url('auth/login'));
            exit;
        }

        return (int) $_SESSION['user_id'];
    }

    /** Exige uma conta administradora antes de permitir operações exclusivas de administração. */
    protected function requireAdmin(): int
    {
        $userId = $this->requireAuthentication();
        $user = User::find($userId);

        if (!$user || $user['role'] !== 'admin') {
            http_response_code(403);
            exit('Acesso restrito à administração');
        }

        return $userId;
    }

    /** Permite acesso a recursos compartilhados entre moderadores e administradores. */
    protected function requireModeratorOrAdmin(): int
    {
        $userId = $this->requireAuthentication();
        $user = User::find($userId);

        if (!$user || !in_array($user['role'], ['moderador', 'admin'], true)) {
            http_response_code(403);
            exit('Acesso restrito à moderação');
        }

        return $userId;
    }

    /** Cria um token CSRF por sessão ou recupera o token já existente. */
    protected function csrfToken(): string
    {
        $this->startSession();

        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    /** Valida o token CSRF enviado em uma requisição antes de processar alterações. */
    protected function checkCsrf(): void
    {
        $this->startSession();
        $expected = $_SESSION['csrf'] ?? null;
        $token = $_POST['csrf'] ?? '';

        if (
            !is_string($expected) || $expected === '' || !is_string($token)
            || !hash_equals($expected, $token)
        ) {
            http_response_code(403);
            exit('Token inválido');
        }
    }

    /** Renderiza a view solicitada dentro do layout principal e fornece dados comuns. */
    protected function render(string $view, array $data = []): void
    {
        $this->startSession();
        $headerUser = isset($_SESSION['user_id'])
            ? User::find((int) $_SESSION['user_id'])
            : null;

        $data += [
            'isAuthenticated' => isset($_SESSION['user_id']),
            'headerUser' => $headerUser,
            'csrf' => $this->csrfToken(),
        ];

        $base = __DIR__ . '/../Views/';

        $renderFile = static function (string $__file, array $__data): string {
            extract($__data, EXTR_SKIP);
            ob_start();
            require $__file;
            return ob_get_clean();
        };

        $content = $renderFile($base . $view . '.php', $data);
        $vars = $data + ['content' => $content];

        echo $renderFile($base . 'layouts/main.php', $vars);
    }
}