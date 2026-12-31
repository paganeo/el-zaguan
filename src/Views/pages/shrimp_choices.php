<?php

declare(strict_types=1);

use App\Support\Html;

/** @var array<int, array<string, mixed>> $choices */
$isHeroPage = false;
require dirname(__DIR__) . '/partials/header.php';
?>
<main>
  <section class="page-hero">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="<?= Html::e(Html::url('/')) ?>">Home</a><span>/</span>
      <a href="<?= Html::e(Html::url('/menu')) ?>">Our Menu</a><span>/</span><span>Shrimp preparations</span>
    </nav>
    <p class="eyebrow">Seafood &amp; Fish</p>
    <h1>Caribbean &amp; Garlic Shrimp</h1>
    <p class="page-hero-lead">The former Caribbean or garlic shrimp selection is now offered as two separate menu entries. Explore each current preparation and its serving details.</p>
  </section>
  <section class="editorial-section">
    <?php foreach ($choices as $choice): ?>
      <article class="menu-item-row">
        <div>
          <div class="menu-item-title">
            <h2><a href="<?= Html::e(Html::url('/menu/' . (string) $choice['slug'])) ?>"><?= Html::e((string) $choice['name']) ?></a></h2>
          </div>
          <p><?= Html::e((string) $choice['description']) ?></p>
          <?php if ((string) $choice['elaboration'] !== ''): ?>
            <p><?= Html::e((string) $choice['elaboration']) ?></p>
          <?php endif; ?>
          <?php if (!(int) $choice['is_available']): ?><p>Currently unavailable.</p><?php endif; ?>
          <p><a class="line-link" href="<?= Html::e(Html::url('/menu/' . (string) $choice['slug'])) ?>">View preparation and details <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a></p>
        </div>
        <div class="menu-item-price">
          <?= Html::renderDualPrice((string) $choice['price_usd'], (string) ($choice['price_usd_alt'] ?? ''), (string) ($choice['portion_label'] ?? '')) ?>
        </div>
      </article>
    <?php endforeach; ?>
    <div class="hero-actions">
      <a class="button button-dark" href="<?= Html::e(Html::url('/menu/#cat-seafood-and-fish')) ?>">View all seafood and fish <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
      <a class="button button-outline" href="#ez-reserve-modal" data-open-reserve>Reserve a Table</a>
    </div>
  </section>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
