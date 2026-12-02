<?php

namespace App\Controllers;

use App\Models\ForumComment;
use App\Models\ForumReport;
use App\Models\ForumTopic;
use App\Models\User;

/** Coordena listagem, publicações, interações e denúncias do fórum. */
class ForumController extends Controller
{
    /** Quantidade de tópicos exibidos por página no fórum. */
    private const TOPICS_PER_PAGE = 10;

    /** Renderiza a página inicial do fórum. */
    public function index(): void
    {
        $this->renderForum();
    }

    /** Entrega em JSON a próxima página de tópicos para o carregamento progressivo. */
    public function moreTopics(): void
    {
        $requestedCategory = $_GET['categoria'] ?? '';
        $requestedPage = $_GET['pagina'] ?? null;
        $page = filter_var(
            $requestedPage,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 2]]
        );

        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');

        if (!is_string($requestedCategory)) {
            $this->respondJson(['error' => 'O tema solicitado é inválido.'], 400);
            return;
        }

        $categories = ForumTopic::categories();
        $categorySlugs = array_column($categories, 'slug');
        if (
            $requestedCategory !== ''
            && !in_array($requestedCategory, $categorySlugs, true)
        ) {
            $this->respondJson(['error' => 'O tema solicitado não foi encontrado.'], 400);
            return;
        }

        $totalTopics = $this->topicCount($categories, $requestedCategory);
        $lastPage = max(1, (int) ceil($totalTopics / self::TOPICS_PER_PAGE));
        if ($page === false || $page > $lastPage) {
            $this->respondJson(['error' => 'Não há mais tópicos para carregar.'], 404);
            return;
        }

        $categorySlug = $requestedCategory !== '' ? $requestedCategory : null;
        $offset = ($page - 1) * self::TOPICS_PER_PAGE;
        $topics = ForumTopic::page(
            $categorySlug,
            self::TOPICS_PER_PAGE,
            $offset
        );
        if (!$topics) {
            $this->respondJson(['error' => 'Não há mais tópicos para carregar.'], 404);
            return;
        }

        $loadedTopics = $offset + count($topics);
        $hasMoreTopics = $loadedTopics < $totalTopics;
        $nextPage = $page + 1;

        $this->respondJson([
            'html' => $this->renderTopicCards($topics),
            'loaded' => $loadedTopics,
            'total' => $totalTopics,
            'hasMore' => $hasMoreTopics,
            'nextUrl' => $hasMoreTopics
                ? $this->moreTopicsUrl($requestedCategory, $nextPage)
                : null,
            'fallbackUrl' => $hasMoreTopics
                ? $this->forumPageUrl($requestedCategory, $nextPage)
                : null,
        ]);
    }

    /** Busca um tópico ativo e exibe seus detalhes e comentários. */
    public function topic(string $id = ''): void
    {
        $this->startSession();
        $viewerId = (int) ($_SESSION['user_id'] ?? 0);
        $topicId = $this->parseId($id);
        $topic = ForumTopic::find($topicId, $viewerId);

        if (!$topic) {
            http_response_code(404);
            exit('Tópico não encontrado');
        }

        $this->renderTopic($topic);
    }

    /** Valida e salva um tópico enviado por um usuário autenticado. */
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

    /** Valida e publica uma resposta no tópico indicado. */
    public function storeComment(string $id = ''): void
    {
        $userId = $this->requireAuthenticatedPost();
        $topicId = $this->parseId($id);
        $topic = ForumTopic::find($topicId, $userId);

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

    /** Atualiza um tópico se o solicitante for seu autor ou fizer parte da moderação. */
    public function updateTopic(string $id = ''): void
    {
        $userId = $this->requireAuthenticatedPost();
        $topicId = $this->parseId($id);
        $topic = ForumTopic::find($topicId, $userId);

        if (!$topic) {
            http_response_code(404);
            exit('Tópico não encontrado');
        }

        $canEditAny = $this->canEditAnyContent($userId);
        if ((int) $topic['author_id'] !== $userId && !$canEditAny) {
            http_response_code(403);
            exit('Você não tem permissão para editar este tópico');
        }

        $input = [
            'title' => trim(is_string($_POST['titulo'] ?? null) ? $_POST['titulo'] : ''),
            'body' => trim(is_string($_POST['texto'] ?? null) ? $_POST['texto'] : ''),
        ];
        $errors = [];

        if ($input['title'] === '') {
            $errors['title'] = 'Escreva um título para o tópico.';
        } elseif (mb_strlen($input['title'], 'UTF-8') > 150) {
            $errors['title'] = 'O título deve ter no máximo 150 caracteres.';
        }

        if ($input['body'] === '') {
            $errors['body'] = 'Conte um pouco mais sobre sua pergunta.';
        } elseif (mb_strlen($input['body'], 'UTF-8') > 5000) {
            $errors['body'] = 'O texto deve ter no máximo 5.000 caracteres.';
        }

        if ($errors) {
            http_response_code(422);
            $this->renderTopic($topic, [
                'editingTopic' => true,
                'topicEditErrors' => $errors,
                'oldTopicEdit' => $input,
            ]);
            return;
        }

        if (!ForumTopic::update(
            $topicId,
            $userId,
            $canEditAny,
            $input['title'],
            $input['body']
        )) {
            http_response_code(404);
            exit('Tópico não encontrado');
        }

        $_SESSION['forum_notice'] = [
            'type' => 'success',
            'message' => 'Tópico atualizado.',
        ];
        header('Location: ' . url('forum/topic/' . $topicId));
        exit;
    }

    /** Atualiza uma resposta se o solicitante for seu autor ou fizer parte da moderação. */
    public function updateComment(string $id = ''): void
    {
        $userId = $this->requireAuthenticatedPost();
        $commentId = $this->parseId($id);
        $comment = ForumComment::find($commentId);

        if (!$comment) {
            http_response_code(404);
            exit('Resposta não encontrada');
        }

        $canEditAny = $this->canEditAnyContent($userId);
        if ((int) $comment['user_id'] !== $userId && !$canEditAny) {
            http_response_code(403);
            exit('Você não tem permissão para editar esta resposta');
        }

        $topic = ForumTopic::find((int) $comment['topic_id'], $userId);
        if (!$topic) {
            http_response_code(404);
            exit('Tópico não encontrado');
        }

        $submittedBody = $_POST['comentario'] ?? null;
        $body = is_string($submittedBody) ? trim($submittedBody) : '';
        $errors = [];

        if ($body === '') {
            $errors['body'] = 'Escreva o texto da resposta.';
        } elseif (mb_strlen($body, 'UTF-8') > 2000) {
            $errors['body'] = 'A resposta deve ter no máximo 2.000 caracteres.';
        }

        if ($errors) {
            http_response_code(422);
            $this->renderTopic($topic, [
                'editingCommentId' => $commentId,
                'commentEditErrors' => $errors,
                'oldCommentEdit' => $body,
            ]);
            return;
        }

        if (!ForumComment::update($commentId, $userId, $canEditAny, $body)) {
            http_response_code(404);
            exit('Resposta não encontrada');
        }

        $_SESSION['forum_notice'] = [
            'type' => 'success',
            'message' => 'Resposta atualizada.',
        ];
        header('Location: ' . url('forum/topic/' . (int) $comment['topic_id'] . '#comentario-' . $commentId));
        exit;
    }

    /** Alterna a curtida do usuário na resposta e retorna ao ponto da conversa. */
    public function toggleLike(string $id = ''): void
    {
        $userId = $this->requireAuthenticatedPost();
        $commentId = $this->parseId($id);
        $state = ForumComment::toggleLike($commentId, $userId);
        $topicId = ForumComment::topicId($commentId);
        $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
        $wantsJson = is_string($accept) && strpos($accept, 'application/json') !== false;
        if ($wantsJson) {
            header('Content-Type: application/json; charset=utf-8');
            header('Cache-Control: no-store');
        }

        if ($state === null || $topicId === null) {
            if ($wantsJson) {
                $this->respondJson(['error' => 'Resposta não encontrada'], 404);
                return;
            }

            http_response_code(404);
            exit('Resposta não encontrada');
        }

        if ($wantsJson) {
            $this->respondJson([
                'liked' => $state['liked'],
                'likeCount' => $state['like_count'],
            ]);
            return;
        }

        $_SESSION['forum_notice'] = [
            'type' => 'success',
            'message' => $state['liked'] ? 'Você curtiu esta resposta.' : 'Curtida removida.',
        ];
        header('Location: ' . url('forum/topic/' . $topicId . '#comentario-' . $commentId));
        exit;
    }

    /** Registra uma denúncia válida contra uma resposta, evitando autodenúncia. */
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
        $reasons = ForumReport::reportReasons();
        if (!is_string($submittedReason) || !array_key_exists($submittedReason, $reasons)) {
            $_SESSION['forum_notice'] = [
                'type' => 'error',
                'message' => 'Selecione um motivo válido para a denúncia.',
            ];
            header('Location: ' . url('forum/topic/' . $topicId . '#comentario-' . $commentId));
            exit;
        }

        $result = ForumReport::reportComment($commentId, $userId, $reasons[$submittedReason]);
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

    /** Registra uma denúncia válida contra um tópico, evitando autodenúncia. */
    public function reportTopic(string $id = ''): void
    {
        $userId = $this->requireAuthenticatedPost();
        $topicId = $this->parseId($id);
        $submittedReason = $_POST['motivo'] ?? null;
        $reasons = ForumReport::reportReasons();

        if (!is_string($submittedReason) || !array_key_exists($submittedReason, $reasons)) {
            $_SESSION['forum_notice'] = [
                'type' => 'error',
                'message' => 'Selecione um motivo válido para a denúncia.',
            ];
            header('Location: ' . url('forum/topic/' . $topicId));
            exit;
        }

        $result = ForumReport::reportTopic($topicId, $userId, $reasons[$submittedReason]);
        $notices = [
            'reported' => ['success', 'Denúncia enviada para análise.'],
            'duplicate' => ['warning', 'Você já denunciou este tópico.'],
            'own' => ['error', 'Não é possível denunciar seu próprio tópico.'],
        ];

        if ($result === 'missing') {
            http_response_code(404);
            exit('Tópico não encontrado');
        }

        [$type, $message] = $notices[$result];
        $_SESSION['forum_notice'] = ['type' => $type, 'message' => $message];
        header('Location: ' . url('forum/topic/' . $topicId));
        exit;
    }

    /** Permite ao autor remover seu tópico e suas respostas. */
    public function deleteTopic(string $id = ''): void
    {
        $userId = $this->requireAuthenticatedPost();
        $topicId = $this->parseId($id);

        if (!ForumTopic::deleteOwned($topicId, $userId)) {
            http_response_code(404);
            exit('Tópico não encontrado');
        }

        $_SESSION['forum_notice'] = [
            'type' => 'success',
            'message' => 'Seu tópico foi excluído.',
        ];
        header('Location: ' . url('forum/index'));
        exit;
    }

    /** Permite ao autor remover sua própria resposta. */
    public function deleteComment(string $id = ''): void
    {
        $userId = $this->requireAuthenticatedPost();
        $commentId = $this->parseId($id);
        $topicId = ForumComment::deleteOwned($commentId, $userId);

        if ($topicId === null) {
            http_response_code(404);
            exit('Resposta não encontrada');
        }

        $_SESSION['forum_notice'] = [
            'type' => 'success',
            'message' => 'Sua resposta foi excluída.',
        ];
        header('Location: ' . url('forum/topic/' . $topicId));
        exit;
    }

    /** Reúne categorias, paginação, tópicos e estado de sessão para a view do fórum. */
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
        $inspirationCards = $this->forumInspirationalCards();
        $totalTopics = $this->topicCount($categories, $selectedCategory);
        $pageCount = max(1, (int) ceil($totalTopics / self::TOPICS_PER_PAGE));
        $requestedPage = filter_var(
            $_GET['pagina'] ?? 1,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        $page = min($requestedPage === false ? 1 : $requestedPage, $pageCount);
        $offset = ($page - 1) * self::TOPICS_PER_PAGE;
        $topics = ForumTopic::page(
            $selectedCategory !== '' ? $selectedCategory : null,
            self::TOPICS_PER_PAGE,
            $offset
        );
        $loadedTopics = $offset + count($topics);
        $hasMoreTopics = $loadedTopics < $totalTopics;

        $this->render('forum/index', array_merge([
            'title' => 'Fórum',
            'topics' => $topics,
            'categories' => $categories,
            'inspirationCards' => $inspirationCards,
            'selectedCategorySlug' => $selectedCategory,
            'totalTopics' => $totalTopics,
            'loadedTopics' => $loadedTopics,
            'hasMoreTopics' => $hasMoreTopics,
            'moreTopicsUrl' => $hasMoreTopics
                ? $this->moreTopicsUrl($selectedCategory, $page + 1)
                : '',
            'fallbackNextPageUrl' => $hasMoreTopics
                ? $this->forumPageUrl($selectedCategory, $page + 1)
                : '',
            'isForumPage' => true,
            'isAuthenticated' => $viewerId > 0,
            'notice' => $_SESSION['forum_notice'] ?? null,
            'topicErrors' => [],
            'oldTopic' => [],
        ], $formData));
        unset($_SESSION['forum_notice']);
    }

    /** Soma os tópicos ativos das categorias exibidas no filtro atual. */
    private function topicCount(array $categories, string $selectedCategory): int
    {
        $count = 0;
        foreach ($categories as $category) {
            if ($selectedCategory === '' || $category['slug'] === $selectedCategory) {
                $count += (int) $category['topic_count'];
            }
        }

        return $count;
    }

    /** Monta a URL JSON para buscar uma página adicional de tópicos. */
    private function moreTopicsUrl(string $category, int $page): string
    {
        return url('forum/moreTopics') . '?' . http_build_query([
            'categoria' => $category,
            'pagina' => $page,
        ]);
    }

    /** Monta a URL HTML de fallback caso o carregamento dinâmico não esteja disponível. */
    private function forumPageUrl(string $category, int $page): string
    {
        return url('forum/index') . '?' . http_build_query([
            'categoria' => $category,
            'pagina' => $page,
        ]);
    }

    /** Renderiza os cartões de tópico reutilizando o partial da view. */
    private function renderTopicCards(array $topics): string
    {
        ob_start();
        foreach ($topics as $topic) {
            require dirname(__DIR__) . '/views/forum/topic-card.php';
        }

        $html = ob_get_clean();
        if ($html === false) {
            throw new \RuntimeException('Não foi possível renderizar os tópicos do fórum.');
        }

        return $html;
    }

    /** Envia uma resposta JSON com o status HTTP especificado. */
    private function respondJson(array $payload, int $status = 200): void
    {
        http_response_code($status);
        $json = json_encode(
            $payload,
            JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
        );
        if ($json === false) {
            throw new \RuntimeException('Não foi possível preparar a resposta do fórum.');
        }

        echo $json;
    }

    /** Fornece cartões de inspiração usados na página principal do fórum. */
    private function forumInspirationalCards(): array
    {
        $cards = [
            [
                'kicker' => 'NO SEU TEMPO',
                'quote' => 'Você não precisa florescer em todos os dias. Descansar também cria raízes.',
                'footer' => 'RESPIRA. VOCÊ PODE IR DEVAGAR.',
                'tone' => 'sage',
            ],
            [
                'kicker' => 'CORAGEM EM OUTRO RITMO',
                'quote' => 'Seu ritmo também é caminho — e caminho nenhum perde valor por ser gentil.',
                'footer' => 'UM PASSO DE CADA VEZ.',
                'tone' => 'blue',
            ],
            [
                'kicker' => 'PALAVRAS PARA GUARDAR',
                'quote' => 'A sua voz merece espaço, até quando escolhe o silêncio.',
                'footer' => 'VOCÊ PODE ESCOLHER O SEU TEMPO.',
                'tone' => 'lilac',
            ],
            [
                'kicker' => 'REDE DE ACOLHIMENTO',
                'quote' => 'Pedir apoio não diminui sua força: faz a coragem encontrar companhia.',
                'footer' => 'JUNTAS, O CAMINHO FICA MAIS LEVE.',
                'tone' => 'rose',
            ],
            [
                'kicker' => 'PEQUENAS VITÓRIAS',
                'quote' => 'Pequenos passos atravessam grandes distâncias sem fazer barulho.',
                'footer' => 'O QUE VOCÊ FEZ HOJE JÁ CONTA.',
                'tone' => 'sand',
            ],
            [
                'kicker' => 'RECOMEÇOS POSSÍVEIS',
                'quote' => 'Recomeçar não apaga a história; abre uma página que ainda é sua.',
                'footer' => 'AINDA HÁ MUITA HISTÓRIA PELA FRENTE.',
                'tone' => 'peach',
            ],
            [
                'kicker' => 'UM RESPIRO DE CADA VEZ',
                'quote' => 'Você não precisa resolver a vida inteira antes do próximo suspiro.',
                'footer' => 'AGORA, SÓ O PRÓXIMO PASSO.',
                'tone' => 'plum',
            ],
            [
                'kicker' => 'GENTILEZA TAMBÉM É FORÇA',
                'quote' => 'Ser gentil consigo é uma forma de voltar para casa.',
                'footer' => 'FALE COM VOCÊ COMO FALARIA COM ALGUÉM QUERIDO.',
                'tone' => 'rose',
            ],
            [
                'kicker' => 'VOCÊ NÃO ESTÁ ATRASADA',
                'quote' => 'Há dias em que continuar é uma vitória; em outros, descansar também.',
                'footer' => 'TODO RITMO MERECE RESPEITO.',
                'tone' => 'sage',
            ],
        ];

        return $cards;
    }

    /** Prepara tópico, comentários, dados da sessão e formulários da página de detalhe. */
    private function renderTopic(array $topic, array $formData = []): void
    {
        $this->startSession();
        $viewerId = (int) ($_SESSION['user_id'] ?? 0);
        $viewer = $viewerId > 0 ? User::find($viewerId) : null;

        $this->render('forum/topic', array_merge([
            'title' => $topic['title'],
            'topic' => $topic,
            'isForumPage' => true,
            'comments' => ForumComment::all((int) $topic['id'], $viewerId),
            'isAuthenticated' => $viewerId > 0,
            'viewerId' => $viewerId,
            'canModerate' => in_array($viewer['role'] ?? '', ['moderador', 'admin'], true),
            'userName' => $_SESSION['user_name'] ?? '',
            'notice' => $_SESSION['forum_notice'] ?? null,
            'commentErrors' => [],
            'editingTopic' => false,
            'topicEditErrors' => [],
            'oldTopicEdit' => [],
            'editingCommentId' => 0,
            'commentEditErrors' => [],
            'oldCommentEdit' => '',
            'oldComment' => '',
            'reportReasons' => ForumReport::reportReasons(),
        ], $formData));
        unset($_SESSION['forum_notice']);
    }

    /** Confirma se a conta atual tem papel de moderador ou administrador. */
    private function canEditAnyContent(int $userId): bool
    {
        $user = User::find($userId);

        return in_array($user['role'] ?? '', ['moderador', 'admin'], true);
    }

    /** Exige POST, autenticação e token CSRF nas ações que alteram o fórum. */
    private function requireAuthenticatedPost(): int
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido');
        }

        $userId = $this->requireAuthentication();
        $this->checkCsrf();
        return $userId;
    }

    /** Converte um identificador de rota em inteiro positivo ou encerra com 404. */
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
