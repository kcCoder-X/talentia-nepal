<?php
declare(strict_types=1);

namespace Talentia\Models;

use Talentia\Database;

final class User
{
    public static function findById(int $id): ?array
    {
        return Database::one(
            'SELECT u.*, p.bio, p.location, p.dob, p.sport_id, p.avatar_path, p.cover_path, p.phone, p.achievements, s.name AS sport_name
             FROM users u
             LEFT JOIN profiles p ON p.user_id = u.id
             LEFT JOIN sports   s ON s.id = p.sport_id
             WHERE u.id = ?',
            [$id]
        );
    }

    public static function findByEmail(string $email): ?array
    {
        return Database::one('SELECT * FROM users WHERE email = ? LIMIT 1', [strtolower($email)]);
    }

    public static function create(string $name, string $email, string $passwordHash, string $role): int
    {
        $id = Database::insert(
            'INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)',
            [$name, strtolower($email), $passwordHash, $role]
        );
        Database::query('INSERT INTO profiles (user_id) VALUES (?)', [$id]);
        return $id;
    }

    public static function updateProfile(int $userId, array $fields): void
    {
        $cols = ['bio','location','dob','sport_id','avatar_path','cover_path','phone','achievements'];
        $sets = []; $params = [];
        foreach ($cols as $c) {
            if (array_key_exists($c, $fields)) {
                $sets[] = "$c = ?";
                $params[] = $fields[$c];
            }
        }
        if (!$sets) return;
        $params[] = $userId;
        Database::query('UPDATE profiles SET ' . implode(', ', $sets) . ' WHERE user_id = ?', $params);
    }

    public static function isFollowedBy(int $followeeId, int $followerId): bool
    {
        $row = Database::one(
            'SELECT 1 FROM follows WHERE follower_id = ? AND followee_id = ?',
            [$followerId, $followeeId]
        );
        return $row !== null;
    }

    public static function followerCount(int $userId): int
    {
        $r = Database::one('SELECT COUNT(*) c FROM follows WHERE followee_id = ?', [$userId]);
        return (int)($r['c'] ?? 0);
    }

    public static function followingCount(int $userId): int
    {
        $r = Database::one('SELECT COUNT(*) c FROM follows WHERE follower_id = ?', [$userId]);
        return (int)($r['c'] ?? 0);
    }
}
