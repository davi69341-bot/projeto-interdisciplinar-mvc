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
        $userId = $this->requireAuthenticatedPost();

        $submittedComment = $_POST['comentario'] ?? null;
        $comment = is_string($submittedComment) ? trim($submittedComment) : '';
        $submittedCategory = $_POST['categoria'] ?? null;
        $category = is_string($submittedCategory) ? $submittedCategory : '';
        $errors = [];

        if ($comment === '') {
            $errors['comentario'] = 'Escreva um comentário antes de enviar.';
        } elseif (mb_strlen($comment, 'UTF-8') > 2000) {
            $errors['comentario'] = 'O comentário deve ter no máximo 2.000 caracteres.';
        }

        if (!array_key_exists($category, ForumComment::categories())) {
            $errors['categoria'] = 'Escolha uma categoria para o comentário.';
        }

        if ($errors) {
            http_response_code(422);
            $this->renderIndex([
                'errors' => $errors,
                'oldComment' => $comment,
                'oldCategory' => $category,
            ]);
            return;
        }

        $commentId = ForumComment::create($userId, $comment, $category);
        $_SESSION['forum_notice'] = [
            'type' => 'success',
            'message' => 'Seu comentário foi publicado.',
        ];

        header('Location: ' . url('forum/index#comentario-' . $commentId));
        exit;
    }

    public function toggleLike(string $id = ''): void
    {
        $userId = $this->requireAuthenticatedPost();
        $commentId = $this->parseCommentId($id);
        $liked = ForumComment::toggleLike($commentId, $userId);

        if ($liked === null) {
            http_response_code(404);
            exit('Comentário não encontrado');
        }

        $_SESSION['forum_notice'] = [
            'type' => 'success',
            'message' => $liked ? 'Você curtiu este comentário.' : 'Curtida removida.',
        ];
        header('Location: ' . url('forum/index#comentario-' . $commentId));
        exit;
    }

    public function reportComment(string $id = ''): void
    {
        $userId = $this->requireAuthenticatedPost();
        $commentId = $this->parseCommentId($id);
        $submittedReason = $_POST['motivo'] ?? null;
        $reasons = ForumComment::reportReasons();

        if (!is_string($submittedReason) || !array_key_exists($submittedReason, $reasons)) {
            $_SESSION['forum_notice'] = [
                'type' => 'error',
                'message' => 'Selecione um motivo válido para a denúncia.',
            ];
            header('Location: ' . url('forum/index#comentario-' . $commentId));
            exit;
        }

        $result = ForumComment::report($commentId, $userId, $reasons[$submittedReason]);
        $notices = [
            'reported' => ['success', 'Denúncia enviada para análise.'],
            'duplicate' => ['warning', 'Você já denunciou este comentário.'],
            'own' => ['error', 'Não é possível denunciar seu próprio comentário.'],
        ];

        if ($result === 'missing') {
            http_response_code(404);
            exit('Comentário não encontrado');
        }

        [$type, $message] = $notices[$result];
        $_SESSION['forum_notice'] = ['type' => $type, 'message' => $message];
        header('Location: ' . url('forum/index#comentario-' . $commentId));
        exit;
    }

    private function renderIndex(array $formData = []): void
    {
        $this->startSession();
        $viewerId = (int) ($_SESSION['user_id'] ?? 0);

        $this->render('forum/index', array_merge([
            'title' => 'Fórum',
            'comments' => ForumComment::all($viewerId),
            'canComment' => $viewerId > 0,
            'isAuthenticated' => $viewerId > 0,
            'userName' => $_SESSION['user_name'] ?? '',
            'viewerId' => $viewerId,
            'csrf' => $this->csrfToken(),
            'notice' => $_SESSION['forum_notice'] ?? null,
            'errors' => [],
            'oldComment' => '',
            'oldCategory' => 'reflexao',
            'categories' => ForumComment::categories(),
            'reportReasons' => ForumComment::reportReasons(),
        ], $formData));
        unset($_SESSION['forum_notice']);
    }

    private function requireAuthenticatedPost(): int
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
        return (int) $_SESSION['user_id'];
    }

    private function parseCommentId(string $id): int
    {
        $commentId = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($commentId === false) {
            http_response_code(404);
            exit('Comentário não encontrado');
        }

        return $commentId;
    }
}
