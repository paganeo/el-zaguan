<?php

declare(strict_types=1);

namespace App\Support;

final class Html
{
    public const SITE_ORIGIN = 'https://elzaguangranada.com';

    public static function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function url(string $path = '/'): string
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        $normalized = str_starts_with($path, '/') ? $path : '/' . $path;
        return self::SITE_ORIGIN . $normalized;
    }

    public static function asset(string $path): string
    {
        $normalized = str_starts_with($path, '/') ? $path : '/' . $path;
        $fullDisk = dirname(__DIR__, 2) . '/public' . $normalized;
        $ver = is_file($fullDisk) ? (string) filemtime($fullDisk) : '';
        return self::SITE_ORIGIN . $normalized . ($ver !== '' ? '?v=' . $ver : '');
    }

    public static function safeHref(?string $url, string $fallback = '#'): string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return $fallback;
        }
        if (str_starts_with($url, '#')) {
            return self::e($url);
        }
        if (str_starts_with($url, '/')) {
            return self::e(self::url($url));
        }
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if (in_array($scheme, ['http', 'https', 'tel', 'mailto'], true)) {
            return self::e($url);
        }
        return $fallback;
    }
}
