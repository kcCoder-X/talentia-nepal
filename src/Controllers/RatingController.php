<?php
declare(strict_types=1);

namespace Talentia\Controllers;

use Talentia\Auth;
use Talentia\Csrf;
use Talentia\Models\Rating;

final class RatingController
{
    public function rate(string $id): void
    {
        Auth::requireLogin();
        Csrf::verify();
        $stars = (int)($_POST['stars'] ?? 0);
        if ($stars >= 1 && $stars <= 5 && (int)$id !== (int)Auth::id()) {
            Rating::rate((int)Auth::id(), (int)$id, $stars);
            flash('success', 'Thanks for rating!');
        }
        redirect('/profile/' . (int)$id);
    }
}
