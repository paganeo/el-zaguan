<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Menu
{
    public const VERIFIED_DATE = '2026-12-02';

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function categoriesWithItems(PDO $pdo, bool $onlyAvailable = false): array
    {
        $cats = $pdo->query('SELECT id, slug, name, subtitle, sort_order FROM menu_categories WHERE is_active = 1 ORDER BY sort_order ASC, id ASC')->fetchAll();
        $sql = 'SELECT id, category_id, name, description, price_usd, is_featured, is_available, image_path, sort_order
                FROM menu_items';
        if ($onlyAvailable) {
            $sql .= ' WHERE is_available = 1';
        }
        $sql .= ' ORDER BY sort_order ASC, id ASC';
        $items = $pdo->query($sql)->fetchAll();

        $byCat = [];
        foreach ($items as $item) {
            $byCat[(int) $item['category_id']][] = $item;
        }

        foreach ($cats as &$cat) {
            $cat['items'] = $byCat[(int) $cat['id']] ?? [];
        }
        return $cats;
    }

    /**
     * @param array<int, string> $slugs
     * @return array<int, array<string, mixed>>
     */
    public static function itemsByCategorySlugs(PDO $pdo, array $slugs): array
    {
        if ($slugs === []) {
            return [];
        }
        $placeholders = implode(',', array_fill(0, count($slugs), '?'));
        $stmt = $pdo->prepare(
            "SELECT m.id, m.name, m.description, m.price_usd, m.is_featured, m.is_available, m.image_path, c.slug AS category_slug, c.name AS category_name
             FROM menu_items m
             INNER JOIN menu_categories c ON c.id = m.category_id
             WHERE c.slug IN ({$placeholders}) AND m.is_available = 1
             ORDER BY c.sort_order ASC, m.sort_order ASC, m.id ASC"
        );
        $stmt->execute(array_values($slugs));
        return $stmt->fetchAll();
    }

    public static function updateItem(PDO $pdo, int $id, string $priceUsd, bool $isAvailable, bool $isFeatured, string $description): bool
    {
        if ($id <= 0) {
            return false;
        }
        $cleanPrice = trim($priceUsd);
        if ($cleanPrice !== '' && !preg_match('/^\d+(?:\.\d{1,2})?$/', $cleanPrice)) {
            return false;
        }
        $cleanDesc = mb_substr(trim($description), 0, 500);
        $stmt = $pdo->prepare(
            'UPDATE menu_items SET price_usd = :price, is_available = :avail, is_featured = :feat, description = :desc, updated_at = CURRENT_TIMESTAMP WHERE id = :id'
        );
        return $stmt->execute([
            ':price' => $cleanPrice,
            ':avail' => $isAvailable ? 1 : 0,
            ':feat' => $isFeatured ? 1 : 0,
            ':desc' => $cleanDesc,
            ':id' => $id,
        ]);
    }
}
