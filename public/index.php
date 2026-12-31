<?php

declare(strict_types=1);

// Serve static assets when running PHP's built-in development server
if (PHP_SAPI === 'cli-server') {
    $reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $candidate = __DIR__ . $reqPath;
    if ($reqPath !== '/' && is_file($candidate)) {
        return false;
    }
}

$rootDir = dirname(__DIR__);

spl_autoload_register(static function (string $class) use ($rootDir): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = $rootDir . '/src/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

use App\Auth\StaffAuth;
use App\Config\Env;
use App\Data\JournalData;
use App\Data\ReviewsData;
use App\Database\Connection;
use App\Database\Schema;
use App\Models\Inquiry;
use App\Models\Menu;
use App\Models\Reservation;
use App\Models\SiteConfig;
use App\Models\Timeline;
use App\Security\Csrf;
use App\Security\Headers;
use App\Security\RateLimiter;
use App\Security\Session;
use App\Support\PublicRoutes;

Env::load($rootDir . '/.env');
date_default_timezone_set(Env::get('APP_TIMEZONE', 'America/Managua'));

$isHttps = Headers::isHttps();
Headers::send($isHttps);
Session::start($isHttps);

$pdo = Connection::get();
Schema::migrate($pdo);

$siteConfig = SiteConfig::all($pdo);

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
if ($method === 'HEAD') {
    $method = 'GET';
}
$rawPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$rawQuery = (string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_QUERY) ?? '');

$configuredUrl = rtrim(Env::get('APP_URL', ''), '/');
$baseUrl = ($configuredUrl !== '' && !str_contains($configuredUrl, 'example.com'))
    ? $configuredUrl
    : 'https://elzaguangranada.com';

$path = $rawPath === '/' ? '/' : rtrim($rawPath, '/');
$findMenu = static fn (string $slug): ?array => Menu::findBySlug($pdo, $slug);
$findArticle = static fn (string $slug): ?array => JournalData::findBySlug($slug);
$legacy = $method === 'GET' ? PublicRoutes::legacy($path, $findMenu) : [];
$querySuffix = $rawQuery !== '' ? '?' . $rawQuery : '';

// Resolve legacy aliases before slash normalization; preserve existing query parameters.
if (isset($legacy['redirect'])) {
    header('Location: ' . $baseUrl . $legacy['redirect'] . $querySuffix, true, 301);
    exit;
}

// Unknown routes return a direct 404, not a 301 that ends in a 404.
if ($method === 'GET'
    && $rawPath !== '/'
    && !str_contains(basename($path), '.')
    && $rawPath !== $path . '/'
    && PublicRoutes::isPage($path, $findMenu, $findArticle, $legacy)) {
    header('Location: ' . $baseUrl . $path . '/' . $querySuffix, true, 301);
    exit;
}

// SEO: robots.txt
if ($path === '/robots.txt' && $method === 'GET') {
    header('Content-Type: text/plain; charset=UTF-8');
    echo "User-agent: *\n";
    echo "Allow: /\n";
    echo "Disallow: /staff\n";
    echo "Disallow: /staff/\n";
    echo "Disallow: /reservations\n";
    echo "Disallow: /bin/\n";
    echo "Disallow: /src/\n";
    echo "Disallow: /storage/\n\n";
    echo "Sitemap: {$baseUrl}/sitemap.xml\n";
    exit;
}

