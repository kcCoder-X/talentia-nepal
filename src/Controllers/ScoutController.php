<?php
declare(strict_types=1);

namespace Talentia\Controllers;

use Talentia\Auth;
use Talentia\Csrf;
use Talentia\Database;
use Talentia\Models\Message;
use Talentia\Models\User;
use Talentia\Validator;

final class ScoutController
{
    public function browse(): void
    {
        $sportId = isset($_GET['sport']) ? (int)$_GET['sport'] : 0;
        $location = trim((string)($_GET['location'] ?? ''));
        $minAge = isset($_GET['min_age']) ? (int)$_GET['min_age'] : 0;
        $maxAge = isset($_GET['max_age']) ? (int)$_GET['max_age'] : 0;

        $sql = "SELECT u.id, u.name, p.location, p.dob, p.avatar_path, s.id AS sport_id, s.name AS sport
                FROM users u
                JOIN profiles p ON p.user_id = u.id
                LEFT JOIN sports s ON s.id = p.sport_id
                WHERE u.role = 'athlete' AND u.is_banned = 0";
        $args = [];
        if ($sportId)      { $sql .= ' AND p.sport_id = ?';       $args[] = $sportId; }
        if ($location)     { $sql .= ' AND p.location LIKE ?';    $args[] = '%' . $location . '%'; }
        if ($minAge > 0)   { $sql .= ' AND p.dob IS NOT NULL AND TIMESTAMPDIFF(YEAR, p.dob, CURDATE()) >= ?'; $args[] = $minAge; }
        if ($maxAge > 0)   { $sql .= ' AND p.dob IS NOT NULL AND TIMESTAMPDIFF(YEAR, p.dob, CURDATE()) <= ?'; $args[] = $maxAge; }
        $sql .= ' ORDER BY u.created_at DESC LIMIT 60';

        $athletes = Database::all($sql, $args);
        $sports   = Database::all('SELECT id, name FROM sports ORDER BY name');

        view('scout/browse', [
            'title' => 'Scout athletes',
            'athletes' => $athletes,
            'sports' => $sports,
            'filters' => compact('sportId','location','minAge','maxAge'),
        ]);
    }

    public function showContact(string $id): void
    {
        Auth::requireLogin();
        $target = User::findById((int)$id);
        if (!$target) { http_response_code(404); view('errors/404', ['title'=>'Not found']); return; }
        view('scout/contact', ['title' => 'Contact ' . $target['name'], 'target' => $target, 'errors' => Validator::errors()]);
    }

    public function send(string $id): void
    {
        Auth::requireLogin();
        Csrf::verify();
        $v = (new Validator($_POST))->required('body','Message')->max('body', 2000, 'Message');
        if (!$v->ok()) { $v->stash(); redirect('/scout/contact/' . (int)$id); }
        Message::send((int)Auth::id(), (int)$id, $v->data['body']);
        flash('success', 'Message sent.');
        redirect('/profile/' . (int)$id);
    }
}
