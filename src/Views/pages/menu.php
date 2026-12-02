<?php

declare(strict_types=1);

use App\Models\Menu;
use App\Support\Html;

/**
 * @var array<int, array<string, mixed>> $menuCategories
 * @var array<string, string> $siteConfig
 */
$currentPath = '/menu';
$isHeroPage = false;
require dirname(__DIR__) . '/partials/header.php';
$whatsappUrl = $siteConfig['whatsapp_order_url'] ?? 'https://api.whatsapp.com/send?phone=50584636975';
$deliveryInfo = $siteConfig['delivery_info'] ?? 'Dine-in, takeaway, and local delivery available.';
?>
<main>
  <section class="page-hero">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="https://elzaguangranada.com/">Home</a><span>/</span><span>Our Menu</span>
    </nav>
    <p class="eyebrow">Verified Menu · Updated <?= Html::e(Menu::VERIFIED_DATE) ?></p>
    <h1>Our Menu</h1>
    <p class="page-hero-lead">
      Select any dish to view its full description and kitchen preparation notes.
      <?= Html::e($deliveryInfo) ?>
    </p>
  </section>

  <section class="editorial-section">
    <div class="menu-tabs" role="tablist" aria-label="Menu categories">
      <?php foreach ($menuCategories as $idx => $cat): ?>
        <a class="menu-tab<?= $idx === 0 ? ' is-active' : '' ?>" href="#cat-<?= Html::e((string) $cat['slug']) ?>" data-menu-tab="<?= Html::e((string) $cat['slug']) ?>">
          <?= Html::e((string) $cat['name']) ?>
        </a>
      <?php endforeach; ?>
    </div>

    <?php foreach ($menuCategories as $cat): ?>
      <div class="menu-category" id="cat-<?= Html::e((string) $cat['slug']) ?>">
        <div class="menu-category-header">
          <h2><?= Html::e((string) $cat['name']) ?></h2>
          <p><?= Html::e((string) $cat['subtitle']) ?></p>
        </div>

        <?php if (empty($cat['items'])): ?>
          <div class="menu-item-row">
            <div>
              <div class="menu-item-title"><h3>In-House Bar Selection</h3></div>
              <p>Current cocktail and wine selections are available directly with our staff in the dining room or via WhatsApp.</p>
            </div>
            <span class="menu-item-price">—</span>
          </div>
        <?php else: ?>
          <?php foreach ($cat['items'] as $item): ?>
            <article class="menu-item-row">
              <div>
                <div class="menu-item-title">
                  <h3><a href="https://elzaguangranada.com/menu/<?= Html::e((string) $item['slug']) ?>/"><?= Html::e((string) $item['name']) ?></a></h3>
                  <?php if ((int) $item['is_featured'] === 1): ?>
                    <span class="tag-featured">House Specialty</span>
                  <?php endif; ?>
                  <?php if ((int) $item['is_available'] !== 1): ?>
                    <span class="tag-featured">Currently Unavailable</span>
                  <?php endif; ?>
                </div>
                <?php if ((string) $item['description'] !== ''): ?>
                  <p><?= Html::e((string) $item['description']) ?></p>
                <?php endif; ?>
                <p style="margin-top: 8px;">
                  <a class="line-link" href="https://elzaguangranada.com/menu/<?= Html::e((string) $item['slug']) ?>/">View Description &amp; Preparation <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
                </p>
              </div>
              <span class="menu-item-price">
                <?= (string) $item['price_usd'] !== '' ? 'US$ ' . Html::e((string) $item['price_usd']) : 'Ask Staff' ?>
              </span>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>

    <div class="hero-actions" style="margin-top: 48px;">
      <a class="button button-copper" href="<?= Html::safeHref($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer">Order via WhatsApp <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
      <a class="button button-dark" href="https://elzaguangranada.com/#reservations">Reserve a Table <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
    </div>
  </section>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