// SEO: Dynamic sitemap.xml
if ($path === '/sitemap.xml' && $method === 'GET') {
    header('Content-Type: application/xml; charset=UTF-8');
    $xmlEsc = static fn (string $v): string => htmlspecialchars($v, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    $today = date('Y-m-d');

    $staticUrls = [
        ['/', 'weekly', '1.0', $today],
        ['/menu/', 'weekly', '0.9', $today],
        ['/beverages/', 'weekly', '0.9', $today],
        ['/steaks-and-grill/', 'monthly', '0.8', $today],
        ['/our-story/', 'monthly', '0.8', $today],
        ['/granada/', 'monthly', '0.8', $today],
        ['/guest-reviews/', 'weekly', '0.8', $today],
        ['/private-events/', 'monthly', '0.7', $today],
        ['/catering/', 'monthly', '0.7', $today],
        ['/contact/', 'monthly', '0.8', $today],
        ['/journal/', 'weekly', '0.9', $today],
    ];

    echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
    echo "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
    foreach ($staticUrls as [$loc, $freq, $prio, $lastmod]) {
        echo "  <url>\n";
        echo '    <loc>' . $xmlEsc($baseUrl . $loc) . "</loc>\n";
        echo "    <lastmod>{$lastmod}</lastmod>\n";
        echo "    <changefreq>{$freq}</changefreq>\n";
        echo "    <priority>{$prio}</priority>\n";
        echo "  </url>\n";
    }

    foreach (Menu::categoriesWithItems($pdo, true) as $cat) {
        foreach ($cat['items'] as $item) {
            if ((string) $item['slug'] === '') {
                continue;
            }
            echo "  <url>\n";
            echo '    <loc>' . $xmlEsc($baseUrl . '/menu/' . $item['slug'] . '/') . "</loc>\n";
            echo "    <lastmod>{$today}</lastmod>\n";
            echo "    <changefreq>monthly</changefreq>\n";
            echo "    <priority>0.7</priority>\n";
            echo "  </url>\n";
        }
    }

    $shrimp = PublicRoutes::legacy(PublicRoutes::SHRIMP_PATH, $findMenu);
    if (isset($shrimp['choices'])
        && count(array_filter($shrimp['choices'], static fn (array $item): bool => (int) $item['is_available'] === 1)) === 2) {
        echo "  <url>\n";
        echo '    <loc>' . $xmlEsc($baseUrl . PublicRoutes::SHRIMP_PATH . '/') . "</loc>\n";
        echo "  </url>\n";
    }

    foreach (JournalData::articles() as $art) {
        echo "  <url>\n";
        echo '    <loc>' . $xmlEsc($baseUrl . '/journal/' . $art['slug'] . '/') . "</loc>\n";
        echo '    <lastmod>' . $xmlEsc($art['date']) . "</lastmod>\n";
        echo "    <changefreq>monthly</changefreq>\n";
        echo "    <priority>0.8</priority>\n";
        echo "  </url>\n";
    }
    echo "</urlset>\n";
    exit;
}

$restaurantSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'Restaurant',
    '@id' => $baseUrl . '/#restaurant',
    'name' => 'Restaurante El Zaguán',
    'description' => 'Family restaurant in Granada, Nicaragua specializing in grilled meats and traditional Nicaraguan dishes on Av. la Sirena, east side of Granada Cathedral.',
    'url' => $baseUrl . '/',
    'image' => [
        $baseUrl . '/og.png',
        $baseUrl . '/assets/media/authentic/ta-interior-grill-room-1200w.jpg',
    ],
    'telephone' => $siteConfig['phone_primary'] ?? '+505 2552-2522',
    'servesCuisine' => ['Nicaraguan', 'Steakhouse', 'Grilled Meats', 'Seafood'],
    'foundingDate' => '2001',
    'acceptsReservations' => true,
    'openingHoursSpecification' => [
        '@type' => 'OpeningHoursSpecification',
        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
        'opens' => '12:00',
        'closes' => '21:00',
    ],
    'menu' => $baseUrl . '/menu/',
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => 'Av. la Sirena, east side of Granada Cathedral',
        'addressLocality' => 'Granada',
        'addressRegion' => 'Granada',
        'addressCountry' => 'NI',
    ],
    'geo' => [
        '@type' => 'GeoCoordinates',
        'latitude' => 11.9296264,
        'longitude' => -85.9526062,
    ],
    'hasMap' => $siteConfig['google_maps_url'] ?? ReviewsData::GOOGLE_MAPS_PLACE_URL,
    'sameAs' => [
        $siteConfig['instagram_url'] ?? 'https://www.instagram.com/elzaguan_granada/',
        $siteConfig['facebook_url'] ?? 'https://www.facebook.com/ElZaguanNic',
        $siteConfig['tripadvisor_url'] ?? ReviewsData::TRIPADVISOR_URL,
    ],
];

$websiteSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'WebSite',
    '@id' => $baseUrl . '/#website',
    'url' => $baseUrl . '/',
    'name' => 'Restaurante El Zaguán',
    'inLanguage' => 'en',
    'publisher' => ['@id' => $baseUrl . '/#restaurant'],
];

$makeBreadcrumbs = static function (string $name, string $routePath) use ($baseUrl): array {
    return [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $name, 'item' => $baseUrl . $routePath],
        ],
    ];
};

