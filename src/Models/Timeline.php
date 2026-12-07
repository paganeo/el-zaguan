<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Timeline
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function all(PDO $pdo): array
    {
        $stmt = $pdo->query('SELECT id, year_label, title, description, source_label, source_url, sort_order FROM timeline_events ORDER BY sort_order ASC, id ASC');
        return $stmt ? $stmt->fetchAll() : [];
    }

    public static function save(PDO $pdo, int $id, string $yearLabel, string $title, string $description, int $sortOrder): bool
    {
        $y = mb_substr(trim($yearLabel), 0, 40);
        $t = mb_substr(trim($title), 0, 160);
        $d = mb_substr(trim($description), 0, 1500);
        if ($y === '' || $t === '' || $d === '') {
            return false;
        }

        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE timeline_events SET year_label = :y, title = :t, description = :d, sort_order = :s WHERE id = :id');
            return $stmt->execute([':y' => $y, ':t' => $t, ':d' => $d, ':s' => $sortOrder, ':id' => $id]);
        }

        $stmt = $pdo->prepare('INSERT INTO timeline_events (year_label, title, description, sort_order) VALUES (:y, :t, :d, :s)');
        return $stmt->execute([':y' => $y, ':t' => $t, ':d' => $d, ':s' => $sortOrder]);
    }
}
