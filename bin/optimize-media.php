<?php

declare(strict_types=1);

$sources = [
    'el-zaguan-steak-dining-2026-07-12' => __DIR__ . '/../storage/media-sources/el-zaguan-steak-dining-2026-07-12-source.jpg',
    'el-zaguan-steak-overhead-2026-07-12' => __DIR__ . '/../storage/media-sources/el-zaguan-steak-overhead-2026-07-12-source.jpg',
    'el-zaguan-football-event-2026-07-11' => __DIR__ . '/../storage/media-sources/el-zaguan-football-event-2026-07-11-source.jpg',
    'granada-cathedral-landmark' => __DIR__ . '/../public/catedral-granada.jpg',
];

$outDir = __DIR__ . '/../public/assets/media/authentic';
if (!is_dir($outDir)) {
    mkdir($outDir, 0755, true);
}

foreach ($sources as $name => $path) {
    if (!is_file($path)) {
        fwrite(STDERR, "Missing source: {$path}\n");
        continue;
    }
    $img = imagecreatefromjpeg($path);
    if (!$img) {
        fwrite(STDERR, "Failed to read JPEG: {$path}\n");
        continue;
    }
    $w = imagesx($img);
    $h = imagesy($img);
    foreach ([1200, 800] as $targetWidth) {
        $nw = min($w, $targetWidth);
        $nh = (int) round($h * ($nw / $w));
        $dst = imagecreatetruecolor($nw, $nh);
        imagecopyresampled($dst, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imagejpeg($dst, "{$outDir}/{$name}-{$targetWidth}w.jpg", 84);
        if (function_exists('imagewebp')) {
            imagewebp($dst, "{$outDir}/{$name}-{$targetWidth}w.webp", 82);
        }
        imagedestroy($dst);
    }
    imagedestroy($img);
    echo "Optimized {$name}\n";
}
