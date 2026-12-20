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
$whatsappUrl = Html::whatsappOrderUrl();
$deliveryInfo = $siteConfig['delivery_info'] ?? 'Dine-in, takeaway, and local delivery available.';
?>
<main>
  <section class="page-hero">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="<?= Html::e(Html::url('/')) ?>">Home</a><span>/</span><span>Our Menu</span>
    </nav>
    <p class="eyebrow">Menu Catalog · Last Updated <?= Html::e(Menu::VERIFIED_DATE) ?> · Taxes Not Included</p>
    <h1>Our Menu</h1>
    <p class="page-hero-lead">
      Explore Restaurante El Zaguán’s food and dessert menu in Granada, Nicaragua. Primary prices are shown in US dollars with the official Nicaraguan córdoba equivalent underneath (BCN rate: <strong>36.6243</strong>).
      <?= Html::e($deliveryInfo) ?>
    </p>
    <div class="hero-actions" style="margin-top: 24px;">
      <a class="button button-dark" href="<?= Html::e(Html::url('/beverages')) ?>">View Beverages &amp; Bar <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
      <a class="button button-copper" href="<?= Html::safeHref($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer">Order via WhatsApp <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
    </div>
  </section>

  <section class="editorial-section">
    <div class="menu-meta-bar">
      <?= Html::renderDietaryLegend() ?>
      <p class="menu-sides-note"><strong>Sides:</strong> Rice or Potatoes · <strong>Taxes not included</strong> · Official rate: C$ 36.6243 per US$ 1</p>
    </div>

    <div class="menu-tabs" role="tablist" aria-label="Menu categories">
      <?php foreach ($menuCategories as $idx => $cat): ?>
        <a class="menu-tab<?= $idx === 0 ? ' is-active' : '' ?>" href="#cat-<?= Html::e((string) $cat['slug']) ?>" data-menu-tab="<?= Html::e((string) $cat['slug']) ?>">
          <?= Html::e((string) $cat['name']) ?>
        </a>
      <?php endforeach; ?>
      <a class="menu-tab menu-tab--accent" href="<?= Html::e(Html::url('/beverages')) ?>">
        Beverages &amp; Bar →
      </a>
    </div>

    <?php foreach ($menuCategories as $cat): ?>
      <div class="menu-category" id="cat-<?= Html::e((string) $cat['slug']) ?>">
        <div class="menu-category-header">
          <h2><?= Html::e((string) $cat['name']) ?></h2>
          <?php if ((string) $cat['subtitle'] !== ''): ?>
            <p><?= Html::e((string) $cat['subtitle']) ?></p>
          <?php endif; ?>
        </div>

        <?php foreach ($cat['items'] as $item): ?>
          <article class="menu-item-row">
            <div>
              <div class="menu-item-title">
                <h3><a href="<?= Html::e(Html::url('/menu/' . (string) $item['slug'])) ?>"><?= Html::e((string) $item['name']) ?></a></h3>
                <?php if ((string) ($item['portion_label'] ?? '') !== ''): ?>
                  <span class="tag-portion"><?= Html::e((string) $item['portion_label']) ?></span>
                <?php endif; ?>
                <?= Html::renderDietaryIcons((string) ($item['dietary_tags'] ?? '')) ?>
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
                <a class="line-link" href="<?= Html::e(Html::url('/menu/' . (string) $item['slug'])) ?>">View Description &amp; Preparation <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
              </p>
            </div>
            <div class="menu-item-price">
              <?= Html::renderDualPrice((string) $item['price_usd'], (string) ($item['price_usd_alt'] ?? ''), (string) ($item['portion_label'] ?? '')) ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>

    <div class="menu-footer-note">
      <?= Html::renderDietaryLegend() ?>
      <p class="menu-sides-note">
        Official currency: Nicaraguan córdoba (C$ / NIO). US dollars (US$) are accepted; change may be given in córdobas at the official Banco Central de Nicaragua (BCN) rate of <strong>36.6243</strong>. International cards accepted. Taxes not included.
      </p>
    </div>

    <div class="hero-actions" style="margin-top: 36px;">
      <a class="button button-copper" href="<?= Html::safeHref($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer">Order via WhatsApp <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
      <a class="button button-dark" href="<?= Html::e(Html::url('/beverages')) ?>">Explore Beverages &amp; Bar <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
      <a class="button button-outline" href="#ez-reserve-modal" data-open-reserve>Reserve a Table <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
    </div>
  </section>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
