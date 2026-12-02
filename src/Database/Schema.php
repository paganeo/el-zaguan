<?php

declare(strict_types=1);

namespace App\Database;

use PDO;

final class Schema
{
    public static function migrate(PDO $pdo): void
    {
        $driver = (string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);

        if ($driver === 'mysql') {
            self::migrateMysql($pdo);
        } else {
            self::migrateSqlite($pdo);
        }

        self::ensureMenuColumns($pdo, $driver);
        self::seedDefaults($pdo);
        self::backfillMenuSlugsAndElaboration($pdo);
    }

    private static function migrateSqlite(PDO $pdo): void
    {
        $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS staff_users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL UNIQUE,
    display_name TEXT NOT NULL,
    password_hash TEXT NOT NULL,
    is_active INTEGER NOT NULL DEFAULT 1,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    last_login_at TEXT NULL
);
SQL);

        $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS reservations (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    guest_name TEXT NOT NULL,
    contact_value TEXT NOT NULL,
    contact_type TEXT NOT NULL,
    requested_date TEXT NOT NULL,
    requested_time TEXT NOT NULL,
    party_size INTEGER NOT NULL,
    notes TEXT NULL,
    status TEXT NOT NULL DEFAULT 'pending',
    staff_note TEXT NULL,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    updated_at TEXT NOT NULL DEFAULT (datetime('now'))
);
SQL);
        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_res_date_status ON reservations (requested_date, status);');

        $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS rate_limits (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    action_key TEXT NOT NULL,
    identifier_hash TEXT NOT NULL,
    attempted_at INTEGER NOT NULL
);
SQL);
        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_rate_lookup ON rate_limits (action_key, identifier_hash, attempted_at);');

        $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS menu_categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    slug TEXT NOT NULL UNIQUE,
    name TEXT NOT NULL,
    subtitle TEXT NOT NULL DEFAULT '',
    sort_order INTEGER NOT NULL DEFAULT 0,
    is_active INTEGER NOT NULL DEFAULT 1
);
SQL);

        $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS menu_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    category_id INTEGER NOT NULL,
    slug TEXT NOT NULL DEFAULT '',
    name TEXT NOT NULL,
    description TEXT NOT NULL DEFAULT '',
    elaboration TEXT NOT NULL DEFAULT '',
    price_usd TEXT NOT NULL DEFAULT '',
    is_featured INTEGER NOT NULL DEFAULT 0,
    is_available INTEGER NOT NULL DEFAULT 1,
    image_path TEXT NOT NULL DEFAULT '',
    sort_order INTEGER NOT NULL DEFAULT 0,
    updated_at TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (category_id) REFERENCES menu_categories(id) ON DELETE CASCADE
);
SQL);
        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_menu_cat ON menu_items (category_id, sort_order);');

        $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS timeline_events (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    year_label TEXT NOT NULL,
    title TEXT NOT NULL,
    description TEXT NOT NULL,
    sort_order INTEGER NOT NULL DEFAULT 0
);
SQL);

        $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS inquiries (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    inquiry_type TEXT NOT NULL,
    full_name TEXT NOT NULL,
    contact_value TEXT NOT NULL,
    event_date TEXT NULL,
    guest_count INTEGER NULL,
    message TEXT NOT NULL,
    status TEXT NOT NULL DEFAULT 'new',
    created_at TEXT NOT NULL DEFAULT (datetime('now'))
);
SQL);
        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_inq_type_status ON inquiries (inquiry_type, status);');

        $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS site_settings (
    setting_key TEXT PRIMARY KEY,
    setting_value TEXT NOT NULL
);
SQL);
    }

    private static function migrateMysql(PDO $pdo): void
    {
        $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS staff_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(64) NOT NULL UNIQUE,
    display_name VARCHAR(120) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    last_login_at DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL);
        $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    guest_name VARCHAR(120) NOT NULL,
    contact_value VARCHAR(160) NOT NULL,
    contact_type VARCHAR(16) NOT NULL,
    requested_date DATE NOT NULL,
    requested_time VARCHAR(5) NOT NULL,
    party_size TINYINT UNSIGNED NOT NULL,
    notes VARCHAR(500) NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    staff_note VARCHAR(500) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_res_date_status (requested_date, status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL);
        $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS rate_limits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    action_key VARCHAR(64) NOT NULL,
    identifier_hash CHAR(64) NOT NULL,
    attempted_at INT UNSIGNED NOT NULL,
    INDEX idx_rate_lookup (action_key, identifier_hash, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL);
        $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS menu_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(64) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    subtitle VARCHAR(255) NOT NULL DEFAULT '',
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL);
        $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    slug VARCHAR(160) NOT NULL DEFAULT '',
    name VARCHAR(160) NOT NULL,
    description VARCHAR(500) NOT NULL DEFAULT '',
    elaboration TEXT NOT NULL,
    price_usd VARCHAR(32) NOT NULL DEFAULT '',
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    is_available TINYINT(1) NOT NULL DEFAULT 1,
    image_path VARCHAR(255) NOT NULL DEFAULT '',
    sort_order INT NOT NULL DEFAULT 0,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_menu_cat (category_id, sort_order),
    CONSTRAINT fk_menu_category FOREIGN KEY (category_id) REFERENCES menu_categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL);
        $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS timeline_events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    year_label VARCHAR(40) NOT NULL,
    title VARCHAR(160) NOT NULL,
    description TEXT NOT NULL,
    sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL);
        $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    inquiry_type VARCHAR(32) NOT NULL,
    full_name VARCHAR(120) NOT NULL,
    contact_value VARCHAR(160) NOT NULL,
    event_date DATE NULL,
    guest_count INT NULL,
    message TEXT NOT NULL,
    status VARCHAR(24) NOT NULL DEFAULT 'new',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_inq_type_status (inquiry_type, status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL);
        $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS site_settings (
    setting_key VARCHAR(64) PRIMARY KEY,
    setting_value TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL);
    }

    private static function ensureMenuColumns(PDO $pdo, string $driver): void
    {
        $cols = [];
        if ($driver === 'mysql') {
            $rows = $pdo->query("SHOW COLUMNS FROM menu_items")->fetchAll();
            foreach ($rows as $r) {
                $cols[] = (string) $r['Field'];
            }
        } else {
            $rows = $pdo->query("PRAGMA table_info(menu_items)")->fetchAll();
            foreach ($rows as $r) {
                $cols[] = (string) $r['name'];
            }
        }

        if (!in_array('slug', $cols, true)) {
            $pdo->exec($driver === 'mysql'
                ? "ALTER TABLE menu_items ADD COLUMN slug VARCHAR(160) NOT NULL DEFAULT '' AFTER category_id"
                : "ALTER TABLE menu_items ADD COLUMN slug TEXT NOT NULL DEFAULT ''");
        }
        if (!in_array('elaboration', $cols, true)) {
            $pdo->exec($driver === 'mysql'
                ? "ALTER TABLE menu_items ADD COLUMN elaboration TEXT NULL AFTER description"
                : "ALTER TABLE menu_items ADD COLUMN elaboration TEXT NOT NULL DEFAULT ''");
        }
    }

    private static function seedDefaults(PDO $pdo): void
    {
        $catCount = (int) $pdo->query('SELECT COUNT(*) FROM menu_categories')->fetchColumn();
        if ($catCount === 0) {
            self::seedMenu($pdo);
        }

        $timelineCount = (int) $pdo->query('SELECT COUNT(*) FROM timeline_events')->fetchColumn();
        if ($timelineCount === 0) {
            $stmt = $pdo->prepare(
                'INSERT INTO timeline_events (year_label, title, description, sort_order) VALUES (:year, :title, :desc, :sort)'
            );
            $events = [
                ['2001', 'A Family Table in Granada', 'Restaurante El Zaguán opens its doors on Av. la Sirena, on the east side of Granada Cathedral, with a family commitment to grilled meats and Nicaraguan cooking.', 1],
                ['2001–Present', 'The Grill & Nicaraguan Classics', 'Over the years, signature cuts such as Filete Don Bernando, Churrasco, and Parrillada have been served alongside traditional local dishes including Vigorón Granadino, house-made chorizo, and classic Nicaraguan desserts.', 2],
                ['Today', 'Dine-In, Takeaway & Delivery', 'Welcoming families, Granada residents, and international travelers in the historic center, with dine-in service, takeaway, and direct local delivery.', 3],
            ];
            foreach ($events as [$y, $t, $d, $s]) {
                $stmt->execute([':year' => $y, ':title' => $t, ':desc' => $d, ':sort' => $s]);
            }
        }

        $settingsCount = (int) $pdo->query('SELECT COUNT(*) FROM site_settings')->fetchColumn();
        if ($settingsCount === 0) {
            $stmt = $pdo->prepare('INSERT INTO site_settings (setting_key, setting_value) VALUES (:k, :v)');
            $defaults = [
                'address' => 'Av. la Sirena, Granada, Nicaragua (east side of Granada Cathedral)',
                'phone_primary' => '+505 2552-2522',
                'phone_secondary' => '+505 8886-6099',
                'whatsapp_orders' => '+505 8463-6975',
                'whatsapp_alt' => '+505 8880-0088',
                'whatsapp_order_url' => 'https://api.whatsapp.com/send?phone=50584636975',
                'delivery_info' => 'Dine-in, takeaway, and local delivery available (30–90 min estimated delivery, starting from US$ 0.75).',
                'opening_hours' => 'Hours are confirmed directly by phone (+505 2552-2522) or WhatsApp.',
                'google_maps_url' => 'https://www.google.com/maps/search/?api=1&query=11.93132936%2C-85.953472',
                'waze_url' => 'https://waze.com/ul?ll=11.93132936,-85.953472&navigate=yes',
                'instagram_url' => 'https://www.instagram.com/elzaguan_granada/',
                'facebook_url' => 'https://www.facebook.com/ElZaguanNic',
                'tripadvisor_url' => 'https://www.tripadvisor.es/Restaurant_Review-g580113-d1148320-Reviews-Restaurante_El_Zaguan-Granada_Granada_Department.html',
            ];
            foreach ($defaults as $k => $v) {
                $stmt->execute([':k' => $k, ':v' => $v]);
            }
        }
    }

    private static function seedMenu(PDO $pdo): void
    {
        $categories = [
            ['starters', 'Starters', 'House-made soups, traditional Nicaraguan starters, and fresh appetizers', 1, 1],
            ['steaks-and-grill', 'Steaks & Grilled Meats', 'Signature grilled cuts, churrasco, ribs, and skewers', 2, 1],
            ['nicaraguan-specialties', 'Nicaraguan Specialties', 'Traditional local plates and house favorites', 3, 1],
            ['seafood', 'Seafood', 'Fresh coastal selections from the kitchen', 4, 1],
            ['main-courses', 'Main Courses', 'Burgers, wraps, and roasted chicken', 5, 1],
            ['desserts', 'Desserts', 'Traditional Nicaraguan sweets and house desserts', 6, 1],
            ['beverages', 'Beverages', 'Natural fruit juices, soft drinks, water, and coffee', 7, 1],
            ['cocktails-and-wine', 'Cocktails & Wine', 'Bar offerings — ask our staff in-house for current selections', 8, 1],
        ];

        $catStmt = $pdo->prepare(
            'INSERT INTO menu_categories (slug, name, subtitle, sort_order, is_active) VALUES (:slug, :name, :sub, :sort, :active)'
        );
        $catIds = [];
        foreach ($categories as [$slug, $name, $sub, $sort, $active]) {
            $catStmt->execute([':slug' => $slug, ':name' => $name, ':sub' => $sub, ':sort' => $sort, ':active' => $active]);
            $catIds[$slug] = (int) $pdo->lastInsertId();
        }

        $items = self::catalogSeed();
        $itemStmt = $pdo->prepare(
            'INSERT INTO menu_items (category_id, slug, name, description, elaboration, price_usd, is_featured, is_available, image_path, sort_order)
             VALUES (:cat_id, :slug, :name, :desc, :elab, :price, :feat, :avail, :img, :sort)'
        );
        foreach ($items as $row) {
            $itemStmt->execute([
                ':cat_id' => $catIds[$row['cat']],
                ':slug' => $row['slug'],
                ':name' => $row['name'],
                ':desc' => $row['desc'],
                ':elab' => $row['elab'],
                ':price' => $row['price'],
                ':feat' => $row['feat'],
                ':avail' => 1,
                ':img' => $row['img'],
                ':sort' => $row['sort'],
            ]);
        }
    }

    private static function backfillMenuSlugsAndElaboration(PDO $pdo): void
    {
        $seedByName = [];
        foreach (self::catalogSeed() as $row) {
            $seedByName[$row['name']] = $row;
        }

        $rows = $pdo->query("SELECT id, name, slug, elaboration FROM menu_items")->fetchAll();
        $upd = $pdo->prepare("UPDATE menu_items SET slug = :slug, elaboration = :elab WHERE id = :id");

        foreach ($rows as $r) {
            $name = (string) $r['name'];
            $curSlug = trim((string) ($r['slug'] ?? ''));
            $curElab = trim((string) ($r['elaboration'] ?? ''));
            if ($curSlug !== '' && $curElab !== '') {
                continue;
            }
            $newSlug = $curSlug !== '' ? $curSlug : ($seedByName[$name]['slug'] ?? self::slugify($name));
            $newElab = $curElab !== '' ? $curElab : ($seedByName[$name]['elab'] ?? 'Prepared to order in our Granada kitchen using fresh ingredients and traditional Nicaraguan seasoning.');
            $upd->execute([':slug' => $newSlug, ':elab' => $newElab, ':id' => (int) $r['id']]);
        }
    }

    private static function slugify(string $text): string
    {
        $s = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;
        $s = strtolower(trim($s));
        $s = preg_replace('/[^a-z0-9]+/', '-', $s) ?? '';
        return trim($s, '-') ?: 'dish';
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private static function catalogSeed(): array
    {
        return [
            ['cat' => 'starters', 'slug' => 'sopa-de-tomate', 'name' => 'Sopa de tomate', 'desc' => 'Homemade natural tomato soup.', 'elab' => 'Simmered in-house from ripe tomatoes and savory aromatics for a warm, comforting starter served hot.', 'price' => '4.00', 'feat' => 0, 'img' => '', 'sort' => 1],
            ['cat' => 'starters', 'slug' => 'chorizo-el-zaguan', 'name' => 'Chorizo el Zaguán', 'desc' => 'House-made chorizo.', 'elab' => 'Prepared with our house seasoning blend and grilled until nicely browned on the outside and juicy inside.', 'price' => '6.00', 'feat' => 1, 'img' => '', 'sort' => 2],
            ['cat' => 'starters', 'slug' => 'vigoron-granadino', 'name' => 'Vigoron granadino', 'desc' => 'Traditional Granada yuca, chicharrón, and cabbage salad.', 'elab' => 'Tender boiled yuca topped with crisp chicharrón and bright, tangy cabbage curtido in the classic Granada style.', 'price' => '4.00', 'feat' => 1, 'img' => '', 'sort' => 3],

            ['cat' => 'steaks-and-grill', 'slug' => 'filete-don-bernando', 'name' => 'Filete Don Bernando', 'desc' => 'Signature house-cut grilled steak.', 'elab' => 'A generous signature cut seared over the grill to your preferred doneness and finished for full, rich flavor.', 'price' => '25.00', 'feat' => 1, 'img' => '/assets/media/authentic/el-zaguan-steak-overhead-2026-07-12-800w.webp', 'sort' => 1],
            ['cat' => 'steaks-and-grill', 'slug' => 'parrillada', 'name' => 'Parrillada', 'desc' => 'Mixed grill selection.', 'elab' => 'An assortment of grilled meats cooked to order and brought hot to the table for sharing.', 'price' => '16.00', 'feat' => 1, 'img' => '', 'sort' => 2],
            ['cat' => 'steaks-and-grill', 'slug' => 'filete-el-zaguan', 'name' => 'Filete el Zaguan', 'desc' => 'House specialty grilled steak.', 'elab' => 'Our namesake steak cut, seasoned and grilled to order and served with traditional house accompaniments.', 'price' => '15.00', 'feat' => 1, 'img' => '/assets/media/authentic/el-zaguan-steak-dining-2026-07-12-800w.webp', 'sort' => 3],
            ['cat' => 'steaks-and-grill', 'slug' => 'churrasco', 'name' => 'Churrasco', 'desc' => 'Classic grilled churrasco.', 'elab' => 'Tender beef cut grilled over high heat for a caramelized exterior and juicy center, served in the Nicaraguan steakhouse tradition.', 'price' => '15.00', 'feat' => 1, 'img' => '', 'sort' => 4],
            ['cat' => 'steaks-and-grill', 'slug' => 'churrasco-maya-8onz', 'name' => 'Churrasco Maya 8onz', 'desc' => '8 oz Maya-style grilled churrasco.', 'elab' => 'An 8 oz churrasco cut seasoned and grilled to order with regional Maya-inspired flavors.', 'price' => '15.00', 'feat' => 0, 'img' => '', 'sort' => 5],
            ['cat' => 'steaks-and-grill', 'slug' => 'filete-mignon', 'name' => 'Filete Mignon', 'desc' => 'Tenderloin filet cut.', 'elab' => 'Center-cut tenderloin grilled carefully to preserve its delicate, buttery texture and rich juices.', 'price' => '15.00', 'feat' => 1, 'img' => '', 'sort' => 6],
            ['cat' => 'steaks-and-grill', 'slug' => 'filete-jalapeno-8onz', 'name' => 'Filete jalapeño 8onz', 'desc' => '8 oz grilled steak with jalapeño finish.', 'elab' => '8 oz grilled steak topped with a savory jalapeño preparation that adds gentle warmth and depth.', 'price' => '15.00', 'feat' => 0, 'img' => '', 'sort' => 7],
            ['cat' => 'steaks-and-grill', 'slug' => 'filete-a-la-pimienta-8onz', 'name' => 'Filete a la pimienta 8onz', 'desc' => '8 oz peppercorn-crusted grilled steak.', 'elab' => '8 oz steak finished with cracked black peppercorn notes for an aromatic, classic steakhouse bite.', 'price' => '15.00', 'feat' => 0, 'img' => '', 'sort' => 8],
            ['cat' => 'steaks-and-grill', 'slug' => 'brocheta-el-bramadero', 'name' => 'Brocheta el bramadero', 'desc' => 'Grilled meat skewer.', 'elab' => 'Skewered cuts seared over the grill so every piece develops smoky edges while remaining tender.', 'price' => '15.00', 'feat' => 0, 'img' => '', 'sort' => 9],
            ['cat' => 'steaks-and-grill', 'slug' => 'costilla-hermoseada', 'name' => 'Costilla Hermoseada', 'desc' => 'Trimmed grilled pork ribs.', 'elab' => 'Carefully trimmed pork ribs cooked patiently for tender meat and a lightly caramelized, savory finish.', 'price' => '14.50', 'feat' => 1, 'img' => '', 'sort' => 10],
            ['cat' => 'steaks-and-grill', 'slug' => 'pincho-de-pollo-salty', 'name' => 'Pincho de pollo salty', 'desc' => 'Grilled chicken skewer.', 'elab' => 'Seasoned chicken pieces skewered and grilled until golden and tender throughout.', 'price' => '12.00', 'feat' => 0, 'img' => '', 'sort' => 11],

            ['cat' => 'nicaraguan-specialties', 'slug' => 'nicaraguita', 'name' => 'Nicaraguita', 'desc' => 'Traditional Nicaraguan house plate.', 'elab' => 'A signature Nicaraguan platter bringing together traditional local flavors and hearty house sides.', 'price' => '15.00', 'feat' => 1, 'img' => '', 'sort' => 1],

            ['cat' => 'seafood', 'slug' => 'costa-brava-corvina', 'name' => 'Costa brava Corvina', 'desc' => 'Seafood option featuring corvina.', 'elab' => 'Fresh corvina fillet prepared to order with balanced coastal seasoning for a light yet satisfying main course.', 'price' => '16.00', 'feat' => 1, 'img' => '', 'sort' => 1],
            ['cat' => 'seafood', 'slug' => 'coctel-de-camarones', 'name' => 'Coctel de camarones', 'desc' => 'Chilled shrimp cocktail.', 'elab' => 'Tender shrimp served chilled in a bright, savory cocktail sauce for a refreshing start.', 'price' => '11.00', 'feat' => 0, 'img' => '', 'sort' => 2],
            ['cat' => 'seafood', 'slug' => 'ceviche', 'name' => 'Ceviche', 'desc' => 'Fresh citrus-cured ceviche.', 'elab' => 'Fresh fish cured in bright citrus juice with crisp aromatics for a clean, vibrant plate.', 'price' => '7.00', 'feat' => 1, 'img' => '', 'sort' => 3],

            ['cat' => 'main-courses', 'slug' => 'pollos-rostizados-la-sirena', 'name' => 'Pollos rostizados la Sirena', 'desc' => 'La Sirena roasted chicken.', 'elab' => 'Slow-roasted chicken seasoned with house herbs and spices until golden-skinned and tender.', 'price' => '8.40', 'feat' => 0, 'img' => '', 'sort' => 1],
            ['cat' => 'main-courses', 'slug' => 'hamburguesa', 'name' => 'Hamburguesa', 'desc' => '8 oz beef burger with onion, tomato, yellow cheese, and lettuce.', 'elab' => 'An 8 oz seasoned beef patty grilled to order and served with melted yellow cheese, crisp lettuce, tomato, and onion.', 'price' => '7.50', 'feat' => 0, 'img' => '', 'sort' => 2],
            ['cat' => 'main-courses', 'slug' => 'wrap', 'name' => 'Wrap', 'desc' => 'Chicken wrap with tomato, lettuce, and cheese.', 'elab' => 'Tender chicken folded into a soft wrap with fresh lettuce, ripe tomato, and cheese.', 'price' => '7.00', 'feat' => 0, 'img' => '', 'sort' => 3],

            ['cat' => 'desserts', 'slug' => 'pio-v', 'name' => 'Pío V', 'desc' => 'Traditional Nicaraguan rum-soaked cake dessert.', 'elab' => 'A classic Nicaraguan sponge cake soaked in spiced sweet syrup and finished with rich custard.', 'price' => '2.50', 'feat' => 1, 'img' => '', 'sort' => 1],
            ['cat' => 'desserts', 'slug' => 'bunuelos', 'name' => 'Buñuelos', 'desc' => 'Traditional Nicaraguan sweet fritters.', 'elab' => 'Golden-fried yuca and cheese fritters served warm with traditional spiced cane-sugar syrup.', 'price' => '2.50', 'feat' => 0, 'img' => '', 'sort' => 2],
            ['cat' => 'desserts', 'slug' => 'tres-leches', 'name' => 'Tres Leches', 'desc' => 'Classic three-milk sponge cake.', 'elab' => 'Light sponge cake soaked in a blend of three milks and topped with a smooth, airy finish.', 'price' => '2.50', 'feat' => 1, 'img' => '', 'sort' => 3],
            ['cat' => 'desserts', 'slug' => 'flan-de-coco', 'name' => 'Flan de Coco', 'desc' => 'Coconut custard flan.', 'elab' => 'Silky baked coconut custard set in a light caramel glaze.', 'price' => '2.50', 'feat' => 0, 'img' => '', 'sort' => 4],
            ['cat' => 'desserts', 'slug' => 'icacos-de-miel', 'name' => 'Icacos de Miel', 'desc' => 'Sweetened cocoplum preserve.', 'elab' => 'Traditional Nicaraguan cocoplums simmered slowly in spiced sweet syrup until tender.', 'price' => '2.50', 'feat' => 0, 'img' => '', 'sort' => 5],
            ['cat' => 'desserts', 'slug' => 'mousse-de-calala', 'name' => 'Mousse de calala', 'desc' => 'Passion fruit mousse.', 'elab' => 'Chilled, airy mousse made with bright tropical passion fruit (calala) for a refreshing finish.', 'price' => '2.50', 'feat' => 0, 'img' => '', 'sort' => 6],

            ['cat' => 'beverages', 'slug' => 'refrescos-naturales', 'name' => 'Refrescos naturales', 'desc' => 'Variety of natural fruit refreshments.', 'elab' => 'Freshly prepared seasonal tropical fruit drinks served cold.', 'price' => '2.00', 'feat' => 1, 'img' => '', 'sort' => 1],
            ['cat' => 'beverages', 'slug' => 'san-pellegrino', 'name' => 'San Pellegrino', 'desc' => 'Sparkling mineral water.', 'elab' => 'Chilled sparkling mineral water served at the table.', 'price' => '3.00', 'feat' => 0, 'img' => '', 'sort' => 2],
            ['cat' => 'beverages', 'slug' => 'gaseosas-en-lata', 'name' => 'Gaseosas en lata', 'desc' => 'Canned soft drinks.', 'elab' => 'Chilled canned soft drinks.', 'price' => '2.00', 'feat' => 0, 'img' => '', 'sort' => 3],
            ['cat' => 'beverages', 'slug' => 'gaseosas', 'name' => 'Gaseosas', 'desc' => 'Soft drinks.', 'elab' => 'Chilled bottled or fountain soft drinks.', 'price' => '1.75', 'feat' => 0, 'img' => '', 'sort' => 4],
            ['cat' => 'beverages', 'slug' => 'cafe-expresso', 'name' => 'Cafe expresso', 'desc' => 'Espresso coffee.', 'elab' => 'Freshly pulled espresso served hot after your meal or alongside dessert.', 'price' => '2.00', 'feat' => 1, 'img' => '', 'sort' => 5],
            ['cat' => 'beverages', 'slug' => 'cafe', 'name' => 'Cafe', 'desc' => 'Brewed coffee.', 'elab' => 'Hot brewed coffee served fresh at the table.', 'price' => '1.00', 'feat' => 0, 'img' => '', 'sort' => 6],
            ['cat' => 'beverages', 'slug' => 'agua', 'name' => 'Agua', 'desc' => 'Bottled water.', 'elab' => 'Chilled bottled water.', 'price' => '1.25', 'feat' => 0, 'img' => '', 'sort' => 7],
        ];
    }
}
