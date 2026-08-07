<?php
declare(strict_types=1);

namespace Talentia\Models;

use Talentia\Database;

final class Report
{
    public static function create(int $scoutId, int $playerId, ?int $videoId, array $payload, string $recommendation, string $potential): int
    {
        return Database::insert(
            'INSERT INTO scout_reports (scout_id, player_id, video_id, payload, recommendation, potential)
             VALUES (?, ?, ?, ?, ?, ?)',
            [$scoutId, $playerId, $videoId, json_encode($payload, JSON_UNESCAPED_UNICODE), $recommendation, $potential]
        );
    }

    public static function find(int $id): ?array
    {
        $row = Database::one(
            'SELECT r.*, u.name AS player_name, s.name AS scout_name
             FROM scout_reports r
             JOIN users u ON u.id = r.player_id
             JOIN users s ON s.id = r.scout_id
             WHERE r.id = ?',
            [$id]
        );
        if ($row && isset($row['payload'])) $row['payload'] = json_decode($row['payload'], true) ?? [];
        return $row ?: null;
    }

    public static function listForScout(int $scoutId, int $limit = 50): array
    {
        return Database::all(
            'SELECT r.id, r.player_id, r.recommendation, r.potential, r.reviewed_at, r.created_at, r.pdf_path,
                    u.name AS player_name
             FROM scout_reports r JOIN users u ON u.id = r.player_id
             WHERE r.scout_id = ? ORDER BY r.created_at DESC LIMIT ' . (int)$limit,
            [$scoutId]
        );
    }

    public static function setPdfPath(int $id, string $path): void
    {
        Database::query('UPDATE scout_reports SET pdf_path = ? WHERE id = ?', [$path, $id]);
    }

    public static function newCount(int $scoutId): int
    {
        $r = Database::one('SELECT COUNT(*) c FROM scout_reports WHERE scout_id = ? AND reviewed_at IS NULL', [$scoutId]);
        return (int)($r['c'] ?? 0);
    }

    public static function markReviewed(int $id, int $scoutId): void
    {
        Database::query('UPDATE scout_reports SET reviewed_at = NOW() WHERE id = ? AND scout_id = ?', [$id, $scoutId]);
    }

    public static function delete(int $id): void
    {
        Database::query('DELETE FROM scout_reports WHERE id = ?', [$id]);
    }
}
