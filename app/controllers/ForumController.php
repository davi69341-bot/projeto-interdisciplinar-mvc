<?php

namespace App\Controllers;

use App\Models\ForumComment;

class ForumController extends Controller
{
    public function index(): void
    {
        $this->renderIndex();
    }

    public function storeComment(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido');
        }

        $this->startSession();

        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . url('auth/login'));
            exit;
        }

        $this->checkCsrf();

        $submittedComment = $_POST['comentario'] ?? null;
        $comment = is_string($submittedComment) ? trim($submittedComment) : '';
        $errors = [];

        if ($comment === '') {
            $errors['comentario'] = 'Escreva um comentário antes de enviar.';
        } elseif (mb_strlen($comment, 'UTF-8') > 2000) {
            $errors['comentario'] = 'O comentário deve ter no máximo 2.000 caracteres.';
        }

        if ($errors) {
            http_response_code(422);
            $this->renderIndex([
                'errors' => $errors,
                'oldComment' => $comment,
            ]);
            return;
        }

        ForumComment::create((int) $_SESSION['user_id'], $comment);

        header('Location: ' . url('forum/index#comentarios'));
        exit;
    }

    private function renderIndex(array $formData = []): void
    {
        $this->startSession();

        $this->render('forum/index', array_merge([
            'title' => 'Fórum',
            'comments' => ForumComment::all(),
            'isAuthenticated' => isset($_SESSION['user_id']),
            'userName' => $_SESSION['user_name'] ?? '',
            'csrf' => $this->csrfToken(),
            'errors' => [],
            'oldComment' => '',
        ], $formData));
    }
}
