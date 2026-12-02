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
        $sql = 'SELECT id, category_id, slug, name, description, elaboration, price_usd, is_featured, is_available, image_path, sort_order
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
            "SELECT m.id, m.slug, m.name, m.description, m.elaboration, m.price_usd, m.is_featured, m.is_available, m.image_path, c.slug AS category_slug, c.name AS category_name
             FROM menu_items m
             INNER JOIN menu_categories c ON c.id = m.category_id
             WHERE c.slug IN ({$placeholders}) AND m.is_available = 1
             ORDER BY c.sort_order ASC, m.sort_order ASC, m.id ASC"
        );
        $stmt->execute(array_values($slugs));
        return $stmt->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findBySlug(PDO $pdo, string $slug): ?array
    {
        $stmt = $pdo->prepare(
            'SELECT m.id, m.category_id, m.slug, m.name, m.description, m.elaboration, m.price_usd, m.is_featured, m.is_available, m.image_path, c.slug AS category_slug, c.name AS category_name
             FROM menu_items m
             INNER JOIN menu_categories c ON c.id = m.category_id
             WHERE m.slug = :slug
             LIMIT 1'
        );
        $stmt->execute([':slug' => $slug]);
        $row = $stmt->fetch();
        return is_array($row) ? $row : null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function relatedInCategory(PDO $pdo, int $categoryId, int $excludeId, int $limit = 4): array
    {
        $stmt = $pdo->prepare(
            'SELECT id, slug, name, description, price_usd FROM menu_items
             WHERE category_id = :cat_id AND id != :exclude_id AND is_available = 1
             ORDER BY sort_order ASC, id ASC
             LIMIT :lim'
        );
        $stmt->bindValue(':cat_id', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':exclude_id', $excludeId, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function updateItem(PDO $pdo, int $id, string $priceUsd, bool $isAvailable, bool $isFeatured, string $description, string $elaboration = ''): bool
    {
        if ($id <= 0) {
            return false;
        }
        $cleanPrice = trim($priceUsd);
        if ($cleanPrice !== '' && !preg_match('/^\d+(?:\.\d{1,2})?$/', $cleanPrice)) {
            return false;
        }
        $cleanDesc = mb_substr(trim($description), 0, 500);
        $cleanElab = mb_substr(trim($elaboration), 0, 1000);
        $stmt = $pdo->prepare(
            'UPDATE menu_items SET price_usd = :price, is_available = :avail, is_featured = :feat, description = :desc, elaboration = :elab, updated_at = CURRENT_TIMESTAMP WHERE id = :id'
        );
        return $stmt->execute([
            ':price' => $cleanPrice,
            ':avail' => $isAvailable ? 1 : 0,
            ':feat' => $isFeatured ? 1 : 0,
            ':desc' => $cleanDesc,
            ':elab' => $cleanElab,
            ':id' => $id,
        ]);
    }
}
