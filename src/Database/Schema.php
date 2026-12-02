<?php

declare(strict_types=1);

namespace App\Database;

use App\Data\ReviewsData;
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
        self::syncTripadvisorCatalog($pdo);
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
        $timelineCount = (int) $pdo->query('SELECT COUNT(*) FROM timeline_events')->fetchColumn();
        if ($timelineCount === 0) {
            $stmt = $pdo->prepare(
                'INSERT INTO timeline_events (year_label, title, description, sort_order) VALUES (:year, :title, :desc, :sort)'
            );
            $events = [
                ['2001', 'A Family Table in Granada', 'Restaurante El Zaguán opens its doors on Av. la Sirena, on the east side of Granada Cathedral, with a family commitment to grilled meats and Nicaraguan cooking.', 1],
                ['2001–Present', 'The Grill & Nicaraguan Classics', 'Over the years, signature cuts such as Filete Don Bernardo, Churrasco, and Parrillada have been served alongside traditional local dishes including Vigorón Granadino, house-made chorizo, and classic Nicaraguan desserts.', 2],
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
                'delivery_info' => 'Dine-in, takeaway, and local delivery available.',
                'opening_hours' => 'Daily 12:00 PM – 9:00 PM (call +505 2552-2522 to confirm holiday hours).',
                'google_maps_url' => ReviewsData::GOOGLE_MAPS_PLACE_URL,
                'waze_url' => 'https://waze.com/ul?ll=11.9296264,-85.9526062&navigate=yes',
                'instagram_url' => 'https://www.instagram.com/elzaguan_granada/',
                'facebook_url' => 'https://www.facebook.com/ElZaguanNic',
                'tripadvisor_url' => ReviewsData::TRIPADVISOR_URL,
            ];
            foreach ($defaults as $k => $v) {
                $stmt->execute([':k' => $k, ':v' => $v]);
            }
        } else {
            // Ensure existing databases get the Google Maps Place Card URL and Tripadvisor URL
            $upd = $pdo->prepare('UPDATE site_settings SET setting_value = :v WHERE setting_key = :k');
            $upd->execute([':k' => 'google_maps_url', ':v' => ReviewsData::GOOGLE_MAPS_PLACE_URL]);
            $upd->execute([':k' => 'tripadvisor_url', ':v' => ReviewsData::TRIPADVISOR_URL]);
        }
    }

    private static function syncTripadvisorCatalog(PDO $pdo): void
    {
        $categories = [
            ['starters', 'Starters & Appetizers', 'Traditional Nicaraguan starters, house chorizo, ceviche, and shared boards', 1, 1],
            ['salads-and-soups', 'Salads & Soups', 'Fresh salads and homemade Nicaraguan soups', 2, 1],
            ['steaks-and-grill', 'Steaks & Grilled Meats', 'Signature beef tenderloin cuts, churrasco, ribs, and shared parrillada', 3, 1],
            ['poultry-and-pork', 'Poultry & Pork', 'Grilled chicken, flamenquines, pork tenderloin, and ribs', 4, 1],
            ['seafood', 'Seafood & Fish', 'Corvina, salmon, shrimp, and coastal specialties', 5, 1],
            ['fettuccine', 'Fettuccine Pasta', 'Freshly prepared fettuccine with pomodoro, chicken, fish, or shrimp', 6, 1],
            ['nicaraguan-specialties', 'Nicaraguan Specialties', 'Traditional local plates and house classics', 7, 1],
            ['main-courses', 'Burgers & Wraps', 'Casual grill favorites', 8, 1],
            ['desserts', 'Desserts', 'Traditional Nicaraguan sweets and classic cakes', 9, 1],
            ['beverages', 'Beverages & Bar', 'Natural fruit drinks, coffee, espresso, soft drinks, and bar selections', 10, 1],
        ];

        $catStmt = $pdo->prepare('SELECT id FROM menu_categories WHERE slug = :slug LIMIT 1');
        $insCat = $pdo->prepare('INSERT INTO menu_categories (slug, name, subtitle, sort_order, is_active) VALUES (:slug, :name, :sub, :sort, :active)');
        $updCat = $pdo->prepare('UPDATE menu_categories SET name = :name, subtitle = :sub, sort_order = :sort WHERE id = :id');

        $catIds = [];
        foreach ($categories as [$slug, $name, $sub, $sort, $active]) {
            $catStmt->execute([':slug' => $slug]);
            $row = $catStmt->fetch();
            if (is_array($row)) {
                $catIds[$slug] = (int) $row['id'];
                $updCat->execute([':name' => $name, ':sub' => $sub, ':sort' => $sort, ':id' => $catIds[$slug]]);
            } else {
                $insCat->execute([':slug' => $slug, ':name' => $name, ':sub' => $sub, ':sort' => $sort, ':active' => $active]);
                $catIds[$slug] = (int) $pdo->lastInsertId();
            }
        }

        $findItemBySlug = $pdo->prepare('SELECT id FROM menu_items WHERE slug = :slug LIMIT 1');
        $findItemByName = $pdo->prepare('SELECT id FROM menu_items WHERE name = :name LIMIT 1');
        $insItem = $pdo->prepare(
            'INSERT INTO menu_items (category_id, slug, name, description, elaboration, price_usd, is_featured, is_available, image_path, sort_order)
             VALUES (:cat_id, :slug, :name, :desc, :elab, :price, :feat, 1, :img, :sort)'
        );
        $updItem = $pdo->prepare(
            'UPDATE menu_items SET category_id = :cat_id, slug = :slug, description = :desc, elaboration = :elab, price_usd = :price, is_featured = :feat, image_path = :img, sort_order = :sort WHERE id = :id'
        );

        foreach (self::catalogSeed() as $row) {
            $catId = $catIds[$row['cat']];
            $findItemBySlug->execute([':slug' => $row['slug']]);
            $existing = $findItemBySlug->fetch();
            if (!is_array($existing)) {
                $findItemByName->execute([':name' => $row['name']]);
                $existing = $findItemByName->fetch();
            }

            if (is_array($existing)) {
                $updItem->execute([
                    ':cat_id' => $catId,
                    ':slug' => $row['slug'],
                    ':desc' => $row['desc'],
                    ':elab' => $row['elab'],
                    ':price' => $row['price'],
                    ':feat' => $row['feat'],
                    ':img' => $row['img'],
                    ':sort' => $row['sort'],
                    ':id' => (int) $existing['id'],
                ]);
            } else {
                $insItem->execute([
                    ':cat_id' => $catId,
                    ':slug' => $row['slug'],
                    ':name' => $row['name'],
                    ':desc' => $row['desc'],
                    ':elab' => $row['elab'],
                    ':price' => $row['price'],
                    ':feat' => $row['feat'],
                    ':img' => $row['img'],
                    ':sort' => $row['sort'],
                ]);
            }
        }
    }

    /**
     * Complete menu synced from Restaurante El Zaguán's Tripadvisor menu photos & verified catalog.
     *
     * @return array<int, array<string, mixed>>
     */
    private static function catalogSeed(): array
    {
        return [
            // Starters & Appetizers
            ['cat' => 'starters', 'slug' => 'chorizo-el-zaguan', 'name' => 'Chorizo el Zaguán', 'desc' => 'House-made Nicaraguan chorizo.', 'elab' => 'Prepared with our house seasoning blend and grilled until nicely browned on the outside and juicy inside.', 'price' => '7.00', 'feat' => 1, 'img' => '/assets/media/authentic/ta-churrasco-maya-800w.webp', 'sort' => 1],
            ['cat' => 'starters', 'slug' => 'chorizo-el-zaguan-1-libra', 'name' => 'Chorizo El Zaguán (1 Libra)', 'desc' => 'Full pound of house-made grilled chorizo for sharing.', 'elab' => 'One pound of our signature house-made chorizo grilled to order and served hot for the table.', 'price' => '12.50', 'feat' => 0, 'img' => '', 'sort' => 2],
            ['cat' => 'starters', 'slug' => 'vigoron-granadino', 'name' => 'Vigoron granadino', 'desc' => 'Traditional Granada yuca, crisp chicharrón, and cabbage salad.', 'elab' => 'Tender boiled yuca topped with crisp chicharrón and bright, tangy cabbage curtido in the classic Granada style.', 'price' => '5.00', 'feat' => 1, 'img' => '', 'sort' => 3],
            ['cat' => 'starters', 'slug' => 'ceviche', 'name' => 'Ceviche', 'desc' => 'Fresh citrus-cured ceviche.', 'elab' => 'Fresh seafood cured in bright citrus juice with red onion, avocado, and crisp aromatics.', 'price' => '8.50', 'feat' => 1, 'img' => '/assets/media/authentic/ta-ceviche-800w.webp', 'sort' => 4],
            ['cat' => 'starters', 'slug' => 'ceviche-mixto', 'name' => 'Ceviche Mixto', 'desc' => 'Mixed seafood ceviche.', 'elab' => 'A generous combination of fresh fish and shellfish cured in citrus with avocado and herbs.', 'price' => '18.00', 'feat' => 0, 'img' => '/assets/media/authentic/ta-ceviche-800w.webp', 'sort' => 5],
            ['cat' => 'starters', 'slug' => 'coctel-de-camarones', 'name' => 'Coctel de camarones', 'desc' => 'Chilled shrimp cocktail.', 'elab' => 'Tender shrimp served chilled in a bright, savory cocktail sauce.', 'price' => '12.00', 'feat' => 0, 'img' => '', 'sort' => 6],
            ['cat' => 'starters', 'slug' => 'carpaccio-de-salmon', 'name' => 'Carpaccio de Salmón', 'desc' => 'Thinly sliced salmon carpaccio.', 'elab' => 'Delicate raw salmon slices dressed lightly with olive oil, citrus, and capers.', 'price' => '13.00', 'feat' => 0, 'img' => '', 'sort' => 7],
            ['cat' => 'starters', 'slug' => 'tostones-con-queso-y-frijoles', 'name' => 'Tostones con Queso y Frijoles', 'desc' => 'Twice-fried green plantains with Nicaraguan cheese and refried beans.', 'elab' => 'Crisp golden tostones served with savory refried beans and traditional Nicaraguan cheese.', 'price' => '5.00', 'feat' => 0, 'img' => '/assets/media/authentic/ta-steak-queso-tostones-800w.webp', 'sort' => 8],
            ['cat' => 'starters', 'slug' => 'tacos-de-res', 'name' => 'Tacos de res', 'desc' => 'Savory beef tacos.', 'elab' => 'Seasoned grilled beef served in warm tortillas with fresh accompaniments.', 'price' => '7.00', 'feat' => 0, 'img' => '', 'sort' => 9],
            ['cat' => 'starters', 'slug' => 'bandeja-charcuterie-board', 'name' => 'Bandeja Charcuterie Board', 'desc' => 'Shared charcuterie platter.', 'elab' => 'A curated board of sliced cured meats and cheeses arranged for sharing before the grill.', 'price' => '7.00', 'feat' => 0, 'img' => '', 'sort' => 10],
            ['cat' => 'starters', 'slug' => 'hummus', 'name' => 'Hummus', 'desc' => 'Creamy chickpea hummus starter.', 'elab' => 'Smooth house-blended chickpea and tahini spread served with warm accompaniments.', 'price' => '4.00', 'feat' => 0, 'img' => '', 'sort' => 11],

            // Salads & Soups
            ['cat' => 'salads-and-soups', 'slug' => 'ensalada-cesar-con-pollo', 'name' => 'Ensalada César con Pollo', 'desc' => 'Classic Caesar salad topped with grilled chicken.', 'elab' => 'Crisp romaine tossed in Caesar dressing with parmesan and sliced grilled chicken.', 'price' => '9.50', 'feat' => 0, 'img' => '', 'sort' => 1],
            ['cat' => 'salads-and-soups', 'slug' => 'ensalada-cesar-con-camarones', 'name' => 'Ensalada César con Camarones a la Parrilla', 'desc' => 'Caesar salad with grilled shrimp.', 'elab' => 'Crisp romaine and Caesar dressing crowned with seasoned shrimp straight from the grill.', 'price' => '15.00', 'feat' => 0, 'img' => '', 'sort' => 2],
            ['cat' => 'salads-and-soups', 'slug' => 'ensalada-sinfonia-de-lechugas', 'name' => 'Ensalada Sinfonía de Lechugas', 'desc' => 'Mixed garden greens salad.', 'elab' => 'A fresh medley of crisp lettuces dressed lightly to balance grilled main courses.', 'price' => '7.00', 'feat' => 0, 'img' => '', 'sort' => 3],
            ['cat' => 'salads-and-soups', 'slug' => 'tabule-con-quinoa', 'name' => 'Tabulé con Quinoa', 'desc' => 'Refreshing quinoa tabbouleh salad.', 'elab' => 'Cooked quinoa tossed with fresh herbs, tomato, and bright lemon dressing.', 'price' => '6.00', 'feat' => 0, 'img' => '', 'sort' => 4],
            ['cat' => 'salads-and-soups', 'slug' => 'sopa-de-tomate', 'name' => 'Sopa de tomate', 'desc' => 'Homemade natural tomato soup.', 'elab' => 'Simmered in-house from ripe tomatoes and savory aromatics for a warm, comforting starter.', 'price' => '5.00', 'feat' => 0, 'img' => '', 'sort' => 5],
            ['cat' => 'salads-and-soups', 'slug' => 'sopa-de-tortilla', 'name' => 'Sopa de Tortilla', 'desc' => 'Traditional tortilla soup.', 'elab' => 'Rich tomato-based broth served with crisp tortilla strips, cheese, and traditional garnishes.', 'price' => '5.00', 'feat' => 0, 'img' => '', 'sort' => 6],
            ['cat' => 'salads-and-soups', 'slug' => 'sopa-de-albondiga', 'name' => 'Sopa de Albondiga', 'desc' => 'Traditional Nicaraguan meatball soup.', 'elab' => 'Hearty homemade broth simmered with seasoned meatballs and garden vegetables.', 'price' => '5.00', 'feat' => 0, 'img' => '', 'sort' => 7],
            ['cat' => 'salads-and-soups', 'slug' => 'consome-de-camaron', 'name' => 'Consomé de Camarón Cantinero', 'desc' => 'Savory shrimp consommé.', 'elab' => 'Aromatic coastal shrimp broth simmered with herbs and spices.', 'price' => '11.00', 'feat' => 0, 'img' => '', 'sort' => 8],

            // Steaks & Grilled Meats (Filete de Novillo)
            ['cat' => 'steaks-and-grill', 'slug' => 'filete-don-bernando', 'name' => 'Filete Don Bernardo (1 Libra)', 'desc' => 'Signature 1 lb house-cut grilled beef tenderloin.', 'elab' => 'A generous 1-pound signature cut seared over the grill to your preferred doneness and finished for full, rich flavor.', 'price' => '33.00', 'feat' => 1, 'img' => '/assets/media/authentic/ta-steak-queso-tostones-800w.webp', 'sort' => 1],
            ['cat' => 'steaks-and-grill', 'slug' => 'tacon-alto-12oz', 'name' => 'Tacón Alto 12 oz', 'desc' => 'Thick-cut 12 oz grilled beef steak.', 'elab' => 'A hearty 12 oz center-cut steak grilled over high heat to lock in natural juices.', 'price' => '23.00', 'feat' => 1, 'img' => '', 'sort' => 2],
            ['cat' => 'steaks-and-grill', 'slug' => 'cowboy-steak', 'name' => 'Cowboy', 'desc' => 'Bone-in ribeye / cowboy cut.', 'elab' => 'Bold, well-marbled cowboy cut grilled to order for deep, smoky steakhouse character.', 'price' => '21.00', 'feat' => 1, 'img' => '', 'sort' => 3],
            ['cat' => 'steaks-and-grill', 'slug' => 'filete-el-zaguan', 'name' => 'Filete Zaguán 8 oz', 'desc' => 'Our namesake 8 oz specialty steak.', 'elab' => '8 oz house specialty steak seasoned and grilled to order with traditional accompaniments.', 'price' => '18.00', 'feat' => 1, 'img' => '/assets/media/authentic/ta-steak-queso-tostones-800w.webp', 'sort' => 4],
            ['cat' => 'steaks-and-grill', 'slug' => 'filete-jalapeno-8onz', 'name' => 'Filete Jalapeño 8 oz', 'desc' => '8 oz grilled beef fillet with jalapeño sauce, oven-broiled plantain & potato.', 'elab' => '8 oz tenderloin grilled to order and finished with a savory jalapeño sauce alongside plantain and potato.', 'price' => '18.00', 'feat' => 1, 'img' => '/assets/media/authentic/ta-filete-jalapeno-800w.webp', 'sort' => 5],
            ['cat' => 'steaks-and-grill', 'slug' => 'filete-mignon', 'name' => 'Filete Mignon 8 oz', 'desc' => '8 oz center-cut beef tenderloin.', 'elab' => 'Center-cut tenderloin grilled carefully to preserve its delicate, buttery texture and rich juices.', 'price' => '18.00', 'feat' => 1, 'img' => '', 'sort' => 6],
            ['cat' => 'steaks-and-grill', 'slug' => 'churrasco-maya-8onz', 'name' => 'Churrasco Maya 8 oz', 'desc' => '8 oz Maya-style grilled churrasco with chorizo and sides.', 'elab' => 'An 8 oz churrasco cut grilled over high heat and served with house chorizo and traditional sides.', 'price' => '18.00', 'feat' => 1, 'img' => '/assets/media/authentic/ta-churrasco-maya-800w.webp', 'sort' => 7],
            ['cat' => 'steaks-and-grill', 'slug' => 'churrasco', 'name' => 'Churrasco 8 oz', 'desc' => 'Classic 8 oz Nicaraguan grilled churrasco.', 'elab' => 'Tender beef cut grilled over high heat for a caramelized exterior and juicy center.', 'price' => '17.50', 'feat' => 1, 'img' => '/assets/media/authentic/ta-churrasco-maya-800w.webp', 'sort' => 8],
            ['cat' => 'steaks-and-grill', 'slug' => 'parrillada', 'name' => 'Parrillada', 'desc' => 'Mixed grill platter served sizzling hot.', 'elab' => 'An assortment of grilled meats cooked to order and brought hot to the table with traditional sides.', 'price' => '17.50', 'feat' => 1, 'img' => '/assets/media/authentic/ta-skewers-brocheta-800w.webp', 'sort' => 9],
            ['cat' => 'steaks-and-grill', 'slug' => 'filete-a-la-pimienta-8onz', 'name' => 'Filete a la Pimienta 8 oz', 'desc' => '8 oz peppercorn-crusted grilled steak.', 'elab' => '8 oz steak finished with cracked black peppercorn sauce for a classic steakhouse bite.', 'price' => '17.50', 'feat' => 0, 'img' => '', 'sort' => 10],
            ['cat' => 'steaks-and-grill', 'slug' => 'brocheta-el-bramadero', 'name' => 'Brocheta el Bramadero 8 oz', 'desc' => '8 oz grilled beef skewer.', 'elab' => 'Skewered beef cuts seared over the grill with smoky edges while remaining tender.', 'price' => '17.50', 'feat' => 0, 'img' => '/assets/media/authentic/ta-skewers-brocheta-800w.webp', 'sort' => 11],
            ['cat' => 'steaks-and-grill', 'slug' => 'stroganoff-8oz', 'name' => 'Stroganoff 8 oz', 'desc' => '8 oz beef tenderloin in creamy mushroom sauce.', 'elab' => 'Tender beef fillet sautéed in a savory cream and mushroom reduction.', 'price' => '17.50', 'feat' => 0, 'img' => '', 'sort' => 12],

            // Poultry & Pork
            ['cat' => 'poultry-and-pork', 'slug' => 'costilla-hermoseada', 'name' => 'Costilla de Cerdo Hermoseada', 'desc' => 'Trimmed grilled pork ribs.', 'elab' => 'Carefully trimmed pork ribs cooked patiently for tender meat and a lightly caramelized finish.', 'price' => '17.00', 'feat' => 1, 'img' => '', 'sort' => 1],
            ['cat' => 'poultry-and-pork', 'slug' => 'lomito-de-cerdo', 'name' => 'Lomito de Cerdo', 'desc' => 'Grilled pork tenderloin.', 'elab' => 'Lean pork tenderloin seasoned and grilled to order so it stays moist and flavorful.', 'price' => '14.00', 'feat' => 0, 'img' => '', 'sort' => 2],
            ['cat' => 'poultry-and-pork', 'slug' => 'filete-de-pollo-salsa', 'name' => 'Filete de Pollo en Salsa Hongo y/o Naranja', 'desc' => 'Grilled chicken breast with mushroom or orange sauce.', 'elab' => 'Tender chicken breast finished in your choice of savory mushroom or bright citrus orange sauce.', 'price' => '13.00', 'feat' => 0, 'img' => '', 'sort' => 3],
            ['cat' => 'poultry-and-pork', 'slug' => 'pincho-de-pollo-salty', 'name' => 'Pincho de Pollo Satay', 'desc' => 'Grilled chicken skewers.', 'elab' => 'Seasoned chicken pieces skewered and grilled until golden and tender throughout.', 'price' => '13.00', 'feat' => 0, 'img' => '/assets/media/authentic/ta-skewers-brocheta-800w.webp', 'sort' => 4],
            ['cat' => 'poultry-and-pork', 'slug' => 'flamenquines-de-pollo', 'name' => 'Flamenquines de Pollo', 'desc' => 'Rolled breaded chicken specialty.', 'elab' => 'Tender chicken rolled, lightly breaded, and cooked until crisp on the outside.', 'price' => '13.00', 'feat' => 0, 'img' => '', 'sort' => 5],
            ['cat' => 'poultry-and-pork', 'slug' => 'churros-de-pollo', 'name' => 'Churros de Pollo', 'desc' => 'Crispy chicken strips.', 'elab' => 'Golden-fried seasoned chicken strips served hot with dipping sauce.', 'price' => '13.00', 'feat' => 0, 'img' => '', 'sort' => 6],

            // Seafood & Fish
            ['cat' => 'seafood', 'slug' => 'salmon', 'name' => 'Salmón', 'desc' => 'Grilled salmon fillet.', 'elab' => 'Fresh salmon fillet seared on the grill with crisp skin and tender flaky center.', 'price' => '23.00', 'feat' => 1, 'img' => '/assets/media/authentic/ta-salmon-800w.webp', 'sort' => 1],
            ['cat' => 'seafood', 'slug' => 'camaron-caribeno-ajillo', 'name' => 'Camarón Caribeño y/o Ajillo', 'desc' => 'Caribbean-style or garlic butter shrimp.', 'elab' => 'Whole or peeled shrimp sautéed with roasted garlic butter or Caribbean coconut-spice sauce.', 'price' => '20.00', 'feat' => 0, 'img' => '', 'sort' => 2],
            ['cat' => 'seafood', 'slug' => 'costa-brava-corvina', 'name' => 'Corvina Costa Brava', 'desc' => 'Signature sea bass (corvina) dish.', 'elab' => 'Fresh corvina fillet prepared to order with balanced coastal seasoning.', 'price' => '17.50', 'feat' => 1, 'img' => '', 'sort' => 3],
            ['cat' => 'seafood', 'slug' => 'filete-pescado-menier', 'name' => 'Filete de Pescado en Salsa Menier', 'desc' => 'Fish fillet in brown butter & lemon meunière sauce.', 'elab' => 'Delicate fish fillet pan-seared and finished in a classic lemon-butter meunière sauce.', 'price' => '14.50', 'feat' => 0, 'img' => '', 'sort' => 4],
            ['cat' => 'seafood', 'slug' => 'filete-pescado-picata', 'name' => 'Filete de Pescado Picata', 'desc' => 'Fish fillet in lemon-caper piccata sauce.', 'elab' => 'Pan-seared fish fillet dressed in a bright citrus and caper reduction.', 'price' => '14.50', 'feat' => 0, 'img' => '', 'sort' => 5],
            ['cat' => 'seafood', 'slug' => 'corvina-en-papillote', 'name' => 'Corvina en Papillote', 'desc' => 'Parcel-steamed corvina fillet with herbs.', 'elab' => 'Fresh corvina baked gently inside parchment to seal in herbs, aromatics, and natural juices.', 'price' => '14.50', 'feat' => 0, 'img' => '', 'sort' => 6],
            ['cat' => 'seafood', 'slug' => 'churros-de-pescado', 'name' => 'Churros de Pescado', 'desc' => 'Crispy fish fingers.', 'elab' => 'Tender strips of fresh white fish lightly battered and fried until golden.', 'price' => '14.50', 'feat' => 0, 'img' => '', 'sort' => 7],

            // Fettuccine
            ['cat' => 'fettuccine', 'slug' => 'fettuccine-con-camaron', 'name' => 'Fettuccine con Camarón', 'desc' => 'Fettuccine pasta with sautéed shrimp.', 'elab' => 'Al dente fettuccine tossed with garlic-sautéed shrimp and house sauce.', 'price' => '20.00', 'feat' => 0, 'img' => '', 'sort' => 1],
            ['cat' => 'fettuccine', 'slug' => 'fettuccine-con-pescado', 'name' => 'Fettuccine con Pescado', 'desc' => 'Fettuccine pasta with fresh fish.', 'elab' => 'Fettuccine pasta paired with tender pan-seared fish.', 'price' => '14.50', 'feat' => 0, 'img' => '', 'sort' => 2],
            ['cat' => 'fettuccine', 'slug' => 'fettuccine-con-pollo', 'name' => 'Fettuccine con Pollo', 'desc' => 'Fettuccine pasta with grilled chicken.', 'elab' => 'Fettuccine tossed with sliced grilled chicken and savory sauce.', 'price' => '13.00', 'feat' => 0, 'img' => '', 'sort' => 3],
            ['cat' => 'fettuccine', 'slug' => 'fettuccine-con-pomodoro', 'name' => 'Fettuccine con Pomodoro', 'desc' => 'Classic tomato basil fettuccine.', 'elab' => 'Fettuccine folded into a slow-simmered ripe tomato and herb pomodoro sauce.', 'price' => '8.00', 'feat' => 0, 'img' => '', 'sort' => 4],

            // Nicaraguan Specialties
            ['cat' => 'nicaraguan-specialties', 'slug' => 'nicaraguita', 'name' => 'Nicaraguita 8 oz', 'desc' => 'Traditional Nicaraguan house plate.', 'elab' => 'A signature Nicaraguan platter bringing together grilled beef and traditional local accompaniments.', 'price' => '17.50', 'feat' => 1, 'img' => '/assets/media/authentic/ta-steak-queso-tostones-800w.webp', 'sort' => 1],

            // Burgers & Wraps
            ['cat' => 'main-courses', 'slug' => 'hamburguesa', 'name' => 'Hamburguesa', 'desc' => '8 oz beef burger with onion, tomato, yellow cheese, and lettuce.', 'elab' => 'An 8 oz seasoned beef patty grilled to order and served with melted cheese, lettuce, tomato, and onion.', 'price' => '9.50', 'feat' => 0, 'img' => '', 'sort' => 1],
            ['cat' => 'main-courses', 'slug' => 'wrap', 'name' => 'Wraps', 'desc' => 'Chicken wrap with tomato, lettuce, and cheese.', 'elab' => 'Tender chicken folded into a soft wrap with crisp lettuce, ripe tomato, and cheese.', 'price' => '8.50', 'feat' => 0, 'img' => '', 'sort' => 2],
            ['cat' => 'main-courses', 'slug' => 'pollos-rostizados-la-sirena', 'name' => 'Pollos rostizados la Sirena', 'desc' => 'La Sirena roasted chicken.', 'elab' => 'Slow-roasted chicken seasoned with house herbs and spices until golden-skinned and tender.', 'price' => '8.40', 'feat' => 0, 'img' => '', 'sort' => 3],

            // Desserts
            ['cat' => 'desserts', 'slug' => 'pio-v', 'name' => 'Pío V', 'desc' => 'Traditional Nicaraguan rum-soaked cake dessert.', 'elab' => 'A classic Nicaraguan sponge cake soaked in spiced sweet syrup and finished with rich custard.', 'price' => '3.00', 'feat' => 1, 'img' => '', 'sort' => 1],
            ['cat' => 'desserts', 'slug' => 'tres-leches', 'name' => 'Tres Leches', 'desc' => 'Classic three-milk sponge cake.', 'elab' => 'Light sponge cake soaked in a blend of three milks and topped with a smooth finish.', 'price' => '3.00', 'feat' => 1, 'img' => '', 'sort' => 2],
            ['cat' => 'desserts', 'slug' => 'bunuelos', 'name' => 'Buñuelos', 'desc' => 'Traditional Nicaraguan sweet fritters.', 'elab' => 'Golden-fried yuca and cheese fritters served warm with spiced cane-sugar syrup.', 'price' => '3.00', 'feat' => 0, 'img' => '', 'sort' => 3],
            ['cat' => 'desserts', 'slug' => 'flan-de-coco', 'name' => 'Flan de Coco', 'desc' => 'Coconut custard flan.', 'elab' => 'Silky baked coconut custard set in a light caramel glaze.', 'price' => '3.00', 'feat' => 0, 'img' => '', 'sort' => 4],
            ['cat' => 'desserts', 'slug' => 'mousse-de-calala', 'name' => 'Mousse de Calala', 'desc' => 'Passion fruit mousse.', 'elab' => 'Chilled, airy mousse made with bright tropical passion fruit (calala).', 'price' => '3.00', 'feat' => 0, 'img' => '', 'sort' => 5],
            ['cat' => 'desserts', 'slug' => 'cheesecake-calala-pitahaya', 'name' => 'Cheesecake de Calala y Pitahaya', 'desc' => 'Passion fruit and dragon fruit cheesecake.', 'elab' => 'Creamy cheesecake topped with vibrant Nicaraguan passion fruit and dragon fruit glaze.', 'price' => '3.00', 'feat' => 0, 'img' => '', 'sort' => 6],
            ['cat' => 'desserts', 'slug' => 'tiramisu', 'name' => 'Tiramisú', 'desc' => 'Classic Italian coffee-layered dessert.', 'elab' => 'Espresso-soaked sponge layered with rich mascarpone cream and cocoa.', 'price' => '3.00', 'feat' => 0, 'img' => '/assets/media/authentic/ta-chocolate-cake-800w.webp', 'sort' => 7],
            ['cat' => 'desserts', 'slug' => 'pai-de-limon', 'name' => 'Pai de Limón', 'desc' => 'Key lime pie.', 'elab' => 'Tangy citrus custard set in a crisp biscuit crust.', 'price' => '3.00', 'feat' => 0, 'img' => '', 'sort' => 8],
            ['cat' => 'desserts', 'slug' => 'icacos-de-miel', 'name' => 'Icacos de Miel', 'desc' => 'Sweetened cocoplum preserve.', 'elab' => 'Traditional Nicaraguan cocoplums simmered slowly in spiced sweet syrup until tender.', 'price' => '2.50', 'feat' => 0, 'img' => '', 'sort' => 9],

            // Beverages & Bar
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
