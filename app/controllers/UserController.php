<?php

namespace App\Controllers;

use App\Models\Database;
use App\Models\DirectMessage;
use App\Models\ForumComment;
use App\Models\ForumReport;
use App\Models\User;
use App\Validators\UserValidator;

/** Gerencia perfis, diretório comunitário, mensagens privadas e denúncias de perfil. */
class UserController extends Controller
{
    /** Rótulos legíveis das permissões mostradas nos perfis. */
    private const ROLE_LABELS = [
        'usuaria' => 'Membro da comunidade',
        'moderador' => 'Moderação',
        'admin' => 'Administração',
    ];

    /** Exibe os dados do perfil da pessoa autenticada. */
    public function profile(): void
    {
        $this->requireAuthentication();

        $user = User::find((int) $_SESSION['user_id']);

        if (!$user) {
            http_response_code(404);
            exit('Usuário não encontrado');
        }

        $this->render('users/profile', [
            'title' => 'Meu perfil',
            'isProfile' => true,
            'user' => $user,
            'roleLabel' => self::ROLE_LABELS[$user['role']] ?? 'Membro da comunidade',
            'memberSince' => date('d/m/Y', strtotime($user['registered_at'])),
        ]);
    }

    /** Lista membros e, quando solicitado, prepara a conversa selecionada. */
    public function index(): void
    {
        $viewerId = $this->requireAuthentication();
        $submittedSearch = $_GET['busca'] ?? '';
        $search = is_string($submittedSearch)
            ? mb_substr(trim($submittedSearch), 0, 80, 'UTF-8')
            : '';
        $submittedContactId = $_GET['conversa'] ?? '';
        $contactId = is_string($submittedContactId) && ctype_digit($submittedContactId)
            ? (int) $submittedContactId
            : 0;
        $contacts = DirectMessage::contacts($viewerId);
        $contact = null;
        $messages = [];

        foreach ($contacts as $contactIndex => $communityContact) {
            if ((int) $communityContact['id'] === $contactId) {
                $contact = $communityContact;
                $contacts[$contactIndex]['unread_count'] = 0;
                break;
            }
        }

        if ($contact !== null) {
            DirectMessage::markAsRead($viewerId, $contactId);
            $messages = DirectMessage::between($viewerId, $contactId);
        }

        $this->render('users/index', [
            'title' => 'Comunidade',
            'isCommunityPage' => true,
            'users' => User::all($search !== '' ? $search : null),
            'search' => $search,
            'visibleMemberCount' => User::communityMemberCount(),
            'viewerId' => $viewerId,
            'chatContacts' => $contacts,
            'chatContact' => $contact,
            'chatContactId' => $contactId,
            'chatMessages' => $messages,
            'chatNotice' => $_SESSION['community_chat_notice'] ?? null,
        ]);
        unset($_SESSION['community_chat_notice']);
    }

    /** Retorna em JSON a conversa escolhida e atualiza seu contador de não lidas. */
    public function conversation(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->respondChatJson(['error' => 'Método não permitido.'], 405);
            return;
        }

        $viewerId = $this->requireAuthentication();
        $submittedContactId = $_GET['contato'] ?? '';
        $contactId = is_string($submittedContactId) && ctype_digit($submittedContactId)
            ? (int) $submittedContactId
            : 0;

        if ($contactId < 1 || $contactId === $viewerId) {
            $this->respondChatJson(['error' => 'Pessoa inválida para iniciar uma conversa.'], 422);
            return;
        }

        $chatContact = null;
        foreach (DirectMessage::contacts($viewerId) as $contact) {
            if ((int) $contact['id'] === $contactId) {
                $chatContact = $contact;
                break;
            }
        }

        if ($chatContact === null) {
            $this->respondChatJson(['error' => 'Este perfil não está disponível para conversa.'], 404);
            return;
        }

        DirectMessage::markAsRead($viewerId, $contactId);
        $contacts = DirectMessage::contacts($viewerId);
        foreach ($contacts as $contact) {
            if ((int) $contact['id'] === $contactId) {
                $chatContact = $contact;
                break;
            }
        }

        $unreadTotal = array_sum(array_map(
            static function (array $contact): int {
                return (int) $contact['unread_count'];
            },
            $contacts
        ));

