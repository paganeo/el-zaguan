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
$whatsappUrl = $siteConfig['whatsapp_order_url'] ?? 'https://api.whatsapp.com/send?phone=50584636975';
?>
<main>
  <section class="page-hero">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="https://elzaguangranada.com/">Home</a><span>/</span><span>Drinks &amp; Desserts</span>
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
      <p>Select any dessert for full description and preparation notes</p>
    </div>
    <?php foreach ($dessertItems as $item): ?>
      <article class="menu-item-row">
        <div>
          <div class="menu-item-title">
            <h3><a href="https://elzaguangranada.com/menu/<?= Html::e((string) $item['slug']) ?>/"><?= Html::e((string) $item['name']) ?></a></h3>
          </div>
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
          <div class="menu-item-title">
            <h3><a href="https://elzaguangranada.com/menu/<?= Html::e((string) $item['slug']) ?>/"><?= Html::e((string) $item['name']) ?></a></h3>
          </div>
          <?php if ((string) $item['description'] !== ''): ?>
            <p><?= Html::e((string) $item['description']) ?></p>
          <?php endif; ?>
        </div>
        <span class="menu-item-price">US$ <?= Html::e((string) $item['price_usd']) ?></span>
      </article>
    <?php endforeach; ?>

    <p style="margin-top: 32px; font-size: 13px; color: var(--muted);">
      Cocktails and bar selections are confirmed directly with our staff in the dining room.
    </p>
    <div class="hero-actions" style="margin-top: 24px;">
      <a class="button button-copper" href="<?= Html::safeHref($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer">Order via WhatsApp <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
      <a class="button button-outline" href="https://elzaguangranada.com/menu/">Full Menu <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
    </div>
  </section>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
