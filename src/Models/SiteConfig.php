<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class SiteConfig
{
    /**
     * @return array<string, string>
     */
    public static function all(PDO $pdo): array
    {
        $rows = $pdo->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll();
        $map = [];
        foreach ($rows as $row) {
            $map[(string) $row['setting_key']] = (string) $row['setting_value'];
        }
        return $map;
    }

    public static function set(PDO $pdo, string $key, string $value): void
    {
        $driver = (string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
        if ($driver === 'mysql') {
            $stmt = $pdo->prepare('INSERT INTO site_settings (setting_key, setting_value) VALUES (:k, :v) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
        } else {
            $stmt = $pdo->prepare('INSERT INTO site_settings (setting_key, setting_value) VALUES (:k, :v) ON CONFLICT(setting_key) DO UPDATE SET setting_value = excluded.setting_value');
        }
        $stmt->execute([':k' => $key, ':v' => mb_substr(trim($value), 0, 500)]);
    }
}
