<?php

namespace App\Models;

class ForumComment
{
    public static function discussionPublicationId(): ?int
    {
        $stmt = Database::connect()->prepare(
            "SELECT publicacao.id_publicacao
             FROM publicacao
             INNER JOIN categoria
                ON categoria.id_categoria = publicacao.id_categoria
             WHERE publicacao.status = 'ativa'
               AND categoria.ativa = 1
               AND categoria.slug = 'acolhimento'
             ORDER BY publicacao.data_publicacao, publicacao.id_publicacao
             LIMIT 1"
        );
        $stmt->execute();
        $id = $stmt->fetchColumn();

        return $id === false ? null : (int) $id;
    }

    public static function all(int $publicationId): array
    {
        $stmt = Database::connect()->prepare(
            "SELECT comentario.texto AS body,
                    comentario.data_comentario AS created_at,
                    usuario.nome AS name,
                    usuario.sobrenome AS last_name
             FROM comentario
             INNER JOIN usuario
                ON usuario.id_usuario = comentario.id_usuario
             INNER JOIN publicacao
                ON publicacao.id_publicacao = comentario.id_publicacao
             WHERE comentario.id_publicacao = ?
               AND comentario.status = 'ativo'
               AND publicacao.status = 'ativa'
             ORDER BY comentario.data_comentario DESC, comentario.id_comentario DESC"
        );
        $stmt->execute([$publicationId]);
        return $stmt->fetchAll();
    }

    public static function create(int $publicationId, int $userId, string $body): void
    {
        $stmt = Database::connect()->prepare(
            'INSERT INTO comentario (texto, id_publicacao, id_usuario) VALUES (?, ?, ?)'
        );
        $stmt->execute([$body, $publicationId, $userId]);
    }
}
