<?php

namespace App\Models;

// Database pertence ao mesmo namespace App\Models.

class User
{
    public static function all(): array
    {
        return Database::connect()
            ->query('SELECT id, name, last_name, email, cpf, birth_date FROM users ORDER BY name')
            ->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id, name, last_name, email, cpf, birth_date FROM users WHERE id = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function emailExists(string $email, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT 1 FROM users WHERE email = ?';
        $params = [$email];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> ?';
            $params[] = $ignoreId;
        }

        $stmt = Database::connect()->prepare($sql);
        $stmt->execute($params);
        return (bool) $stmt->fetchColumn();
    }

    public static function cpfExists(string $cpf, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT 1 FROM users WHERE cpf = ?';
        $params = [$cpf];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> ?';
            $params[] = $ignoreId;
        }

        $stmt = Database::connect()->prepare($sql);
        $stmt->execute($params);
        return (bool) $stmt->fetchColumn();
    }

    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id, name, email, password_hash FROM users WHERE email = ? LIMIT 1'
        );
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::connect()->prepare(
            'INSERT INTO users (name, last_name, email, cpf, birth_date, password_hash) VALUES (?, ?, ?, ?, ?, ?)'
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
            'UPDATE users
             SET name = ?, last_name = ?, email = ?, cpf = ?, birth_date = ?
             WHERE id = ?'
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
        $stmt = Database::connect()->prepare('DELETE FROM users WHERE id = ?');
        return $stmt->execute([$id]) && $stmt->rowCount() > 0;
    }
}
