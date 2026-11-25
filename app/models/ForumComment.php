<?php

namespace App\Models;

use PDOException;

class ForumComment
{
    public static function categories(): array
    {
        return [
            'apoio' => 'Apoio',
            'duvida' => 'Dúvida',
            'informacao' => 'Informação',
            'reflexao' => 'Reflexão',
        ];
    }

    public static function reportReasons(): array
    {
        return [
            'Spam ou publicidade' => 'Spam ou publicidade',
            'Assédio ou discurso de ódio' => 'Assédio ou discurso de ódio',
            'Conteúdo ofensivo ou violento' => 'Conteúdo ofensivo ou violento',
            'Informação potencialmente falsa' => 'Informação potencialmente falsa',
            'Outro motivo' => 'Outro motivo',
        ];
    }

    public static function all(int $viewerId = 0): array
    {
        $stmt = Database::connect()->prepare(
            "SELECT comentario.id_comentario AS id,
                    comentario.texto AS body,
                    comentario.categoria AS category,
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
             WHERE comentario.status = 'ativo'
             ORDER BY comentario.data_comentario DESC, comentario.id_comentario DESC"
        );
        $stmt->execute([(string) $viewerId, $viewerId]);
        return $stmt->fetchAll();
    }

    public static function create(int $userId, string $body, string $category): int
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO comentario (texto, categoria, id_usuario) VALUES (?, ?, ?)'
        );
        $stmt->execute([$body, $category, $userId]);

        return (int) $pdo->lastInsertId();
    }

    public static function toggleLike(int $commentId, int $userId): ?bool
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
                    )
             FROM comentario
             WHERE id_comentario = ?"
        );
        $liked->execute([$userId, $commentId]);

        return (bool) $liked->fetchColumn();
    }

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

    public static function report(int $commentId, int $userId, string $reason): string
    {
        $pdo = Database::connect();
        $comment = $pdo->prepare(
            "SELECT id_usuario FROM comentario WHERE id_comentario = ? AND status = 'ativo'"
        );
        $comment->execute([$commentId]);
        $authorId = $comment->fetchColumn();

        if ($authorId === false) {
            return 'missing';
        }
        if ((int) $authorId === $userId) {
            return 'own';
        }

        $existing = $pdo->prepare(
            'SELECT 1 FROM denuncia WHERE id_comentario = ? AND id_usuario = ?'
        );
        $existing->execute([$commentId, $userId]);
        if ($existing->fetchColumn()) {
            return 'duplicate';
        }

        try {
            $insert = $pdo->prepare(
                'INSERT INTO denuncia (motivo, id_comentario, id_usuario) VALUES (?, ?, ?)'
            );
            $insert->execute([$reason, $commentId, $userId]);
        } catch (PDOException $error) {
            if ((int) ($error->errorInfo[1] ?? 0) === 1062) {
                return 'duplicate';
            }

            throw $error;
        }

        return 'reported';
    }
}
