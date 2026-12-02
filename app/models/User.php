<?php

namespace App\Models;

// Database pertence ao mesmo namespace App\Models.

/** Consultas, validações e alterações persistentes de contas e perfis. */
class User
{
    /** Lista perfis visíveis, com busca opcional e ordenação por papel e cadastro. */
    public static function all(?string $search = null): array
    {
        $sql =
            'SELECT id_usuario AS id, nome AS name, sobrenome AS last_name,
                    perfil AS role, data_cadastro AS registered_at,
                    foto_perfil AS profile_photo, banner_perfil AS banner_photo,
                    moldura_perfil AS profile_frame,
                    descricao_perfil AS description,
                    CASE WHEN perfil <> \'admin\'
                               AND email LIKE \'%@exemplo.invalid\'
                         THEN 1 ELSE 0 END AS is_demo
             FROM usuario
             WHERE visivel_comunidade = 1';
        $params = [];

        if ($search !== null && $search !== '') {
            $sql .= ' AND (nome LIKE ? OR sobrenome LIKE ? OR CONCAT(nome, \' \', sobrenome) LIKE ?
                      OR descricao_perfil LIKE ?)';
            $term = '%' . $search . '%';
            $params = [$term, $term, $term, $term];
        }

        $sql .= ' ORDER BY
                    CASE WHEN perfil = \'admin\' THEN 0
                         WHEN email LIKE \'%@exemplo.invalid\' THEN 2
                         ELSE 1
                    END,
                    data_cadastro DESC,
                    nome,
                    sobrenome';
        $stmt = Database::connect()->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /** Conta os perfis atualmente visíveis no diretório comunitário. */
    public static function communityMemberCount(): int
    {
        return (int) Database::connect()
            ->query('SELECT COUNT(*) FROM usuario WHERE visivel_comunidade = 1')
            ->fetchColumn();
    }

    /** Busca os dados completos de uma conta para operações autenticadas. */
    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id_usuario AS id, nome AS name, sobrenome AS last_name,
                    email, perfil AS role, data_cadastro AS registered_at,
                    foto_perfil AS profile_photo, banner_perfil AS banner_photo,
                    moldura_perfil AS profile_frame,
                    descricao_perfil AS description,
                    visivel_comunidade AS community_visible
             FROM usuario
             WHERE id_usuario = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /** Busca os campos públicos de um perfil sem expor endereço de e-mail ou senha. */
    public static function publicProfile(int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id_usuario AS id, nome AS name, sobrenome AS last_name,
                    perfil AS role, data_cadastro AS registered_at,
                    foto_perfil AS profile_photo, banner_perfil AS banner_photo,
                    moldura_perfil AS profile_frame,
                    descricao_perfil AS description,
                    CASE WHEN perfil <> \'admin\'
                               AND email LIKE \'%@exemplo.invalid\'
                         THEN 1 ELSE 0 END AS is_demo,
                    visivel_comunidade AS community_visible
             FROM usuario
             WHERE id_usuario = ?'
        );
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    /** Define se o solicitante pode editar ou excluir o perfil indicado. */
    public static function canManageProfile(int $actorId, int $targetId): bool
    {
        if ($actorId === $targetId) {
            return true;
        }

        $stmt = Database::connect()->prepare(
            'SELECT actor.perfil AS actor_role
             FROM usuario AS actor
             INNER JOIN usuario AS target
                ON target.id_usuario = ?
             WHERE actor.id_usuario = ?'
        );
        $stmt->execute([$targetId, $actorId]);
        $roles = $stmt->fetch();

        if (!$roles) {
            return false;
        }
        if ($roles['actor_role'] === 'admin') {
            return true;
        }

        return false;
    }

    /** Verifica se o e-mail está em uso, ignorando opcionalmente a própria conta. */
    public static function emailExists(string $email, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT 1 FROM usuario WHERE email = ?';
        $params = [$email];

        if ($ignoreId !== null) {
            $sql .= ' AND id_usuario <> ?';
            $params[] = $ignoreId;
        }

        $stmt = Database::connect()->prepare($sql);
        $stmt->execute($params);
        return (bool) $stmt->fetchColumn();
    }

    /** Busca os dados mínimos de autenticação associados ao e-mail. */
    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id_usuario AS id, nome AS name, email,
                    senha_hash AS password_hash
             FROM usuario
             WHERE email = ?
             LIMIT 1'
        );
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    /** Cria uma conta com os dados já validados e a senha previamente protegida. */
    public static function create(array $data): int
    {
        $stmt = Database::connect()->prepare(
            'INSERT INTO usuario (nome, sobrenome, email, senha_hash)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['name'],
            $data['last_name'],
            $data['email'],
            $data['password_hash'],
        ]);
        return (int) Database::connect()->lastInsertId();
    }

    /** Atualiza dados de perfil e mantém imagens anteriores quando não há novo envio. */
    public static function update(int $id, array $data): bool
    {
        $stmt = Database::connect()->prepare(
            "UPDATE usuario
             SET nome = ?, sobrenome = ?, email = ?,
                 descricao_perfil = NULLIF(?, ''),
                 foto_perfil = COALESCE(?, foto_perfil),
                 banner_perfil = COALESCE(?, banner_perfil),
                 moldura_perfil = ?
             WHERE id_usuario = ?"
        );
        return $stmt->execute([
            $data['name'],
            $data['last_name'],
            $data['email'],
            $data['description'] ?? '',
            $data['profile_photo'] ?? null,
            $data['banner_photo'] ?? null,
            $data['profile_frame'] ?? 'classica',
            $id,
        ]);
    }

    /** Altera a opção de visibilidade do perfil no diretório da comunidade. */
    public static function updateCommunityVisibility(int $id, bool $visible): bool
    {
        $stmt = Database::connect()->prepare(
            'UPDATE usuario SET visivel_comunidade = ? WHERE id_usuario = ?'
        );

        return $stmt->execute([$visible ? 1 : 0, $id]);
    }

    /** Exclui a conta indicada; relacionamentos dependentes seguem as regras do schema. */
    public static function delete(int $id): bool
    {
        $stmt = Database::connect()->prepare('DELETE FROM usuario WHERE id_usuario = ?');
        return $stmt->execute([$id]) && $stmt->rowCount() > 0;
    }
}
