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

        self::seedDefaults($pdo);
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
    name TEXT NOT NULL,
    description TEXT NOT NULL DEFAULT '',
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
    name VARCHAR(160) NOT NULL,
    description VARCHAR(500) NOT NULL DEFAULT '',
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
                ['Today', 'Dine-In, Takeaway & Delivery', 'Welcoming families, Granada residents, and international travelers in the historic center, while offering live ordering via OlaClick for in-store dining, takeaway, and local delivery.', 3],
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
                'opening_hours' => 'Hours are confirmed directly by phone or on our official OlaClick Info page.',
                'google_maps_url' => 'https://www.google.com/maps/search/?api=1&query=11.93132936%2C-85.953472',
                'waze_url' => 'https://waze.com/ul?ll=11.93132936,-85.953472&navigate=yes',
                'olaclick_menu_url' => 'https://elzaguan.olaclick.menu/products',
                'olaclick_info_url' => 'https://elzaguan.ola.click/info',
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
            ['starters', 'Starters', 'House-made soups, traditional Nicaraguan starters, and fresh seafood', 1, 1],
            ['steaks-and-grill', 'Steaks & Grilled Meats', 'Signature grilled cuts, churrasco, ribs, and skewers', 2, 1],
            ['nicaraguan-specialties', 'Nicaraguan Specialties', 'Traditional local plates and house favorites', 3, 1],
            ['seafood', 'Seafood', 'Fresh coastal selections from the kitchen', 4, 1],
            ['main-courses', 'Main Courses', 'Burgers, wraps, and roasted chicken', 5, 1],
            ['desserts', 'Desserts', 'Traditional Nicaraguan sweets and house desserts', 6, 1],
            ['beverages', 'Beverages', 'Natural fruit juices, soft drinks, water, and coffee', 7, 1],
            ['cocktails-and-wine', 'Cocktails & Wine', 'Bar offerings — live selection and pricing pending OlaClick verification', 8, 1],
        ];

        $catStmt = $pdo->prepare(
            'INSERT INTO menu_categories (slug, name, subtitle, sort_order, is_active) VALUES (:slug, :name, :sub, :sort, :active)'
        );
        $catIds = [];
        foreach ($categories as [$slug, $name, $sub, $sort, $active]) {
            $catStmt->execute([':slug' => $slug, ':name' => $name, ':sub' => $sub, ':sort' => $sort, ':active' => $active]);
            $catIds[$slug] = (int) $pdo->lastInsertId();
        }

        // Verified OlaClick catalog (checked 2026-12-02)
        $items = [
            ['starters', 'Sopa de tomate', 'Homemade natural tomato soup.', '4.00', 0, 1, '', 1],
            ['starters', 'Chorizo el Zaguán', 'House-made chorizo.', '6.00', 1, 1, '', 2],
            ['starters', 'Vigoron granadino', 'Traditional Granada yuca, chicharrón, and cabbage salad.', '4.00', 1, 1, '', 3],

            ['steaks-and-grill', 'Filete Don Bernando', 'Signature house-cut grilled steak.', '25.00', 1, 1, '/assets/media/authentic/el-zaguan-steak-overhead-2026-07-12-800w.webp', 1],
            ['steaks-and-grill', 'Parrillada', 'Mixed grill selection.', '16.00', 1, 1, '', 2],
            ['steaks-and-grill', 'Filete el Zaguan', 'House specialty grilled steak.', '15.00', 1, 1, '/assets/media/authentic/el-zaguan-steak-dining-2026-07-12-800w.webp', 3],
            ['steaks-and-grill', 'Churrasco', 'Classic grilled churrasco.', '15.00', 1, 1, '', 4],
            ['steaks-and-grill', 'Churrasco Maya 8onz', '8 oz Maya-style grilled churrasco.', '15.00', 0, 1, '', 5],
            ['steaks-and-grill', 'Filete Mignon', 'Tenderloin filet cut.', '15.00', 1, 1, '', 6],
            ['steaks-and-grill', 'Filete jalapeño 8onz', '8 oz grilled steak with jalapeño finish.', '15.00', 0, 1, '', 7],
            ['steaks-and-grill', 'Filete a la pimienta 8onz', '8 oz peppercorn-crusted grilled steak.', '15.00', 0, 1, '', 8],
            ['steaks-and-grill', 'Brocheta el bramadero', 'Grilled meat skewer.', '15.00', 0, 1, '', 9],
            ['steaks-and-grill', 'Costilla Hermoseada', 'Trimmed grilled pork ribs.', '14.50', 1, 1, '', 10],
            ['steaks-and-grill', 'Pincho de pollo salty', 'Grilled chicken skewer.', '12.00', 0, 1, '', 11],

            ['nicaraguan-specialties', 'Nicaraguita', 'Traditional Nicaraguan house plate.', '15.00', 1, 1, '', 1],

            ['seafood', 'Costa brava Corvina', 'Seafood option featuring corvina.', '16.00', 1, 1, '', 1],
            ['seafood', 'Coctel de camarones', 'Chilled shrimp cocktail.', '11.00', 0, 1, '', 2],
            ['seafood', 'Ceviche', 'Fresh citrus-cured ceviche.', '7.00', 1, 1, '', 3],

            ['main-courses', 'Pollos rostizados la Sirena', 'La Sirena roasted chicken.', '8.40', 0, 1, '', 1],
            ['main-courses', 'Hamburguesa', '8 oz beef burger with onion, tomato, yellow cheese, and lettuce.', '7.50', 0, 1, '', 2],
            ['main-courses', 'Wrap', 'Chicken wrap with tomato, lettuce, and cheese.', '7.00', 0, 1, '', 3],

            ['desserts', 'Pío V', 'Traditional Nicaraguan rum-soaked cake dessert.', '2.50', 1, 1, '', 1],
            ['desserts', 'Buñuelos', 'Traditional Nicaraguan sweet fritters.', '2.50', 0, 1, '', 2],
            ['desserts', 'Tres Leches', 'Classic three-milk sponge cake.', '2.50', 1, 1, '', 3],
            ['desserts', 'Flan de Coco', 'Coconut custard flan.', '2.50', 0, 1, '', 4],
            ['desserts', 'Icacos de Miel', 'Sweetened cocoplum preserve.', '2.50', 0, 1, '', 5],
            ['desserts', 'Mousse de calala', 'Passion fruit mousse.', '2.50', 0, 1, '', 6],

            ['beverages', 'Refrescos naturales', 'Variety of natural fruit refreshments.', '2.00', 1, 1, '', 1],
            ['beverages', 'San Pellegrino', 'Sparkling mineral water.', '3.00', 0, 1, '', 2],
            ['beverages', 'Gaseosas en lata', 'Canned soft drinks.', '2.00', 0, 1, '', 3],
            ['beverages', 'Gaseosas', 'Soft drinks.', '1.75', 0, 1, '', 4],
            ['beverages', 'Cafe expresso', 'Espresso coffee.', '2.00', 1, 1, '', 5],
            ['beverages', 'Cafe', 'Brewed coffee.', '1.00', 0, 1, '', 6],
            ['beverages', 'Agua', 'Bottled water.', '1.25', 0, 1, '', 7],
        ];

        $itemStmt = $pdo->prepare(
            'INSERT INTO menu_items (category_id, name, description, price_usd, is_featured, is_available, image_path, sort_order)
             VALUES (:cat_id, :name, :desc, :price, :feat, :avail, :img, :sort)'
        );
        foreach ($items as [$slug, $name, $desc, $price, $feat, $avail, $img, $sort]) {
            $itemStmt->execute([
                ':cat_id' => $catIds[$slug],
                ':name' => $name,
                ':desc' => $desc,
                ':price' => $price,
                ':feat' => $feat,
                ':avail' => $avail,
                ':img' => $img,
                ':sort' => $sort,
            ]);
        }
    }
}
