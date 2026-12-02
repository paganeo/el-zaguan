<?php

declare(strict_types=1);

namespace App\Auth;

use App\Security\RateLimiter;
use App\Security\Session;
use PDO;

final class StaffAuth
{
    private const MAX_LOGIN_ATTEMPTS = 5;
    private const LOCKOUT_WINDOW_SECONDS = 900; // 15 minutes

    public static function isLoggedIn(): bool
    {
        return !empty($_SESSION['staff_id']) && is_int($_SESSION['staff_id']);
    }

    public static function currentStaffName(): string
    {
        return is_string($_SESSION['staff_name'] ?? null) ? $_SESSION['staff_name'] : 'Staff';
    }

    public static function requireLogin(): void
    {
        if (!self::isLoggedIn()) {
            header('Location: /staff/login', true, 302);
            exit;
        }
    }

    /**
     * @return array{ok: bool, error: string|null}
     */
    public static function attemptLogin(PDO $pdo, string $username, string $password): array
    {
        $normalizedUser = strtolower(trim($username));
        $ip = RateLimiter::clientIp();
        $throttleKey = $ip . '|' . $normalizedUser;

        if (RateLimiter::isLimited($pdo, 'staff_login_ip', $ip, 15, self::LOCKOUT_WINDOW_SECONDS)
            || RateLimiter::isLimited($pdo, 'staff_login_user', $throttleKey, self::MAX_LOGIN_ATTEMPTS, self::LOCKOUT_WINDOW_SECONDS)) {
            return [
                'ok' => false,
                'error' => 'Too many sign-in attempts. Please wait 15 minutes and try again.',
            ];
        }

        if ($normalizedUser === '' || $password === '') {
            RateLimiter::hit($pdo, 'staff_login_ip', $ip);
            return [
                'ok' => false,
                'error' => 'Invalid username or password.',
            ];
        }

        $stmt = $pdo->prepare(
            'SELECT id, username, display_name, password_hash, is_active FROM staff_users WHERE username = :username LIMIT 1'
        );
        $stmt->execute([':username' => $normalizedUser]);
        $user = $stmt->fetch();

        // Always run password_verify even if user not found to reduce timing differences
        $dummyHash = '$2y$12$aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa';
        $hashToVerify = is_array($user) ? (string) $user['password_hash'] : $dummyHash;
        $passwordValid = password_verify($password, $hashToVerify);

        if (!is_array($user) || (int) $user['is_active'] !== 1 || !$passwordValid) {
            RateLimiter::hit($pdo, 'staff_login_ip', $ip);
            RateLimiter::hit($pdo, 'staff_login_user', $throttleKey);
            return [
                'ok' => false,
                'error' => 'Invalid username or password.',
            ];
        }

        if (password_needs_rehash($hashToVerify, PASSWORD_DEFAULT)) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $rehashStmt = $pdo->prepare('UPDATE staff_users SET password_hash = :hash WHERE id = :id');
            $rehashStmt->execute([':hash' => $newHash, ':id' => (int) $user['id']]);
        }

        RateLimiter::clear($pdo, 'staff_login_user', $throttleKey);

        Session::regenerate();
        $_SESSION['staff_id'] = (int) $user['id'];
        $_SESSION['staff_username'] = (string) $user['username'];
        $_SESSION['staff_name'] = (string) $user['display_name'];
        $_SESSION['last_activity'] = time();

        $updateLogin = $pdo->prepare('UPDATE staff_users SET last_login_at = CURRENT_TIMESTAMP WHERE id = :id');
        $updateLogin->execute([':id' => (int) $user['id']]);

        return ['ok' => true, 'error' => null];
    }

    public static function logout(): void
    {
        Session::invalidate();
    }
}
