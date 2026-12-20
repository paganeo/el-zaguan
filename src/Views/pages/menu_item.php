<?php

declare(strict_types=1);

use App\Support\Html;

/**
 * @var array<string, mixed> $item
 * @var array<int, array<string, mixed>> $relatedItems
 * @var array<string, string> $siteConfig
 */
$isBeverage = ($item['section_group'] ?? 'food') === 'beverage';
$currentPath = $isBeverage ? '/beverages' : '/menu';
$parentUrl = $isBeverage ? Html::url('/beverages') : Html::url('/menu');
$parentLabel = $isBeverage ? 'Beverages & Bar' : 'Our Menu';
$isHeroPage = false;
require dirname(__DIR__) . '/partials/header.php';

$whatsappUrl = Html::whatsappOrderUrl((string) $item['name'], (string) $item['price_usd']);
$deliveryInfo = $siteConfig['delivery_info'] ?? 'Dine-in, takeaway, and local delivery available.';
?>
<main>
  <section class="page-hero">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="<?= Html::e(Html::url('/')) ?>">Home</a><span>/</span>
      <a href="<?= Html::e($parentUrl) ?>"><?= Html::e($parentLabel) ?></a><span>/</span>
      <a href="<?= Html::e($parentUrl . '#cat-' . (string) $item['category_slug']) ?>"><?= Html::e((string) $item['category_name']) ?></a><span>/</span>
      <span><?= Html::e((string) $item['name']) ?></span>
    </nav>
    <p class="eyebrow"><?= Html::e((string) $item['category_name']) ?></p>
    <h1 style="display:flex; align-items:center; gap:14px; flex-wrap:wrap;">
      <?= Html::e((string) $item['name']) ?>
      <?php if ((string) ($item['portion_label'] ?? '') !== ''): ?>
        <span class="tag-portion" style="font-size:12px;"><?= Html::e((string) $item['portion_label']) ?></span>
      <?php endif; ?>
      <?= Html::renderDietaryIcons((string) ($item['dietary_tags'] ?? '')) ?>
    </h1>
    <div class="page-hero-lead menu-item-hero-meta">
      <?= Html::renderDualPrice((string) $item['price_usd'], (string) ($item['price_usd_alt'] ?? ''), (string) ($item['portion_label'] ?? '')) ?>
      <span class="menu-item-availability"><?= (int) $item['is_available'] === 1 ? 'Available for Dine-In, Takeaway &amp; Delivery' : 'Currently Unavailable' ?></span>
    </div>
  </section>

  <section class="editorial-section">
    <div class="food-magazine-grid">
      <?php
      $itemVideos = [
          'chorizo-el-zaguan' => '/assets/media/videos/chorizo-parrilla.webm',
          'churrasco' => '/assets/media/videos/filete-en-mesa.webm',
      ];
      $videoPath = $itemVideos[(string) $item['slug']] ?? '';
      ?>
      <?php if ($videoPath !== ''): ?>
        <figure class="food-feature-card">
          <div class="food-img-wrap">
            <video class="ez-loop-video" autoplay muted loop playsinline preload="metadata"
                   poster="<?= (string) $item['image_path'] !== '' ? Html::e(Html::url((string) $item['image_path'])) : '' ?>"
                   aria-label="<?= Html::e((string) $item['name']) ?> at Restaurante El Zaguán">
              <source src="<?= Html::e(Html::asset($videoPath)) ?>" type="video/webm">
            </video>
          </div>
          <figcaption class="food-caption">
            <span class="food-caption-cat"><?= Html::e((string) $item['category_name']) ?></span>
            <h3><?= Html::e((string) $item['name']) ?></h3>
            <p>Filmed live at Restaurante El Zaguán in Granada, Nicaragua.</p>
          </figcaption>
        </figure>
      <?php elseif ((string) $item['image_path'] !== ''): ?>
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
      <?php elseif (($item['brand_logo'] ?? '') === 'flor-de-cana'): ?>
        <div class="food-support-card">
          <div class="food-placeholder" style="min-height: 320px; background: #F7F9FB;">
            <img src="<?= Html::e(Html::asset('/assets/brand/flor-de-cana-logo.svg')) ?>" alt="Flor de Caña Rum Est. 1890" width="260" height="101">
            <strong style="margin-top: 18px;"><?= Html::e((string) $item['name']) ?></strong>
          </div>
        </div>
      <?php elseif (($item['brand_logo'] ?? '') === 'flor-de-cana-seltzer'): ?>
        <div class="food-support-card">
          <div class="food-placeholder" style="min-height: 320px; background: #F7F9FB;">
            <img src="<?= Html::e(Html::asset('/assets/brand/flor-de-cana-seltzer-logo.svg')) ?>" alt="Flor de Caña Premium Seltzer" width="290" height="76">
            <strong style="margin-top: 18px;"><?= Html::e((string) $item['name']) ?></strong>
          </div>
        </div>
      <?php else: ?>
        <div class="food-support-card">
          <div class="food-placeholder" style="min-height: 360px;">
            <span><?= Html::e((string) $item['category_name']) ?></span>
            <strong><?= Html::e((string) $item['name']) ?></strong>
            <small>Prepared fresh to order at Restaurante El Zaguán.</small>
          </div>
        </div>
      <?php endif; ?>

      <div style="display:flex; flex-direction:column; justify-content:center; gap:24px;">
        <div>
          <p class="kicker"><?= $isBeverage ? 'Drink Overview' : 'Dish Overview' ?></p>
          <h2 style="font-size: 36px; margin-bottom: 12px;">Description</h2>
          <p style="font-family: var(--font-display); font-size: 21px; line-height: 1.55; color: #3A3630; margin: 0;">
            <?= (string) $item['description'] !== '' ? Html::e((string) $item['description']) : Html::e((string) $item['name']) . ' from our ' . Html::e((string) $item['category_name']) . ' selection.' ?>
          </p>
        </div>

        <div style="padding-top: 20px; border-top: 1px solid var(--line);">
          <p class="kicker"><?= $isBeverage ? 'Service Notes' : 'Kitchen Craft' ?></p>
          <h2 style="font-size: 36px; margin-bottom: 12px;"><?= $isBeverage ? 'How It Is Served' : 'Preparation &amp; Elaboration' ?></h2>
          <p style="font-size: 15px; line-height: 1.75; color: #4A453E; margin: 0;">
            <?= Html::e((string) $item['elaboration']) ?>
          </p>
        </div>

        <?php if (!$isBeverage && (string) ($item['dietary_tags'] ?? '') !== ''): ?>
          <div style="padding-top: 16px; border-top: 1px solid var(--line);">
            <?= Html::renderDietaryLegend() ?>
          </div>
        <?php endif; ?>

        <div style="padding-top: 20px; border-top: 1px solid var(--line);">
          <p style="font-size: 13px; color: var(--muted); margin: 0 0 18px;">
            <?= Html::e($deliveryInfo) ?> Taxes not included. The official currency is the Nicaraguan córdoba (C$ / NIO); US dollars (US$) are accepted at the official BCN exchange rate of <strong>36.6243</strong>. International cards accepted.
          </p>
          <div class="hero-actions">
            <a class="button button-dark" href="#ez-reserve-modal" data-open-reserve>Reserve a Table <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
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
        <a class="line-link" href="<?= Html::e($parentUrl . '#cat-' . (string) $item['category_slug']) ?>">View Category <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
      </div>
      <?php foreach ($relatedItems as $rel): ?>
        <article class="menu-item-row">
          <div>
            <div class="menu-item-title">
              <h3><a href="<?= Html::e(Html::url('/menu/' . (string) $rel['slug'])) ?>"><?= Html::e((string) $rel['name']) ?></a></h3>
              <?= Html::renderDietaryIcons((string) ($rel['dietary_tags'] ?? '')) ?>
            </div>
            <?php if ((string) $rel['description'] !== ''): ?>
              <p><?= Html::e((string) $rel['description']) ?></p>
            <?php endif; ?>
          </div>
          <div class="menu-item-price">
            <a href="<?= Html::e(Html::url('/menu/' . (string) $rel['slug'])) ?>">
              <?= Html::renderDualPrice((string) $rel['price_usd'], (string) ($rel['price_usd_alt'] ?? ''), (string) ($rel['portion_label'] ?? '')) ?>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </section>
  <?php endif; ?>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