$render = static function (string $view, array $vars = []) use ($rootDir, $siteConfig, $path, $baseUrl, $restaurantSchema): void {
    $vars['siteConfig'] = $siteConfig;
    $vars['currentPath'] = $vars['currentPath'] ?? $path;
    $canonicalPath = ($path === '/' || str_starts_with($path, '/staff')) ? $path : ($path . '/');
    $vars['canonicalUrl'] = $vars['canonicalUrl'] ?? ($baseUrl . $canonicalPath);
    $vars['ogImage'] = $vars['ogImage'] ?? ($baseUrl . '/og.png');
    if (!empty($vars['isNotFound'])) {
        $vars['robotsMeta'] = 'noindex, follow';
        $vars['jsonLdSchemas'] = [];
    } elseif (str_starts_with($path, '/staff')) {
        $vars['robotsMeta'] = 'noindex, nofollow';
    } else {
        $existingSchemas = $vars['jsonLdSchemas'] ?? [];
        $hasRestaurant = false;
        foreach ($existingSchemas as $s) {
            if (($s['@type'] ?? '') === 'Restaurant') {
                $hasRestaurant = true;
                break;
            }
        }
        if (!$hasRestaurant) {
            array_unshift($existingSchemas, $restaurantSchema);
        }
        $vars['jsonLdSchemas'] = $existingSchemas;
    }
    extract($vars, EXTR_SKIP);
    ob_start();
    require $rootDir . '/src/Views/' . $view . '.php';
    $content = (string) ob_get_clean();
    require $rootDir . '/src/Views/layout.php';
};

$renderHome = static function (array $extra = []) use ($render, $pdo, $restaurantSchema, $websiteSchema): void {
    $featured = array_values(array_filter(
        Menu::itemsByCategorySlugs($pdo, ['appetizers', 'veal-steaks', 'seafood-and-fish', 'desserts']),
        static fn (array $item): bool => (int) $item['is_featured'] === 1
    ));
    $defaults = [
        'pageTitle' => 'Restaurante El Zaguán | Grilled Meats & Nicaraguan Cuisine in Granada, Nicaragua',
        'pageDescription' => 'Family restaurant on Av. la Sirena, east side of Granada Cathedral in Granada, Nicaragua, serving charcoal-grilled steaks and Nicaraguan dishes since 2001.',
        'bodyClass' => '',
        'csrfToken' => Csrf::token(),
        'formRenderedAt' => (int) ($_SESSION['form_rendered_at'] ?? time()),
        'formErrors' => [],
        'formOld' => [],
        'reservationSubmitted' => false,
        'reservationId' => null,
        'rateLimitError' => null,
        'featuredMenuItems' => array_slice($featured, 0, 8),
        'timelineEvents' => Timeline::all($pdo),
        'jsonLdSchemas' => [$websiteSchema, $restaurantSchema],
    ];
    $render('home', array_merge($defaults, $extra));
};

// 1. Homepage
if ($path === '/' && $method === 'GET') {
    $submitted = !empty($_SESSION['res_submitted']);
    $resId = isset($_SESSION['res_id']) ? (int) $_SESSION['res_id'] : null;
    unset($_SESSION['res_submitted'], $_SESSION['res_id']);

    if (empty($_SESSION['form_rendered_at'])) {
        $_SESSION['form_rendered_at'] = time();
    }

    $renderHome([
        'formRenderedAt' => (int) $_SESSION['form_rendered_at'],
        'reservationSubmitted' => $submitted,
        'reservationId' => $resId,
    ]);
    exit;
}

