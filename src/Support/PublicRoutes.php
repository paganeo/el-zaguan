<?php

declare(strict_types=1);

namespace App\Support;

/** Explicit public-route compatibility rules; never use fuzzy slug matching. */
final class PublicRoutes
{
    public const STATIC_PAGES = [
        '/', '/menu', '/beverages', '/steaks-and-grill', '/our-story',
        '/granada', '/guest-reviews', '/private-events', '/catering', '/contact', '/journal',
    ];

    public const SHRIMP_PATH = '/menu/camaron-caribeno-ajillo';
    public const MENU_ALIASES = [
        'filete-don-bernando' => 'filete-don-bernardo',
        'corvina-en-papillote' => 'corvina-al-papillote',
        'churrasco-maya-8onz' => 'churrasco-maya',
        'cowboy-steak' => 'cowboy',
        'filete-jalapeno-8onz' => 'filete-jalapeno',
        'chorizo-el-zaguan-1-libra' => 'chorizo-el-zaguan',
        // Additional historical routes verified against the old and new catalogues.
        'hummus' => 'trio-de-humus',
        'ensalada-cesar-con-pollo' => 'ensalada-el-zaguan',
        'ensalada-cesar-con-camarones' => 'ensalada-el-zaguan-camarones',
        'tabule-con-quinoa' => 'ensalada-tabule',
        'sopa-de-tomate' => 'sopa-de-tomate-el-zaguan',
        'sopa-de-tortilla' => 'sopa-de-tortilla-el-zaguan',
        'tacon-alto-12oz' => 'tacon-alto',
        'filete-el-zaguan' => 'filete-zaguan',
        'filete-a-la-pimienta-8onz' => 'filete-a-la-pimienta',
        'stroganoff-8oz' => 'stroganoff',
        'costilla-hermoseada' => 'costillas-de-cerdo-hermoseada',
        'filete-de-pollo-salsa' => 'pollo-en-salsa-de-hongo-o-naranja',
        'pincho-de-pollo-salty' => 'pincho-de-pollo-satay',
        'costa-brava-corvina' => 'corvina-costa-brava',
        'filete-pescado-menier' => 'filete-de-pescado-en-salsa-menier',
        'filete-pescado-picata' => 'filete-de-pescado-picata',
        'fettuccine-con-pollo' => 'fettuccine-alfredo-o-pomodoro-con-pollo',
        'fettuccine-con-pomodoro' => 'fettuccine-al-pomodoro',
        'hamburguesa' => 'hamburguesa-el-zaguan',
        'gaseosas-en-lata' => 'gaseosas-lata',
        'gaseosas' => 'gaseosa',
        'cafe-expresso' => 'espresso',
        'agua' => 'botella-de-agua',
    ];

    /**
     * Resolve only known historical GET/HEAD routes.
     * A live original slug wins over an alias; a deleted target must not produce a 301 to a 404.
     * @param callable(string): ?array $findMenu
     * @return array{redirect?: string, choices?: array}
     */
    public static function legacy(string $path, callable $findMenu): array
    {
        if ($path === '/drinks-and-desserts') {
            return ['redirect' => '/beverages/'];
        }
        if (!str_starts_with($path, '/menu/')) {
            return [];
        }
        $slug = substr($path, strlen('/menu/'));
        if (isset(self::MENU_ALIASES[$slug])) {
            if ($findMenu($slug) !== null) {
                return [];
            }
            $target = self::MENU_ALIASES[$slug];
            return $findMenu($target) !== null ? ['redirect' => '/menu/' . $target . '/'] : [];
        }
        if ($path !== self::SHRIMP_PATH || $findMenu($slug) !== null) {
            return [];
        }

        // The former combined item now has two separate current menu entries.
        $choices = [];
        foreach (['camaron-caribeno', 'camaron-ajillo-o-a-la-parrilla'] as $target) {
            $item = $findMenu($target);
            if ($item !== null) {
                $choices[] = $item;
            }
        }
        if (count($choices) === 2) {
            return ['choices' => $choices];
        }
        if (count($choices) === 1) {
            return ['redirect' => '/menu/' . $choices[0]['slug'] . '/'];
        }
        return [];
    }

    /** Canonicalize only URLs that actually resolve to a public page. */
    public static function isPage(string $path, callable $findMenu, callable $findArticle, array $legacy = []): bool
    {
        if (in_array($path, self::STATIC_PAGES, true) || isset($legacy['choices'])) {
            return true;
        }
        if (str_starts_with($path, '/menu/')) {
            return $findMenu(substr($path, strlen('/menu/'))) !== null;
        }
        if (str_starts_with($path, '/journal/')) {
            return $findArticle(substr($path, strlen('/journal/'))) !== null;
        }
        return false;
    }
}
