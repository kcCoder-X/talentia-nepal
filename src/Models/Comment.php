<?php
declare(strict_types=1);

namespace Talentia\Models;

use Talentia\Database;

final class Comment
{
    public static function add(int $videoId, int $userId, string $body): int
    {
        return Database::insert(
            'INSERT INTO comments (video_id, user_id, body) VALUES (?, ?, ?)',
            [$videoId, $userId, $body]
        );
    }

    public static function forVideo(int $videoId): array
    {
        return Database::all(
            'SELECT c.id, c.body, c.created_at, u.id AS user_id, u.name, p.avatar_path
             FROM comments c
             JOIN users u ON u.id = c.user_id
             LEFT JOIN profiles p ON p.user_id = u.id
             WHERE c.video_id = ?
             ORDER BY c.created_at DESC',
            [$videoId]
        );
    }
}