if ($path === '/reservations' && $method === 'POST') {
    $csrfOk = Csrf::verify($_POST['csrf_token'] ?? null);
    $honeypot = trim((string) ($_POST['company_website'] ?? ''));
    $renderedAt = (int) ($_POST['form_rendered_at'] ?? 0);
    $elapsed = time() - $renderedAt;

    $formOld = [
        'guest_name' => (string) ($_POST['guest_name'] ?? ''),
        'contact_email' => (string) ($_POST['contact_email'] ?? ''),
        'contact_phone' => (string) ($_POST['contact_phone'] ?? ''),
        'requested_date' => (string) ($_POST['requested_date'] ?? ''),
        'requested_time' => (string) ($_POST['requested_time'] ?? ''),
        'party_size' => (string) ($_POST['party_size'] ?? '2'),
        'notes' => (string) ($_POST['notes'] ?? ''),
    ];

    if (!$csrfOk) {
        $renderHome(['formRenderedAt' => time(), 'formOld' => $formOld, 'rateLimitError' => 'Your form session expired. Please submit your request again.']);
        exit;
    }

    if ($honeypot !== '' || $renderedAt <= 0 || $elapsed < 2) {
        $_SESSION['res_submitted'] = true;
        $_SESSION['res_id'] = 0;
        header('Location: /#reservations', true, 303);
        exit;
    }

    $ip = RateLimiter::clientIp();
    if (RateLimiter::isLimited($pdo, 'public_reservation', $ip, 5, 900)) {
        $renderHome(['formRenderedAt' => time(), 'formOld' => $formOld, 'rateLimitError' => 'Too many reservation requests from your connection. Please wait a few minutes or call us directly.']);
        exit;
    }

    $validation = Reservation::validate($_POST);
    if (!$validation['ok']) {
        $renderHome(['formErrors' => $validation['errors'], 'formOld' => $formOld]);
        exit;
    }

    RateLimiter::hit($pdo, 'public_reservation', $ip);
    $newId = Reservation::create($pdo, $validation['data']);
    Csrf::rotate();
    $_SESSION['form_rendered_at'] = time();
    $_SESSION['res_submitted'] = true;
    $_SESSION['res_id'] = $newId;

    header('Location: /#reservations', true, 303);
    exit;
}

// 2. Internal Pages
if ($path === '/menu' && $method === 'GET') {
    $render('pages/menu', [
        'pageTitle' => 'Our Menu | Restaurante El Zaguán — Granada, Nicaragua',
        'pageDescription' => 'Explore the food and dessert menu of Restaurante El Zaguán: appetizers, salads, soups, steaks, chicken, pork, seafood, fettuccine, and desserts.',
        'menuCategories' => Menu::categoriesWithItems($pdo, false, 'food'),
        'jsonLdSchemas' => [$makeBreadcrumbs('Our Menu', '/menu/')],
    ]);
    exit;
}

if ($path === '/beverages' && $method === 'GET') {
    $render('pages/beverages', [
        'pageTitle' => 'Beverages & Bar | Restaurante El Zaguán — Granada, Nicaragua',
        'pageDescription' => 'Explore our full drinks menu: natural fruit refreshments, coffee, national and foreign beers, Flor de Caña rums and seltzers, wines, cocktails, and digestifs.',
        'beverageCategories' => Menu::categoriesWithItems($pdo, false, 'beverage'),
        'jsonLdSchemas' => [$makeBreadcrumbs('Beverages & Bar', '/beverages/')],
    ]);
    exit;
}

if ($method === 'GET' && $path === PublicRoutes::SHRIMP_PATH && isset($legacy['choices'])) {
    $render('pages/shrimp_choices', [
        'pageTitle' => 'Caribbean & Garlic Shrimp | Restaurante El Zaguán — Granada, Nicaragua',
        'pageDescription' => 'Explore two current shrimp preparations at El Zaguán: Camarón Caribeño and Camarón Ajillo o a la Parrilla.',
        'choices' => $legacy['choices'],
        'jsonLdSchemas' => [$makeBreadcrumbs('Shrimp Preparations', PublicRoutes::SHRIMP_PATH . '/')],
    ]);
    exit;
}

if (str_starts_with($path, '/menu/') && $method === 'GET') {
    $slug = substr($path, strlen('/menu/'));
    $item = Menu::findBySlug($pdo, $slug);
    if ($item !== null) {
        $menuItemSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'MenuItem',
            'name' => $item['name'],
            'description' => ($item['description'] !== '' ? $item['description'] . ' ' : '') . $item['elaboration'],
            'url' => $baseUrl . '/menu/' . $item['slug'] . '/',
        ];
        if ((string) $item['price_usd'] !== '') {
            $menuItemSchema['offers'] = [
                '@type' => 'Offer',
                'price' => $item['price_usd'],
                'priceCurrency' => 'USD',
                'availability' => (int) $item['is_available'] === 1 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            ];
        }
        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Our Menu', 'item' => $baseUrl . '/menu/'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $item['name'], 'item' => $baseUrl . '/menu/' . $item['slug'] . '/'],
            ],
        ];
        $render('pages/menu_item', [
            'pageTitle' => $item['name'] . ' | Our Menu — Restaurante El Zaguán',
            'pageDescription' => ($item['description'] !== '' ? $item['description'] : $item['name']) . ' — ' . $item['elaboration'],
            'item' => $item,
            'relatedItems' => Menu::relatedInCategory($pdo, (int) $item['category_id'], (int) $item['id'], 4),
            'ogImage' => (string) $item['image_path'] !== '' ? ($baseUrl . $item['image_path']) : ($baseUrl . '/og.png'),
            'jsonLdSchemas' => [$menuItemSchema, $breadcrumbSchema],
        ]);
        exit;
    }
}

