<?php

namespace App\Models;

class ForumComment
{
    public static function all(): array
    {
        return Database::connect()->query(
            'SELECT forum_comments.body, forum_comments.created_at, users.name, users.last_name
             FROM forum_comments
             INNER JOIN users ON users.id = forum_comments.user_id
             ORDER BY forum_comments.created_at DESC, forum_comments.id DESC'
        )->fetchAll();
    }

    public static function create(int $userId, string $body): void
    {
        $stmt = Database::connect()->prepare(
            'INSERT INTO forum_comments (user_id, body) VALUES (?, ?)'
        );
        $stmt->execute([$userId, $body]);
    }
}
