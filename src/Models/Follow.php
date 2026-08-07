<?php
declare(strict_types=1);

namespace Talentia\Models;

use Talentia\Database;

final class Follow
{
    public static function toggle(int $followerId, int $followeeId): bool
    {
        if ($followerId === $followeeId) return false;
        $exists = Database::one(
            'SELECT 1 FROM follows WHERE follower_id = ? AND followee_id = ?',
            [$followerId, $followeeId]
        );
        if ($exists) {
            Database::query('DELETE FROM follows WHERE follower_id = ? AND followee_id = ?', [$followerId, $followeeId]);
            return false;
        }
        Database::query(
            'INSERT IGNORE INTO follows (follower_id, followee_id) VALUES (?, ?)',
            [$followerId, $followeeId]
        );
        return true;
    }
}
