<?php
declare(strict_types=1);

namespace Talentia\Controllers;


use Talentia\Auth;
use Talentia\Csrf;
use Talentia\Database;
use Talentia\Models\ProfileView;
use Talentia\Models\Rating;
use Talentia\Models\User;
use Talentia\Models\Video;
use Talentia\Models\Watchlist;
use Talentia\Uploader;
use Talentia\Validator;

final class ProfileController
{
    public function show(string $id): void
    {
        $userId = (int)$id;
        $user = User::findById($userId);
        if (!$user) {
            http_response_code(404);
            view('errors/404', ['title' => 'Not found']);
            return;
        }
        // Track unique profile view (any logged-in viewer who isn't the owner)
        if (Auth::check()) ProfileView::record($userId, (int)Auth::id());

        $videos    = Video::byUser($userId, 24);
        $followers = User::followerCount($userId);
        $following = User::followingCount($userId);
        $isFollowing = Auth::check() ? User::isFollowedBy($userId, (int)Auth::id()) : false;
        $rating = Rating::summary($userId, Auth::check() ? (int)Auth::id() : null);
        $onWatchlist = (Auth::check() && Auth::isScout()) ? Watchlist::isSaved((int)Auth::id(), $userId) : false;
        $profileViews = ProfileView::count($userId);
        $scoutVisits  = ProfileView::scoutCount($userId);

        $followers = User::followerCount($userId);
        $following = User::followingCount($userId);
        $isFollowing = Auth::check() ? User::isFollowedBy($userId, (int)Auth::id()) : false;
        $rating = Rating::summary($userId, Auth::check() ? (int)Auth::id() : null);

        view('profile/show', [
            'title'        => $user['name'],
            'profileUser'  => $user,
            'videos'       => $videos,
            'followers'    => $followers,
            'following'    => $following,
            'isFollowing'  => $isFollowing,
            'rating'       => $rating,
            'onWatchlist'  => $onWatchlist,
            'profileViews' => $profileViews,
            'scoutVisits'  => $scoutVisits,
        ]);
    }


    public function edit(): void
    {
        Auth::requireLogin();
        $user   = User::findById((int)Auth::id());
        $sports = Database::all('SELECT id, name FROM sports ORDER BY name');
        view('profile/edit', [
            'title' => 'Edit profile',
            'profileUser' => $user,
            'sports' => $sports,
            'errors' => Validator::errors(),
        ]);
    }

    public function update(): void
    {
        Auth::requireLogin();
        Csrf::verify();
        $uid = (int)Auth::id();

        $v = (new Validator($_POST))
            ->required('name','Name')->max('name', 120, 'Name')
            ->max('location', 120, 'Location')
            ->max('bio', 2000, 'Bio')
            ->max('phone', 40, 'Phone')
            ->max('achievements', 4000, 'Achievements');
        if (!$v->ok()) { $v->stash(); redirect('/me/edit'); }

        Database::query('UPDATE users SET name = ? WHERE id = ?', [$v->data['name'], $uid]);

        $fields = [
            'bio'          => trim((string)($_POST['bio'] ?? '')) ?: null,
            'location'     => trim((string)($_POST['location'] ?? '')) ?: null,
            'dob'          => trim((string)($_POST['dob'] ?? '')) ?: null,
            'sport_id'     => !empty($_POST['sport_id']) ? (int)$_POST['sport_id'] : null,
            'phone'        => trim((string)($_POST['phone'] ?? '')) ?: null,
            'achievements' => trim((string)($_POST['achievements'] ?? '')) ?: null,
        ];

        try {
            if (!empty($_FILES['avatar']['name'])) {
                $img = Uploader::image($_FILES['avatar'], 'avatars');
                $fields['avatar_path'] = $img['public'];
            }
            if (!empty($_FILES['cover']['name'])) {
                $img = Uploader::image($_FILES['cover'], 'covers');
                $fields['cover_path'] = $img['public'];
            }
        } catch (\RuntimeException $ex) {
            flash('error', $ex->getMessage());
            redirect('/me/edit');
        }

        User::updateProfile($uid, $fields);
        $_SESSION['user']['name'] = $v->data['name'];
        flash('success', 'Profile updated.');
        redirect('/profile/' . $uid);
    }

    public function scoutActivity(): void
    {
        Auth::requireLogin();
        $uid = (int)Auth::id();
        $visits = \Talentia\Database::all(
            "SELECT u.id, u.name, p.avatar_path, pv.created_at AS visited_at
             FROM profile_views pv
             JOIN users u ON u.id = pv.viewer_id
             LEFT JOIN profiles p ON p.user_id = u.id
             WHERE pv.profile_user_id = ? AND u.role = 'scout'
             ORDER BY pv.created_at DESC LIMIT 30",
            [$uid]
        );
        $watchers = \Talentia\Database::all(
            "SELECT u.id, u.name, p.avatar_path, w.status
             FROM watchlist w
             JOIN users u ON u.id = w.scout_id
             LEFT JOIN profiles p ON p.user_id = u.id
             WHERE w.player_id = ? ORDER BY w.created_at DESC LIMIT 30",
            [$uid]
        );
        view('profile/scout_activity', [
            'title' => 'Scout activity',
            'visits' => $visits,
            'watchers' => $watchers,
        ]);
    }
}

