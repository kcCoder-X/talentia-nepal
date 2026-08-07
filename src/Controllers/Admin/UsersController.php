<?php
declare(strict_types=1);

namespace Talentia\Controllers\Admin;

use Talentia\Auth;
use Talentia\Csrf;
use Talentia\Database;

final class UsersController
{
    public function index(): void
    {
        Auth::requireAdmin();
        $users = Database::all(
            'SELECT u.id, u.name, u.email, u.role, u.is_banned, u.created_at,
                    (SELECT COUNT(*) FROM videos v WHERE v.user_id=u.id) AS videos_count
             FROM users u ORDER BY u.created_at DESC LIMIT 200'
        );
        view_admin('admin/users', ['title'=>'Users', 'users'=>$users]);
    }

    public function ban(string $id): void
    {
        Auth::requireAdmin();
        Csrf::verify();
        Database::query('UPDATE users SET is_banned = 1 - is_banned WHERE id = ? AND role <> "admin"', [(int)$id]);
        redirect('/admin/users');
    }

    public function delete(string $id): void
    {
        Auth::requireAdmin();
        Csrf::verify();
        Database::query('DELETE FROM users WHERE id = ? AND role <> "admin"', [(int)$id]);
        redirect('/admin/users');
    }
}
