<?php

declare(strict_types=1);

use App\Support\Html;

$isHeroPage = false;
require dirname(__DIR__) . '/partials/header.php';
?>
<main>
  <section class="page-hero">
    <p class="eyebrow">404</p>
    <h1>Page not found</h1>
    <p class="page-hero-lead">The requested page may have moved or no longer be available.</p>
    <div class="hero-actions">
      <a class="button button-dark" href="<?= Html::e(Html::url('/menu')) ?>">Explore our menu <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
      <a class="button button-outline" href="<?= Html::e(Html::url('/beverages')) ?>">Explore beverages</a>
      <a class="button button-outline" href="<?= Html::e(Html::url('/')) ?>">Return to the homepage</a>
    </div>
  </section>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