if ($path === '/steaks-and-grill' && $method === 'GET') {
    $render('pages/steaks_and_grill', [
        'pageTitle' => 'Steaks & The Art of the Grill | Restaurante El Zaguán — Granada, Nicaragua',
        'pageDescription' => 'Try Nicaraguan churrasco, Churrasco Maya, and shared Parrillada platters at Restaurante El Zaguán in Granada, Nicaragua.',
        'grillItems' => Menu::itemsByCategorySlugs($pdo, ['veal-steaks']),
        'jsonLdSchemas' => [$makeBreadcrumbs('Steaks & The Grill', '/steaks-and-grill/')],
    ]);
    exit;
}

if ($path === '/our-story' && $method === 'GET') {
    $render('pages/our_story', [
        'pageTitle' => 'Our Story | Restaurante El Zaguán — Granada, Nicaragua (Since 2001)',
        'pageDescription' => 'Learn about Restaurante El Zaguán, a family-owned restaurant beside Granada Cathedral in Granada, Nicaragua serving grilled meats and Nicaraguan dishes since 2001.',
        'timelineEvents' => Timeline::all($pdo),
        'jsonLdSchemas' => [$makeBreadcrumbs('Our Story', '/our-story/')],
    ]);
    exit;
}

if ($path === '/granada' && $method === 'GET') {
    $render('pages/granada', [
        'pageTitle' => 'Dining in Granada, Nicaragua | Restaurante El Zaguán',
        'pageDescription' => 'Visit Restaurante El Zaguán on Av. la Sirena beside Granada Cathedral—where colonial heritage meets Nicaraguan gastronomy.',
        'jsonLdSchemas' => [$makeBreadcrumbs('Granada, Nicaragua', '/granada/')],
    ]);
    exit;
}

if ($path === '/guest-reviews' && $method === 'GET') {
    $render('pages/guest_reviews', [
        'pageTitle' => 'Guest Reviews | Restaurante El Zaguán — Granada, Nicaragua',
        'pageDescription' => 'Read independent guest reviews of Restaurante El Zaguán in Granada, Nicaragua on Tripadvisor and Google Maps.',
        'jsonLdSchemas' => [$makeBreadcrumbs('Guest Reviews', '/guest-reviews/')],
    ]);
    exit;
}

// Inquiry Pages (/private-events, /catering, /contact)
$inquiryPages = [
    '/private-events' => [
        'type' => 'private_event',
        'view' => 'pages/private_events',
        'title' => 'Private Dining & Group Events | Restaurante El Zaguán — Granada, Nicaragua',
        'desc' => 'Request group dinner availability for family gatherings, celebrations, and business meals at Restaurante El Zaguán in Granada, Nicaragua.',
    ],
    '/catering' => [
        'type' => 'catering',
        'view' => 'pages/catering',
        'title' => 'Catering Services | Restaurante El Zaguán — Granada, Nicaragua',
        'desc' => 'Inquire about custom catering for family celebrations and events in Granada, Nicaragua.',
    ],
    '/contact' => [
        'type' => 'contact',
        'view' => 'pages/contact',
        'title' => 'Location, Hours & Contact | Restaurante El Zaguán — Granada, Nicaragua',
        'desc' => 'Open daily 12:00 PM – 9:00 PM on Av. la Sirena beside Granada Cathedral in Granada, Nicaragua. View directions, phones, WhatsApp, and table request details.',
    ],
];

