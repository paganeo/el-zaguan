<?php

declare(strict_types=1);

use App\Support\Html;

/**
 * @var array<int, array<string, mixed>> $grillItems
 * @var array<string, string> $siteConfig
 */
$currentPath = '/steaks-and-grill';
$isHeroPage = false;
require dirname(__DIR__) . '/partials/header.php';
$olaClickUrl = $siteConfig['olaclick_menu_url'] ?? 'https://elzaguan.olaclick.menu/products';
?>
<main>
  <section class="page-hero">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="/">Home</a><span>/</span><span>Steaks &amp; The Grill</span>
    </nav>
    <p class="eyebrow">Culinary Specialization</p>
    <h1>Steaks &amp; The Art of the Grill</h1>
    <p class="page-hero-lead">
      Since 2001, grilled meats have anchored Restaurante El ZaguÃ¡nâ€™s kitchenâ€”bringing
      classic cuts, churrasco, and shared parrillada platters to the heart of Granada.
    </p>
  </section>

  <section class="editorial-section">
    <div class="food-magazine-grid">
      <figure class="food-feature-card">
        <div class="food-img-wrap">
          <picture>
            <source srcset="/assets/media/authentic/el-zaguan-steak-overhead-2026-07-12-1200w.webp" type="image/webp">
            <img src="/assets/media/authentic/el-zaguan-steak-overhead-2026-07-12-1200w.jpg"
                 alt="Plated grilled steak medallion served at Restaurante El ZaguÃ¡n" width="1200" height="933">
          </picture>
        </div>
        <figcaption class="food-caption">
          <span class="food-caption-cat">Signature Steakhouse</span>
          <h3>Prepared to Order</h3>
          <p>Authentic plated steak dish served with house reduction sauce at Restaurante El ZaguÃ¡n.</p>
        </figcaption>
      </figure>

      <div style="display:flex; flex-direction:column; justify-content:center; gap:20px;">
        <p class="kicker">Our Grill Philosophy</p>
        <h2 style="font-size: clamp(34px, 3.6vw, 48px); line-height: 1.05;">Focused on cut, timing, and table hospitality.</h2>
        <p style="font-family: var(--font-display); font-size: 20px; color: #3E3A34; margin:0;">
          At El ZaguÃ¡n, the grill is designed around classic cuts that let the meat speak
          for itselfâ€”whether you choose a tender Filete Mignon, a traditional Churrasco,
          or a generous Parrillada shared across the table.
        </p>
        <p style="font-size: 14px; color: var(--muted); margin:0;">
          We pair our steaks with house-made sauces, jalapeÃ±o or peppercorn finishes, and
          Nicaraguan sides for a balanced dining experience in Granada.
        </p>
        <div class="hero-actions" style="margin-top: 12px;">
          <a class="button button-dark" href="/#reservations">Reserve a Table â†’</a>
          <a class="button button-copper" href="<?= Html::safeHref($olaClickUrl) ?>" target="_blank" rel="noopener noreferrer">Order Online â†—</a>
        </div>
      </div>
    </div>
  </section>

  <section class="editorial-section editorial-section--deep">
    <div class="menu-category-header">
      <h2>Steaks &amp; Grilled Selections</h2>
      <p>Live items and US$ prices from our database</p>
    </div>
    <?php foreach ($grillItems as $item): ?>
      <article class="menu-item-row">
        <div>
          <div class="menu-item-title">
            <h3><?= Html::e((string) $item['name']) ?></h3>
            <?php if ((int) $item['is_featured'] === 1): ?>
              <span class="tag-featured">House Specialty</span>
            <?php endif; ?>
          </div>
          <?php if ((string) $item['description'] !== ''): ?>
            <p><?= Html::e((string) $item['description']) ?></p>
          <?php endif; ?>
        </div>
        <span class="menu-item-price">US$ <?= Html::e((string) $item['price_usd']) ?></span>
      </article>
    <?php endforeach; ?>
  </section>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
