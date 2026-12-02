<?php

declare(strict_types=1);

namespace App\Security;

use PDO;

final class RateLimiter
{
    public static function clientIp(): string
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        return is_string($ip) ? $ip : '0.0.0.0';
    }

    public static function isLimited(PDO $pdo, string $actionKey, string $identifier, int $maxAttempts, int $windowSeconds): bool
    {
        $cutoff = time() - $windowSeconds;
        $hash = hash('sha256', $actionKey . '|' . $identifier);

        $cleanup = $pdo->prepare('DELETE FROM rate_limits WHERE attempted_at < :cutoff');
        $cleanup->execute([':cutoff' => $cutoff]);

        $stmt = $pdo->prepare(
            'SELECT COUNT(*) FROM rate_limits WHERE action_key = :action_key AND identifier_hash = :identifier_hash AND attempted_at >= :cutoff'
        );
        $stmt->execute([
            ':action_key' => $actionKey,
            ':identifier_hash' => $hash,
            ':cutoff' => $cutoff,
        ]);

        return ((int) $stmt->fetchColumn()) >= $maxAttempts;
    }

    public static function hit(PDO $pdo, string $actionKey, string $identifier): void
    {
        $hash = hash('sha256', $actionKey . '|' . $identifier);
        $stmt = $pdo->prepare(
            'INSERT INTO rate_limits (action_key, identifier_hash, attempted_at) VALUES (:action_key, :identifier_hash, :attempted_at)'
        );
        $stmt->execute([
            ':action_key' => $actionKey,
            ':identifier_hash' => $hash,
            ':attempted_at' => time(),
        ]);
    }

    public static function clear(PDO $pdo, string $actionKey, string $identifier): void
    {
        $hash = hash('sha256', $actionKey . '|' . $identifier);
        $stmt = $pdo->prepare(
            'DELETE FROM rate_limits WHERE action_key = :action_key AND identifier_hash = :identifier_hash'
        );
        $stmt->execute([
            ':action_key' => $actionKey,
            ':identifier_hash' => $hash,
        ]);
    }
}
