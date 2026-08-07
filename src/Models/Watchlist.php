<?php
declare(strict_types=1);

namespace Talentia\Models;

use Talentia\Database;

final class Watchlist
{
    public static function toggle(int $scoutId, int $playerId): bool
    {
        if ($scoutId === $playerId) return false;
        $exists = Database::one('SELECT 1 FROM watchlist WHERE scout_id = ? AND player_id = ?', [$scoutId, $playerId]);
        if ($exists) {
            Database::query('DELETE FROM watchlist WHERE scout_id = ? AND player_id = ?', [$scoutId, $playerId]);
            return false;
        }
        Database::query('INSERT IGNORE INTO watchlist (scout_id, player_id) VALUES (?, ?)', [$scoutId, $playerId]);
        return true;
    }

    public static function setStatus(int $scoutId, int $playerId, string $status): void
    {
        $allowed = ['saved','under_review','contacted','rejected'];
        if (!in_array($status, $allowed, true)) return;
        Database::query('UPDATE watchlist SET status = ? WHERE scout_id = ? AND player_id = ?', [$status, $scoutId, $playerId]);
    }

    public static function isSaved(int $scoutId, int $playerId): bool
    {
        return Database::one('SELECT 1 FROM watchlist WHERE scout_id = ? AND player_id = ?', [$scoutId, $playerId]) !== null;
    }

    public static function listForScout(int $scoutId, ?string $status = null): array
    {
        $sql = "SELECT w.player_id AS id, w.status, w.created_at AS saved_at, u.name, p.location, p.avatar_path, s.name AS sport
                FROM watchlist w
                JOIN users u   ON u.id = w.player_id
                LEFT JOIN profiles p ON p.user_id = u.id
                LEFT JOIN sports s   ON s.id = p.sport_id
                WHERE w.scout_id = ?";
        $args = [$scoutId];
        if ($status) { $sql .= ' AND w.status = ?'; $args[] = $status; }
        $sql .= ' ORDER BY w.created_at DESC LIMIT 200';
        return Database::all($sql, $args);
    }

    public static function countForScout(int $scoutId, ?string $status = null): int
    {
        if ($status) {
            $r = Database::one('SELECT COUNT(*) c FROM watchlist WHERE scout_id = ? AND status = ?', [$scoutId, $status]);
        } else {
            $r = Database::one('SELECT COUNT(*) c FROM watchlist WHERE scout_id = ?', [$scoutId]);
        }
        return (int)($r['c'] ?? 0);
    }
}
