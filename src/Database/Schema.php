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
        self::ensureTimelineColumns($pdo, $driver);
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
    source_label TEXT NOT NULL DEFAULT '',
    source_url TEXT NOT NULL DEFAULT '',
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
    source_label VARCHAR(200) NOT NULL DEFAULT '',
    source_url VARCHAR(500) NOT NULL DEFAULT '',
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

    private static function ensureTimelineColumns(PDO $pdo, string $driver): void
    {
        $cols = [];
        if ($driver === 'mysql') {
            $rows = $pdo->query("SHOW COLUMNS FROM timeline_events")->fetchAll();
            foreach ($rows as $r) {
                $cols[] = (string) $r['Field'];
            }
        } else {
            $rows = $pdo->query("PRAGMA table_info(timeline_events)")->fetchAll();
            foreach ($rows as $r) {
                $cols[] = (string) $r['name'];
            }
        }

        if (!in_array('source_label', $cols, true)) {
            $pdo->exec($driver === 'mysql'
                ? "ALTER TABLE timeline_events ADD COLUMN source_label VARCHAR(200) NOT NULL DEFAULT '' AFTER description"
                : "ALTER TABLE timeline_events ADD COLUMN source_label TEXT NOT NULL DEFAULT ''");
        }
        if (!in_array('source_url', $cols, true)) {
            $pdo->exec($driver === 'mysql'
                ? "ALTER TABLE timeline_events ADD COLUMN source_url VARCHAR(500) NOT NULL DEFAULT '' AFTER source_label"
                : "ALTER TABLE timeline_events ADD COLUMN source_url TEXT NOT NULL DEFAULT ''");
        }
    }

    private static function seedDefaults(PDO $pdo): void
    {
        $timelineCount = (int) $pdo->query('SELECT COUNT(*) FROM timeline_events')->fetchColumn();
        $events = [
            ['2001', 'A Family Table in Granada', 'Restaurante El Zaguán opens on Av. la Sirena, on the east side of Granada Cathedral, with a family commitment to grilled meats and Nicaraguan cooking.', '', '', 1],
            ['2003', 'Plans to expand El Zaguán', 'In 2003, Nicaragua’s tourism institute (INTUR) approved plans to expand El Zaguán. The proposed expansion included an event room designed to accommodate 60 guests.', 'Read the official notice in La Gaceta (Spanish PDF)', 'https://sajurin.enriquebolanos.org/docs/Gaceta%20No.%20188%20lunes%2006%20de%20Octubre%20de%202003.pdf#page=8', 2],
            ['2011–2016', 'Registered Trademark & International Press', 'Restaurante El Zaguán holds a registered trademark in Nicaragua protecting the exclusivity of its logo, while earning features in Condé Nast Traveler (2013), Los Angeles Times (2014), Lonely Planet (2016), and The Huffington Post (2016).', '', '', 3],
            ['2026–2027', 'SICCS Certification & Granada Best in Travel 2027', 'Awarded the SICCS quality & sustainability certificate by SITCA and CATA Centroamérica, welcoming travelers as Granada, Nicaragua is named among Lonely Planet’s Best in Travel 2027 top 50 destinations worldwide.', '', '', 4],
        ];
        if ($timelineCount === 0) {
            $stmt = $pdo->prepare(
                'INSERT INTO timeline_events (year_label, title, description, source_label, source_url, sort_order) VALUES (:year, :title, :desc, :slabel, :surl, :sort)'
            );
            foreach ($events as [$y, $t, $d, $sl, $su, $s]) {
                $stmt->execute([':year' => $y, ':title' => $t, ':desc' => $d, ':slabel' => $sl, ':surl' => $su, ':sort' => $s]);
            }
        } else {
            $hasOld = (int) $pdo->query("SELECT COUNT(*) FROM timeline_events WHERE year_label = '2001–Present'")->fetchColumn();
            if ($hasOld > 0) {
                $pdo->exec('DELETE FROM timeline_events');
                $stmt = $pdo->prepare(
                    'INSERT INTO timeline_events (year_label, title, description, source_label, source_url, sort_order) VALUES (:year, :title, :desc, :slabel, :surl, :sort)'
                );
                foreach ($events as [$y, $t, $d, $sl, $su, $s]) {
                    $stmt->execute([':year' => $y, ':title' => $t, ':desc' => $d, ':slabel' => $sl, ':surl' => $su, ':sort' => $s]);
                }
            } else {
                $has2003 = (int) $pdo->query("SELECT COUNT(*) FROM timeline_events WHERE year_label = '2003'")->fetchColumn();
                if ($has2003 === 0) {
                    $pdo->exec("UPDATE timeline_events SET sort_order = 3 WHERE year_label = '2011–2016'");
                    $pdo->exec("UPDATE timeline_events SET sort_order = 4 WHERE year_label = '2026–2027'");
                    $ins2003 = $pdo->prepare(
                        'INSERT INTO timeline_events (year_label, title, description, source_label, source_url, sort_order) VALUES (:year, :title, :desc, :slabel, :surl, :sort)'
                    );
                    $ins2003->execute([
                        ':year' => $events[1][0],
                        ':title' => $events[1][1],
                        ':desc' => $events[1][2],
                        ':slabel' => $events[1][3],
                        ':surl' => $events[1][4],
                        ':sort' => $events[1][5],
                    ]);
                }
            }
        }

        $settingsCount = (int) $pdo->query('SELECT COUNT(*) FROM site_settings')->fetchColumn();
        if ($settingsCount === 0) {
            $stmt = $pdo->prepare('INSERT INTO site_settings (setting_key, setting_value) VALUES (:k, :v)');
            $defaults = [
                'address' => 'Av. la Sirena, Granada, Nicaragua (east side of Granada Cathedral)',
                'phone_primary' => '+505 2552-2522',
                'phone_secondary' => '+505 8886-6099',
                'whatsapp_orders' => '+505 8886-6099',
                'whatsapp_order_url' => 'https://api.whatsapp.com/send?phone=50588866099',
                'delivery_info' => 'Dine-in, takeaway, and local delivery available.',
                'opening_hours' => 'Daily · 12:00 PM – 9:00 PM (12:00 – 21:00)',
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
            // Ensure existing databases stay synced with verified Place URLs, WhatsApp, and Hours
            $upd = $pdo->prepare('UPDATE site_settings SET setting_value = :v WHERE setting_key = :k');
            $upd->execute([':k' => 'google_maps_url', ':v' => ReviewsData::GOOGLE_MAPS_PLACE_URL]);
            $upd->execute([':k' => 'tripadvisor_url', ':v' => ReviewsData::TRIPADVISOR_URL]);
            $upd->execute([':k' => 'whatsapp_orders', ':v' => '+505 8886-6099']);
            $upd->execute([':k' => 'whatsapp_order_url', ':v' => 'https://api.whatsapp.com/send?phone=50588866099']);
            $upd->execute([':k' => 'opening_hours', ':v' => 'Daily · 12:00 PM – 9:00 PM (12:00 – 21:00)']);
            $pdo->exec("DELETE FROM site_settings WHERE setting_key = 'whatsapp_alt'");
        }
    }

    private static function syncTripadvisorCatalog(PDO $pdo): void
    {
        $categories = [
            ['starters', 'Starters & Appetizers', 'First tastes from the grill, coastal citrus, and Granada street classics', 1, 1],
            ['salads-and-soups', 'Salads & Soups', 'Crisp garden greens and slow-simmered house broths', 2, 1],
            ['steaks-and-grill', 'Steaks & Grilled Meats', 'Hand-cut tenderloins, Nicaraguan churrasco, and platters straight from the fire', 3, 1],
            ['poultry-and-pork', 'Poultry & Pork', 'Glazed ribs, tenderloin cuts, and golden-seared poultry', 4, 1],
            ['seafood', 'Seafood & Fish', 'Fresh coastal catch finished with bright citrus, garlic, and herbs', 5, 1],
            ['fettuccine', 'Fettuccine Pasta', 'Silky ribbon pasta tossed to order with coastal and grill pairings', 6, 1],
            ['nicaraguan-specialties', 'Nicaraguan Specialties', 'Time-honored regional plates rooted in Granada’s kitchen', 7, 1],
            ['main-courses', 'Burgers & Wraps', 'Hearty grill-seared classics served with crisp garden garnishes', 8, 1],
            ['desserts', 'Desserts', 'Traditional Nicaraguan sweets, tropical mousses, and timeless cakes', 9, 1],
            ['beverages', 'Beverages & Bar', 'Fresh tropical fruit refreshments, aromatic coffee, and chilled pours', 10, 1],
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
            ['cat' => 'starters', 'slug' => 'chorizo-el-zaguan', 'name' => 'Chorizo el Zaguán', 'desc' => 'House-made Nicaraguan chorizo, smoky and richly spiced.', 'elab' => 'Seasoned in-house with warm spices and seared over open heat until blistered on the outside and juicy at the center.', 'price' => '7.00', 'feat' => 1, 'img' => '/assets/media/authentic/ta-churrasco-maya-800w.webp', 'sort' => 1],
            ['cat' => 'starters', 'slug' => 'chorizo-el-zaguan-1-libra', 'name' => 'Chorizo El Zaguán (1 Libra)', 'desc' => 'A full pound of our signature grilled chorizo for the table.', 'elab' => 'One generous pound of house-seasoned chorizo blistered over the grill and served sizzling hot to share.', 'price' => '12.50', 'feat' => 0, 'img' => '', 'sort' => 2],
            ['cat' => 'starters', 'slug' => 'vigoron-granadino', 'name' => 'Vigoron granadino', 'desc' => 'Granada’s iconic trio of steamed yuca, crisp chicharrón, and tangy cabbage.', 'elab' => 'Velvety boiled yuca crowned with golden-crisp chicharrón and bright, vinegar-kissed cabbage curtido.', 'price' => '5.00', 'feat' => 1, 'img' => '', 'sort' => 3],
            ['cat' => 'starters', 'slug' => 'ceviche', 'name' => 'Ceviche', 'desc' => 'Bright citrus-cured fish with avocado, red onion, and sweet corn.', 'elab' => 'Delicate cubes of fresh catch cured in brisk lime juice with crisp red onion, creamy avocado, and fresh herbs.', 'price' => '8.50', 'feat' => 1, 'img' => '/assets/media/authentic/ta-ceviche-800w.webp', 'sort' => 4],
            ['cat' => 'starters', 'slug' => 'ceviche-mixto', 'name' => 'Ceviche Mixto', 'desc' => 'Coastal medley of fish and shellfish cured in fresh citrus.', 'elab' => 'Tender fish and coastal shellfish brightened in fresh lime with avocado, red onion, and garden herbs.', 'price' => '18.00', 'feat' => 0, 'img' => '/assets/media/authentic/ta-ceviche-800w.webp', 'sort' => 5],
            ['cat' => 'starters', 'slug' => 'coctel-de-camarones', 'name' => 'Coctel de camarones', 'desc' => 'Chilled shrimp in a vibrant, savory tomato-citrus cocktail.', 'elab' => 'Plump poached shrimp served cold in a balanced, tangy tomato and citrus sauce with crisp aromatics.', 'price' => '12.00', 'feat' => 0, 'img' => '', 'sort' => 6],
            ['cat' => 'starters', 'slug' => 'carpaccio-de-salmon', 'name' => 'Carpaccio de Salmón', 'desc' => 'Paper-thin ribbons of salmon dressed with citrus, olive oil, and capers.', 'elab' => 'Chilled salmon sliced fine and finished with extra-virgin olive oil, bright lemon, and briny capers.', 'price' => '13.00', 'feat' => 0, 'img' => '', 'sort' => 7],
            ['cat' => 'starters', 'slug' => 'tostones-con-queso-y-frijoles', 'name' => 'Tostones con Queso y Frijoles', 'desc' => 'Crisp twice-fried plantains with Nicaraguan cheese and velvety beans.', 'elab' => 'Golden-pressed green plantains paired with warm, slow-cooked refried beans and traditional Nicaraguan cheese.', 'price' => '5.00', 'feat' => 0, 'img' => '/assets/media/authentic/ta-steak-queso-tostones-800w.webp', 'sort' => 8],
            ['cat' => 'starters', 'slug' => 'tacos-de-res', 'name' => 'Tacos de res', 'desc' => 'Warm tortillas filled with savory, grill-seared beef.', 'elab' => 'Finely seasoned beef seared on the grill and folded into warm tortillas with fresh, crisp garnishes.', 'price' => '7.00', 'feat' => 0, 'img' => '', 'sort' => 9],
            ['cat' => 'starters', 'slug' => 'bandeja-charcuterie-board', 'name' => 'Bandeja Charcuterie Board', 'desc' => 'An inviting table board of cured meats and cheeses.', 'elab' => 'Carefully arranged cured cuts and cheeses designed for unhurried conversation before the main course.', 'price' => '7.00', 'feat' => 0, 'img' => '', 'sort' => 10],
            ['cat' => 'starters', 'slug' => 'hummus', 'name' => 'Hummus', 'desc' => 'Silky chickpea and tahini spread with warm accompaniments.', 'elab' => 'Whisked to a smooth, velvety texture with chickpea, sesame tahini, and a hint of bright citrus.', 'price' => '4.00', 'feat' => 0, 'img' => '', 'sort' => 11],

            // Salads & Soups
            ['cat' => 'salads-and-soups', 'slug' => 'ensalada-cesar-con-pollo', 'name' => 'Ensalada César con Pollo', 'desc' => 'Crisp romaine and savory Caesar dressing crowned with grilled chicken.', 'elab' => 'Chilled romaine leaves tossed with parmesan and classic Caesar dressing, topped with tender sliced chicken.', 'price' => '9.50', 'feat' => 0, 'img' => '', 'sort' => 1],
            ['cat' => 'salads-and-soups', 'slug' => 'ensalada-cesar-con-camarones', 'name' => 'Ensalada César con Camarones a la Parrilla', 'desc' => 'Crisp Caesar greens paired with smoky, grill-kissed shrimp.', 'elab' => 'Romaine and aged cheese dressed lightly and finished with seasoned shrimp straight off the grill.', 'price' => '15.00', 'feat' => 0, 'img' => '', 'sort' => 2],
            ['cat' => 'salads-and-soups', 'slug' => 'ensalada-sinfonia-de-lechugas', 'name' => 'Ensalada Sinfonía de Lechugas', 'desc' => 'A fresh, crisp medley of garden greens.', 'elab' => 'Tender mixed lettuces dressed lightly to bring brightness and balance alongside rich grilled cuts.', 'price' => '7.00', 'feat' => 0, 'img' => '', 'sort' => 3],
            ['cat' => 'salads-and-soups', 'slug' => 'tabule-con-quinoa', 'name' => 'Tabulé con Quinoa', 'desc' => 'Herb-forward quinoa salad brightened with tomato and lemon.', 'elab' => 'Fluffy quinoa folded with finely chopped garden herbs, ripe tomato, and a clean citrus dressing.', 'price' => '6.00', 'feat' => 0, 'img' => '', 'sort' => 4],
            ['cat' => 'salads-and-soups', 'slug' => 'sopa-de-tomate', 'name' => 'Sopa de tomate', 'desc' => 'Velvety house-simmered soup of sun-ripened tomatoes.', 'elab' => 'Slow-simmered in our kitchen from ripe tomatoes and gentle aromatics for a warm, comforting spoonful.', 'price' => '5.00', 'feat' => 0, 'img' => '', 'sort' => 5],
            ['cat' => 'salads-and-soups', 'slug' => 'sopa-de-tortilla', 'name' => 'Sopa de Tortilla', 'desc' => 'Aromatic tomato broth with crisp tortilla ribbons and cheese.', 'elab' => 'Richly seasoned broth finished with golden-crisp tortilla strips and melted cheese.', 'price' => '5.00', 'feat' => 0, 'img' => '', 'sort' => 6],
            ['cat' => 'salads-and-soups', 'slug' => 'sopa-de-albondiga', 'name' => 'Sopa de Albondiga', 'desc' => 'Homestyle Nicaraguan broth with tender seasoned meatballs.', 'elab' => 'Comforting, slow-simmered broth filled with hand-rolled meatballs and garden vegetables.', 'price' => '5.00', 'feat' => 0, 'img' => '', 'sort' => 7],
            ['cat' => 'salads-and-soups', 'slug' => 'consome-de-camaron', 'name' => 'Consomé de Camarón Cantinero', 'desc' => 'Deep, aromatic coastal shrimp consommé.', 'elab' => 'Delicate shrimp broth simmered with coastal herbs and warm spices for a restorative starter.', 'price' => '11.00', 'feat' => 0, 'img' => '', 'sort' => 8],

            // Steaks & Grilled Meats (Filete de Novillo)
            ['cat' => 'steaks-and-grill', 'slug' => 'filete-don-bernando', 'name' => 'Filete Don Bernardo (1 Libra)', 'desc' => 'Our grand 1 lb house-cut tenderloin, seared for depth and tenderness.', 'elab' => 'A full-pound centerpiece cut grilled to your exact doneness, resting briefly so every slice remains remarkably juicy.', 'price' => '33.00', 'feat' => 1, 'img' => '/assets/media/authentic/ta-steak-queso-tostones-800w.webp', 'sort' => 1],
            ['cat' => 'steaks-and-grill', 'slug' => 'tacon-alto-12oz', 'name' => 'Tacón Alto 12 oz', 'desc' => 'Thick, generous 12 oz center-cut steak with bold grill char.', 'elab' => 'Seared over high heat to build a savory crust while keeping the thick 12 oz center tender and succulent.', 'price' => '23.00', 'feat' => 1, 'img' => '', 'sort' => 2],
            ['cat' => 'steaks-and-grill', 'slug' => 'cowboy-steak', 'name' => 'Cowboy', 'desc' => 'Richly marbled bone-in cut with unmistakable steakhouse aroma.', 'elab' => 'Grilled over brisk heat to render its natural marbling and deliver deep, smoky flavor in every bite.', 'price' => '21.00', 'feat' => 1, 'img' => '', 'sort' => 3],
            ['cat' => 'steaks-and-grill', 'slug' => 'filete-el-zaguan', 'name' => 'Filete Zaguán 8 oz', 'desc' => 'Our namesake 8 oz steak, balanced with classic house sides.', 'elab' => 'Hand-trimmed 8 oz fillet seasoned simply and grilled to order, served with traditional accompaniments.', 'price' => '18.00', 'feat' => 1, 'img' => '/assets/media/authentic/ta-steak-queso-tostones-800w.webp', 'sort' => 4],
            ['cat' => 'steaks-and-grill', 'slug' => 'filete-jalapeno-8onz', 'name' => 'Filete Jalapeño 8 oz', 'desc' => 'Tender 8 oz beef fillet glazed in savory jalapeño sauce with plantain and potato.', 'elab' => 'Grilled to order and finished with a warm, aromatic jalapeño reduction alongside oven-broiled plantain and potato.', 'price' => '18.00', 'feat' => 1, 'img' => '/assets/media/authentic/ta-filete-jalapeno-800w.webp', 'sort' => 5],
            ['cat' => 'steaks-and-grill', 'slug' => 'filete-mignon', 'name' => 'Filete Mignon 8 oz', 'desc' => 'Velvety 8 oz center-cut tenderloin with a delicate, buttery finish.', 'elab' => 'Carefully seared to preserve the tenderloin’s natural delicacy, yielding a melt-in-the-mouth center.', 'price' => '18.00', 'feat' => 1, 'img' => '', 'sort' => 6],
            ['cat' => 'steaks-and-grill', 'slug' => 'churrasco-maya-8onz', 'name' => 'Churrasco Maya 8 oz', 'desc' => '8 oz grilled churrasco paired with smoky house chorizo and sides.', 'elab' => 'Char-grilled beef cut served alongside our house chorizo and traditional Nicaraguan accompaniments.', 'price' => '18.00', 'feat' => 1, 'img' => '/assets/media/authentic/ta-churrasco-maya-800w.webp', 'sort' => 7],
            ['cat' => 'steaks-and-grill', 'slug' => 'churrasco', 'name' => 'Churrasco 8 oz', 'desc' => 'Classic 8 oz Nicaraguan churrasco, crisp-edged and deeply savory.', 'elab' => 'Grilled over lively heat for a caramelized exterior and a tender, juicy heart in the Nicaraguan tradition.', 'price' => '17.50', 'feat' => 1, 'img' => '/assets/media/authentic/ta-churrasco-maya-800w.webp', 'sort' => 8],
            ['cat' => 'steaks-and-grill', 'slug' => 'parrillada', 'name' => 'Parrillada', 'desc' => 'A generous mixed grill platter brought sizzling to the table.', 'elab' => 'An assortment of fire-grilled cuts cooked to order and served hot with smoky, traditional sides for sharing.', 'price' => '17.50', 'feat' => 1, 'img' => '/assets/media/authentic/ta-skewers-brocheta-800w.webp', 'sort' => 9],
            ['cat' => 'steaks-and-grill', 'slug' => 'filete-a-la-pimienta-8onz', 'name' => 'Filete a la Pimienta 8 oz', 'desc' => '8 oz tenderloin crusted with aromatic cracked black peppercorn.', 'elab' => 'Seared to order and bathed in a warm, peppercorn-infused reduction for a bold, classic finish.', 'price' => '17.50', 'feat' => 0, 'img' => '', 'sort' => 10],
            ['cat' => 'steaks-and-grill', 'slug' => 'brocheta-el-bramadero', 'name' => 'Brocheta el Bramadero 8 oz', 'desc' => '8 oz fire-kissed beef skewer with crisp, smoky edges.', 'elab' => 'Hand-cut pieces of beef threaded and seared over open heat so every bite stays tender and aromatic.', 'price' => '17.50', 'feat' => 0, 'img' => '/assets/media/authentic/ta-skewers-brocheta-800w.webp', 'sort' => 11],
            ['cat' => 'steaks-and-grill', 'slug' => 'stroganoff-8oz', 'name' => 'Stroganoff 8 oz', 'desc' => '8 oz beef tenderloin folded into a rich, earthy mushroom cream sauce.', 'elab' => 'Tender strips of beef fillet gently simmered in a velvety mushroom and cream reduction.', 'price' => '17.50', 'feat' => 0, 'img' => '', 'sort' => 12],

            // Poultry & Pork
            ['cat' => 'poultry-and-pork', 'slug' => 'costilla-hermoseada', 'name' => 'Costilla de Cerdo Hermoseada', 'desc' => 'Patiently cooked pork ribs with a lightly caramelized glaze.', 'elab' => 'Trimmed pork ribs cooked until fork-tender and finished over the grill for a smoky, savory crust.', 'price' => '17.00', 'feat' => 1, 'img' => '', 'sort' => 1],
            ['cat' => 'poultry-and-pork', 'slug' => 'lomito-de-cerdo', 'name' => 'Lomito de Cerdo', 'desc' => 'Lean, juicy pork tenderloin grilled to golden perfection.', 'elab' => 'Seasoned gently and seared over the grill so the tenderloin remains moist and delicately flavored.', 'price' => '14.00', 'feat' => 0, 'img' => '', 'sort' => 2],
            ['cat' => 'poultry-and-pork', 'slug' => 'filete-de-pollo-salsa', 'name' => 'Filete de Pollo en Salsa Hongo y/o Naranja', 'desc' => 'Grilled chicken breast finished in earthy mushroom or bright orange sauce.', 'elab' => 'Seared chicken breast glazed to order in your choice of savory mushroom cream or citrus-orange reduction.', 'price' => '13.00', 'feat' => 0, 'img' => '', 'sort' => 3],
            ['cat' => 'poultry-and-pork', 'slug' => 'pincho-de-pollo-salty', 'name' => 'Pincho de Pollo Satay', 'desc' => 'Golden-seared chicken skewers with warm savory seasoning.', 'elab' => 'Tender cuts of chicken threaded on skewers and grilled until lightly charred outside and juicy within.', 'price' => '13.00', 'feat' => 0, 'img' => '/assets/media/authentic/ta-skewers-brocheta-800w.webp', 'sort' => 4],
            ['cat' => 'poultry-and-pork', 'slug' => 'flamenquines-de-pollo', 'name' => 'Flamenquines de Pollo', 'desc' => 'Crisp golden-breaded rolled chicken specialty.', 'elab' => 'Delicately rolled chicken breast, lightly breaded and cooked until crisp and golden on the exterior.', 'price' => '13.00', 'feat' => 0, 'img' => '', 'sort' => 5],
            ['cat' => 'poultry-and-pork', 'slug' => 'churros-de-pollo', 'name' => 'Churros de Pollo', 'desc' => 'Crisp, golden-fried chicken strips served hot.', 'elab' => 'Seasoned strips of tender chicken fried to a light crunch and paired with house dipping sauce.', 'price' => '13.00', 'feat' => 0, 'img' => '', 'sort' => 6],

            // Seafood & Fish
            ['cat' => 'seafood', 'slug' => 'salmon', 'name' => 'Salmón', 'desc' => 'Crisp-skinned grilled salmon fillet with a tender, flaky heart.', 'elab' => 'Fresh salmon seared cleanly on the grill to lock in its natural richness and delicate flake.', 'price' => '23.00', 'feat' => 1, 'img' => '/assets/media/authentic/ta-salmon-800w.webp', 'sort' => 1],
            ['cat' => 'seafood', 'slug' => 'camaron-caribeno-ajillo', 'name' => 'Camarón Caribeño y/o Ajillo', 'desc' => 'Plump shrimp sautéed in roasted garlic butter or Caribbean coconut spice.', 'elab' => 'Fresh shrimp cooked briskly in aromatic garlic butter or a warm, spiced Caribbean-style sauce.', 'price' => '20.00', 'feat' => 0, 'img' => '', 'sort' => 2],
            ['cat' => 'seafood', 'slug' => 'costa-brava-corvina', 'name' => 'Corvina Costa Brava', 'desc' => 'Signature sea bass fillet finished with bright coastal seasoning.', 'elab' => 'Fresh corvina prepared to order, balancing delicate white fish with vibrant coastal aromatics.', 'price' => '17.50', 'feat' => 1, 'img' => '', 'sort' => 3],
            ['cat' => 'seafood', 'slug' => 'filete-pescado-menier', 'name' => 'Filete de Pescado en Salsa Menier', 'desc' => 'Pan-seared fish fillet bathed in nutty brown butter and lemon.', 'elab' => 'Tender white fish lightly seared and finished in classic French-inspired lemon and browned-butter sauce.', 'price' => '14.50', 'feat' => 0, 'img' => '', 'sort' => 4],
            ['cat' => 'seafood', 'slug' => 'filete-pescado-picata', 'name' => 'Filete de Pescado Picata', 'desc' => 'Delicate fish fillet brightened with lemon, butter, and capers.', 'elab' => 'Pan-seared fillet dressed in a lively citrus and caper reduction that highlights the freshness of the catch.', 'price' => '14.50', 'feat' => 0, 'img' => '', 'sort' => 5],
            ['cat' => 'seafood', 'slug' => 'corvina-en-papillote', 'name' => 'Corvina en Papillote', 'desc' => 'Corvina fillet gently steamed in parchment with herbs and aromatics.', 'elab' => 'Sealed in parchment so the sea bass steams in its own juices alongside fragrant herbs and vegetables.', 'price' => '14.50', 'feat' => 0, 'img' => '', 'sort' => 6],
            ['cat' => 'seafood', 'slug' => 'churros-de-pescado', 'name' => 'Churros de Pescado', 'desc' => 'Lightly battered, crisp golden strips of white fish.', 'elab' => 'Fresh white fish cut into tender strips, crisped to a light golden finish and served piping hot.', 'price' => '14.50', 'feat' => 0, 'img' => '', 'sort' => 7],

            // Fettuccine
            ['cat' => 'fettuccine', 'slug' => 'fettuccine-con-camaron', 'name' => 'Fettuccine con Camarón', 'desc' => 'Ribbon pasta tossed with garlic-seared shrimp and savory sauce.', 'elab' => 'Al dente fettuccine folded together with plump sautéed shrimp and a smooth, aromatic house sauce.', 'price' => '20.00', 'feat' => 0, 'img' => '', 'sort' => 1],
            ['cat' => 'fettuccine', 'slug' => 'fettuccine-con-pescado', 'name' => 'Fettuccine con Pescado', 'desc' => 'Silky fettuccine paired with tender pan-seared white fish.', 'elab' => 'Freshly cooked fettuccine tossed gently with flaky fish fillet and balanced coastal seasoning.', 'price' => '14.50', 'feat' => 0, 'img' => '', 'sort' => 2],
            ['cat' => 'fettuccine', 'slug' => 'fettuccine-con-pollo', 'name' => 'Fettuccine con Pollo', 'desc' => 'Fettuccine pasta crowned with tender slices of grilled chicken.', 'elab' => 'Warm ribbon pasta coated in savory sauce and topped with seasoned chicken straight from the grill.', 'price' => '13.00', 'feat' => 0, 'img' => '', 'sort' => 3],
            ['cat' => 'fettuccine', 'slug' => 'fettuccine-con-pomodoro', 'name' => 'Fettuccine con Pomodoro', 'desc' => 'Classic fettuccine in a bright, slow-simmered tomato basil sauce.', 'elab' => 'Al dente fettuccine tossed in a fragrant, house-simmered ripe tomato and herb pomodoro.', 'price' => '8.00', 'feat' => 0, 'img' => '', 'sort' => 4],

            // Nicaraguan Specialties
            ['cat' => 'nicaraguan-specialties', 'slug' => 'nicaraguita', 'name' => 'Nicaraguita 8 oz', 'desc' => 'A celebratory 8 oz Nicaraguan plate uniting grilled beef and local classics.', 'elab' => 'Tender grilled beef accompanied by traditional Nicaraguan sides—fried cheese, plantain, and savory garnishes.', 'price' => '17.50', 'feat' => 1, 'img' => '/assets/media/authentic/ta-steak-queso-tostones-800w.webp', 'sort' => 1],

            // Burgers & Wraps
            ['cat' => 'main-courses', 'slug' => 'hamburguesa', 'name' => 'Hamburguesa', 'desc' => 'Generous 8 oz grilled beef burger with melted cheese and crisp greens.', 'elab' => 'An 8 oz seasoned beef patty seared on the grill and layered with melted yellow cheese, lettuce, tomato, and onion.', 'price' => '9.50', 'feat' => 0, 'img' => '', 'sort' => 1],
            ['cat' => 'main-courses', 'slug' => 'wrap', 'name' => 'Wraps', 'desc' => 'Tender grilled chicken folded with fresh lettuce, tomato, and cheese.', 'elab' => 'Seasoned chicken breast wrapped warm with crisp greens, ripe tomato, and cheese for a lighter plate.', 'price' => '8.50', 'feat' => 0, 'img' => '', 'sort' => 2],
            ['cat' => 'main-courses', 'slug' => 'pollos-rostizados-la-sirena', 'name' => 'Pollos rostizados la Sirena', 'desc' => 'Golden-roasted chicken seasoned in the La Sirena house tradition.', 'elab' => 'Slow-roasted until crisp-skinned and aromatic with herbs, yielding tender meat throughout.', 'price' => '8.40', 'feat' => 0, 'img' => '', 'sort' => 3],

            // Desserts
            ['cat' => 'desserts', 'slug' => 'pio-v', 'name' => 'Pío V', 'desc' => 'Nicaragua’s beloved celebration cake bathed in warm spiced syrup and custard.', 'elab' => 'A tender sponge soaked in cinnamon-and-rum syrup, crowned with silky vanilla custard and a dusting of spice.', 'price' => '3.00', 'feat' => 1, 'img' => '', 'sort' => 1],
            ['cat' => 'desserts', 'slug' => 'tres-leches', 'name' => 'Tres Leches', 'desc' => 'Airy sponge steeped in three milks with a cloud-soft finish.', 'elab' => 'Delicate sponge cake drenched in a balanced blend of three milks and topped with light whipped cream.', 'price' => '3.00', 'feat' => 1, 'img' => '', 'sort' => 2],
            ['cat' => 'desserts', 'slug' => 'bunuelos', 'name' => 'Buñuelos', 'desc' => 'Crisp golden yuca-and-cheese fritters drizzled in warm cane syrup.', 'elab' => 'Fried until crisp outside and pillowy inside, served warm with spiced Nicaraguan cane-sugar miel.', 'price' => '3.00', 'feat' => 0, 'img' => '', 'sort' => 3],
            ['cat' => 'desserts', 'slug' => 'flan-de-coco', 'name' => 'Flan de Coco', 'desc' => 'Silky baked coconut custard glistening under amber caramel.', 'elab' => 'Slow-baked coconut custard with a smooth, delicate texture and rich toasted-sugar caramel.', 'price' => '3.00', 'feat' => 0, 'img' => '', 'sort' => 4],
            ['cat' => 'desserts', 'slug' => 'mousse-de-calala', 'name' => 'Mousse de Calala', 'desc' => 'Chilled, airy passion fruit mousse with bright tropical tang.', 'elab' => 'Whipped to a light, velvety finish using fresh Nicaraguan calala for a clean, vibrant ending.', 'price' => '3.00', 'feat' => 0, 'img' => '', 'sort' => 5],
            ['cat' => 'desserts', 'slug' => 'cheesecake-calala-pitahaya', 'name' => 'Cheesecake de Calala y Pitahaya', 'desc' => 'Creamy cheesecake crowned with passion fruit and dragon fruit glaze.', 'elab' => 'Rich baked cheesecake balanced by a jewel-toned Nicaraguan calala and pitahaya fruit reduction.', 'price' => '3.00', 'feat' => 0, 'img' => '', 'sort' => 6],
            ['cat' => 'desserts', 'slug' => 'tiramisu', 'name' => 'Tiramisú', 'desc' => 'Espresso-soaked sponge layered with mascarpone cream and dark cocoa.', 'elab' => 'Delicate sponge steeped in freshly pulled espresso and layered with velvety mascarpone.', 'price' => '3.00', 'feat' => 0, 'img' => '/assets/media/authentic/ta-chocolate-cake-800w.webp', 'sort' => 7],
            ['cat' => 'desserts', 'slug' => 'pai-de-limon', 'name' => 'Pai de Limón', 'desc' => 'Bright, tangy key lime custard in a crisp golden crust.', 'elab' => 'Smooth citrus-lime filling balanced between tartness and sweetness over a buttery biscuit base.', 'price' => '3.00', 'feat' => 0, 'img' => '', 'sort' => 8],
            ['cat' => 'desserts', 'slug' => 'icacos-de-miel', 'name' => 'Icacos de Miel', 'desc' => 'Traditional cocoplums slow-simmered in spiced sweet syrup.', 'elab' => 'Heritage Nicaraguan fruit poached gently in cinnamon-infused syrup until tender and jewel-like.', 'price' => '2.50', 'feat' => 0, 'img' => '', 'sort' => 9],

            // Beverages & Bar
            ['cat' => 'beverages', 'slug' => 'refrescos-naturales', 'name' => 'Refrescos naturales', 'desc' => 'Chilled seasonal refreshments pressed from fresh tropical fruit.', 'elab' => 'Prepared fresh with Nicaragua’s seasonal orchard fruits and served ice-cold to refresh the palate.', 'price' => '2.00', 'feat' => 1, 'img' => '', 'sort' => 1],
            ['cat' => 'beverages', 'slug' => 'san-pellegrino', 'name' => 'San Pellegrino', 'desc' => 'Crisp, finely sparkling Italian mineral water.', 'elab' => 'Served chilled with lively effervescence to cleanse the palate between courses.', 'price' => '3.00', 'feat' => 0, 'img' => '', 'sort' => 2],
            ['cat' => 'beverages', 'slug' => 'gaseosas-en-lata', 'name' => 'Gaseosas en lata', 'desc' => 'Ice-cold canned soft drinks.', 'elab' => 'Chilled and served fresh at your table.', 'price' => '2.00', 'feat' => 0, 'img' => '', 'sort' => 3],
            ['cat' => 'beverages', 'slug' => 'gaseosas', 'name' => 'Gaseosas', 'desc' => 'Chilled classic soft drinks.', 'elab' => 'Served cold over ice.', 'price' => '1.75', 'feat' => 0, 'img' => '', 'sort' => 4],
            ['cat' => 'beverages', 'slug' => 'cafe-expresso', 'name' => 'Cafe expresso', 'desc' => 'Rich, aromatic espresso pulled hot for the final chapter of your meal.', 'elab' => 'Extracted fresh with a warm crema, ideal alongside Pío V, Tres Leches, or quiet conversation.', 'price' => '2.00', 'feat' => 1, 'img' => '', 'sort' => 5],
            ['cat' => 'beverages', 'slug' => 'cafe', 'name' => 'Cafe', 'desc' => 'Freshly brewed hot coffee, smooth and comforting.', 'elab' => 'Brewed fresh to order and served warm at the table.', 'price' => '1.00', 'feat' => 0, 'img' => '', 'sort' => 6],
            ['cat' => 'beverages', 'slug' => 'agua', 'name' => 'Agua', 'desc' => 'Pure, chilled bottled water.', 'elab' => 'Served cold.', 'price' => '1.25', 'feat' => 0, 'img' => '', 'sort' => 7],
        ];
    }
}
