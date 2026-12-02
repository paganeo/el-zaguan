<?php

declare(strict_types=1);

use App\Support\Html;

/**
 * @var string $pageTitle
 * @var string $pageDescription
 * @var string $content
 * @var string $bodyClass
 * @var string $currentPath
 */
$pageTitle = $pageTitle ?? 'Restaurante El Zaguán | Grilled Meats & Nicaraguan Cuisine in Granada';
$pageDescription = $pageDescription ?? 'Family restaurant in Granada, Nicaragua specializing in grilled meats and Nicaraguan dishes on Av. la Sirena, east side of Granada Cathedral.';
$bodyClass = $bodyClass ?? '';
$currentPath = $currentPath ?? '/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= Html::e($pageTitle) ?></title>
  <meta name="description" content="<?= Html::e($pageDescription) ?>">
  <meta name="theme-color" content="#191714">
  <meta property="og:title" content="<?= Html::e($pageTitle) ?>">
  <meta property="og:description" content="<?= Html::e($pageDescription) ?>">
  <meta property="og:type" content="website">
  <meta property="og:image" content="/og.png">
  <link rel="icon" href="/favicon.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body class="<?= Html::e($bodyClass) ?>">
<?= $content ?>
<script src="/assets/js/app.js" defer></script>
</body>
</html>
