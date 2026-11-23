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
                        email, cpf, data_nascimento AS birth_date
                 FROM usuario
                 ORDER BY nome'
            )
            ->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id_usuario AS id, nome AS name, sobrenome AS last_name,
                    email, cpf, data_nascimento AS birth_date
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

    public static function cpfExists(string $cpf, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT 1 FROM usuario WHERE cpf = ?';
        $params = [$cpf];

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
            'INSERT INTO usuario (nome, sobrenome, email, cpf, data_nascimento, senha_hash)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['name'],
            $data['last_name'],
            $data['email'],
            $data['cpf'],
            $data['birth_date'],
            $data['password_hash'],
        ]);
        return (int) Database::connect()->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $stmt = Database::connect()->prepare(
            'UPDATE usuario
             SET nome = ?, sobrenome = ?, email = ?, cpf = ?, data_nascimento = ?
             WHERE id_usuario = ?'
        );
        return $stmt->execute([
            $data['name'],
            $data['last_name'],
            $data['email'],
            $data['cpf'],
            $data['birth_date'],
            $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $stmt = Database::connect()->prepare('DELETE FROM usuario WHERE id_usuario = ?');
        return $stmt->execute([$id]) && $stmt->rowCount() > 0;
    }
}
