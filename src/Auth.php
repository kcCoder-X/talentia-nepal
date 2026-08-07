<?php
declare(strict_types=1);

namespace Talentia;

final class Auth
{
    public static function check(): bool { return isset($_SESSION['user']); }

    public static function user(): ?array { return $_SESSION['user'] ?? null; }

    public static function id(): ?int
    {
        return isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : null;
    }

    public static function isAdmin(): bool
    {
        return self::check() && ($_SESSION['user']['role'] ?? '') === 'admin';
    }

    public static function isScout(): bool
    {
        return self::check() && ($_SESSION['user']['role'] ?? '') === 'scout';
    }

    public static function login(array $user, bool $remember = false): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'    => (int)$user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ];
        if ($remember) self::issueRememberCookie((int)$user['id']);
    }

    public static function logout(): void
    {
        self::clearRememberCookie();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            flash('error', 'Please log in to continue.');
            redirect('/login');
        }
    }

    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            http_response_code(403);
            exit('Forbidden');
        }
    }

    // ---------- Remember me ----------
    private static function issueRememberCookie(int $userId): void
    {
        $selector = bin2hex(random_bytes(12));        // 24 chars
        $token    = bin2hex(random_bytes(32));
        $hash     = hash('sha256', $token);
        $expires  = (new \DateTimeImmutable('+30 days'))->format('Y-m-d H:i:s');

        Database::insert(
            'INSERT INTO sessions (user_id, selector, token_hash, expires_at) VALUES (?, ?, ?, ?)',
            [$userId, $selector, $hash, $expires]
        );

        $p = session_get_cookie_params();
        setcookie('TALENTIA_REM', $selector . ':' . $token,
            time() + 60*60*24*30, '/', $p['domain'] ?? '', $p['secure'], true);
    }

    private static function clearRememberCookie(): void
    {
        if (!empty($_COOKIE['TALENTIA_REM'])) {
            [$selector] = array_pad(explode(':', (string)$_COOKIE['TALENTIA_REM'], 2), 2, '');
            if ($selector) {
                Database::query('DELETE FROM sessions WHERE selector = ?', [$selector]);
            }
            setcookie('TALENTIA_REM', '', time() - 3600, '/');
        }
    }

    public static function tryRememberMe(): void
    {
        if (self::check() || empty($_COOKIE['TALENTIA_REM'])) return;
        [$selector, $token] = array_pad(explode(':', (string)$_COOKIE['TALENTIA_REM'], 2), 2, '');
        if (!$selector || !$token) return;

        $row = Database::one(
            'SELECT s.user_id, s.token_hash, s.expires_at, u.id, u.name, u.email, u.role
             FROM sessions s JOIN users u ON u.id = s.user_id
             WHERE s.selector = ? LIMIT 1',
            [$selector]
        );
        if (!$row) return;
        if (strtotime($row['expires_at']) < time()) {
            Database::query('DELETE FROM sessions WHERE selector = ?', [$selector]);
            return;
        }
        if (!hash_equals($row['token_hash'], hash('sha256', $token))) return;

        self::login([
            'id' => $row['id'], 'name' => $row['name'],
            'email' => $row['email'], 'role' => $row['role'],
        ], false);
    }
}
