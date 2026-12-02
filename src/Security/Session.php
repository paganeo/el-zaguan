<?php

declare(strict_types=1);

namespace App\Security;

use App\Config\Env;

final class Session
{
    public static function start(bool $isHttps): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');

        session_name('elzaguan_sid');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'domain' => '',
            'secure' => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        session_start();

        $idleTimeout = max(300, Env::int('SESSION_IDLE_TIMEOUT', 1800));
        $now = time();

        if (isset($_SESSION['last_activity']) && ($now - (int) $_SESSION['last_activity']) > $idleTimeout) {
            $wasStaff = !empty($_SESSION['staff_id']);
            self::invalidate();
            session_start();
            if ($wasStaff) {
                $_SESSION['auth_notice'] = 'Your session expired due to inactivity. Please sign in again.';
            }
        }

        $_SESSION['last_activity'] = $now;
    }

    public static function regenerate(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    public static function invalidate(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return;
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                [
                    'expires' => time() - 42000,
                    'path' => $params['path'] ?? '/',
                    'domain' => $params['domain'] ?? '',
                    'secure' => (bool) ($params['secure'] ?? false),
                    'httponly' => (bool) ($params['httponly'] ?? true),
                    'samesite' => $params['samesite'] ?? 'Lax',
                ]
            );
        }

        session_destroy();
    }
}
