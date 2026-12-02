<?php

namespace App\Models;

use PDO;

/** Consultas e gravações de categorias e tópicos do fórum. */
class ForumTopic
{
    /** Lista categorias ativas com contagem de tópicos ativos. */
    public static function categories(): array
    {
        return Database::connect()
            ->query(
                "SELECT categoria.id_categoria AS id,
                        categoria.nome AS name,
                        categoria.descricao AS description,
                        categoria.slug,
                        (
                            SELECT COUNT(*)
                            FROM publicacao
                            WHERE publicacao.id_categoria = categoria.id_categoria
                              AND publicacao.status = 'ativa'
                        ) AS topic_count
                 FROM categoria
                 WHERE categoria.ativa = 1
                 ORDER BY categoria.nome"
            )
            ->fetchAll();
    }

    /** Confirma que a categoria existe e pode receber novas publicações. */
    public static function categoryIsActive(int $categoryId): bool
    {
        $stmt = Database::connect()->prepare(
            'SELECT 1 FROM categoria WHERE id_categoria = ? AND ativa = 1'
        );
        $stmt->execute([$categoryId]);

        return (bool) $stmt->fetchColumn();
    }

    /** Retorna tópicos ativos, opcionalmente filtrados por categoria. */
    public static function all(?string $categorySlug = null): array
    {
        return self::query($categorySlug);
    }

    /** Retorna uma página de tópicos aplicando limites positivos à consulta. */
    public static function page(?string $categorySlug, int $limit, int $offset): array
    {
        return self::query($categorySlug, max(1, $limit), max(0, $offset));
    }

