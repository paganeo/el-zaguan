<?php

declare(strict_types=1);

namespace App\Support;

final class Html
{
    public const SITE_ORIGIN = 'https://elzaguangranada.com';
    public const USD_TO_NIO_RATE = 36.6243;

    public static function toCordobas(string $priceUsd): ?string
    {
        $clean = trim($priceUsd);
        if ($clean === '' || !is_numeric($clean)) {
            return null;
        }
        $nio = round((float) $clean * self::USD_TO_NIO_RATE, 2);
        return number_format($nio, 2, '.', ',');
    }

    public static function renderDualPrice(string $priceUsd, string $priceUsdAlt = '', string $portionLabel = ''): string
    {
        $clean = trim($priceUsd);
        if ($clean === '' || !is_numeric($clean)) {
            return '';
        }
        $usdFormatted = number_format((float) $clean, 2, '.', ',');
        $nio = self::toCordobas($clean);

        $alt = trim($priceUsdAlt);
        if ($alt !== '' && is_numeric($alt)) {
            $altFormatted = number_format((float) $alt, 2, '.', ',');
            $nioAlt = self::toCordobas($alt);
            if (stripos($portionLabel, 'jug') !== false) {
                return '<span class="dual-price">'
                    . '<span class="dual-price-usd">US$ ' . self::e($usdFormatted) . ' <small class="dual-price-unit">glass</small> · US$ ' . self::e($altFormatted) . ' <small class="dual-price-unit">jug</small></span>'
                    . '<span class="dual-price-nio">C$ ' . self::e((string) $nio) . ' · C$ ' . self::e((string) $nioAlt) . '</span>'
                    . '</span>';
            }
            return '<span class="dual-price">'
                . '<span class="dual-price-usd">US$ ' . self::e($usdFormatted) . ' – ' . self::e($altFormatted) . '</span>'
                . '<span class="dual-price-nio">C$ ' . self::e((string) $nio) . ' – ' . self::e((string) $nioAlt) . '</span>'
                . '</span>';
        }

        return '<span class="dual-price">'
            . '<span class="dual-price-usd">US$ ' . self::e($usdFormatted) . '</span>'
            . '<span class="dual-price-nio">C$ ' . self::e((string) $nio) . '</span>'
            . '</span>';
    }

    /**
     * @return array<string, array{label: string, svg: string}>
     */
    public static function dietaryCatalog(): array
    {
        return [
            'without_wheat' => [
                'label' => 'Without Wheat',
                'svg' => '<svg viewBox="0 0 28 28" width="22" height="22" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">'
                    . '<circle cx="14" cy="14" r="12.5"/>'
                    . '<line x1="14" y1="21" x2="14" y2="7"/>'
                    . '<path d="M14 10c-2-1.5-2.5-3-1-4 1.5 1 2 2.5 1 4Z"/>'
                    . '<path d="M14 13.5c-2.2-1.2-3.5-2.5-3-4 1.8.3 2.8 1.8 3 4Z"/>'
                    . '<path d="M14 13.5c2.2-1.2 3.5-2.5 3-4-1.8.3-2.8 1.8-3 4Z"/>'
                    . '<path d="M14 17.5c-2.2-1.2-3.5-2.5-3-4 1.8.3 2.8 1.8 3 4Z"/>'
                    . '<path d="M14 17.5c2.2-1.2 3.5-2.5 3-4-1.8.3-2.8 1.8-3 4Z"/>'
                    . '<line x1="5.5" y1="5.5" x2="22.5" y2="22.5" stroke-width="1.8"/>'
                    . '</svg>',
            ],
            'dairy_free' => [
                'label' => 'Dairy-Free',
                'svg' => '<svg viewBox="0 0 28 28" width="22" height="22" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">'
                    . '<circle cx="14" cy="14" r="12.5"/>'
                    . '<path d="M11.5 7h5v2.2l1.8 2.8v8.2a1.3 1.3 0 0 1-1.3 1.3H11a1.3 1.3 0 0 1-1.3-1.3V12l1.8-2.8V7Z"/>'
                    . '<line x1="10.5" y1="7" x2="17.5" y2="7"/>'
                    . '<line x1="9.7" y1="14.5" x2="18.3" y2="14.5"/>'
                    . '<line x1="5.5" y1="5.5" x2="22.5" y2="22.5" stroke-width="1.8"/>'
                    . '</svg>',
            ],
            'vegetarian' => [
                'label' => 'Vegetarian',
                'svg' => '<svg viewBox="0 0 28 28" width="22" height="22" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">'
                    . '<circle cx="14" cy="14" r="12.5"/>'
                    . '<circle cx="14" cy="14" r="9" stroke-width="1.1"/>'
                    . '<path d="M14 19.5V12"/>'
                    . '<path d="M14 14.5c-3.2 0-4.8-2.4-4.8-5.5 3.1 0 4.8 1.9 4.8 5.5Z" fill="currentColor" stroke="none"/>'
                    . '<path d="M14 13c0-2.6 1.5-4.3 4.3-4.3 0 2.7-1.6 4.3-4.3 4.3Z" fill="currentColor" stroke="none"/>'
                    . '</svg>',
            ],
            'vegan' => [
                'label' => 'Vegan',
                'svg' => '<svg viewBox="0 0 28 28" width="22" height="22" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">'
                    . '<circle cx="14" cy="14" r="12.5"/>'
                    . '<path d="M8.8 10.5L13.2 20l4.8-10.8" stroke-width="2.2"/>'
                    . '<path d="M17.2 9.8c2.4-1.5 4.2-.8 4.4 1.3-1.9 1.3-3.7.8-4.4-1.3Z" fill="currentColor" stroke="none"/>'
                    . '</svg>',
            ],
        ];
    }

    public static function renderDietaryIcons(string $tagsCsv): string
    {
        $clean = trim($tagsCsv);
        if ($clean === '') {
            return '';
        }
        $catalog = self::dietaryCatalog();
        $parts = array_filter(array_map('trim', explode(',', $clean)));
        $html = '';
        foreach ($parts as $key) {
            if (!isset($catalog[$key])) {
                continue;
            }
            $entry = $catalog[$key];
            $html .= '<span class="dietary-icon dietary-icon--' . self::e($key) . '" title="' . self::e($entry['label']) . '" aria-label="' . self::e($entry['label']) . '">'
                . $entry['svg']
                . '</span>';
        }
        return $html !== '' ? '<span class="dietary-icons">' . $html . '</span>' : '';
    }

    public static function renderDietaryLegend(): string
    {
        $items = '';
        foreach (self::dietaryCatalog() as $key => $entry) {
            $items .= '<span class="dietary-legend-item">'
                . '<span class="dietary-icon dietary-icon--' . self::e($key) . '">' . $entry['svg'] . '</span>'
                . '<span>' . self::e($entry['label']) . '</span>'
                . '</span>';
        }
        return '<div class="dietary-legend" aria-label="Dietary symbols legend">'
            . $items
            . '</div>';
    }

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
        $origin = PHP_SAPI === 'cli-server' ? '' : self::SITE_ORIGIN;
        return $origin . $normalized . ($ver !== '' ? '?v=' . $ver : '');
    }

    public static function whatsappOrderUrl(?string $dishName = null, ?string $priceUsd = null, string $phoneDigits = '50588866099'): string
    {
        $cleanPhone = preg_replace('/\D/', '', $phoneDigits) ?: '50588866099';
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
