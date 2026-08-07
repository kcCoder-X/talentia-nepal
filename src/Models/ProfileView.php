<?php
declare(strict_types=1);

namespace Talentia\Models;

use Talentia\Database;

final class ProfileView
{
    /** Record a unique view; no-op if viewer == owner or already recorded. */
    public static function record(int $profileUserId, ?int $viewerId): void
    {
        if (!$viewerId || $viewerId === $profileUserId) return;
        Database::query(
            'INSERT IGNORE INTO profile_views (profile_user_id, viewer_id) VALUES (?, ?)',
            [$profileUserId, $viewerId]
        );
    }

    public static function count(int $profileUserId): int
    {
        $r = Database::one('SELECT COUNT(*) c FROM profile_views WHERE profile_user_id = ?', [$profileUserId]);
        return (int)($r['c'] ?? 0);
    }

    /** Count distinct scouts who viewed this profile. */
    public static function scoutCount(int $profileUserId): int
    {
        $r = Database::one(
            "SELECT COUNT(*) c FROM profile_views pv
             JOIN users u ON u.id = pv.viewer_id
             WHERE pv.profile_user_id = ? AND u.role = 'scout'",
            [$profileUserId]
        );
        return (int)($r['c'] ?? 0);
    }
}
