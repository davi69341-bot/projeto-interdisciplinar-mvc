<?php

namespace App\Controllers;

use App\Models\User;

class SettingsController extends Controller
{
    public function index(): void
    {
        $this->requireAuthentication();
        $this->renderSettings($_SESSION['settings_notice'] ?? null);
        unset($_SESSION['settings_notice']);
    }

    public function visibility(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido');
        }

        $userId = $this->requireAuthentication();
        $this->checkCsrf();
        $visibility = $_POST['visivel_comunidade'] ?? '0';

        if (!is_string($visibility) || !in_array($visibility, ['0', '1'], true)) {
            http_response_code(422);
            $this->renderSettings([
                'type' => 'error',
                'message' => 'A opção de visibilidade enviada é inválida.',
            ]);
            return;
        }

        if (!User::updateCommunityVisibility($userId, $visibility === '1')) {
            throw new \RuntimeException('Não foi possível salvar a visibilidade do perfil.');
        }

        $_SESSION['settings_notice'] = [
            'type' => 'success',
            'message' => $visibility === '1'
                ? 'Seu perfil está visível na comunidade.'
                : 'Seu perfil não aparecerá no diretório da comunidade.',
        ];
        header('Location: ' . url('settings/index'));
        exit;
    }

    private function renderSettings(?array $notice = null): void
    {
        $user = User::find((int) $_SESSION['user_id']);
        if (!$user) {
            http_response_code(404);
            exit('Usuário não encontrado');
        }

        $this->render('settings/index', [
            'title' => 'Configurações',
            'communityVisible' => (bool) $user['community_visible'],
            'notice' => $notice,
        ]);
    }

    private function requireAuthentication(): int
    {
        $this->startSession();
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . url('auth/login'));
            exit;
        }

        return (int) $_SESSION['user_id'];
    }
}
