<?php

namespace App\Models;

// Database pertence ao mesmo namespace App\Models.

class User
{
    public static function all(): array
    {
        return Database::connect()
            ->query(
                'SELECT id_usuario AS id, nome AS name, sobrenome AS last_name,
                        email
                 FROM usuario
                 ORDER BY nome'
            )
            ->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id_usuario AS id, nome AS name, sobrenome AS last_name,
                    email, perfil AS role, data_cadastro AS registered_at,
                    foto_perfil AS profile_photo, banner_perfil AS banner_photo
             FROM usuario
             WHERE id_usuario = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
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
            'UPDATE usuario
             SET nome = ?, sobrenome = ?, email = ?,
                 foto_perfil = COALESCE(?, foto_perfil),
                 banner_perfil = COALESCE(?, banner_perfil)
             WHERE id_usuario = ?'
        );
        return $stmt->execute([
            $data['name'],
            $data['last_name'],
            $data['email'],
            $data['profile_photo'] ?? null,
            $data['banner_photo'] ?? null,
            $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $stmt = Database::connect()->prepare('DELETE FROM usuario WHERE id_usuario = ?');
        return $stmt->execute([$id]) && $stmt->rowCount() > 0;
    }
}
