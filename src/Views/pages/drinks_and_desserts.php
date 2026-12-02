<?php

declare(strict_types=1);

use App\Support\Html;

/**
 * @var array<int, array<string, mixed>> $dessertItems
 * @var array<int, array<string, mixed>> $beverageItems
 * @var array<string, string> $siteConfig
 */
$currentPath = '/drinks-and-desserts';
$isHeroPage = false;
require dirname(__DIR__) . '/partials/header.php';
$olaClickUrl = $siteConfig['olaclick_menu_url'] ?? 'https://elzaguan.olaclick.menu/products';
?>
<main>
  <section class="page-hero">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="/">Home</a><span>/</span><span>Drinks &amp; Desserts</span>
    </nav>
    <p class="eyebrow">Sweet Traditions &amp; Refreshments</p>
    <h1>Drinks &amp; Desserts</h1>
    <p class="page-hero-lead">
      Fresh natural fruit drinks, brewed coffee and espresso, and classic Nicaraguan
      desserts prepared to complete your meal.
    </p>
  </section>

  <section class="editorial-section">
    <div class="menu-category-header">
      <h2>Nicaraguan Desserts</h2>
      <p>Traditional sweets from our database menu</p>
    </div>
    <?php foreach ($dessertItems as $item): ?>
      <article class="menu-item-row">
        <div>
          <div class="menu-item-title"><h3><?= Html::e((string) $item['name']) ?></h3></div>
          <?php if ((string) $item['description'] !== ''): ?>
            <p><?= Html::e((string) $item['description']) ?></p>
          <?php endif; ?>
        </div>
        <span class="menu-item-price">US$ <?= Html::e((string) $item['price_usd']) ?></span>
      </article>
    <?php endforeach; ?>
  </section>

  <section class="editorial-section editorial-section--deep">
    <div class="menu-category-header">
      <h2>Coffee, Natural Drinks &amp; Beverages</h2>
      <p>Refreshments and coffee service</p>
    </div>
    <?php foreach ($beverageItems as $item): ?>
      <article class="menu-item-row">
        <div>
          <div class="menu-item-title"><h3><?= Html::e((string) $item['name']) ?></h3></div>
          <?php if ((string) $item['description'] !== ''): ?>
            <p><?= Html::e((string) $item['description']) ?></p>
          <?php endif; ?>
        </div>
        <span class="menu-item-price">US$ <?= Html::e((string) $item['price_usd']) ?></span>
      </article>
    <?php endforeach; ?>

    <p style="margin-top: 32px; font-size: 13px; color: var(--muted);">
      Cocktails and alcoholic beverage offerings are confirmed directly in-house or via our live OlaClick catalog as updated.
    </p>
    <div class="hero-actions" style="margin-top: 24px;">
      <a class="button button-copper" href="<?= Html::safeHref($olaClickUrl) ?>" target="_blank" rel="noopener noreferrer">Order Online â†—</a>
      <a class="button button-outline" href="/menu">Full Menu â†’</a>
    </div>
  </section>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
