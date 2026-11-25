<?php

namespace App\Controllers;

use App\Models\ForumComment;
use App\Models\ForumTopic;

class ForumController extends Controller
{
    public function index(): void
    {
        $this->renderForum();
    }

    public function topic(string $id = ''): void
    {
        $topicId = $this->parseId($id);
        $topic = ForumTopic::find($topicId);

        if (!$topic) {
            http_response_code(404);
            exit('Tópico não encontrado');
        }

        $this->renderTopic($topic);
    }

    public function storeTopic(): void
    {
        $userId = $this->requireAuthenticatedPost();
        $input = [
            'title' => trim(is_string($_POST['titulo'] ?? null) ? $_POST['titulo'] : ''),
            'body' => trim(is_string($_POST['texto'] ?? null) ? $_POST['texto'] : ''),
            'category_id' => is_string($_POST['categoria'] ?? null) ? $_POST['categoria'] : '',
            'anonymous' => isset($_POST['anonima']),
        ];
        $categoryId = filter_var(
            $input['category_id'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        $errors = [];

        if ($input['title'] === '') {
            $errors['title'] = 'Escreva uma pergunta ou um título para o tópico.';
        } elseif (mb_strlen($input['title'], 'UTF-8') > 150) {
            $errors['title'] = 'O título deve ter no máximo 150 caracteres.';
        }

        if ($input['body'] === '') {
            $errors['body'] = 'Conte um pouco mais sobre sua pergunta.';
        } elseif (mb_strlen($input['body'], 'UTF-8') > 5000) {
            $errors['body'] = 'O texto deve ter no máximo 5.000 caracteres.';
        }

        if ($categoryId === false || !ForumTopic::categoryIsActive((int) $categoryId)) {
            $errors['category'] = 'Escolha um tema válido.';
        }

        if ($errors) {
            http_response_code(422);
            $this->renderForum([
                'topicErrors' => $errors,
                'oldTopic' => $input,
                'selectedCategorySlug' => '',
            ]);
            return;
        }

        $topicId = ForumTopic::create(
            $userId,
            (int) $categoryId,
            $input['title'],
            $input['body'],
            $input['anonymous']
        );

        $_SESSION['forum_notice'] = [
            'type' => 'success',
            'message' => 'Seu tópico foi publicado.',
        ];
        header('Location: ' . url('forum/topic/' . $topicId));
        exit;
    }

    public function storeComment(string $id = ''): void
    {
        $userId = $this->requireAuthenticatedPost();
        $topicId = $this->parseId($id);
        $topic = ForumTopic::find($topicId);

        if (!$topic) {
            http_response_code(404);
            exit('Tópico não encontrado');
        }

        $submittedComment = $_POST['comentario'] ?? null;
        $comment = is_string($submittedComment) ? trim($submittedComment) : '';
        $errors = [];

        if ($comment === '') {
            $errors['comment'] = 'Escreva uma resposta antes de enviar.';
        } elseif (mb_strlen($comment, 'UTF-8') > 2000) {
            $errors['comment'] = 'A resposta deve ter no máximo 2.000 caracteres.';
        }

        if ($errors) {
            http_response_code(422);
            $this->renderTopic($topic, [
                'commentErrors' => $errors,
                'oldComment' => $comment,
            ]);
            return;
        }

        $commentId = ForumComment::create($topicId, $userId, $comment);
        $_SESSION['forum_notice'] = [
            'type' => 'success',
            'message' => 'Sua resposta foi publicada.',
        ];
        header('Location: ' . url('forum/topic/' . $topicId . '#comentario-' . $commentId));
        exit;
    }

    public function toggleLike(string $id = ''): void
    {
        $userId = $this->requireAuthenticatedPost();
        $commentId = $this->parseId($id);
        $liked = ForumComment::toggleLike($commentId, $userId);
        $topicId = ForumComment::topicId($commentId);

        if ($liked === null || $topicId === null) {
            http_response_code(404);
            exit('Resposta não encontrada');
        }

        $_SESSION['forum_notice'] = [
            'type' => 'success',
            'message' => $liked ? 'Você curtiu esta resposta.' : 'Curtida removida.',
        ];
        header('Location: ' . url('forum/topic/' . $topicId . '#comentario-' . $commentId));
        exit;
    }

    public function reportComment(string $id = ''): void
    {
        $userId = $this->requireAuthenticatedPost();
        $commentId = $this->parseId($id);
        $topicId = ForumComment::topicId($commentId);
        if ($topicId === null) {
            http_response_code(404);
            exit('Resposta não encontrada');
        }

        $submittedReason = $_POST['motivo'] ?? null;
        $reasons = ForumComment::reportReasons();
        if (!is_string($submittedReason) || !array_key_exists($submittedReason, $reasons)) {
            $_SESSION['forum_notice'] = [
                'type' => 'error',
                'message' => 'Selecione um motivo válido para a denúncia.',
            ];
            header('Location: ' . url('forum/topic/' . $topicId . '#comentario-' . $commentId));
            exit;
        }

        $result = ForumComment::report($commentId, $userId, $reasons[$submittedReason]);
        $notices = [
            'reported' => ['success', 'Denúncia enviada para análise.'],
            'duplicate' => ['warning', 'Você já denunciou esta resposta.'],
            'own' => ['error', 'Não é possível denunciar sua própria resposta.'],
        ];

        if ($result === 'missing') {
            http_response_code(404);
            exit('Resposta não encontrada');
        }

        [$type, $message] = $notices[$result];
        $_SESSION['forum_notice'] = ['type' => $type, 'message' => $message];
        header('Location: ' . url('forum/topic/' . $topicId . '#comentario-' . $commentId));
        exit;
    }

    private function renderForum(array $formData = []): void
    {
        $this->startSession();
        $viewerId = (int) ($_SESSION['user_id'] ?? 0);
        $categories = ForumTopic::categories();
        $requestedCategory = $_GET['categoria'] ?? '';
        $categorySlugs = array_column($categories, 'slug');
        $selectedCategory = is_string($requestedCategory)
            && in_array($requestedCategory, $categorySlugs, true)
                ? $requestedCategory
                : '';

        $this->render('forum/index', array_merge([
            'title' => 'Fórum',
            'topics' => ForumTopic::all($selectedCategory !== '' ? $selectedCategory : null),
            'categories' => $categories,
            'selectedCategorySlug' => $selectedCategory,
            'isForumPage' => true,
            'isAuthenticated' => $viewerId > 0,
            'csrf' => $this->csrfToken(),
            'notice' => $_SESSION['forum_notice'] ?? null,
            'topicErrors' => [],
            'oldTopic' => [],
        ], $formData));
        unset($_SESSION['forum_notice']);
    }

    private function renderTopic(array $topic, array $formData = []): void
    {
        $this->startSession();
        $viewerId = (int) ($_SESSION['user_id'] ?? 0);

        $this->render('forum/topic', array_merge([
            'title' => $topic['title'],
            'topic' => $topic,
            'isForumPage' => true,
            'comments' => ForumComment::all((int) $topic['id'], $viewerId),
            'isAuthenticated' => $viewerId > 0,
            'viewerId' => $viewerId,
            'userName' => $_SESSION['user_name'] ?? '',
            'csrf' => $this->csrfToken(),
            'notice' => $_SESSION['forum_notice'] ?? null,
            'commentErrors' => [],
            'oldComment' => '',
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

    private function parseId(string $id): int
    {
        $parsedId = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($parsedId === false) {
            http_response_code(404);
            exit('Conteúdo não encontrado');
        }

        return $parsedId;
    }
}
