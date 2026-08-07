<?php
declare(strict_types=1);

namespace Talentia\Controllers;

use Talentia\Auth;
use Talentia\Csrf;
use Talentia\Models\User;
use Talentia\Models\Watchlist;

final class WatchlistController
{
    private function requireScout(): void
    {
        Auth::requireLogin();
        if (!Auth::isScout()) { http_response_code(403); exit('Only scouts can manage a watchlist.'); }
    }

    public function index(): void
    {
        $this->requireScout();
        $status = $_GET['status'] ?? null;
        $allowed = ['saved','under_review','contacted','rejected'];
        if ($status && !in_array($status, $allowed, true)) $status = null;
        $items = Watchlist::listForScout((int)Auth::id(), $status);
        view('watchlist/index', [
            'title' => 'Watchlist',
            'items' => $items,
            'status' => $status,
        ]);
    }

    public function toggle(string $id): void
    {
        $this->requireScout();
        Csrf::verify();
        $playerId = (int)$id;
        $target = User::findById($playerId);
        if (!$target || ($target['role'] ?? '') !== 'athlete') { http_response_code(404); exit; }
        $saved = Watchlist::toggle((int)Auth::id(), $playerId);
        flash('success', $saved ? 'Player added to your watchlist.' : 'Player removed from watchlist.');
        redirect($_SERVER['HTTP_REFERER'] ?? ('/profile/' . $playerId));
    }

    public function updateStatus(string $id): void
    {
        $this->requireScout();
        Csrf::verify();
        $status = (string)($_POST['status'] ?? 'saved');
        Watchlist::setStatus((int)Auth::id(), (int)$id, $status);
        flash('success', 'Watchlist status updated.');
        redirect('/watchlist');
    }
}
