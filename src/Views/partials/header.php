<?php

declare(strict_types=1);

use App\Support\Html;

/**
 * @var string $currentPath
 * @var bool $isHeroPage
 * @var array<string, string> $siteConfig
 */
$isHeroPage = $isHeroPage ?? false;
$whatsappUrl = Html::whatsappOrderUrl();
$navItems = [
    '/menu' => 'Menu',
    '/beverages' => 'Beverages',
    '/steaks-and-grill' => 'Steaks & Grill',
    '/our-story' => 'Our Story',
    '/granada' => 'Granada',
    '/guest-reviews' => 'Reviews',
    '/journal' => 'Journal',
    '/contact' => 'Contact',
];
?>
<header class="site-header <?= $isHeroPage ? 'site-header--hero' : 'site-header--solid' ?>">
  <a class="brand" href="<?= Html::e(Html::url('/')) ?>" aria-label="Restaurante El Zaguán, home">
    <img class="brand-logo" src="<?= Html::e(Html::asset('/assets/brand/el-zaguan-logo.svg')) ?>" alt="El Zaguán" width="120" height="40">
    <span class="brand-place">Granada · Nicaragua</span>
  </a>

  <nav class="site-nav" aria-label="Primary navigation">
    <?php foreach ($navItems as $href => $label): ?>
      <a href="<?= Html::e(Html::url($href)) ?>"<?= $currentPath === $href ? ' aria-current="page" class="is-active"' : '' ?>>
        <?= Html::e($label) ?>
      </a>
      <?php if ($href === '/menu'): ?>
        <a href="#ez-reserve-modal" data-open-reserve>Reserve</a>
      <?php endif; ?>
    <?php endforeach; ?>
  </nav>

  <div class="header-actions">
    <a class="header-link" href="#ez-reserve-modal" data-open-reserve>Reserve</a>
    <a class="header-cta" href="<?= Html::safeHref($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer">
      Order WhatsApp <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i>
    </a>
    <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="mobile-drawer" aria-label="Open navigation menu">
      <i data-lucide="menu" class="icon" aria-hidden="true"></i>
    </button>
  </div>
</header>

<div id="mobile-drawer" class="mobile-drawer" hidden>
  <nav aria-label="Mobile navigation">
    <a href="<?= Html::e(Html::url('/')) ?>">Home</a>
    <a href="<?= Html::e(Html::url('/menu')) ?>">Our Menu</a>
    <a href="<?= Html::e(Html::url('/beverages')) ?>">Beverages &amp; Bar</a>
    <a href="#ez-reserve-modal" data-open-reserve>Reserve</a>
    <a href="<?= Html::e(Html::url('/steaks-and-grill')) ?>">Steaks &amp; The Grill</a>
    <a href="<?= Html::e(Html::url('/our-story')) ?>">Our Story</a>
    <a href="<?= Html::e(Html::url('/granada')) ?>">Granada, Nicaragua</a>
    <a href="<?= Html::e(Html::url('/guest-reviews')) ?>">Guest Reviews</a>
    <a href="<?= Html::e(Html::url('/private-events')) ?>">Private Dining &amp; Events</a>
    <a href="<?= Html::e(Html::url('/catering')) ?>">Catering</a>
    <a href="<?= Html::e(Html::url('/journal')) ?>">Journal</a>
    <a href="<?= Html::e(Html::url('/contact')) ?>">Location &amp; Contact</a>
    <a href="<?= Html::safeHref($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer">Order via WhatsApp <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
  </nav>
</div>
