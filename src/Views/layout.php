<?php

declare(strict_types=1);

use App\Support\Html;

/**
 * @var string $pageTitle
 * @var string $pageDescription
 * @var string $content
 * @var string $bodyClass
 * @var string $currentPath
 * @var string $canonicalUrl
 * @var string $robotsMeta
 * @var string $ogType
 * @var string $ogImage
 * @var array<int, array<string, mixed>> $jsonLdSchemas
 */
$pageTitle = $pageTitle ?? 'Restaurante El Zaguán | Grilled Meats & Nicaraguan Cuisine in Granada';
$pageDescription = $pageDescription ?? 'Family restaurant in Granada, Nicaragua specializing in grilled meats and Nicaraguan dishes on Av. la Sirena, east side of Granada Cathedral.';
$bodyClass = $bodyClass ?? '';
$currentPath = $currentPath ?? '/';
$canonicalUrl = $canonicalUrl ?? Html::url($currentPath === '/' ? '/' : $currentPath);
$robotsMeta = $robotsMeta ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
$ogType = $ogType ?? 'website';
$ogImage = $ogImage ?? Html::url('/og.png');
$jsonLdSchemas = $jsonLdSchemas ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= Html::e($pageTitle) ?></title>
  <meta name="description" content="<?= Html::e($pageDescription) ?>">
  <meta name="robots" content="<?= Html::e($robotsMeta) ?>">
  <link rel="canonical" href="<?= Html::e($canonicalUrl) ?>">
  <meta name="theme-color" content="#191714">
  <meta name="geo.region" content="NI-GR">
  <meta name="geo.placename" content="Granada, Nicaragua">
  <meta name="geo.position" content="11.93132936;-85.953472">
  <meta name="ICBM" content="11.93132936, -85.953472">

  <meta property="og:site_name" content="Restaurante El Zaguán">
  <meta property="og:locale" content="en_US">
  <meta property="og:title" content="<?= Html::e($pageTitle) ?>">
  <meta property="og:description" content="<?= Html::e($pageDescription) ?>">
  <meta property="og:type" content="<?= Html::e($ogType) ?>">
  <meta property="og:url" content="<?= Html::e($canonicalUrl) ?>">
  <meta property="og:image" content="<?= Html::e($ogImage) ?>">
  <meta property="og:image:alt" content="Restaurante El Zaguán — Granada, Nicaragua">

  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= Html::e($pageTitle) ?>">
  <meta name="twitter:description" content="<?= Html::e($pageDescription) ?>">
  <meta name="twitter:image" content="<?= Html::e($ogImage) ?>">

  <link rel="icon" href="<?= Html::e(Html::url('/favicon.svg')) ?>" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= Html::e(Html::asset('/assets/css/styles.css')) ?>">
  <?php foreach ($jsonLdSchemas as $schema): ?>
    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
  <?php endforeach; ?>
</head>
<body class="<?= Html::e($bodyClass) ?>">
<?= $content ?>
<script src="<?= Html::e(Html::asset('/assets/js/app.js')) ?>" defer></script>
</body>
</html>
