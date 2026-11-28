<?php

namespace App\Models;

// Database pertence ao mesmo namespace App\Models.

class User
{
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

    public static function communityMemberCount(): int
    {
        return (int) Database::connect()
            ->query('SELECT COUNT(*) FROM usuario WHERE visivel_comunidade = 1')
            ->fetchColumn();
    }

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

        return $roles['actor_role'] === 'moderador';
    }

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

    public static function updateCommunityVisibility(int $id, bool $visible): bool
    {
        $stmt = Database::connect()->prepare(
            'UPDATE usuario SET visivel_comunidade = ? WHERE id_usuario = ?'
        );

        return $stmt->execute([$visible ? 1 : 0, $id]);
    }

    public static function delete(int $id): bool
    {
        $stmt = Database::connect()->prepare('DELETE FROM usuario WHERE id_usuario = ?');
        return $stmt->execute([$id]) && $stmt->rowCount() > 0;
    }
}
