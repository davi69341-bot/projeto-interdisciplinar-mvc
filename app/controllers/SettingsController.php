<?php

namespace App\Controllers;

use App\Models\User;

/** Gerencia preferências da conta armazenadas no servidor, como visibilidade comunitária. */
class SettingsController extends Controller
{
    /** Exibe as configurações e consome a mensagem de retorno da sessão. */
    public function index(): void
    {
        $this->startSession();
        $this->renderSettings($_SESSION['settings_notice'] ?? null);
        unset($_SESSION['settings_notice']);
    }

    /** Valida e salva a opção de aparecer ou não no diretório da comunidade. */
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

    /** Prepara os dados de conta necessários para renderizar as configurações. */
    private function renderSettings(?array $notice = null): void
    {
        $userId = (int) ($_SESSION['user_id'] ?? 0);
        $user = $userId > 0 ? User::find($userId) : null;
        if ($userId > 0 && !$user) {
            http_response_code(404);
            exit('Usuário não encontrado');
        }

        $this->render('settings/index', [
            'title' => 'Configurações',
            'canManagePrivacy' => $user !== null,
            'communityVisible' => $user !== null && (bool) $user['community_visible'],
            'notice' => $notice,
        ]);
    }

}
