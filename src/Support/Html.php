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
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '#')) {
            return $path;
        }

        $fragment = '';
        $hashPos = strpos($path, '#');
        if ($hashPos !== false) {
            $fragment = substr($path, $hashPos);
            $path = substr($path, 0, $hashPos);
        }

        $query = '';
        $qPos = strpos($path, '?');
        if ($qPos !== false) {
            $query = substr($path, $qPos);
            $path = substr($path, 0, $qPos);
        }

        $normalized = $path === '' ? '/' : (str_starts_with($path, '/') ? $path : '/' . $path);
        if ($normalized !== '/' && !str_ends_with($normalized, '/') && !str_contains(basename($normalized), '.')) {
            $normalized .= '/';
        }

        return self::SITE_ORIGIN . $normalized . $query . $fragment;
    }

    public static function asset(string $path): string
    {
        $normalized = str_starts_with($path, '/') ? $path : '/' . $path;
        $fullDisk = dirname(__DIR__, 2) . '/public' . $normalized;
        $ver = is_file($fullDisk) ? (string) filemtime($fullDisk) : '';
        return self::SITE_ORIGIN . $normalized . ($ver !== '' ? '?v=' . $ver : '');
    }

    public static function whatsappOrderUrl(?string $dishName = null, ?string $priceUsd = null, string $phoneDigits = '50584636975'): string
    {
        $cleanPhone = preg_replace('/\D/', '', $phoneDigits) ?: '50584636975';
        if ($dishName !== null && trim($dishName) !== '') {
            $pricePart = ($priceUsd !== null && trim($priceUsd) !== '') ? ' (US$ ' . trim($priceUsd) . ')' : '';
            $msg = 'Hola, me gustaría ordenar el platillo: ' . trim($dishName) . $pricePart . ' en Restaurante El Zaguán.';
        } else {
            $msg = 'Hola, me gustaría hacer un pedido en Restaurante El Zaguán.';
        }
        return 'https://api.whatsapp.com/send?phone=' . $cleanPhone . '&text=' . rawurlencode($msg);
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
