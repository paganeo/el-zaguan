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
$olaClickUrl = $siteConfig['olaclick_menu_url'] ?? 'https://elzaguan.olaclick.menu/products';
?>
<main>
  <section class="page-hero">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="/">Home</a><span>/</span><span>Our Menu</span>
    </nav>
    <p class="eyebrow">Verified Catalog Â· <?= Html::e(Menu::VERIFIED_DATE) ?></p>
    <h1>Our Menu</h1>
    <p class="page-hero-lead">
      Grilled cuts, Nicaraguan specialties, seafood, traditional desserts, and refreshments.
      All prices are listed in US dollars and synced from our database.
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
              <div class="menu-item-title"><h3>Selection Pending Verification</h3></div>
              <p>Live items and pricing for this category are confirmed directly on <a class="inline-link" href="<?= Html::safeHref($olaClickUrl) ?>" target="_blank" rel="noopener noreferrer">OlaClick</a> or with our staff.</p>
            </div>
            <span class="menu-item-price">â€”</span>
          </div>
        <?php else: ?>
          <?php foreach ($cat['items'] as $item): ?>
            <article class="menu-item-row">
              <div>
                <div class="menu-item-title">
                  <h3><?= Html::e((string) $item['name']) ?></h3>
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
      <a class="button button-copper" href="<?= Html::safeHref($olaClickUrl) ?>" target="_blank" rel="noopener noreferrer">Order Online via OlaClick â†—</a>
      <a class="button button-dark" href="/#reservations">Reserve a Table â†’</a>
    </div>
  </section>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
