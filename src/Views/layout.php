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
    <div class="ez-door-stage">
      <svg class="ez-door-logo" viewBox="0 0 260 220" fill="none" role="img" aria-label="Restaurante El Zaguán">
        <defs>
          <linearGradient id="ezPreWood" x1="0" y1="0" x2="1" y2="0">
            <stop offset="0%" stop-color="#BA5E2A"/>
            <stop offset="50%" stop-color="#A64B1F"/>
            <stop offset="100%" stop-color="#943E18"/>
          </linearGradient>
          <radialGradient id="ezPreEmber" cx="50%" cy="62%" r="55%">
            <stop offset="0%" stop-color="#FF8C3B"/>
            <stop offset="48%" stop-color="#C83416"/>
            <stop offset="100%" stop-color="#5C160C"/>
          </radialGradient>
          <clipPath id="ezPreArch">
            <path d="M104 186 V92 C104 42, 134 18, 162 18 C190 18, 214 42, 214 92 V186 Z"/>
          </clipPath>
          <clipPath id="ezPreMedal">
            <ellipse cx="92" cy="126" rx="44" ry="30"/>
          </clipPath>
        </defs>

        <!-- Subtle glowing hearth light behind doors while they close -->
        <ellipse class="ez-pre-hearth" cx="159" cy="124" rx="58" ry="74" fill="#C98F63" opacity="0.22"/>

        <!-- Offset arch shadow frame -->
        <path class="ez-pre-frame" d="M97 186 V92 C97 40, 128 16, 158 18 V186 Z" fill="#8C8984"/>

        <!-- Doors clipped to the colonial arch -->
        <g clip-path="url(#ezPreArch)">
          <!-- Left Door Leaf (swings shut from left hinge) -->
          <g class="ez-door-leaf ez-door-leaf--left">
            <rect x="104" y="16" width="55" height="172" fill="url(#ezPreWood)"/>
            <rect x="128" y="16" width="3.2" height="172" fill="#F3EFE6"/>
            <circle cx="116" cy="56" r="2.6" fill="#191714"/>
            <circle cx="143" cy="56" r="2.6" fill="#191714"/>
            <circle cx="116" cy="92" r="2.6" fill="#191714"/>
            <circle cx="143" cy="92" r="2.6" fill="#191714"/>
            <circle cx="116" cy="128" r="2.6" fill="#191714"/>
            <circle cx="143" cy="128" r="2.6" fill="#191714"/>
            <circle cx="116" cy="168" r="2.6" fill="#191714"/>
            <circle cx="143" cy="168" r="2.6" fill="#191714"/>
          </g>

          <!-- Right Door Leaf (swings shut from right hinge) -->
          <g class="ez-door-leaf ez-door-leaf--right">
            <rect x="159" y="16" width="55" height="172" fill="url(#ezPreWood)"/>
            <rect x="159" y="16" width="3.8" height="172" fill="#F3EFE6"/>
            <rect x="188" y="16" width="3.2" height="172" fill="#F3EFE6"/>
            <path d="M162 186 V136 C162 117, 174 108, 187 108 C200 108, 211 117, 211 136 V186" fill="none" stroke="#F3EFE6" stroke-width="2.4"/>
            <g transform="translate(201,152)">
              <ellipse cx="0" cy="0" rx="3.4" ry="8.5" fill="none" stroke="#191714" stroke-width="1.4"/>
              <circle cx="0" cy="0" r="1.6" fill="#191714"/>
            </g>
            <circle cx="173" cy="56" r="2.6" fill="#191714"/>
            <circle cx="201" cy="56" r="2.6" fill="#191714"/>
            <circle cx="173" cy="92" r="2.6" fill="#191714"/>
            <circle cx="201" cy="92" r="2.6" fill="#191714"/>
            <circle cx="173" cy="128" r="2.6" fill="#191714"/>
            <circle cx="201" cy="128" r="2.6" fill="#191714"/>
            <circle cx="173" cy="168" r="2.6" fill="#191714"/>
            <circle cx="201" cy="168" r="2.6" fill="#191714"/>
          </g>
        </g>

        <!-- Base threshold bar -->
        <rect class="ez-pre-base" x="40" y="186" width="176" height="8" rx="1" fill="#F3EFE6"/>

        <!-- Grill medallion -->
        <g class="ez-pre-medal">
          <ellipse cx="92" cy="126" rx="44" ry="30" fill="#FAF8F4" stroke="#191714" stroke-width="1.6"/>
          <g clip-path="url(#ezPreMedal)">
            <path class="ez-pre-smoke" d="M77 110 C75 104, 79 101, 77 96" stroke="#8C8984" stroke-width="1.3" stroke-linecap="round"/>
            <path class="ez-pre-smoke ez-pre-smoke--2" d="M92 108 C94 102, 89 99, 92 94" stroke="#8C8984" stroke-width="1.3" stroke-linecap="round"/>
            <path class="ez-pre-smoke ez-pre-smoke--3" d="M106 110 C104 104, 108 101, 106 96" stroke="#8C8984" stroke-width="1.3" stroke-linecap="round"/>
            <ellipse cx="76" cy="114" rx="5.5" ry="3.4" fill="#1E1B18"/>
            <ellipse cx="86" cy="113" rx="6" ry="3.6" fill="#1E1B18"/>
            <ellipse cx="96" cy="113" rx="6" ry="3.6" fill="#1E1B18"/>
            <ellipse cx="106" cy="114" rx="5.5" ry="3.4" fill="#1E1B18"/>
            <rect x="61" y="118" width="62" height="3.2" fill="#1E1B18"/>
            <path d="M64 121 H120 L118 131 H66 Z" fill="#FFFFFF" stroke="#1E1B18" stroke-width="1.2"/>
            <path class="ez-pre-ember" d="M65 131 H119 C117 142, 107 148, 92 148 C77 148, 67 142, 65 131 Z" fill="url(#ezPreEmber)"/>
          </g>
        </g>

        <!-- Script wordmark -->
        <text class="ez-pre-title" x="150" y="88" text-anchor="middle" font-family="'Brush Script MT', 'Cormorant Garamond', Georgia, serif" font-style="italic" font-weight="700" font-size="38" fill="#F3EFE6" stroke="#191714" stroke-width="0.9" paint-order="stroke" letter-spacing="0.4">El Zaguán</text>

        <!-- Tagline -->
        <text class="ez-pre-tagline" x="108" y="176" text-anchor="middle" font-family="'Cormorant Garamond', Georgia, serif" font-style="italic" font-weight="600" font-size="13.5" fill="#F3EFE6" letter-spacing="0.3">De las brasas al plato</text>
      </svg>
    </div>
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
