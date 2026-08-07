<?php
declare(strict_types=1);

namespace Talentia\Models;

use Talentia\Database;

final class Message
{
    public static function send(int $from, int $to, string $body): int
    {
        return Database::insert(
            'INSERT INTO messages (from_user, to_user, body) VALUES (?, ?, ?)',
            [$from, $to, $body]
        );
    }

    /** Conversation partners for a user, with last message + unread count. */
    public static function inbox(int $userId): array
    {
        return Database::all(
            "SELECT u.id, u.name, u.role, p.avatar_path,
                    (SELECT body       FROM messages m WHERE (m.from_user=u.id AND m.to_user=?) OR (m.from_user=? AND m.to_user=u.id) ORDER BY m.created_at DESC LIMIT 1) AS last_body,
                    (SELECT created_at FROM messages m WHERE (m.from_user=u.id AND m.to_user=?) OR (m.from_user=? AND m.to_user=u.id) ORDER BY m.created_at DESC LIMIT 1) AS last_at,
                    (SELECT COUNT(*)   FROM messages m WHERE m.from_user=u.id AND m.to_user=? AND m.read_at IS NULL) AS unread
             FROM users u
             LEFT JOIN profiles p ON p.user_id = u.id
             WHERE u.id IN (
                SELECT CASE WHEN from_user=? THEN to_user ELSE from_user END
                FROM messages WHERE from_user=? OR to_user=?
             )
             ORDER BY last_at DESC",
            [$userId,$userId,$userId,$userId,$userId,$userId,$userId,$userId]
        );
    }

    public static function thread(int $a, int $b, int $sinceId = 0): array
    {
        return Database::all(
            'SELECT id, from_user, to_user, body, created_at, read_at
             FROM messages
             WHERE ((from_user=? AND to_user=?) OR (from_user=? AND to_user=?))
               AND id > ?
             ORDER BY id ASC',
            [$a,$b,$b,$a,$sinceId]
        );
    }

    public static function markRead(int $from, int $to): void
    {
        Database::query(
            'UPDATE messages SET read_at = NOW() WHERE from_user=? AND to_user=? AND read_at IS NULL',
            [$from, $to]
        );
    }

    public static function unreadCount(int $userId): int
    {
        $r = Database::one('SELECT COUNT(*) c FROM messages WHERE to_user=? AND read_at IS NULL', [$userId]);
        return (int)($r['c'] ?? 0);
    }
}
