<?php
declare(strict_types=1);

namespace Talentia\Controllers\Admin;

use Talentia\Auth;
use Talentia\Database;

final class DashboardController
{
    public function index(): void
    {
        Auth::requireAdmin();
        $stats = [
            'users'    => (int)(Database::one('SELECT COUNT(*) c FROM users')['c'] ?? 0),
            'athletes' => (int)(Database::one("SELECT COUNT(*) c FROM users WHERE role='athlete'")['c'] ?? 0),
            'scouts'   => (int)(Database::one("SELECT COUNT(*) c FROM users WHERE role='scout'")['c'] ?? 0),
            'videos'   => (int)(Database::one('SELECT COUNT(*) c FROM videos')['c'] ?? 0),
            'likes'    => (int)(Database::one('SELECT COUNT(*) c FROM likes')['c'] ?? 0),
            'comments' => (int)(Database::one('SELECT COUNT(*) c FROM comments')['c'] ?? 0),
        ];
        $signups = Database::all(
            'SELECT DATE(created_at) d, COUNT(*) c FROM users
             WHERE created_at > (NOW() - INTERVAL 14 DAY)
             GROUP BY DATE(created_at) ORDER BY d ASC'
        );
        view_admin('admin/dashboard', ['title'=>'Admin', 'stats'=>$stats, 'signups'=>$signups]);
    }
}
