<?php

declare(strict_types=1);

use App\Support\Html;

/**
 * @var string $currentPath
 * @var bool $isHeroPage
 * @var array<string, string> $siteConfig
 */
$isHeroPage = $isHeroPage ?? false;
$whatsappUrl = $siteConfig['whatsapp_order_url'] ?? 'https://api.whatsapp.com/send?phone=50584636975';
$navItems = [
    '/menu' => 'Menu',
    '/steaks-and-grill' => 'Steaks & Grill',
    '/our-story' => 'Our Story',
    '/granada' => 'Granada',
    '/guest-reviews' => 'Reviews',
    '/journal' => 'Journal',
    '/contact' => 'Contact',
];
?>
<header class="site-header <?= $isHeroPage ? 'site-header--hero' : 'site-header--solid' ?>">
  <a class="brand" href="/" aria-label="Restaurante El Zaguán, home">
    <span class="brand-mark">Z</span>
    <span class="brand-name">El Zaguán</span>
    <span class="brand-place">Granada · Nicaragua</span>
  </a>

  <nav class="site-nav" aria-label="Primary navigation">
    <?php foreach ($navItems as $href => $label): ?>
      <a href="<?= Html::e($href) ?>"<?= $currentPath === $href ? ' aria-current="page" class="is-active"' : '' ?>>
        <?= Html::e($label) ?>
      </a>
    <?php endforeach; ?>
  </nav>

  <div class="header-actions">
    <a class="header-link" href="/#reservations">Reserve</a>
    <a class="header-cta" href="<?= Html::safeHref($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer">
      Order WhatsApp <span aria-hidden="true">↗</span>
    </a>
    <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="mobile-drawer" aria-label="Open navigation menu">
      <span></span><span></span>
    </button>
  </div>
</header>

<div id="mobile-drawer" class="mobile-drawer" hidden>
  <nav aria-label="Mobile navigation">
    <a href="/">Home</a>
    <a href="/menu">Our Menu</a>
    <a href="/steaks-and-grill">Steaks &amp; The Grill</a>
    <a href="/drinks-and-desserts">Drinks &amp; Desserts</a>
    <a href="/our-story">Our Story</a>
    <a href="/granada">Granada, Nicaragua</a>
    <a href="/guest-reviews">Guest Reviews</a>
    <a href="/private-events">Private Dining &amp; Events</a>
    <a href="/catering">Catering</a>
    <a href="/journal">Journal</a>
    <a href="/contact">Location &amp; Contact</a>
    <a href="/#reservations">Reserve a Table</a>
    <a href="<?= Html::safeHref($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer">Order via WhatsApp ↗</a>
  </nav>
</div>
