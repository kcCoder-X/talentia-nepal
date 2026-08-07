<?php
declare(strict_types=1);

namespace Talentia\Models;

use Talentia\Database;

final class Video
{
    public static function create(int $userId, string $title, string $description, string $publicPath, ?string $thumbPath, int $size): int
    {
        return Database::insert(
            'INSERT INTO videos (user_id, title, description, file_path, thumb_path, size_bytes)
             VALUES (?, ?, ?, ?, ?, ?)',
            [$userId, $title, $description, $publicPath, $thumbPath, $size]
        );
    }

    public static function find(int $id): ?array
    {
        return Database::one(
            'SELECT v.*, u.name AS author_name, u.role AS author_role, p.avatar_path
             FROM videos v
             JOIN users u ON u.id = v.user_id
             LEFT JOIN profiles p ON p.user_id = u.id
             WHERE v.id = ?',
            [$id]
        );
    }

    public static function delete(int $id): void
    {
        $v = Database::one('SELECT file_path, thumb_path FROM videos WHERE id = ?', [$id]);
        if ($v) {
            $base = rtrim((string)config('uploads.dir'), '/');
            $pub  = rtrim((string)config('uploads.public_path'), '/');
            foreach (['file_path','thumb_path'] as $k) {
                if (!empty($v[$k]) && str_starts_with($v[$k], $pub . '/')) {
                    $abs = $base . substr($v[$k], strlen($pub));
                    if (is_file($abs)) @unlink($abs);
                }
            }
        }
        Database::query('DELETE FROM videos WHERE id = ?', [$id]);
    }

    public static function latest(int $limit = 24): array
    {
        return Database::all(
            'SELECT v.id, v.title, v.thumb_path, v.created_at, v.views,
                    u.id AS user_id, u.name AS author_name,
                    (SELECT COUNT(*) FROM likes l WHERE l.video_id = v.id) AS likes
             FROM videos v JOIN users u ON u.id = v.user_id
             ORDER BY v.created_at DESC LIMIT ' . (int)$limit
        );
    }

    public static function trending(int $limit = 24): array
    {
        return Database::all(
            'SELECT v.id, v.title, v.thumb_path, v.created_at, v.views,
                    u.id AS user_id, u.name AS author_name,
                    (SELECT COUNT(*) FROM likes l WHERE l.video_id = v.id AND l.created_at > (NOW() - INTERVAL 7 DAY)) AS likes
             FROM videos v JOIN users u ON u.id = v.user_id
             WHERE v.created_at > (NOW() - INTERVAL 30 DAY)
             ORDER BY likes DESC, v.views DESC
             LIMIT ' . (int)$limit
        );
    }

    public static function byUser(int $userId, int $limit = 24): array
    {
        return Database::all(
            'SELECT id, title, thumb_path, created_at, views FROM videos
             WHERE user_id = ? ORDER BY created_at DESC LIMIT ' . (int)$limit,
            [$userId]
        );
    }

    public static function incrementViews(int $id): void
    {
        Database::query('UPDATE videos SET views = views + 1 WHERE id = ?', [$id]);
    }

    public static function search(string $q, int $limit = 24): array
    {
        $like = '%' . $q . '%';
        return Database::all(
            'SELECT v.id, v.title, v.thumb_path, v.created_at, v.views, u.name AS author_name
             FROM videos v JOIN users u ON u.id = v.user_id
             WHERE v.title LIKE ? OR v.description LIKE ?
             ORDER BY v.created_at DESC LIMIT ' . (int)$limit,
            [$like, $like]
        );
    }
}
