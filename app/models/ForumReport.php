<?php

namespace App\Models;

use PDOException;

class ForumReport
{
    public static function statuses(): array
    {
        return [
            'aberta' => 'Abertas',
            'analisada' => 'Analisadas',
            'arquivada' => 'Arquivadas',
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

    public static function reportComment(int $commentId, int $userId, string $reason): string
    {
        $stmt = Database::connect()->prepare(
            "SELECT id_usuario
             FROM comentario
             WHERE id_comentario = ? AND status = 'ativo'"
        );
        $stmt->execute([$commentId]);
        $authorId = $stmt->fetchColumn();

        if ($authorId === false) {
            return 'missing';
        }
        if ((int) $authorId === $userId) {
            return 'own';
        }

        return self::create($userId, $reason, $commentId, null, null);
    }

    public static function reportTopic(int $topicId, int $userId, string $reason): string
    {
        $stmt = Database::connect()->prepare(
            "SELECT id_usuario
             FROM publicacao
             WHERE id_publicacao = ? AND status = 'ativa'"
        );
        $stmt->execute([$topicId]);
        $authorId = $stmt->fetchColumn();

        if ($authorId === false) {
            return 'missing';
        }
        if ((int) $authorId === $userId) {
            return 'own';
        }

        return self::create($userId, $reason, null, $topicId, null);
    }

    public static function reportProfile(int $profileId, int $userId, string $reason): string
    {
        $stmt = Database::connect()->prepare(
            'SELECT visivel_comunidade
             FROM usuario
             WHERE id_usuario = ?'
        );
        $stmt->execute([$profileId]);
        $communityVisible = $stmt->fetchColumn();

        if ($communityVisible === false || !(bool) $communityVisible) {
            return 'missing';
        }
        if ($profileId === $userId) {
            return 'own';
        }

        return self::create($userId, $reason, null, null, $profileId);
    }

    public static function reportedProfileId(int $reportId): ?int
    {
        $stmt = Database::connect()->prepare(
            'SELECT id_usuario_denunciado
             FROM denuncia
             WHERE id_denuncia = ?'
        );
        $stmt->execute([$reportId]);
        $profileId = $stmt->fetchColumn();

        return $profileId === false || $profileId === null
            ? null
            : (int) $profileId;
    }

    public static function inbox(string $status): array
    {
        $sql =
            "SELECT denuncia.id_denuncia AS id,
                    denuncia.motivo AS reason,
                    denuncia.status,
                    denuncia.data_denuncia AS created_at,
                    reporter.nome AS reporter_name,
                    reporter.sobrenome AS reporter_last_name,
                    CASE
                        WHEN denuncia.id_usuario_denunciado IS NOT NULL THEN 'Perfil'
                        WHEN denuncia.id_comentario IS NOT NULL THEN 'Comentário'
                        ELSE 'Tópico'
                    END AS target_type,
                    denuncia.id_comentario AS comment_id,
                    denuncia.id_usuario_denunciado AS profile_id,
                    CONCAT(reported_profile.nome, ' ', reported_profile.sobrenome) AS profile_name,
                    reported_profile.foto_perfil AS profile_photo,
                    COALESCE(denuncia.id_publicacao, comentario.id_publicacao) AS topic_id,
                    CASE
                        WHEN denuncia.id_usuario_denunciado IS NOT NULL
                            THEN CASE WHEN reported_profile.id_usuario IS NULL THEN 'indisponível' ELSE 'disponível' END
                        WHEN denuncia.id_comentario IS NOT NULL THEN comentario.status
                        ELSE publicacao.status
                    END AS target_status,
                    publicacao.titulo AS topic_title,
                    CASE
                        WHEN denuncia.id_usuario_denunciado IS NOT NULL THEN reported_profile.descricao_perfil
                        WHEN denuncia.id_comentario IS NULL THEN publicacao.texto
                        ELSE comentario.texto
                    END AS target_content,
                    CASE
                        WHEN denuncia.id_usuario_denunciado IS NOT NULL
                            THEN CONCAT(reported_profile.nome, ' ', reported_profile.sobrenome)
                        WHEN denuncia.id_comentario IS NOT NULL
                            THEN CONCAT(comment_author.nome, ' ', comment_author.sobrenome)
                        WHEN publicacao.anonima = 1 THEN 'Participação anônima'
                        ELSE CONCAT(topic_author.nome, ' ', topic_author.sobrenome)
                    END AS target_author
             FROM denuncia
             INNER JOIN usuario AS reporter
                ON reporter.id_usuario = denuncia.id_usuario
             LEFT JOIN comentario
                ON comentario.id_comentario = denuncia.id_comentario
             LEFT JOIN publicacao
                ON publicacao.id_publicacao =
                    COALESCE(denuncia.id_publicacao, comentario.id_publicacao)
             LEFT JOIN usuario AS comment_author
                ON comment_author.id_usuario = comentario.id_usuario
             LEFT JOIN usuario AS topic_author
                ON topic_author.id_usuario = publicacao.id_usuario
             LEFT JOIN usuario AS reported_profile
                ON reported_profile.id_usuario = denuncia.id_usuario_denunciado";

        if ($status !== 'todas') {
            $sql .= ' WHERE denuncia.status = ?';
        }

        $sql .=
            " ORDER BY
                CASE denuncia.status
                    WHEN 'aberta' THEN 0
                    WHEN 'analisada' THEN 1
                    ELSE 2
                END,
                denuncia.data_denuncia DESC,
                denuncia.id_denuncia DESC";

        $stmt = Database::connect()->prepare($sql);
        $stmt->execute($status === 'todas' ? [] : [$status]);

        return $stmt->fetchAll();
    }

    public static function updateStatus(int $reportId, string $status): bool
    {
        if (!array_key_exists($status, self::statuses())) {
            return false;
        }

        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'UPDATE denuncia SET status = ? WHERE id_denuncia = ?'
        );
        $stmt->execute([$status, $reportId]);

        if ($stmt->rowCount() > 0) {
            return true;
        }

        $exists = $pdo->prepare('SELECT 1 FROM denuncia WHERE id_denuncia = ?');
        $exists->execute([$reportId]);

        return (bool) $exists->fetchColumn();
    }

    public static function clearAnalyzed(): int
    {
        $stmt = Database::connect()->prepare(
            "DELETE FROM denuncia WHERE status = 'analisada'"
        );
        $stmt->execute();

        return $stmt->rowCount();
    }

    public static function removeReportedComment(int $reportId): bool
    {
        $pdo = Database::connect();
        $ownsTransaction = !$pdo->inTransaction();
        if ($ownsTransaction) {
            $pdo->beginTransaction();
        }

        try {
            $report = $pdo->prepare(
                'SELECT id_comentario
                 FROM denuncia
                 WHERE id_denuncia = ? AND id_comentario IS NOT NULL
                 FOR UPDATE'
            );
            $report->execute([$reportId]);
            $commentId = $report->fetchColumn();

            if ($commentId === false) {
                if ($ownsTransaction) {
                    $pdo->rollBack();
                }
                return false;
            }

            $removeComment = $pdo->prepare(
                "UPDATE comentario
                 SET status = 'removido'
                 WHERE id_comentario = ? AND status <> 'removido'"
            );
            $removeComment->execute([(int) $commentId]);

            $review = $pdo->prepare(
                "UPDATE denuncia
                 SET status = 'analisada'
                 WHERE id_denuncia = ?"
            );
            $review->execute([$reportId]);

            if ($ownsTransaction) {
                $pdo->commit();
            }

            return true;
        } catch (\Throwable $error) {
            if ($ownsTransaction && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $error;
        }
    }

    public static function removeReportedTopic(int $reportId): bool
    {
        $pdo = Database::connect();
        $ownsTransaction = !$pdo->inTransaction();
        if ($ownsTransaction) {
            $pdo->beginTransaction();
        }

        try {
            $report = $pdo->prepare(
                'SELECT id_publicacao
                 FROM denuncia
                 WHERE id_denuncia = ? AND id_publicacao IS NOT NULL
                 FOR UPDATE'
            );
            $report->execute([$reportId]);
            $topicId = $report->fetchColumn();

            if ($topicId === false) {
                if ($ownsTransaction) {
                    $pdo->rollBack();
                }
                return false;
            }

            $removeComments = $pdo->prepare(
                "UPDATE comentario
                 SET status = 'removido'
                 WHERE id_publicacao = ? AND status <> 'removido'"
            );
            $removeComments->execute([(int) $topicId]);

            $removeTopic = $pdo->prepare(
                "UPDATE publicacao
                 SET status = 'removida'
                 WHERE id_publicacao = ? AND status <> 'removida'"
            );
            $removeTopic->execute([(int) $topicId]);

            $review = $pdo->prepare(
                "UPDATE denuncia
                 SET status = 'analisada'
                 WHERE id_denuncia = ?"
            );
            $review->execute([$reportId]);

            if ($ownsTransaction) {
                $pdo->commit();
            }

            return true;
        } catch (\Throwable $error) {
            if ($ownsTransaction && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $error;
        }
    }

    private static function create(
        int $userId,
        string $reason,
        ?int $commentId,
        ?int $topicId,
        ?int $profileId
    ): string {
        try {
            $stmt = Database::connect()->prepare(
                'INSERT INTO denuncia (
                    motivo, id_comentario, id_publicacao, id_usuario_denunciado, id_usuario
                 ) VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([$reason, $commentId, $topicId, $profileId, $userId]);
        } catch (PDOException $error) {
            if ((int) ($error->errorInfo[1] ?? 0) === 1062) {
                return 'duplicate';
            }

            throw $error;
        }

        return 'reported';
    }
}