if (isset($inquiryPages[$path])) {
    $cfg = $inquiryPages[$path];
    if ($method === 'GET') {
        $submitted = !empty($_SESSION['inq_submitted_' . $cfg['type']]);
        unset($_SESSION['inq_submitted_' . $cfg['type']]);
        if (empty($_SESSION['form_rendered_at'])) {
            $_SESSION['form_rendered_at'] = time();
        }
        $render($cfg['view'], [
            'pageTitle' => $cfg['title'],
            'pageDescription' => $cfg['desc'],
            'csrfToken' => Csrf::token(),
            'formRenderedAt' => (int) $_SESSION['form_rendered_at'],
            'inquiryErrors' => [],
            'inquiryOld' => [],
            'inquirySubmitted' => $submitted,
            'inquiryRateError' => null,
        ]);
        exit;
    }

    if ($method === 'POST') {
        $csrfOk = Csrf::verify($_POST['csrf_token'] ?? null);
        $honeypot = trim((string) ($_POST['company_website'] ?? ''));
        $renderedAt = (int) ($_POST['form_rendered_at'] ?? 0);
        $elapsed = time() - $renderedAt;

        $old = [
            'full_name' => (string) ($_POST['full_name'] ?? ''),
            'contact_value' => (string) ($_POST['contact_value'] ?? ''),
            'event_date' => (string) ($_POST['event_date'] ?? ''),
            'guest_count' => (string) ($_POST['guest_count'] ?? ''),
            'message' => (string) ($_POST['message'] ?? ''),
        ];

        if (!$csrfOk) {
            $render($cfg['view'], [
                'pageTitle' => $cfg['title'],
                'pageDescription' => $cfg['desc'],
                'csrfToken' => Csrf::token(),
                'formRenderedAt' => time(),
                'inquiryErrors' => [],
                'inquiryOld' => $old,
                'inquirySubmitted' => false,
                'inquiryRateError' => 'Your session expired. Please submit your inquiry again.',
            ]);
            exit;
        }

        if ($honeypot !== '' || $renderedAt <= 0 || $elapsed < 2) {
            $_SESSION['inq_submitted_' . $cfg['type']] = true;
            header('Location: ' . $path . '#inquiry-form', true, 303);
            exit;
        }

        $ip = RateLimiter::clientIp();
        if (RateLimiter::isLimited($pdo, 'public_inquiry', $ip, 5, 900)) {
            $render($cfg['view'], [
                'pageTitle' => $cfg['title'],
                'pageDescription' => $cfg['desc'],
                'csrfToken' => Csrf::token(),
                'formRenderedAt' => time(),
                'inquiryErrors' => [],
                'inquiryOld' => $old,
                'inquirySubmitted' => false,
                'inquiryRateError' => 'Too many submissions. Please wait a few minutes or call us directly.',
            ]);
            exit;
        }

        $validation = Inquiry::validate($_POST, $cfg['type']);
        if (!$validation['ok']) {
            $render($cfg['view'], [
                'pageTitle' => $cfg['title'],
                'pageDescription' => $cfg['desc'],
                'csrfToken' => Csrf::token(),
                'formRenderedAt' => (int) ($_SESSION['form_rendered_at'] ?? time()),
                'inquiryErrors' => $validation['errors'],
                'inquiryOld' => $old,
                'inquirySubmitted' => false,
                'inquiryRateError' => null,
            ]);
            exit;
        }

        RateLimiter::hit($pdo, 'public_inquiry', $ip);
        Inquiry::create($pdo, $validation['data']);
        Csrf::rotate();
        $_SESSION['form_rendered_at'] = time();
        $_SESSION['inq_submitted_' . $cfg['type']] = true;
        header('Location: ' . $path . '#inquiry-form', true, 303);
        exit;
    }
}

// 3. Journal Magazine
if ($path === '/journal' && $method === 'GET') {
    $all = JournalData::articles();
    $cats = array_values(array_unique(array_map(static fn (array $a): string => $a['category'], $all)));
    $catFilter = isset($_GET['category']) ? trim((string) $_GET['category']) : null;
    $filtered = ($catFilter !== null && in_array($catFilter, $cats, true))
        ? array_values(array_filter($all, static fn (array $a): bool => $a['category'] === $catFilter))
        : $all;

    $render('pages/journal', [
        'pageTitle' => 'Journal | Restaurante El Zaguán — Gastronomy & Granada Travel',
        'pageDescription' => 'Editorial stories on Nicaraguan culinary traditions, grilled meats, and dining in Granada.',
        'articles' => $filtered,
        'activeCategory' => ($catFilter !== null && in_array($catFilter, $cats, true)) ? $catFilter : null,
        'categories' => $cats,
    ]);
    exit;
}

