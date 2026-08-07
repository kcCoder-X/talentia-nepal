<?php
declare(strict_types=1);

namespace Talentia\Controllers;

use Talentia\Auth;
use Talentia\Database;
use Talentia\Models\Message;
use Talentia\Models\ProfileView;
use Talentia\Models\Report;
use Talentia\Models\User;
use Talentia\Models\Video;
use Talentia\Models\Watchlist;

final class HomeController
{
    public function feed(): void
    {
        // Route to role-specific dashboard when logged in
        if (Auth::check()) {
            $role = $_SESSION['user']['role'] ?? '';
            if ($role === 'scout') { $this->scoutDashboard(); return; }
            if ($role === 'athlete') { $this->playerDashboard(); return; }
        }
        // Guest landing page
        $latest    = Video::latest(12);
        $trending  = Video::trending(8);
        $recommend = Database::all(
            "SELECT u.id, u.name, p.location, p.avatar_path, s.name AS sport
             FROM users u
             JOIN profiles p ON p.user_id = u.id
             LEFT JOIN sports s ON s.id = p.sport_id
             WHERE u.role = 'athlete' AND u.is_banned = 0
             ORDER BY u.created_at DESC LIMIT 6"
        );
        view('home/feed', [
            'title' => 'Talentia — Scout Nepal\'s next champions',
            'latest' => $latest,
            'trending' => $trending,
            'recommend' => $recommend,
        ]);
    }

    private function playerDashboard(): void
    {
        $uid = (int)Auth::id();
        $user = Auth::user();
        $stats = [
            'profile_views'    => ProfileView::count($uid),
            'scout_visits'     => ProfileView::scoutCount($uid),
            'videos_uploaded'  => (int)(Database::one('SELECT COUNT(*) c FROM videos WHERE user_id = ?', [$uid])['c'] ?? 0),
            'followers'        => User::followerCount($uid),
            'unread'           => Message::unreadCount($uid),
        ];
        $trending = Video::trending(8);
        $latest   = Video::latest(12);
        $scouts   = Database::all(
            "SELECT u.id, u.name, p.location, p.avatar_path
             FROM users u
             LEFT JOIN profiles p ON p.user_id = u.id
             WHERE u.role = 'scout' AND u.is_banned = 0
             ORDER BY u.created_at DESC LIMIT 6"
        );
        view('home/player_dashboard', [
            'title' => 'Welcome back, ' . $user['name'],
            'user' => $user,
            'stats' => $stats,
            'trending' => $trending,
            'latest' => $latest,
            'scouts' => $scouts,
        ]);
    }

    private function scoutDashboard(): void
    {
        $uid = (int)Auth::id();
        $user = Auth::user();
        $stats = [
            'recommended'    => (int)(Database::one("SELECT COUNT(*) c FROM users WHERE role = 'athlete' AND is_banned = 0")['c'] ?? 0),
            'under_review'   => Watchlist::countForScout($uid, 'under_review'),
            'saved'          => Watchlist::countForScout($uid),
            'new_reports'    => Report::newCount($uid),
            'unread'         => Message::unreadCount($uid),
        ];
        $trending  = Video::trending(8);
        $latest    = Video::latest(12);
        $athletes  = Database::all(
            "SELECT u.id, u.name, p.location, p.avatar_path, s.name AS sport
             FROM users u
             JOIN profiles p ON p.user_id = u.id
             LEFT JOIN sports s ON s.id = p.sport_id
             WHERE u.role = 'athlete' AND u.is_banned = 0
             ORDER BY u.created_at DESC LIMIT 6"
        );
        $recentSaved = Watchlist::listForScout($uid);
        view('home/scout_dashboard', [
            'title' => 'Welcome back, ' . $user['name'],
            'user' => $user,
            'stats' => $stats,
            'trending' => $trending,
            'latest' => $latest,
            'athletes' => $athletes,
            'recentSaved' => array_slice($recentSaved, 0, 6),
        ]);
    }

    public function trending(): void
    {
        view('home/feed', [
            'title' => 'Trending',
            'latest' => Video::trending(48),
            'trending' => [],
            'recommend' => [],
            'heading' => 'Trending this week',
        ]);
    }
}
