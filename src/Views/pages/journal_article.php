<?php

declare(strict_types=1);

use App\Support\Html;

/**
 * @var array<string, mixed> $article
 * @var array<int, array<string, mixed>> $relatedArticles
 * @var array<string, string> $siteConfig
 */
$currentPath = '/journal';
$isHeroPage = false;
require dirname(__DIR__) . '/partials/header.php';
?>
<main>
  <section class="page-hero">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="https://elzaguangranada.com/">Home</a><span>/</span>
      <a href="https://elzaguangranada.com/journal/">Journal</a><span>/</span>
      <span><?= Html::e((string) $article['category']) ?></span>
    </nav>
    <div class="journal-meta" style="color: var(--copper-light);">
      <span><?= Html::e((string) $article['category']) ?></span>
      <span><?= Html::e((string) $article['date']) ?></span>
      <span><?= Html::e((string) $article['reading_time']) ?></span>
    </div>
    <h1><?= Html::e((string) $article['title']) ?></h1>
    <p class="page-hero-lead"><?= Html::e((string) $article['excerpt']) ?></p>
  </section>

  <article class="article-body">
    <img class="article-hero-img" src="<?= Html::e((string) $article['image']) ?>" alt="<?= Html::e((string) $article['image_alt']) ?>">

    <?php foreach ($article['sections'] as $sec): ?>
      <h2><?= Html::e((string) $sec['heading']) ?></h2>
      <p><?= Html::e((string) $sec['body']) ?></p>
      <?php if (!empty($sec['links']) && is_array($sec['links'])): ?>
        <p style="display:flex; flex-wrap:wrap; gap: 16px; margin-top: 10px;">
          <?php foreach ($sec['links'] as $lnk): ?>
            <?php $isExt = str_starts_with((string) $lnk['url'], 'https://') && !str_starts_with((string) $lnk['url'], 'https://elzaguangranada.com'); ?>
            <a class="line-link" href="<?= Html::safeHref((string) $lnk['url']) ?>"<?= $isExt ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
              <?= Html::e((string) $lnk['label']) ?> <i data-lucide="<?= $isExt ? 'arrow-up-right' : 'arrow-right' ?>" class="icon" aria-hidden="true"></i>
            </a>
          <?php endforeach; ?>
        </p>
      <?php endif; ?>
    <?php endforeach; ?>

    <div style="margin-top: 48px; padding-top: 28px; border-top: 1px solid var(--line); display: flex; gap: 18px; flex-wrap: wrap;">
      <a class="button button-dark" href="#ez-reserve-modal" data-open-reserve>Reserve a Table <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
      <a class="button button-outline" href="https://elzaguangranada.com/menu/">Explore Our Menu <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
    </div>
  </article>

  <section class="editorial-section editorial-section--deep">
    <h2 style="font-size: 38px; margin-bottom: 24px;">Related Stories</h2>
    <div class="journal-grid" style="padding: 0;">
      <?php foreach ($relatedArticles as $rel): ?>
        <article class="journal-card">
          <div class="journal-meta" style="margin-bottom: 4px;">
            <span><?= Html::e((string) $rel['category']) ?></span>
            <span><?= Html::e((string) $rel['reading_time']) ?></span>
          </div>
          <h3><a href="https://elzaguangranada.com/journal/<?= Html::e((string) $rel['slug']) ?>/"><?= Html::e((string) $rel['title']) ?></a></h3>
          <p><?= Html::e((string) $rel['excerpt']) ?></p>
          <a class="line-link" href="https://elzaguangranada.com/journal/<?= Html::e((string) $rel['slug']) ?>/">Read Article <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
