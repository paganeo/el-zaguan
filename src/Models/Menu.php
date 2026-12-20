<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Menu
{
    public const VERIFIED_DATE = '2026-12-20';

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function categoriesWithItems(PDO $pdo, bool $onlyAvailable = false, ?string $sectionGroup = null): array
    {
        if ($sectionGroup !== null && $sectionGroup !== '') {
            $catStmt = $pdo->prepare(
                'SELECT id, slug, name, subtitle, section_group, sort_order
                 FROM menu_categories
                 WHERE is_active = 1 AND section_group = :grp
                 ORDER BY sort_order ASC, id ASC'
            );
            $catStmt->execute([':grp' => $sectionGroup]);
            $cats = $catStmt->fetchAll();
        } else {
            $cats = $pdo->query(
                'SELECT id, slug, name, subtitle, section_group, sort_order
                 FROM menu_categories
                 WHERE is_active = 1
                 ORDER BY sort_order ASC, id ASC'
            )->fetchAll();
        }

        $sql = 'SELECT id, category_id, slug, name, description, elaboration, portion_label, dietary_tags, brand_logo, price_usd, price_usd_alt, is_featured, is_available, image_path, sort_order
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
            "SELECT m.id, m.slug, m.name, m.description, m.elaboration, m.portion_label, m.dietary_tags, m.brand_logo, m.price_usd, m.price_usd_alt, m.is_featured, m.is_available, m.image_path, c.slug AS category_slug, c.name AS category_name, c.section_group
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
            'SELECT m.id, m.category_id, m.slug, m.name, m.description, m.elaboration, m.portion_label, m.dietary_tags, m.brand_logo, m.price_usd, m.price_usd_alt, m.is_featured, m.is_available, m.image_path, c.slug AS category_slug, c.name AS category_name, c.section_group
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
            'SELECT id, slug, name, description, portion_label, dietary_tags, price_usd, price_usd_alt FROM menu_items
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

    public static function updateItem(
        PDO $pdo,
        int $id,
        string $priceUsd,
        bool $isAvailable,
        bool $isFeatured,
        string $description,
        string $elaboration = '',
        ?string $priceUsdAlt = null,
        ?string $portionLabel = null
    ): bool {
        if ($id <= 0) {
            return false;
        }
        $cleanPrice = trim($priceUsd);
        if ($cleanPrice === '' || !preg_match('/^\d+(?:\.\d{1,2})?$/', $cleanPrice)) {
            return false;
        }
        $cleanAlt = $priceUsdAlt !== null ? trim($priceUsdAlt) : null;
        if ($cleanAlt !== null && $cleanAlt !== '' && !preg_match('/^\d+(?:\.\d{1,2})?$/', $cleanAlt)) {
            return false;
        }
        $cleanDesc = mb_substr(trim($description), 0, 500);
        $cleanElab = mb_substr(trim($elaboration), 0, 1000);

        if ($cleanAlt !== null || $portionLabel !== null) {
            $stmt = $pdo->prepare(
                'UPDATE menu_items
                 SET price_usd = :price,
                     price_usd_alt = :price_alt,
                     portion_label = :portion,
                     is_available = :avail,
                     is_featured = :feat,
                     description = :desc,
                     elaboration = :elab,
                     updated_at = CURRENT_TIMESTAMP
                 WHERE id = :id'
            );
            return $stmt->execute([
                ':price' => $cleanPrice,
                ':price_alt' => $cleanAlt ?? '',
                ':portion' => mb_substr(trim((string) $portionLabel), 0, 120),
                ':avail' => $isAvailable ? 1 : 0,
                ':feat' => $isFeatured ? 1 : 0,
                ':desc' => $cleanDesc,
                ':elab' => $cleanElab,
                ':id' => $id,
            ]);
        }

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

    /**
     * @param array<string, mixed> $data
     */
    public static function createItem(PDO $pdo, array $data): int|false
    {
        $categoryId = (int) ($data['category_id'] ?? 0);
        $name = mb_substr(trim((string) ($data['name'] ?? '')), 0, 160);
        $price = trim((string) ($data['price_usd'] ?? ''));
        $priceAlt = trim((string) ($data['price_usd_alt'] ?? ''));
        $portion = mb_substr(trim((string) ($data['portion_label'] ?? '')), 0, 120);
        $brandLogo = trim((string) ($data['brand_logo'] ?? ''));
        $description = mb_substr(trim((string) ($data['description'] ?? '')), 0, 500);
        $elaboration = mb_substr(trim((string) ($data['elaboration'] ?? '')), 0, 1000);
        $isAvailable = !empty($data['is_available']) ? 1 : 0;
        $isFeatured = !empty($data['is_featured']) ? 1 : 0;

        if ($categoryId <= 0 || $name === '' || $price === '' || !preg_match('/^\d+(?:\.\d{1,2})?$/', $price)) {
            return false;
        }
        if ($priceAlt !== '' && !preg_match('/^\d+(?:\.\d{1,2})?$/', $priceAlt)) {
            return false;
        }

        $catCheck = $pdo->prepare('SELECT id FROM menu_categories WHERE id = :id LIMIT 1');
        $catCheck->execute([':id' => $categoryId]);
        if ($catCheck->fetchColumn() === false) {
            return false;
        }

        $allowedDietary = ['without_wheat', 'dairy_free', 'vegetarian', 'vegan'];
        $rawDietary = is_array($data['dietary_tags'] ?? null) ? $data['dietary_tags'] : [];
        $dietaryClean = [];
        foreach ($rawDietary as $tag) {
            $t = trim((string) $tag);
            if (in_array($t, $allowedDietary, true) && !in_array($t, $dietaryClean, true)) {
                $dietaryClean[] = $t;
            }
        }

        $allowedLogos = ['', 'flor-de-cana', 'flor-de-cana-seltzer'];
        if (!in_array($brandLogo, $allowedLogos, true)) {
            $brandLogo = '';
        }

        $slug = self::uniqueSlug($pdo, $name);

        $sortStmt = $pdo->prepare('SELECT COALESCE(MAX(sort_order), 0) + 1 FROM menu_items WHERE category_id = :cat_id');
        $sortStmt->execute([':cat_id' => $categoryId]);
        $nextSort = (int) $sortStmt->fetchColumn();

        $stmt = $pdo->prepare(
            'INSERT INTO menu_items (
                category_id, slug, name, description, elaboration,
                portion_label, dietary_tags, brand_logo,
                price_usd, price_usd_alt,
                is_featured, is_available, image_path, sort_order
             ) VALUES (
                :cat_id, :slug, :name, :desc, :elab,
                :portion, :dietary, :brand_logo,
                :price, :price_alt,
                :feat, :avail, :img, :sort
             )'
        );
        $ok = $stmt->execute([
            ':cat_id' => $categoryId,
            ':slug' => $slug,
            ':name' => $name,
            ':desc' => $description,
            ':elab' => $elaboration,
            ':portion' => $portion,
            ':dietary' => implode(',', $dietaryClean),
            ':brand_logo' => $brandLogo,
            ':price' => number_format((float) $price, 2, '.', ''),
            ':price_alt' => $priceAlt !== '' ? number_format((float) $priceAlt, 2, '.', '') : '',
            ':feat' => $isFeatured,
            ':avail' => $isAvailable,
            ':img' => '',
            ':sort' => $nextSort,
        ]);

        return $ok ? (int) $pdo->lastInsertId() : false;
    }

    public static function deleteItem(PDO $pdo, int $id): bool
    {
        if ($id <= 0) {
            return false;
        }
        $stmt = $pdo->prepare('DELETE FROM menu_items WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    private static function uniqueSlug(PDO $pdo, string $name): string
    {
        $map = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u',
            'ñ' => 'n', 'Ñ' => 'n', 'ü' => 'u', 'Ü' => 'u',
        ];
        $base = strtolower(strtr($name, $map));
        $base = preg_replace('/[^a-z0-9]+/', '-', $base) ?? '';
        $base = trim($base, '-');
        if ($base === '') {
            $base = 'item';
        }

        $candidate = $base;
        $counter = 2;
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM menu_items WHERE slug = :slug');
        while (true) {
            $stmt->execute([':slug' => $candidate]);
            if ((int) $stmt->fetchColumn() === 0) {
                return $candidate;
            }
            $candidate = $base . '-' . $counter;
            $counter++;
        }
    }
}
