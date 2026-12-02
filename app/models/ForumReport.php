<?php

namespace App\Models;

use PDOException;

/** Registra denúncias e oferece consultas e ações para a caixa de moderação. */
class ForumReport
{
    /** Opções de status aceitas no banco e exibidas nos filtros. */
    public static function statuses(): array
    {
        return [
            'aberta' => 'Abertas',
            'analisada' => 'Analisadas',
            'arquivada' => 'Arquivadas',
        ];
    }

    /** Motivos padronizados disponíveis nos formulários de denúncia. */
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

    /** Motivos de denúncia específicos para imagens de perfil. */
    public static function profilePhotoReportReasons(): array
    {
        return [
            'Imagem sexual ou nudez' => 'Imagem sexual ou nudez',
            'Imagem violenta ou chocante' => 'Imagem violenta ou chocante',
            'Imagem ofensiva ou discriminatória' => 'Imagem ofensiva ou discriminatória',
            'Foto de outra pessoa ou identidade falsa' => 'Foto de outra pessoa ou identidade falsa',
            'Exposição de dados pessoais na imagem' => 'Exposição de dados pessoais na imagem',
            'Uso de imagem sem consentimento' => 'Uso de imagem sem consentimento',
            'Outro problema com a imagem' => 'Outro problema com a imagem',
        ];
    }

    /** Valida existência e autoria antes de registrar denúncia de comentário. */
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

    /** Valida existência e autoria antes de registrar denúncia de tópico. */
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

    /** Registra denúncia de perfil somente se o alvo estiver visível e não for o autor. */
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

    /** Devolve o ID do perfil alvo ou null quando a denúncia não aponta para um perfil. */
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

    /** Lista denúncias com dados do alvo, autor, situação e filtro de status. */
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

    /** Atualiza um status permitido e diferencia registro inexistente de valor inalterado. */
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

    /** Apaga da caixa todas as denúncias que já foram analisadas. */
    public static function clearAnalyzed(): int
    {
        $stmt = Database::connect()->prepare(
            "DELETE FROM denuncia WHERE status = 'analisada'"
        );
        $stmt->execute();

        return $stmt->rowCount();
    }

    /** Remove logicamente o comentário denunciado e marca a denúncia como analisada. */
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

    /** Remove logicamente tópico e respostas e registra a análise de forma transacional. */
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

    /** Persiste uma denúncia e converte a restrição de duplicidade em resultado explícito. */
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
