<?php

declare(strict_types=1);

namespace App\Support;

final class Html
{
    public static function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function safeHref(?string $url, string $fallback = '#'): string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return $fallback;
        }
        if (str_starts_with($url, '#') || str_starts_with($url, '/')) {
            return self::e($url);
        }
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if (in_array($scheme, ['http', 'https', 'tel', 'mailto'], true)) {
            return self::e($url);
        }
        return $fallback;
    }
}
