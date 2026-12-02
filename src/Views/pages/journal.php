<?php

declare(strict_types=1);

use App\Support\Html;

/**
 * @var array<int, array<string, mixed>> $articles
 * @var string|null $activeCategory
 * @var array<int, string> $categories
 * @var array<string, string> $siteConfig
 */
$currentPath = '/journal';
$isHeroPage = false;
require dirname(__DIR__) . '/partials/header.php';

$featured = $articles[0] ?? null;
$rest = array_slice($articles, 1);
?>
<main>
  <section class="page-hero">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="https://elzaguangranada.com/">Home</a><span>/</span><span>Journal</span>
    </nav>
    <p class="eyebrow">Gastronomy, Heritage &amp; Travel</p>
    <h1>El Zaguán Journal</h1>
    <p class="page-hero-lead">
      Stories from our kitchen, Nicaraguan culinary traditions, and notes on dining in
      the historic center of Granada.
    </p>
  </section>

  <section class="editorial-section" style="padding-bottom: 36px;">
    <div class="menu-tabs" style="margin-bottom: 0; border-bottom: 0; padding-bottom: 0;">
      <a class="menu-tab<?= $activeCategory === null ? ' is-active' : '' ?>" href="https://elzaguangranada.com/journal/">All Stories</a>
      <?php foreach ($categories as $cat): ?>
        <a class="menu-tab<?= $activeCategory === $cat ? ' is-active' : '' ?>" href="https://elzaguangranada.com/journal?category=<?= Html::e(urlencode($cat)) ?>">
          <?= Html::e($cat) ?>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <?php if ($featured !== null): ?>
    <article class="journal-featured">
      <a href="https://elzaguangranada.com/journal/<?= Html::e((string) $featured['slug']) ?>/">
        <img src="<?= Html::e((string) $featured['image']) ?>" alt="<?= Html::e((string) $featured['image_alt']) ?>">
      </a>
      <div>
        <div class="journal-meta">
          <span><?= Html::e((string) $featured['category']) ?></span>
          <span><?= Html::e((string) $featured['date']) ?></span>
          <span><?= Html::e((string) $featured['reading_time']) ?></span>
        </div>
        <h2>
          <a href="https://elzaguangranada.com/journal/<?= Html::e((string) $featured['slug']) ?>/"><?= Html::e((string) $featured['title']) ?></a>
        </h2>
        <p style="font-family: var(--font-display); font-size: 20px; color: #3E3A34; margin: 0 0 24px;">
          <?= Html::e((string) $featured['excerpt']) ?>
        </p>
        <a class="line-link" href="https://elzaguangranada.com/journal/<?= Html::e((string) $featured['slug']) ?>/">Read Article <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
      </div>
    </article>
  <?php endif; ?>

  <section class="journal-grid" aria-label="Latest stories">
    <?php foreach ($rest as $art): ?>
      <article class="journal-card">
        <a href="https://elzaguangranada.com/journal/<?= Html::e((string) $art['slug']) ?>/">
          <img src="<?= Html::e((string) $art['image']) ?>" alt="<?= Html::e((string) $art['image_alt']) ?>" loading="lazy">
        </a>
        <div class="journal-meta" style="margin-bottom: 4px;">
          <span><?= Html::e((string) $art['category']) ?></span>
          <span><?= Html::e((string) $art['date']) ?></span>
          <span><?= Html::e((string) $art['reading_time']) ?></span>
        </div>
        <h3>
          <a href="https://elzaguangranada.com/journal/<?= Html::e((string) $art['slug']) ?>/"><?= Html::e((string) $art['title']) ?></a>
        </h3>
        <p><?= Html::e((string) $art['excerpt']) ?></p>
        <a class="line-link" href="https://elzaguangranada.com/journal/<?= Html::e((string) $art['slug']) ?>/">Read More <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
      </article>
    <?php endforeach; ?>
  </section>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
