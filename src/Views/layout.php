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
$showPreloader = !str_starts_with($currentPath, '/staff');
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
  <meta name="geo.position" content="11.9296264;-85.9526062">
  <meta name="ICBM" content="11.9296264, -85.9526062">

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

  <link rel="icon" href="<?= Html::e(Html::asset('/favicon.svg')) ?>" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= Html::e(Html::asset('/assets/css/styles.css')) ?>">
  <?php if ($showPreloader): ?>
  <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-P7TWPR3Q"></script>
  <script src="<?= Html::e(Html::asset('/assets/js/gtag-init.js')) ?>" defer></script>
  <?php endif; ?>
  <?php foreach ($jsonLdSchemas as $schema): ?>
    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
  <?php endforeach; ?>
</head>
<body class="<?= Html::e($bodyClass) ?>">
<?php if ($showPreloader): ?>
<div id="ez-preloader" class="ez-preloader" aria-hidden="true">
  <div class="ez-curtain ez-curtain--top"></div>
  <div class="ez-curtain ez-curtain--bottom"></div>
  <div class="ez-preloader-inner">
    <svg class="ez-sig" viewBox="0 0 420 140" fill="none">
      <path d="M74 34 C86 24, 95 31, 86 41 C77 50, 56 49, 49 62 C44 71, 56 76, 67 74 C52 79, 34 88, 35 103 C36 115, 56 117, 74 106 C84 100, 91 90, 96 81" stroke="#F3EFE6" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/>
      <path d="M96 81 C106 66, 121 40, 118 29 C116 22, 108 27, 104 42 C99 61, 95 92, 101 104 C105 111, 115 107, 123 94" stroke="#F3EFE6" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/>
      <path d="M148 41 C156 32, 174 33, 194 37 C207 40, 222 33, 226 27 C215 36, 173 84, 152 103 C144 110, 138 103, 146 95 C158 84, 184 96, 203 108 C219 118, 227 125, 221 130 C215 135, 204 128, 207 116 C210 105, 222 92, 232 82" stroke="#F3EFE6" stroke-width="4.4" stroke-linecap="round" stroke-linejoin="round"/>
      <path d="M254 78 C242 75, 230 85, 229 97 C228 107, 236 111, 245 104 C251 99, 255 88, 257 79 C256 91, 255 104, 261 107 C266 109, 272 102, 277 93" stroke="#F3EFE6" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
      <path d="M298 79 C287 76, 276 86, 275 97 C274 106, 282 109, 290 102 C296 97, 299 87, 301 79 C299 95, 298 117, 290 128 C284 136, 274 136, 272 128 C270 120, 281 110, 297 101 C305 96, 310 91, 314 84" stroke="#F3EFE6" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
      <path d="M314 84 C312 95, 311 106, 317 107 C324 108, 331 96, 335 83 C333 95, 333 106, 339 107 C344 108, 349 101, 354 92" stroke="#F3EFE6" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
      <path d="M374 79 C363 76, 352 86, 351 97 C350 107, 358 110, 366 103 C371 98, 375 88, 377 79 C376 92, 375 104, 381 107 C385 108, 390 101, 394 92" stroke="#F3EFE6" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
      <path d="M372 64 L383 54" stroke="#C98F63" stroke-width="4.2" stroke-linecap="round"/>
      <path d="M394 92 C395 85, 397 79, 399 77 C398 86, 395 100, 394 107 C398 95, 405 80, 411 79 C415 79, 413 94, 411 103 C410 108, 415 108, 419 102" stroke="#F3EFE6" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <span class="ez-sig-rule"></span>
    <p class="ez-sig-sub">Granada · Nicaragua · Since 2001</p>
  </div>
</div>
<?php endif; ?>
<?= $content ?>
<script src="<?= Html::e(Html::asset('/assets/js/lucide.min.js')) ?>" defer></script>
<script src="<?= Html::e(Html::asset('/assets/js/app.js')) ?>" defer></script>
</body>
</html>
