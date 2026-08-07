<?php
declare(strict_types=1);

namespace Talentia\Controllers\Admin;

use Talentia\Auth;
use Talentia\Csrf;
use Talentia\Database;
use Talentia\Models\Video;

final class VideosController
{
    public function index(): void
    {
        Auth::requireAdmin();
        $videos = Database::all(
            'SELECT v.id, v.title, v.created_at, v.views, u.name AS author
             FROM videos v JOIN users u ON u.id=v.user_id
             ORDER BY v.created_at DESC LIMIT 200'
        );
        view_admin('admin/videos', ['title'=>'Videos', 'videos'=>$videos]);
    }

    public function delete(string $id): void
    {
        Auth::requireAdmin();
        Csrf::verify();
        Video::delete((int)$id);
        redirect('/admin/videos');
    }
}
