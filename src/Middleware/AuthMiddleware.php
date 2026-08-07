<?php
declare(strict_types=1);

namespace Talentia\Middleware;

use Talentia\Auth;

final class AuthMiddleware
{
    public static function handle(): void { Auth::requireLogin(); }
}
