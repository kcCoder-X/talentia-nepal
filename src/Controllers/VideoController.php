<?php
declare(strict_types=1);

namespace Talentia\Controllers;

use Talentia\Auth;
use Talentia\Csrf;
use Talentia\Database;
use Talentia\Models\Comment;
use Talentia\Models\Like;
use Talentia\Models\Video;
use Talentia\Uploader;
use Talentia\Validator;

final class VideoController
{
    private function blockScouts(): void
    {
        if (Auth::isScout()) {
            http_response_code(403);
            flash('error', 'Scouts cannot upload videos. Only athletes can showcase highlights.');
            redirect('/');
        }
    }

    public function showUpload(): void
    {
        Auth::requireLogin();
        $this->blockScouts();
        view('video/upload', ['title' => 'Upload video', 'errors' => Validator::errors()]);
    }

    public function upload(): void
    {
        Auth::requireLogin();
        $this->blockScouts();
        Csrf::verify();

        $v = (new Validator($_POST))
            ->required('title','Title')->max('title', 180, 'Title')
            ->max('description', 4000, 'Description');
        if (!$v->ok()) { $v->stash(); redirect('/upload'); }

        if (empty($_FILES['video']['name'])) {
            $_SESSION['__errors'] = ['video' => 'Please choose an MP4 file.'];
            $_SESSION['__old']    = $_POST;
            redirect('/upload');
        }

        try {
            $up = Uploader::video($_FILES['video']);
        } catch (\RuntimeException $ex) {
            $_SESSION['__errors'] = ['video' => $ex->getMessage()];
            $_SESSION['__old']    = $_POST;
            redirect('/upload');
        }

        $thumb = Uploader::thumbnail($up['path']);
        $id = Video::create(
            (int)Auth::id(),
            $v->data['title'],
            (string)($_POST['description'] ?? ''),
            $up['public'],
            $thumb,
            $up['size']
        );
        flash('success', 'Video uploaded!');
        redirect('/video/' . $id);
    }

    public function show(string $id): void
    {
        $vid = Video::find((int)$id);
        if (!$vid) {
            http_response_code(404);
            view('errors/404', ['title' => 'Not found']);
            return;
        }
        // Unique views: only count once per logged-in user; uploaders' own views don't count.
        if (Auth::check() && (int)Auth::id() !== (int)$vid['user_id']) {
            $inserted = \Talentia\Database::query(
                'INSERT IGNORE INTO video_views (user_id, video_id) VALUES (?, ?)',
                [(int)Auth::id(), (int)$id]
            );
            if ($inserted && $inserted->rowCount() > 0) {
                Video::incrementViews((int)$id);
            }
        }
        $comments = Comment::forVideo((int)$id);
        $likes    = Like::count((int)$id);
        $liked    = Auth::check() ? Like::liked((int)Auth::id(), (int)$id) : false;

        view('video/show', [
            'title' => $vid['title'],
            'video' => $vid,
            'comments' => $comments,
            'likes' => $likes,
            'liked' => $liked,
        ]);
    }

    public function toggleLike(string $id): void
    {
        Auth::requireLogin();
        Csrf::verify();
        Like::toggle((int)Auth::id(), (int)$id);
        redirect('/video/' . (int)$id);
    }

    public function comment(string $id): void
    {
        Auth::requireLogin();
        Csrf::verify();
        $body = trim((string)($_POST['body'] ?? ''));
        if ($body !== '' && mb_strlen($body) <= 1000) {
            Comment::add((int)$id, (int)Auth::id(), $body);
        }
        redirect('/video/' . (int)$id . '#comments');
    }

    public function delete(string $id): void
    {
        Auth::requireLogin();
        Csrf::verify();
        $vid = Video::find((int)$id);
        if (!$vid) { redirect('/'); }
        if ((int)$vid['user_id'] !== (int)Auth::id() && !Auth::isAdmin()) {
            http_response_code(403); exit('Forbidden');
        }
        Video::delete((int)$id);
        flash('success', 'Video deleted.');
        redirect('/profile/' . (int)$vid['user_id']);
    }

}
