<?php
declare(strict_types=1);

namespace Talentia\Controllers;

use Talentia\Auth;
use Talentia\Csrf;
use Talentia\Models\Follow;

final class SocialController
{
    public function toggle(string $id): void
    {
        Auth::requireLogin();
        Csrf::verify();
        Follow::toggle((int)Auth::id(), (int)$id);
        redirect('/profile/' . (int)$id);
    }
}
