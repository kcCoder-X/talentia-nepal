<?php
declare(strict_types=1);

namespace Talentia\Models;

use Talentia\Database;

final class Like
{
    public static function toggle(int $userId, int $videoId): bool
    {
        $exists = Database::one('SELECT 1 FROM likes WHERE user_id = ? AND video_id = ?', [$userId, $videoId]);
        if ($exists) {
            Database::query('DELETE FROM likes WHERE user_id = ? AND video_id = ?', [$userId, $videoId]);
            return false;
        }
        Database::query('INSERT IGNORE INTO likes (user_id, video_id) VALUES (?, ?)', [$userId, $videoId]);
        return true;
    }

    public static function count(int $videoId): int
    {
        $r = Database::one('SELECT COUNT(*) c FROM likes WHERE video_id = ?', [$videoId]);
        return (int)($r['c'] ?? 0);
    }

    public static function liked(int $userId, int $videoId): bool
    {
        return Database::one('SELECT 1 FROM likes WHERE user_id = ? AND video_id = ?', [$userId, $videoId]) !== null;
    }
}
