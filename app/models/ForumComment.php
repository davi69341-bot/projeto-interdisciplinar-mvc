<?php

namespace App\Models;

/** Consultas e operações sobre respostas, curtidas e autoria de comentários. */
class ForumComment
{
    /** Lista respostas ativas e sinaliza curtidas e denúncias do visitante atual. */
    public static function all(int $topicId, int $viewerId = 0): array
    {
        $stmt = Database::connect()->prepare(
            "SELECT comentario.id_comentario AS id,
                    comentario.id_publicacao AS topic_id,
                    comentario.texto AS body,
                    comentario.data_comentario AS created_at,
                    usuario.id_usuario AS user_id,
                    usuario.nome AS name,
                    usuario.sobrenome AS last_name,
                    COALESCE(JSON_LENGTH(comentario.curtidos_por), 0) AS like_count,
                    JSON_CONTAINS(
                        COALESCE(comentario.curtidos_por, JSON_ARRAY()),
                        JSON_QUOTE(?),
                        '$'
                    ) AS liked_by_me,
                    EXISTS (
                        SELECT 1
                        FROM denuncia
                        WHERE denuncia.id_comentario = comentario.id_comentario
                          AND denuncia.id_usuario = ?
                    ) AS reported_by_me
             FROM comentario
             INNER JOIN usuario
                ON usuario.id_usuario = comentario.id_usuario
             WHERE comentario.id_publicacao = ?
               AND comentario.status = 'ativo'
             ORDER BY comentario.data_comentario DESC, comentario.id_comentario DESC"
        );
        $stmt->execute([(string) $viewerId, $viewerId, $topicId]);
        return $stmt->fetchAll();
    }

    /** Insere uma resposta e devolve o identificador gerado pelo banco. */
    public static function create(int $topicId, int $userId, string $body): int
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO comentario (id_publicacao, texto, id_usuario) VALUES (?, ?, ?)'
        );
        $stmt->execute([$topicId, $body, $userId]);

        return (int) $pdo->lastInsertId();
    }

    /** Localiza o tópico de uma resposta que ainda esteja ativa. */
    public static function topicId(int $commentId): ?int
    {
        $stmt = Database::connect()->prepare(
            "SELECT id_publicacao
             FROM comentario
             WHERE id_comentario = ? AND status = 'ativo'"
        );
        $stmt->execute([$commentId]);
        $topicId = $stmt->fetchColumn();

        return $topicId === false ? null : (int) $topicId;
    }

    /** Busca uma resposta ativa incluindo autoria e tópico associado. */
    public static function find(int $commentId): ?array
    {
        $stmt = Database::connect()->prepare(
            "SELECT id_comentario AS id,
                    id_publicacao AS topic_id,
                    texto AS body,
                    id_usuario AS user_id
             FROM comentario
             WHERE id_comentario = ? AND status = 'ativo'"
        );
        $stmt->execute([$commentId]);

        return $stmt->fetch() ?: null;
    }

    /** Atualiza o texto de uma resposta ativa, respeitando autoria ou moderação. */
    public static function update(
        int $commentId,
        int $userId,
        bool $canEditAny,
        string $body
    ): bool {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            "UPDATE comentario
             SET texto = ?
             WHERE id_comentario = ?
               AND status = 'ativo'
               AND (id_usuario = ? OR ? = 1)"
        );
        $stmt->execute([$body, $commentId, $userId, $canEditAny ? 1 : 0]);

        if ($stmt->rowCount() > 0) {
            return true;
        }

        $stillEditable = $pdo->prepare(
            "SELECT 1
             FROM comentario
             WHERE id_comentario = ?
               AND status = 'ativo'
               AND (id_usuario = ? OR ? = 1)"
        );
        $stillEditable->execute([$commentId, $userId, $canEditAny ? 1 : 0]);

        return (bool) $stillEditable->fetchColumn();
    }

    /** Marca como removida uma resposta ativa pertencente ao usuário. */
    public static function deleteOwned(int $commentId, int $userId): ?int
    {
        $pdo = Database::connect();
        $comment = $pdo->prepare(
            "SELECT id_publicacao
             FROM comentario
             WHERE id_comentario = ? AND id_usuario = ? AND status = 'ativo'"
        );
        $comment->execute([$commentId, $userId]);
        $topicId = $comment->fetchColumn();

        if ($topicId === false) {
            return null;
        }

        $delete = $pdo->prepare(
            "UPDATE comentario
             SET status = 'removido'
             WHERE id_comentario = ? AND id_usuario = ? AND status = 'ativo'"
        );
        $delete->execute([$commentId, $userId]);

        return $delete->rowCount() > 0 ? (int) $topicId : null;
    }

    /** Adiciona ou remove o ID do usuário na lista JSON de curtidas da resposta. */
    public static function toggleLike(int $commentId, int $userId): ?array
    {
        $pdo = Database::connect();
        $exists = $pdo->prepare(
            "SELECT 1 FROM comentario WHERE id_comentario = ? AND status = 'ativo'"
        );
        $exists->execute([$commentId]);

        if (!$exists->fetchColumn()) {
            return null;
        }

        $userId = (string) $userId;
        $toggle = $pdo->prepare(
            "UPDATE comentario
             SET curtidos_por = CASE
                 WHEN JSON_SEARCH(COALESCE(curtidos_por, JSON_ARRAY()), 'one', ?) IS NULL
                 THEN JSON_ARRAY_APPEND(COALESCE(curtidos_por, JSON_ARRAY()), '$', ?)
                 ELSE JSON_REMOVE(
                     COALESCE(curtidos_por, JSON_ARRAY()),
                     JSON_UNQUOTE(JSON_SEARCH(COALESCE(curtidos_por, JSON_ARRAY()), 'one', ?))
                 )
             END
             WHERE id_comentario = ? AND status = 'ativo'"
        );
        $toggle->execute([$userId, $userId, $userId, $commentId]);

        $liked = $pdo->prepare(
            "SELECT JSON_CONTAINS(
                        COALESCE(curtidos_por, JSON_ARRAY()),
                        JSON_QUOTE(?),
                        '$'
                    ) AS liked,
                    COALESCE(JSON_LENGTH(curtidos_por), 0) AS like_count
             FROM comentario
             WHERE id_comentario = ?"
        );
        $liked->execute([$userId, $commentId]);
        $state = $liked->fetch();

        if (!$state) {
            return null;
        }

        return [
            'liked' => (bool) $state['liked'],
            'like_count' => (int) $state['like_count'],
        ];
    }

    /** Retira de todas as respostas as curtidas deixadas por uma conta excluída. */
    public static function removeLikesByUser(int $userId): void
    {
        $pdo = Database::connect();
        $userId = (string) $userId;
        $comments = $pdo->prepare(
            "SELECT id_comentario,
                    JSON_UNQUOTE(JSON_SEARCH(curtidos_por, 'one', ?)) AS like_path
             FROM comentario
             WHERE JSON_SEARCH(curtidos_por, 'one', ?) IS NOT NULL"
        );
        $comments->execute([$userId, $userId]);

        $removeLike = $pdo->prepare(
            'UPDATE comentario SET curtidos_por = JSON_REMOVE(curtidos_por, ?) WHERE id_comentario = ?'
        );
        foreach ($comments->fetchAll() as $comment) {
            $removeLike->execute([$comment['like_path'], $comment['id_comentario']]);
        }
    }

}
