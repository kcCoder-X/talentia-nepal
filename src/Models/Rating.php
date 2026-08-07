<?php
declare(strict_types=1);

namespace Talentia\Models;

use Talentia\Database;

final class Rating
{
    public static function rate(int $rater, int $ratee, int $stars): void
    {
        if ($rater === $ratee) return;
        $stars = max(1, min(5, $stars));
        Database::query(
            'INSERT INTO ratings (rater_id, ratee_id, stars) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE stars = VALUES(stars)',
            [$rater, $ratee, $stars]
        );
    }

    /** @return array{avg:float,count:int,mine:int} */
    public static function summary(int $ratee, ?int $rater = null): array
    {
        $r = Database::one(
            'SELECT COALESCE(AVG(stars),0) AS avg, COUNT(*) AS cnt FROM ratings WHERE ratee_id = ?',
            [$ratee]
        );
        $mine = 0;
        if ($rater) {
            $m = Database::one('SELECT stars FROM ratings WHERE rater_id = ? AND ratee_id = ?', [$rater, $ratee]);
            $mine = $m ? (int)$m['stars'] : 0;
        }
        return [
            'avg'   => round((float)($r['avg'] ?? 0), 2),
            'count' => (int)($r['cnt'] ?? 0),
            'mine'  => $mine,
        ];
    }
}
