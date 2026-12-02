<?php

declare(strict_types=1);

use App\Support\Html;

/**
 * @var array<string, mixed> $item
 * @var array<int, array<string, mixed>> $relatedItems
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
      <a href="https://elzaguangranada.com/">Home</a><span>/</span>
      <a href="https://elzaguangranada.com/menu/">Our Menu</a><span>/</span>
      <a href="https://elzaguangranada.com/menu/#cat-<?= Html::e((string) $item['category_slug']) ?>"><?= Html::e((string) $item['category_name']) ?></a><span>/</span>
      <span><?= Html::e((string) $item['name']) ?></span>
    </nav>
    <p class="eyebrow"><?= Html::e((string) $item['category_name']) ?></p>
    <h1><?= Html::e((string) $item['name']) ?></h1>
    <p class="page-hero-lead">
      <?= (string) $item['price_usd'] !== '' ? 'US$ ' . Html::e((string) $item['price_usd']) : 'Ask Staff for Pricing' ?>
      · <?= (int) $item['is_available'] === 1 ? 'Available for Dine-In, Takeaway &amp; Delivery' : 'Currently Unavailable' ?>
    </p>
  </section>

  <section class="editorial-section">
    <div class="food-magazine-grid">
      <?php if ((string) $item['image_path'] !== ''): ?>
        <figure class="food-feature-card">
          <div class="food-img-wrap">
            <img src="<?= Html::e(Html::url((string) $item['image_path'])) ?>"
                 alt="<?= Html::e((string) $item['name']) ?> at Restaurante El Zaguán"
                 width="1200" height="900">
          </div>
          <figcaption class="food-caption">
            <span class="food-caption-cat"><?= Html::e((string) $item['category_name']) ?></span>
            <h3><?= Html::e((string) $item['name']) ?></h3>
            <p>Photographed at Restaurante El Zaguán in Granada, Nicaragua.</p>
          </figcaption>
        </figure>
      <?php else: ?>
        <div class="food-support-card">
          <div class="food-placeholder" style="min-height: 360px;">
            <span><?= Html::e((string) $item['category_name']) ?></span>
            <strong><?= Html::e((string) $item['name']) ?></strong>
            <small>Kitchen photography pending — prepared fresh to order at Restaurante El Zaguán.</small>
          </div>
        </div>
      <?php endif; ?>

      <div style="display:flex; flex-direction:column; justify-content:center; gap:24px;">
        <div>
          <p class="kicker">Dish Overview</p>
          <h2 style="font-size: 36px; margin-bottom: 12px;">Description</h2>
          <p style="font-family: var(--font-display); font-size: 21px; line-height: 1.55; color: #3A3630; margin: 0;">
            <?= (string) $item['description'] !== '' ? Html::e((string) $item['description']) : Html::e((string) $item['name']) . ' from our ' . Html::e((string) $item['category_name']) . ' selection.' ?>
          </p>
        </div>

        <div style="padding-top: 20px; border-top: 1px solid var(--line);">
          <p class="kicker">Kitchen Craft</p>
          <h2 style="font-size: 36px; margin-bottom: 12px;">Preparation &amp; Elaboration</h2>
          <p style="font-size: 15px; line-height: 1.75; color: #4A453E; margin: 0;">
            <?= Html::e((string) $item['elaboration']) ?>
          </p>
        </div>

        <div style="padding-top: 20px; border-top: 1px solid var(--line);">
          <p style="font-size: 13px; color: var(--muted); margin: 0 0 18px;">
            <?= Html::e($deliveryInfo) ?>
          </p>
          <div class="hero-actions">
            <a class="button button-dark" href="https://elzaguangranada.com/#reservations">Reserve a Table <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
            <a class="button button-copper" href="<?= Html::safeHref($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer">Order via WhatsApp <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <?php if ($relatedItems !== []): ?>
    <section class="editorial-section editorial-section--deep">
      <div class="menu-category-header">
        <h2>More in <?= Html::e((string) $item['category_name']) ?></h2>
        <a class="line-link" href="https://elzaguangranada.com/menu/#cat-<?= Html::e((string) $item['category_slug']) ?>">View Category <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
      </div>
      <?php foreach ($relatedItems as $rel): ?>
        <article class="menu-item-row">
          <div>
            <div class="menu-item-title">
              <h3><a href="https://elzaguangranada.com/menu/<?= Html::e((string) $rel['slug']) ?>/"><?= Html::e((string) $rel['name']) ?></a></h3>
            </div>
            <?php if ((string) $rel['description'] !== ''): ?>
              <p><?= Html::e((string) $rel['description']) ?></p>
            <?php endif; ?>
          </div>
          <span class="menu-item-price">
            <a href="https://elzaguangranada.com/menu/<?= Html::e((string) $rel['slug']) ?>/">
              <?= (string) $rel['price_usd'] !== '' ? 'US$ ' . Html::e((string) $rel['price_usd']) : 'View →' ?>
            </a>
          </span>
        </article>
      <?php endforeach; ?>
    </section>
  <?php endif; ?>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