        $this->respondChatJson([
            'conversationHtml' => $this->renderChatConversation(
                $viewerId,
                $chatContact,
                DirectMessage::between($viewerId, $contactId)
            ),
            'unreadTotal' => $unreadTotal,
        ]);
    }

    /** Valida o destinatário e registra uma mensagem privada enviada pelo usuário. */
    public function sendMessage(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido');
        }

        $senderId = $this->requireAuthentication();
        $this->checkCsrf();
        $submittedRecipientId = $_POST['recipient_id'] ?? '';
        $recipientId = is_string($submittedRecipientId) && ctype_digit($submittedRecipientId)
            ? (int) $submittedRecipientId
            : 0;

        if ($recipientId < 1 || $recipientId === $senderId) {
            http_response_code(422);
            exit('Destinatário inválido');
        }

        $recipient = User::publicProfile($recipientId);
        if (!$recipient || !(bool) $recipient['community_visible']) {
            http_response_code(404);
            exit('Perfil não encontrado');
        }

        $submittedMessage = $_POST['message'] ?? '';
        $message = is_string($submittedMessage) ? trim($submittedMessage) : '';

        if ($message === '' || mb_strlen($message, 'UTF-8') > 2000) {
            $_SESSION['community_chat_notice'] = [
                'type' => 'error',
                'message' => 'Escreva uma mensagem de até 2.000 caracteres.',
            ];
        } elseif (!DirectMessage::create($senderId, $recipientId, $message)) {
            $_SESSION['community_chat_notice'] = [
                'type' => 'error',
                'message' => 'Este perfil não está mais disponível para mensagens.',
            ];
        } else {
            $_SESSION['community_chat_notice'] = [
                'type' => 'success',
                'message' => 'Mensagem enviada. Ela aparecerá na comunidade da outra pessoa.',
            ];
        }

        header('Location: ' . url('user/index?conversa=' . $recipientId . '#community-chat'));
        exit;
    }

    /** Exibe um perfil visível ou um perfil oculto ao próprio usuário/administrador. */
    public function show(string $id = ''): void
    {
        $viewerId = $this->requireAuthentication();
        $userId = $this->parseUserId($id);
        $user = User::publicProfile($userId);

        if (!$user) {
            http_response_code(404);
            exit('Usuário não encontrado');
        }

        $canManageProfile = User::canManageProfile($viewerId, $userId);
        if (!$user['community_visible'] && !$canManageProfile) {
            http_response_code(404);
            exit('Perfil não encontrado');
        }

        $this->render('users/show', [
            'title' => 'Perfil da comunidade',
            'isCommunityPage' => true,
            'user' => $user,
            'isOwnProfile' => $viewerId === $userId,
            'canManageProfile' => $canManageProfile,
            'roleLabel' => self::ROLE_LABELS[$user['role']] ?? 'Membro da comunidade',
            'memberSince' => date('d/m/Y', strtotime($user['registered_at'])),
            'reportReasons' => ForumReport::profilePhotoReportReasons(),
            'reportNotice' => $_SESSION['community_report_notice'] ?? null,
        ]);
        unset($_SESSION['community_report_notice']);
    }

    /** Registra uma denúncia contra um perfil visível na comunidade. */
    public function reportProfile(string $id = ''): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido');
        }

        $userId = $this->requireAuthentication();
        $this->checkCsrf();
        $profileId = $this->parseUserId($id);
        $submittedReason = $_POST['motivo'] ?? null;
        $reasons = ForumReport::profilePhotoReportReasons();

        if (!is_string($submittedReason) || !array_key_exists($submittedReason, $reasons)) {
            $_SESSION['community_report_notice'] = [
                'type' => 'error',
                'message' => 'Selecione um motivo válido para a denúncia.',
            ];
        } else {
            $result = ForumReport::reportProfile(
                $profileId,
                $userId,
                $reasons[$submittedReason]
            );
            $notices = [
                'reported' => ['success', 'Denúncia enviada para análise.'],
                'duplicate' => ['warning', 'Você já denunciou este perfil.'],
                'own' => ['error', 'Não é possível denunciar seu próprio perfil.'],
            ];

            if ($result === 'missing') {
                http_response_code(404);
                exit('Perfil não encontrado');
            }

            [$type, $message] = $notices[$result];
            $_SESSION['community_report_notice'] = [
                'type' => $type,
                'message' => $message,
            ];
        }

        header('Location: ' . url('user/show/' . $profileId . '#denunciar-perfil'));
        exit;
    }

    /** Exibe o formulário de criação de conta. */
    public function create(): void
    {
        $this->render('users/form', [
            'title' => 'Novo usuário',
            'isSignup' => true,
            'errors' => [],
            'old' => [],
        ]);
    }

    /** Valida os dados de cadastro, protege a senha e cria a nova conta. */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido');
        }

        $this->checkCsrf();

        $input = $this->registrationInput();
        $errors = $this->validateRegistration($input);

        if ($errors) {
            http_response_code(422);

            $this->render('users/form', [
                'title' => 'Novo usuário',
                'isSignup' => true,
                'errors' => $errors,
                'old' => array_diff_key($input, ['password' => true, 'password_confirmation' => true]),
            ]);

            return;
        }

        $passwordHash = password_hash($input['password'], PASSWORD_DEFAULT);
        if ($passwordHash === false) {
            throw new \RuntimeException('Não foi possível proteger a senha.');
        }

        $input['password_hash'] = $passwordHash;
        unset($input['password'], $input['password_confirmation']);

        User::create($input);

        header('Location: ' . url('auth/login?registered=1'));
        exit;
    }

    /** Exibe o formulário de edição após autorizar o usuário solicitante. */
    public function edit(string $id = ''): void
    {
        $actorId = $this->requireAuthentication();
        $userId = $this->parseUserId($id);
        $this->authorizeProfileManagement($actorId, $userId);

        $user = User::find($userId);

        if (!$user) {
            http_response_code(404);
            exit('Usuário não encontrado');
        }

        $this->render('users/edit', [
            'title' => $actorId === $userId ? 'Editar meu perfil' : 'Editar perfil',
            'isOwnProfile' => $actorId === $userId,
            'user' => $user,
            'errors' => [],
            'old' => $user,
        ]);
    }

    /** Valida e salva dados do perfil e imagens opcionais enviadas pelo formulário. */
    public function update(string $id = ''): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido');
        }

        $actorId = $this->requireAuthentication();
        $this->checkCsrf();
        $userId = $this->parseUserId($id);
        $this->authorizeProfileManagement($actorId, $userId);

        $user = User::find($userId);

        if (!$user) {
            http_response_code(404);
            exit('Usuário não encontrado');
        }

        $input = $this->userInput();
        $errors = $this->validateUser($input, (int) $user['id']);
        if (!is_string($_POST['description'] ?? '')) {
            $errors['description'] = 'Informe uma descrição válida.';
        }
        $profilePhotoError = $this->validateImageUpload(
            'profile_photo',
            'foto de perfil',
            2 * 1024 * 1024
        );
        $bannerPhotoError = $this->validateImageUpload(
            'banner_photo',
            'banner',
            2 * 1024 * 1024
        );

        if ($profilePhotoError !== null) {
            $errors['profile_photo'] = $profilePhotoError;
        }
        if ($bannerPhotoError !== null) {
            $errors['banner_photo'] = $bannerPhotoError;
        }

        if ($errors) {
            http_response_code(422);

            $this->render('users/edit', [
                'title' => $actorId === $userId ? 'Editar meu perfil' : 'Editar perfil',
                'isOwnProfile' => $actorId === $userId,
                'user' => $user,
                'errors' => $errors,
                'old' => $input,
            ]);

            return;
        }

        $newProfilePhoto = null;
        $newBannerPhoto = null;
        $storedImages = [];

        try {
            $newProfilePhoto = $this->storeImageUpload('profile_photo');
            if ($newProfilePhoto !== null) {
                $storedImages[] = $newProfilePhoto;
            }

            $newBannerPhoto = $this->storeImageUpload('banner_photo');
            if ($newBannerPhoto !== null) {
                $storedImages[] = $newBannerPhoto;
            }

            if (!User::update((int) $user['id'], $input + [
                'profile_photo' => $newProfilePhoto,
                'banner_photo' => $newBannerPhoto,
            ])) {
                throw new \RuntimeException('Não foi possível atualizar o perfil.');
            }
        } catch (\Throwable $error) {
            foreach ($storedImages as $imagePath) {
                $this->removeStoredImage($imagePath);
            }

            throw $error;
        }

        if ($newProfilePhoto !== null) {
            $this->removeStoredImage($user['profile_photo'] ?? null);
        }
        if ($newBannerPhoto !== null) {
            $this->removeStoredImage($user['banner_photo'] ?? null);
        }

        $redirect = $userId === $actorId
            ? 'user/profile'
            : 'user/index';

        if ($redirect === 'user/profile') {
            $_SESSION['user_name'] = $input['name'];
            $_SESSION['user_email'] = $input['email'];
        }

        header('Location: ' . url($redirect));
        exit;
    }

    /** Exclui uma conta autorizada, seus arquivos de perfil e ajusta a sessão ou retorno. */
    public function destroy(string $id = ''): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido');
        }

        $actorId = $this->requireAuthentication();
        $this->checkCsrf();

        $userId = $this->parseUserId($id);
        $this->authorizeProfileManagement($actorId, $userId);
        $user = User::find($userId);

        if (!$user) {
            http_response_code(404);
            exit('Usuário não encontrado');
        }

        $isCurrentUser = $userId === $actorId;

        $pdo = Database::connect();
        $pdo->beginTransaction();
        try {
            ForumComment::removeLikesByUser($userId);

            if (!User::delete($userId)) {
                throw new \RuntimeException('Não foi possível excluir o usuário.');
            }

            $pdo->commit();
        } catch (\Throwable $error) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $error;
        }

        $this->removeStoredImage($user['profile_photo'] ?? null);
        $this->removeStoredImage($user['banner_photo'] ?? null);

        if ($isCurrentUser) {
            $_SESSION = [];
            session_regenerate_id(true);
            header('Location: ' . url('user/create'));
            exit;
        }

        $actor = User::find($actorId);
        if (
            ($_POST['return_to_reports'] ?? '') === '1'
            && $actor
            && $actor['role'] === 'admin'
        ) {
            $submittedFilter = $_POST['report_filter'] ?? 'aberta';
            $statuses = ForumReport::statuses();
            $filter = is_string($submittedFilter)
                && ($submittedFilter === 'todas' || array_key_exists($submittedFilter, $statuses))
                    ? $submittedFilter
                    : 'aberta';
            $_SESSION['admin_notice'] = [
                'type' => 'success',
                'message' => 'Perfil excluído e denúncias vinculadas removidas da caixa.',
            ];
            header('Location: ' . url('admin/reports?status=' . rawurlencode($filter)));
            exit;
        }

        header('Location: ' . url('user/index'));
        exit;
    }

    /** Valida o identificador de usuário recebido pela rota. */
    private function parseUserId(string $id): int
    {
        $userId = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($userId === false) {
            http_response_code(404);
            exit('Usuário não encontrado');
        }

        return $userId;
    }

    /** Renderiza o fragmento HTML de uma conversa para a resposta assíncrona. */
    private function renderChatConversation(int $viewerId, ?array $chatContact, array $chatMessages): string
    {
        $csrf = $this->csrfToken();
        ob_start();
        require dirname(__DIR__) . '/views/users/_chat-conversation.php';

        $html = ob_get_clean();
        if ($html === false) {
            throw new \RuntimeException('Não foi possível renderizar a conversa.');
        }

        return $html;
    }

    /** Envia uma resposta JSON da API de conversas sem permitir cache. */
    private function respondChatJson(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');

        $json = json_encode(
            $payload,
            JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
        );
        if ($json === false) {
            throw new \RuntimeException('Não foi possível preparar a resposta da conversa.');
        }

        echo $json;
    }

    /** Interrompe a operação quando o solicitante não pode gerenciar o perfil indicado. */
    private function authorizeProfileManagement(int $actorId, int $targetId): void
    {
        if (!User::canManageProfile($actorId, $targetId)) {
            http_response_code(403);
            exit('Você não tem permissão para alterar este perfil.');
        }
    }

    /** Lê e normaliza os campos comuns enviados pelos formulários de perfil. */
    private function userInput(): array
    {
        $submittedFrame = $_POST['profile_frame'] ?? 'classica';
        $profileFrame = is_string($submittedFrame) && in_array($submittedFrame, [
            'classica', 'rosa', 'dourada', 'oceano', 'lavanda'
        ], true) ? $submittedFrame : 'classica';

        return [
            'name' => trim($_POST['name'] ?? ''),
            'last_name' => trim($_POST['last_name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'profile_frame' => $profileFrame,
            'description' => is_string($_POST['description'] ?? null)
                ? trim($_POST['description'])
                : '',
        ];
    }

    /** Acrescenta credenciais aos campos comuns usados durante o cadastro. */
    private function registrationInput(): array
    {
        return $this->userInput() + [
            'password' => $_POST['password'] ?? '',
            'password_confirmation' => $_POST['password_confirmation'] ?? '',
        ];
    }

    /** Aplica regras de perfil e requisitos de senha antes de criar a conta. */
    private function validateRegistration(array $input): array
    {
        $errors = $this->validateUser($input);
        $password = $input['password'];

        if (!is_string($password) || mb_strlen($password) < 8) {
            $errors['password'] = 'A senha deve ter pelo menos 8 caracteres.';
        } elseif (strlen($password) > 72) {
            $errors['password'] = 'A senha deve ter no máximo 72 bytes.';
        } elseif (strpos($password, "\0") !== false) {
            $errors['password'] = 'A senha não pode conter caracteres nulos.';
        } elseif ($password !== $input['password_confirmation']) {
            $errors['password_confirmation'] = 'As senhas não conferem.';
        }

        return $errors;
    }

    /** Combina validações de formato com a verificação de e-mail já cadastrado. */
    private function validateUser(array $input, ?int $ignoreId = null): array
    {
        $errors = (new UserValidator())->validate($input);

        if (!isset($errors['email']) && User::emailExists($input['email'], $ignoreId)) {
            $errors['email'] = 'Este e-mail já está cadastrado.';
        }

        return $errors;
    }

    /** Verifica erro de envio, tamanho e tipo real de uma imagem recebida. */
    private function validateImageUpload(string $field, string $label, int $maxBytes): ?string
    {
        if (!isset($_FILES[$field])) {
            return null;
        }

        $file = $_FILES[$field];
        if (!is_array($file) || !isset($file['error']) || !is_int($file['error'])) {
            return "O arquivo de {$label} é inválido.";
        }

        if ($file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
                return "O arquivo de {$label} excede o limite de envio do servidor.";
            }

            if ($file['error'] === UPLOAD_ERR_PARTIAL) {
                return "O envio do arquivo de {$label} foi interrompido.";
            }

            return "Não foi possível receber o arquivo de {$label}. Tente novamente.";
        }

        $temporaryPath = $file['tmp_name'] ?? '';
        if (!is_string($temporaryPath) || !is_uploaded_file($temporaryPath)) {
            return "Não foi possível validar o arquivo de {$label}.";
        }

        $size = filesize($temporaryPath);
        if ($size === false || $size === 0) {
            return "O arquivo de {$label} está vazio ou não pôde ser lido.";
        }
        if ($size > $maxBytes) {
            return "O arquivo de {$label} deve ter no máximo " . (int) ($maxBytes / 1024 / 1024) . ' MB.';
        }

        $image = getimagesize($temporaryPath);
        if ($image === false) {
            return "O arquivo de {$label} não é uma imagem válida.";
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($temporaryPath);
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        if (
            !is_string($mime) || !in_array($mime, $allowedMimes, true)
            || ($image['mime'] ?? '') !== $mime
        ) {
            return "O arquivo de {$label} precisa ser JPG, PNG ou WebP.";
        }

        return null;
    }

    /** Move uma imagem validada para a pasta pública e devolve seu caminho relativo. */
    private function storeImageUpload(string $field): ?string
    {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $temporaryPath = $_FILES[$field]['tmp_name'];
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($temporaryPath);
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (!is_string($mime) || !isset($extensions[$mime])) {
            throw new \RuntimeException('O tipo da imagem enviada não é válido.');
        }

        $projectRoot = dirname(__DIR__, 2);
        $uploadDirectory = $projectRoot . DIRECTORY_SEPARATOR . 'public'
            . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'profiles';

        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
            throw new \RuntimeException('Não foi possível criar a pasta de imagens dos perfis.');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
        $destination = $uploadDirectory . DIRECTORY_SEPARATOR . $filename;
        if (!move_uploaded_file($temporaryPath, $destination)) {
            throw new \RuntimeException('Não foi possível salvar a imagem enviada.');
        }

        return 'uploads/profiles/' . $filename;
    }

    /** Remove apenas arquivos armazenados dentro da pasta de imagens de perfil. */
    private function removeStoredImage(?string $relativePath): void
    {
        if ($relativePath === null || strpos($relativePath, 'uploads/profiles/') !== 0) {
            return;
        }

        $projectRoot = dirname(__DIR__, 2);
        $uploadDirectory = realpath(
            $projectRoot . DIRECTORY_SEPARATOR . 'public'
            . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'profiles'
        );
        $imagePath = realpath($projectRoot . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . $relativePath);

        if ($uploadDirectory === false || $imagePath === false) {
            return;
        }

        $directoryPrefix = rtrim($uploadDirectory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        if (stripos($imagePath, $directoryPrefix) !== 0 || !is_file($imagePath)) {
            return;
        }

        if (!unlink($imagePath) && is_file($imagePath)) {
            error_log('Não foi possível remover uma imagem de perfil substituída.');
        }
    }

}