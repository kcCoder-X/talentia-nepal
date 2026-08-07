<?php
declare(strict_types=1);

namespace Talentia\Controllers;

use Talentia\Database;
use Talentia\Models\Video;

final class SearchController
{
    public function index(): void
    {
        $q = trim((string)($_GET['q'] ?? ''));
        $athletes = $sports = $videos = [];
        if ($q !== '') {
            $like = '%' . $q . '%';
            $athletes = Database::all(
                "SELECT u.id, u.name, p.location, p.avatar_path, s.name AS sport
                 FROM users u
                 LEFT JOIN profiles p ON p.user_id = u.id
                 LEFT JOIN sports s ON s.id = p.sport_id
                 WHERE u.role IN ('athlete','scout') AND u.is_banned = 0
                   AND (u.name LIKE ? OR p.location LIKE ?)
                 LIMIT 24",
                [$like, $like]
            );
            $sports = Database::all('SELECT id, name, slug FROM sports WHERE name LIKE ? LIMIT 10', [$like]);
            $videos = Video::search($q, 24);
        }
        view('search/results', [
            'title' => $q !== '' ? "Search: $q" : 'Search',
            'q' => $q,
            'athletes' => $athletes,
            'sports' => $sports,
            'videos' => $videos,
        ]);
    }
}