if (str_starts_with($path, '/journal/') && $method === 'GET') {
    $slug = substr($path, strlen('/journal/'));
    $article = JournalData::findBySlug($slug);
    if ($article !== null) {
        $articleSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $article['title'],
            'description' => $article['excerpt'],
            'datePublished' => $article['date'],
            'image' => $baseUrl . $article['image'],
            'author' => ['@id' => $baseUrl . '/#restaurant'],
            'publisher' => ['@id' => $baseUrl . '/#restaurant'],
            'mainEntityOfPage' => $baseUrl . '/journal/' . $article['slug'] . '/',
        ];
        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Journal', 'item' => $baseUrl . '/journal/'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $article['title'], 'item' => $baseUrl . '/journal/' . $article['slug'] . '/'],
            ],
        ];
        $render('pages/journal_article', [
            'pageTitle' => $article['title'] . ' | El Zaguán Journal',
            'pageDescription' => $article['excerpt'],
            'article' => $article,
            'relatedArticles' => JournalData::related($slug, 3),
            'ogType' => 'article',
            'ogImage' => $baseUrl . $article['image'],
            'jsonLdSchemas' => [$articleSchema, $breadcrumbSchema],
        ]);
        exit;
    }
}

// 4. Staff Portal
if ($path === '/staff/login' && $method === 'GET') {
    if (StaffAuth::isLoggedIn()) {
        header('Location: /staff', true, 302);
        exit;
    }
    $notice = isset($_SESSION['auth_notice']) ? (string) $_SESSION['auth_notice'] : null;
    unset($_SESSION['auth_notice']);

    $render('staff_login', [
        'pageTitle' => 'Staff Sign In | Restaurante El Zaguán',
        'pageDescription' => 'Private staff portal for Restaurante El Zaguán.',
        'bodyClass' => 'staff-body',
        'csrfToken' => Csrf::token(),
        'error' => null,
        'notice' => $notice,
        'usernameOld' => '',
    ]);
    exit;
}

if ($path === '/staff/login' && $method === 'POST') {
    $username = (string) ($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
        $render('staff_login', [
            'pageTitle' => 'Staff Sign In | Restaurante El Zaguán',
            'pageDescription' => 'Private staff portal for Restaurante El Zaguán.',
            'bodyClass' => 'staff-body',
            'csrfToken' => Csrf::token(),
            'error' => 'Your session expired. Please try signing in again.',
            'notice' => null,
            'usernameOld' => $username,
        ]);
        exit;
    }

    $result = StaffAuth::attemptLogin($pdo, $username, $password);
    if (!$result['ok']) {
        $render('staff_login', [
            'pageTitle' => 'Staff Sign In | Restaurante El Zaguán',
            'pageDescription' => 'Private staff portal for Restaurante El Zaguán.',
            'bodyClass' => 'staff-body',
            'csrfToken' => Csrf::token(),
            'error' => $result['error'],
            'notice' => null,
            'usernameOld' => $username,
        ]);
        exit;
    }

    Csrf::rotate();
    header('Location: /staff', true, 303);
    exit;
}

if ($path === '/staff/logout' && $method === 'POST') {
    StaffAuth::requireLogin();
    if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        echo 'Invalid request.';
        exit;
    }
    StaffAuth::logout();
    header('Location: /staff/login', true, 303);
    exit;
}

if ($path === '/staff' && $method === 'GET') {
    $isLoggedIn = StaffAuth::isLoggedIn();
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

    $statusParam = isset($_GET['status']) ? strtolower(trim((string) $_GET['status'])) : null;
    $statusFilter = ($statusParam !== null && in_array($statusParam, Reservation::VALID_STATUSES, true))
        ? $statusParam
        : null;

    $flash = isset($_SESSION['staff_flash']) ? (string) $_SESSION['staff_flash'] : null;
    unset($_SESSION['staff_flash']);

    $render('staff_dashboard', [
        'pageTitle' => 'Staff Portal | Restaurante El Zaguán',
        'pageDescription' => 'Private reservation and content management.',
        'bodyClass' => 'staff-body',
        'isReadOnly' => !$isLoggedIn,
        'staffName' => $isLoggedIn ? StaffAuth::currentStaffName() : '',
        'csrfToken' => Csrf::token(),
        'reservations' => Reservation::listForStaff($pdo, $statusFilter),
        'inquiries' => $isLoggedIn ? Inquiry::listForStaff($pdo) : [],
        'menuCategories' => $isLoggedIn ? Menu::categoriesWithItems($pdo, false) : [],
        'timelineEvents' => $isLoggedIn ? Timeline::all($pdo) : [],
        'statusFilter' => $statusFilter,
        'flashMessage' => $flash,
    ]);
    exit;
}

