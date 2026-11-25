<?php

namespace App\Controllers;

use App\Models\User;
use App\Validators\UserValidator;

class UserController extends Controller
{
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
            'roleLabel' => [
                'usuaria' => 'Membro da comunidade',
                'moderador' => 'Moderação',
                'admin' => 'Administração',
            ][$user['role']] ?? 'Membro da comunidade',
            'memberSince' => date('d/m/Y', strtotime($user['registered_at'])),
        ]);
    }

    public function index(): void
    {
        $this->requireAuthentication();

        $this->render('users/index', [
            'title' => 'Comunidade',
            'users' => User::all(),
        ]);
    }

    public function show(string $id = ''): void
    {
        $this->requireAuthentication();

        $user = User::find((int) $id);

        if (!$user) {
            http_response_code(404);
            exit('Usuário não encontrado');
        }

        $this->render('users/index', [
            'title' => 'Usuário',
            'users' => [$user],
        ]);
    }

    public function create(): void
    {
        $this->render('users/form', [
            'title' => 'Novo usuário',
            'isSignup' => true,
            'errors' => [],
            'old' => [],
            'csrf' => $this->csrfToken(),
        ]);
    }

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
                'csrf' => $this->csrfToken(),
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

    public function edit(string $id = ''): void
    {
        $this->requireAuthentication();

        $user = User::find((int) $id);

        if (!$user) {
            http_response_code(404);
            exit('Usuário não encontrado');
        }

        $this->render('users/edit', [
            'title' => 'Editar perfil',
            'user' => $user,
            'errors' => [],
            'old' => $user,
            'csrf' => $this->csrfToken(),
        ]);
    }

    public function update(string $id = ''): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido');
        }

        $this->requireAuthentication();
        $this->checkCsrf();

        $user = User::find((int) $id);

        if (!$user) {
            http_response_code(404);
            exit('Usuário não encontrado');
        }

        $input = $this->userInput();
        $errors = $this->validateUser($input, (int) $user['id']);

        if ($errors) {
            http_response_code(422);

            $this->render('users/edit', [
                'title' => 'Editar perfil',
                'user' => $user,
                'errors' => $errors,
                'old' => $input,
                'csrf' => $this->csrfToken(),
            ]);

            return;
        }

        User::update((int) $user['id'], $input);

        $redirect = (int) $user['id'] === (int) $_SESSION['user_id']
            ? 'user/profile'
            : 'user/index';
        header('Location: ' . url($redirect));
        exit;
    }

    public function destroy(string $id = ''): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido');
        }

        $this->requireAuthentication();
        $this->checkCsrf();

        $userId = (int) $id;
        $user = User::find($userId);

        if (!$user) {
            http_response_code(404);
            exit('Usuário não encontrado');
        }

        $isCurrentUser = $userId === (int) $_SESSION['user_id'];

        if (!User::delete($userId)) {
            throw new \RuntimeException('Não foi possível excluir o usuário.');
        }

        if ($isCurrentUser) {
            $_SESSION = [];
            session_regenerate_id(true);
            header('Location: ' . url('home/index'));
            exit;
        }

        header('Location: ' . url('user/index'));
        exit;
    }

    private function requireAuthentication(): void
    {
        $this->startSession();

        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . url('auth/login'));
            exit;
        }
    }

    // Lê e normaliza os campos do formulário
    private function userInput(): array
    {
        return [
            'name' => trim($_POST['name'] ?? ''),
            'last_name' => trim($_POST['last_name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
        ];
    }

    private function registrationInput(): array
    {
        return $this->userInput() + [
            'password' => $_POST['password'] ?? '',
            'password_confirmation' => $_POST['password_confirmation'] ?? '',
        ];
    }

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

    // Regras do validador + regras que dependem do banco
    private function validateUser(array $input, ?int $ignoreId = null): array
    {
        $errors = (new UserValidator())->validate($input);

        if (!isset($errors['email']) && User::emailExists($input['email'], $ignoreId)) {
            $errors['email'] = 'Este e-mail já está cadastrado.';
        }

        return $errors;
    }

}