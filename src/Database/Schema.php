<?php

declare(strict_types=1);

namespace App\Database;

use App\Data\MenuCatalogData;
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
        self::ensureReservationColumns($pdo, $driver);
        self::seedDefaults($pdo);
        self::syncPdfMenuCatalog($pdo);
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
    contact_email TEXT NOT NULL DEFAULT '',
    contact_phone TEXT NOT NULL DEFAULT '',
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
    section_group TEXT NOT NULL DEFAULT 'food',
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
    portion_label TEXT NOT NULL DEFAULT '',
    dietary_tags TEXT NOT NULL DEFAULT '',
    brand_logo TEXT NOT NULL DEFAULT '',
    price_usd TEXT NOT NULL DEFAULT '',
    price_usd_alt TEXT NOT NULL DEFAULT '',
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
    contact_value VARCHAR(220) NOT NULL,
    contact_type VARCHAR(16) NOT NULL,
    contact_email VARCHAR(160) NOT NULL DEFAULT '',
    contact_phone VARCHAR(40) NOT NULL DEFAULT '',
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
    section_group VARCHAR(24) NOT NULL DEFAULT 'food',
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
    portion_label VARCHAR(120) NOT NULL DEFAULT '',
    dietary_tags VARCHAR(120) NOT NULL DEFAULT '',
    brand_logo VARCHAR(64) NOT NULL DEFAULT '',
    price_usd VARCHAR(32) NOT NULL DEFAULT '',
    price_usd_alt VARCHAR(32) NOT NULL DEFAULT '',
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
        if (!in_array('portion_label', $cols, true)) {
            $pdo->exec($driver === 'mysql'
                ? "ALTER TABLE menu_items ADD COLUMN portion_label VARCHAR(120) NOT NULL DEFAULT '' AFTER elaboration"
                : "ALTER TABLE menu_items ADD COLUMN portion_label TEXT NOT NULL DEFAULT ''");
        }
        if (!in_array('dietary_tags', $cols, true)) {
            $pdo->exec($driver === 'mysql'
                ? "ALTER TABLE menu_items ADD COLUMN dietary_tags VARCHAR(120) NOT NULL DEFAULT '' AFTER portion_label"
                : "ALTER TABLE menu_items ADD COLUMN dietary_tags TEXT NOT NULL DEFAULT ''");
        }
        if (!in_array('brand_logo', $cols, true)) {
            $pdo->exec($driver === 'mysql'
                ? "ALTER TABLE menu_items ADD COLUMN brand_logo VARCHAR(64) NOT NULL DEFAULT '' AFTER dietary_tags"
                : "ALTER TABLE menu_items ADD COLUMN brand_logo TEXT NOT NULL DEFAULT ''");
        }
        if (!in_array('price_usd_alt', $cols, true)) {
            $pdo->exec($driver === 'mysql'
                ? "ALTER TABLE menu_items ADD COLUMN price_usd_alt VARCHAR(32) NOT NULL DEFAULT '' AFTER price_usd"
                : "ALTER TABLE menu_items ADD COLUMN price_usd_alt TEXT NOT NULL DEFAULT ''");
        }

        $catCols = [];
        if ($driver === 'mysql') {
            $rows = $pdo->query("SHOW COLUMNS FROM menu_categories")->fetchAll();
            foreach ($rows as $r) {
                $catCols[] = (string) $r['Field'];
            }
        } else {
            $rows = $pdo->query("PRAGMA table_info(menu_categories)")->fetchAll();
            foreach ($rows as $r) {
                $catCols[] = (string) $r['name'];
            }
        }
        if (!in_array('section_group', $catCols, true)) {
            $pdo->exec($driver === 'mysql'
                ? "ALTER TABLE menu_categories ADD COLUMN section_group VARCHAR(24) NOT NULL DEFAULT 'food' AFTER subtitle"
                : "ALTER TABLE menu_categories ADD COLUMN section_group TEXT NOT NULL DEFAULT 'food'");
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

    private static function ensureReservationColumns(PDO $pdo, string $driver): void
    {
        $cols = [];
        if ($driver === 'mysql') {
            $rows = $pdo->query("SHOW COLUMNS FROM reservations")->fetchAll();
            foreach ($rows as $r) {
                $cols[] = (string) $r['Field'];
            }
        } else {
            $rows = $pdo->query("PRAGMA table_info(reservations)")->fetchAll();
            foreach ($rows as $r) {
                $cols[] = (string) $r['name'];
            }
        }

        if (!in_array('contact_email', $cols, true)) {
            $pdo->exec($driver === 'mysql'
                ? "ALTER TABLE reservations ADD COLUMN contact_email VARCHAR(160) NOT NULL DEFAULT '' AFTER contact_type"
                : "ALTER TABLE reservations ADD COLUMN contact_email TEXT NOT NULL DEFAULT ''");
        }
        if (!in_array('contact_phone', $cols, true)) {
            $pdo->exec($driver === 'mysql'
                ? "ALTER TABLE reservations ADD COLUMN contact_phone VARCHAR(40) NOT NULL DEFAULT '' AFTER contact_email"
                : "ALTER TABLE reservations ADD COLUMN contact_phone TEXT NOT NULL DEFAULT ''");
        }
    }

    private static function seedDefaults(PDO $pdo): void
    {
        $timelineCount = (int) $pdo->query('SELECT COUNT(*) FROM timeline_events')->fetchColumn();
        $events = [
            ['2001', 'A Family Table in Granada', 'Restaurante El Zaguán opens on Av. la Sirena, on the east side of Granada Cathedral, with a family commitment to grilled meats and Nicaraguan cooking.', '', '', 1],
            ['2003', 'Plans to expand El Zaguán', 'In 2003, Nicaragua’s tourism institute (INTUR) approved plans to expand El Zaguán. The proposed expansion included an event room designed to accommodate 60 guests.', 'Read the official notice in La Gaceta (Spanish PDF)', 'https://sajurin.enriquebolanos.org/docs/Gaceta%20No.%20188%20lunes%2006%20de%20Octubre%20de%202003.pdf#page=8', 2],
            ['2011–2016', 'Registered Trademark & International Press', 'Restaurante El Zaguán holds a registered trademark in Nicaragua protecting the exclusivity of its logo, while earning features in Condé Nast Traveler (2013), Los Angeles Times (2014), Lonely Planet (2016), and The Huffington Post (2016).', '', '', 3],
            ['2026–2027', 'SICCS Certification (In Progress) & Granada Best in Travel 2027', 'Currently in the process of obtaining the SICCS quality & sustainability certification from SITCA and CATA Centroamérica, welcoming travelers as Granada, Nicaragua is named among Lonely Planet’s Best in Travel 2027 top 50 destinations worldwide.', '', '', 4],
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
                $updSiccs = $pdo->prepare(
                    "UPDATE timeline_events SET title = :title, description = :desc WHERE year_label = '2026–2027' AND description LIKE 'Awarded the SICCS%'"
                );
                $updSiccs->execute([
                    ':title' => $events[3][1],
                    ':desc' => $events[3][2],
                ]);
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

    private static function syncPdfMenuCatalog(PDO $pdo): void
    {
        $verStmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = 'menu_catalog_version' LIMIT 1");
        $verStmt->execute();
        $currentVer = (string) ($verStmt->fetchColumn() ?: '');

        if ($currentVer === MenuCatalogData::VERSION) {
            return;
        }

        // Replace legacy menu completely so there are no stale items or conflicts
        $pdo->exec('DELETE FROM menu_items');
        $pdo->exec('DELETE FROM menu_categories');

        $insCat = $pdo->prepare(
            'INSERT INTO menu_categories (slug, name, subtitle, section_group, sort_order, is_active)
             VALUES (:slug, :name, :sub, :grp, :sort, 1)'
        );
        $catIds = [];
        foreach (MenuCatalogData::categories() as [$slug, $name, $sub, $grp, $sort]) {
            $insCat->execute([
                ':slug' => $slug,
                ':name' => $name,
                ':sub' => $sub,
                ':grp' => $grp,
                ':sort' => $sort,
            ]);
            $catIds[$slug] = (int) $pdo->lastInsertId();
        }

        $insItem = $pdo->prepare(
            'INSERT INTO menu_items (
                category_id, slug, name, description, elaboration,
                portion_label, dietary_tags, brand_logo,
                price_usd, price_usd_alt,
                is_featured, is_available, image_path, sort_order
             ) VALUES (
                :cat_id, :slug, :name, :desc, :elab,
                :portion, :dietary, :brand_logo,
                :price, :price_alt,
                :feat, 1, :img, :sort
             )'
        );

        foreach (MenuCatalogData::items() as $row) {
            $insItem->execute([
                ':cat_id' => $catIds[$row['cat']],
                ':slug' => $row['slug'],
                ':name' => $row['name'],
                ':desc' => $row['desc'],
                ':elab' => $row['elab'],
                ':portion' => $row['portion'] ?? '',
                ':dietary' => $row['dietary'] ?? '',
                ':brand_logo' => $row['brand_logo'] ?? '',
                ':price' => $row['price'],
                ':price_alt' => $row['price_alt'] ?? '',
                ':feat' => $row['feat'] ?? 0,
                ':img' => $row['img'] ?? '',
                ':sort' => $row['sort'],
            ]);
        }

        $driver = (string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
        if ($driver === 'mysql') {
            $updVer = $pdo->prepare(
                "INSERT INTO site_settings (setting_key, setting_value) VALUES ('menu_catalog_version', :v)
                 ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)"
            );
        } else {
            $updVer = $pdo->prepare(
                "INSERT OR REPLACE INTO site_settings (setting_key, setting_value) VALUES ('menu_catalog_version', :v)"
            );
        }
        $updVer->execute([':v' => MenuCatalogData::VERSION]);
    }
}