if ($path === '/staff/reservations/status' && $method === 'POST') {
    if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Invalid CSRF token.');
    }
    $id = (int) ($_POST['reservation_id'] ?? 0);
    $status = strtolower(trim((string) ($_POST['status'] ?? '')));
    $staffNote = isset($_POST['staff_note']) ? (string) $_POST['staff_note'] : null;

    $_SESSION['staff_flash'] = Reservation::updateStatus($pdo, $id, $status, $staffNote)
        ? "Reservación #{$id} actualizada correctamente."
        : 'No se pudo actualizar el estado de la reservación.';

    $returnFilter = strtolower(trim((string) ($_POST['return_filter'] ?? '')));
    $redirect = in_array($returnFilter, Reservation::VALID_STATUSES, true) ? '/staff?status=' . urlencode($returnFilter) : '/staff';
    header('Location: ' . $redirect, true, 303);
    exit;
}

if ($path === '/staff/inquiries/status' && $method === 'POST') {
    StaffAuth::requireLogin();
    if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Invalid CSRF token.');
    }
    $id = (int) ($_POST['inquiry_id'] ?? 0);
    $status = strtolower(trim((string) ($_POST['status'] ?? '')));
    $_SESSION['staff_flash'] = Inquiry::updateStatus($pdo, $id, $status)
        ? "Consulta #{$id} actualizada correctamente."
        : 'No se pudo actualizar la consulta.';
    header('Location: /staff', true, 303);
    exit;
}

if ($path === '/staff/menu/update' && $method === 'POST') {
    StaffAuth::requireLogin();
    if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Token CSRF inválido.');
    }
    $id = (int) ($_POST['item_id'] ?? 0);
    $price = (string) ($_POST['price_usd'] ?? '');
    $priceAlt = isset($_POST['price_usd_alt']) ? (string) $_POST['price_usd_alt'] : null;
    $portion = isset($_POST['portion_label']) ? (string) $_POST['portion_label'] : null;
    $desc = (string) ($_POST['description'] ?? '');
    $elab = (string) ($_POST['elaboration'] ?? '');
    $avail = !empty($_POST['is_available']);
    $feat = !empty($_POST['is_featured']);

    $_SESSION['staff_flash'] = Menu::updateItem($pdo, $id, $price, $avail, $feat, $desc, $elab, $priceAlt, $portion)
        ? "Platillo/bebida #{$id} actualizado correctamente."
        : 'Formato de precio inválido. Usa números como 15.00.';
    header('Location: /staff#menu-admin-heading', true, 303);
    exit;
}

if ($path === '/staff/menu/create' && $method === 'POST') {
    StaffAuth::requireLogin();
    if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Token CSRF inválido.');
    }
    $newId = Menu::createItem($pdo, $_POST);
    $_SESSION['staff_flash'] = $newId !== false
        ? "Nuevo platillo/bebida #{$newId} agregado al menú."
        : 'No se pudo agregar el ítem. Verifica categoría, nombre y precio en US$ (ej. 12.50).';
    header('Location: /staff#menu-admin-heading', true, 303);
    exit;
}

if ($path === '/staff/menu/delete' && $method === 'POST') {
    StaffAuth::requireLogin();
    if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Token CSRF inválido.');
    }
    $id = (int) ($_POST['item_id'] ?? 0);
    $_SESSION['staff_flash'] = Menu::deleteItem($pdo, $id)
        ? "Platillo/bebida #{$id} eliminado del menú."
        : 'No se pudo eliminar el ítem.';
    header('Location: /staff#menu-admin-heading', true, 303);
    exit;
}

if ($path === '/staff/timeline/save' && $method === 'POST') {
    StaffAuth::requireLogin();
    if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Invalid CSRF token.');
    }
    $id = (int) ($_POST['event_id'] ?? 0);
    $sort = (int) ($_POST['sort_order'] ?? 0);
    $year = (string) ($_POST['year_label'] ?? '');
    $title = (string) ($_POST['title'] ?? '');
    $desc = (string) ($_POST['description'] ?? '');

    $_SESSION['staff_flash'] = Timeline::save($pdo, $id, $year, $title, $desc, $sort)
        ? 'Hito histórico guardado correctamente.'
        : 'Todos los campos de la línea de tiempo son obligatorios.';
    header('Location: /staff', true, 303);
    exit;
}

http_response_code(404);
$render('pages/not_found', [
    'pageTitle' => 'Page Not Found | Restaurante El Zaguán',
    'pageDescription' => 'The requested page could not be found.',
    'isNotFound' => true,
]);