    /** Executa a consulta comum da listagem, filtro de categoria e paginação. */
    private static function query(
        ?string $categorySlug,
        ?int $limit = null,
        int $offset = 0
    ): array
    {
        $sql =
            "SELECT publicacao.id_publicacao AS id,
                    publicacao.titulo AS title,
                    publicacao.texto AS body,
                    publicacao.anonima AS anonymous,
                    publicacao.data_publicacao AS created_at,
                    categoria.id_categoria AS category_id,
                    categoria.nome AS category_name,
                    categoria.slug AS category_slug,
                    CASE
                        WHEN publicacao.anonima = 1 THEN 'Participação anônima'
                        ELSE CONCAT(usuario.nome, ' ', usuario.sobrenome)
                    END AS author_name,
                    (
                        SELECT COUNT(*)
                        FROM comentario
                        WHERE comentario.id_publicacao = publicacao.id_publicacao
                          AND comentario.status = 'ativo'
                    ) AS reply_count
             FROM publicacao
             INNER JOIN categoria
                ON categoria.id_categoria = publicacao.id_categoria
             INNER JOIN usuario
                ON usuario.id_usuario = publicacao.id_usuario
             WHERE publicacao.status = 'ativa'
               AND categoria.ativa = 1";

        if ($categorySlug !== null) {
            $sql .= ' AND categoria.slug = :category_slug';
        }

        $sql .= ' ORDER BY publicacao.data_publicacao DESC, publicacao.id_publicacao DESC';
        if ($limit !== null) {
            $sql .= ' LIMIT :topic_limit OFFSET :topic_offset';
        }

        $stmt = Database::connect()->prepare($sql);
        if ($categorySlug !== null) {
            $stmt->bindValue(':category_slug', $categorySlug, PDO::PARAM_STR);
        }
        if ($limit !== null) {
            $stmt->bindValue(':topic_limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':topic_offset', $offset, PDO::PARAM_INT);
        }
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /** Pesquisa títulos, textos e categorias entre tópicos ativos. */
    public static function search(string $query): array
    {
        $term = '%' . $query . '%';
        $stmt = Database::connect()->prepare(
            "SELECT publicacao.id_publicacao AS id,
                    publicacao.titulo AS title,
                    publicacao.texto AS body,
                    publicacao.data_publicacao AS created_at,
                    categoria.nome AS category_name,
                    categoria.slug AS category_slug
             FROM publicacao
             INNER JOIN categoria
                ON categoria.id_categoria = publicacao.id_categoria
             WHERE publicacao.status = 'ativa'
               AND categoria.ativa = 1
               AND (
                    publicacao.titulo LIKE ?
                    OR publicacao.texto LIKE ?
                    OR categoria.nome LIKE ?
               )
             ORDER BY publicacao.data_publicacao DESC, publicacao.id_publicacao DESC
             LIMIT 30"
        );
        $stmt->execute([$term, $term, $term]);

        return $stmt->fetchAll();
    }

    /** Busca um tópico ativo e inclui autoria, respostas e estado de denúncia do visitante. */
    public static function find(int $id, int $viewerId = 0): ?array
    {
        $stmt = Database::connect()->prepare(
            "SELECT publicacao.id_publicacao AS id,
                    publicacao.titulo AS title,
                    publicacao.texto AS body,
                    publicacao.anonima AS anonymous,
                    publicacao.data_publicacao AS created_at,
                    publicacao.id_usuario AS author_id,
                    EXISTS (
                        SELECT 1
                        FROM denuncia
                        WHERE denuncia.id_publicacao = publicacao.id_publicacao
                          AND denuncia.id_usuario = ?
                    ) AS reported_by_me,
                    categoria.id_categoria AS category_id,
                    categoria.nome AS category_name,
                    categoria.slug AS category_slug,
                    CASE
                        WHEN publicacao.anonima = 1 THEN 'Participação anônima'
                        ELSE CONCAT(usuario.nome, ' ', usuario.sobrenome)
                    END AS author_name,
                    (
                        SELECT COUNT(*)
                        FROM comentario
                        WHERE comentario.id_publicacao = publicacao.id_publicacao
                          AND comentario.status = 'ativo'
                    ) AS reply_count
             FROM publicacao
             INNER JOIN categoria
                ON categoria.id_categoria = publicacao.id_categoria
             INNER JOIN usuario
                ON usuario.id_usuario = publicacao.id_usuario
             WHERE publicacao.id_publicacao = ?
               AND publicacao.status = 'ativa'
               AND categoria.ativa = 1"
        );
        $stmt->execute([$viewerId, $id]);

        return $stmt->fetch() ?: null;
    }

    /** Remove logicamente um tópico próprio e suas respostas dentro de uma transação. */
    public static function deleteOwned(int $topicId, int $userId): bool
    {
        $pdo = Database::connect();
        $pdo->beginTransaction();

        try {
            $comments = $pdo->prepare(
                "UPDATE comentario
                 SET status = 'removido'
                 WHERE id_publicacao = ?"
            );
            $comments->execute([$topicId]);

            $topic = $pdo->prepare(
                "UPDATE publicacao
                 SET status = 'removida'
                 WHERE id_publicacao = ? AND id_usuario = ? AND status = 'ativa'"
            );
            $topic->execute([$topicId, $userId]);

            if ($topic->rowCount() === 0) {
                $pdo->rollBack();
                return false;
            }

            $pdo->commit();
            return true;
        } catch (\Throwable $error) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $error;
        }
    }

    /** Atualiza o título e o texto de um tópico ativo, respeitando autoria ou moderação. */
    public static function update(
        int $topicId,
        int $userId,
        bool $canEditAny,
        string $title,
        string $body
    ): bool {
        $stmt = Database::connect()->prepare(
            "UPDATE publicacao
             SET titulo = ?, texto = ?, data_atualizacao = CURRENT_TIMESTAMP
             WHERE id_publicacao = ?
               AND status = 'ativa'
               AND (id_usuario = ? OR ? = 1)"
        );
        $stmt->execute([$title, $body, $topicId, $userId, $canEditAny ? 1 : 0]);

        if ($stmt->rowCount() > 0) {
            return true;
        }

        $stillEditable = Database::connect()->prepare(
            "SELECT 1
             FROM publicacao
             WHERE id_publicacao = ?
               AND status = 'ativa'
               AND (id_usuario = ? OR ? = 1)"
        );
        $stillEditable->execute([$topicId, $userId, $canEditAny ? 1 : 0]);

        return (bool) $stillEditable->fetchColumn();
    }

    /** Cria um tópico e devolve seu identificador. */
    public static function create(
        int $userId,
        int $categoryId,
        string $title,
        string $body,
        bool $anonymous
    ): int {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO publicacao (titulo, texto, anonima, id_usuario, id_categoria)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$title, $body, $anonymous ? 1 : 0, $userId, $categoryId]);

        return (int) $pdo->lastInsertId();
    }
}
