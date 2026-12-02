<?php

declare(strict_types=1);

use App\Support\Html;

/**
 * @var string $csrfToken
 * @var int $formRenderedAt
 * @var array<string, string> $formErrors
 * @var array<string, string> $formOld
 * @var bool $reservationSubmitted
 * @var int|null $reservationId
 * @var string|null $rateLimitError
 * @var array<int, array<string, mixed>> $featuredMenuItems
 * @var array<int, array<string, mixed>> $timelineEvents
 * @var array<string, string> $siteConfig
 */

$currentPath = '/';
$isHeroPage = true;
require __DIR__ . '/partials/header.php';

$olaClickUrl = $siteConfig['olaclick_menu_url'] ?? 'https://elzaguan.olaclick.menu/products';
$mapsUrl = $siteConfig['google_maps_url'] ?? 'https://www.google.com/maps/search/?api=1&query=11.93132936%2C-85.953472';
$tripadvisorUrl = $siteConfig['tripadvisor_url'] ?? 'https://www.tripadvisor.es/Restaurant_Review-g580113-d1148320-Reviews-Restaurante_El_Zaguan-Granada_Granada_Department.html';
$phone1 = $siteConfig['phone_primary'] ?? '+505 2552-2522';
$phone2 = $siteConfig['phone_secondary'] ?? '+505 8886-6099';

$todayMin = (new DateTimeImmutable('now', new DateTimeZone('America/Managua')))->format('Y-m-d');
$maxDate = (new DateTimeImmutable('now', new DateTimeZone('America/Managua')))->modify('+90 days')->format('Y-m-d');
?>
<main>
  <!-- 2. Cinematic Hero -->
  <section class="hero" aria-label="Introduction">
    <div class="hero-editorial-col">
      <p class="eyebrow">Granada, Nicaragua · Since 2001</p>
      <h1>Where Nicaragua <em>Meets the Grill.</em></h1>
      <p class="hero-copy">
        An authentic dining experience in the heart of Granada, celebrating grilled meats,
        local flavors and warm hospitality since 2001.
      </p>
      <div class="hero-actions">
        <a class="button button-light" href="/menu">Explore Our Menu <span aria-hidden="true">→</span></a>
        <a class="button button-outline-light" href="#reservations">Reserve a Table</a>
      </div>
      <div class="hero-meta-strip">
        <span>Av. la Sirena · Beside Granada Cathedral</span>
        <span>Dine-In · Takeaway · OlaClick Delivery</span>
      </div>
    </div>
    <div class="hero-photo-col">
      <picture>
        <source srcset="/assets/media/authentic/el-zaguan-steak-dining-2026-07-12-1200w.webp" type="image/webp">
        <img src="/assets/media/authentic/el-zaguan-steak-dining-2026-07-12-1200w.jpg"
             alt="Plated grilled steak medallion served at Restaurante El Zaguán in Granada, Nicaragua"
             width="1200" height="928">
      </picture>
      <div class="hero-photo-caption">Restaurante El Zaguán · Granada</div>
    </div>
  </section>

  <!-- 3. Introduction to El Zaguán -->
  <section class="intro-band" id="introduction">
    <div class="intro-layout">
      <div class="section-label"><span>01</span> The House</div>
      <div>
        <p class="kicker">Av. la Sirena · Historic Center</p>
        <h2>A family table shaped by fire and Nicaraguan tradition.</h2>
      </div>
      <div class="intro-prose">
        <p>
          Set on the east side of Granada Cathedral, Restaurante El Zaguán has been part
          of Granada’s dining life since 2001. Our kitchen brings together charcoal-grilled
          steaks, house-made chorizo, seafood, and classic Nicaraguan plates.
        </p>
        <p>
          Whether you join us for an unhurried dinner in the historic center or order
          through OlaClick for takeaway and local delivery, every dish reflects honest
          craftsmanship.
        </p>
        <a class="line-link" href="/our-story">Read Our Story →</a>
      </div>
    </div>
  </section>

  <!-- 4. From Our Kitchen & Table (STRICTLY FOOD-ONLY) -->
  <section class="kitchen-section" id="kitchen">
    <div class="editorial-split-head">
      <div>
        <div class="section-label"><span>02</span> From Our Kitchen &amp; Table</div>
        <h2 style="margin-top: 18px;">Dishes straight from the pass.</h2>
      </div>
      <p class="lead">
        A closer look at our plated specialties. Authentic kitchen photography is presented
        alongside clearly marked placeholders where additional dish shoots are scheduled.
      </p>
    </div>

    <div class="food-magazine-grid">
      <figure class="food-feature-card">
        <div class="food-img-wrap">
          <picture>
            <source srcset="/assets/media/authentic/el-zaguan-steak-overhead-2026-07-12-1200w.webp" type="image/webp">
            <img src="/assets/media/authentic/el-zaguan-steak-overhead-2026-07-12-1200w.jpg"
                 alt="Overhead close-up of a plated grilled steak medallion in rich brown reduction sauce at Restaurante El Zaguán"
                 loading="lazy" width="1200" height="933">
          </picture>
        </div>
        <figcaption class="food-caption">
          <span class="food-caption-cat">Steaks &amp; Grilled Meats</span>
          <h3>House-Cut Grilled Steak</h3>
          <p>Plated steak medallion finished with a rich house reduction sauce, photographed directly at El Zaguán.</p>
        </figcaption>
      </figure>

      <div class="food-support-stack">
        <figure class="food-support-card">
          <div class="food-placeholder" role="img" aria-label="Placeholder for Vigorón Granadino dish photograph">
            <span>Kitchen Photography Pending</span>
            <strong>Vigorón Granadino &amp; House Chorizo</strong>
            <small>Editorial food placeholder — awaiting verified close-up dish photograph from kitchen.</small>
          </div>
          <figcaption class="food-caption">
            <span class="food-caption-cat">Starters &amp; Nicaraguan Classics</span>
            <h3>Traditional Starters</h3>
            <p>Boiled yuca, crisp chicharrón, and cabbage slaw alongside house-made chorizo.</p>
          </figcaption>
        </figure>

        <figure class="food-support-card">
          <div class="food-placeholder" role="img" aria-label="Placeholder for Churrasco and Parrillada dish photograph">
            <span>Kitchen Photography Pending</span>
            <strong>Churrasco, Filete Mignon &amp; Parrillada</strong>
            <small>Editorial food placeholder — awaiting verified close-up dish photograph from kitchen.</small>
          </div>
          <figcaption class="food-caption">
            <span class="food-caption-cat">From the Grill</span>
            <h3>Shared Parrillada &amp; Cuts</h3>
            <p>Signature 8 oz cuts and mixed grill platters served hot from the kitchen.</p>
          </figcaption>
        </figure>
      </div>
    </div>
  </section>

  <!-- 5. Our Story -->
  <section class="story-band" id="story">
    <div class="story-band-grid">
      <div>
        <div class="section-label section-label--light"><span>03</span> Our Story</div>
        <h2 style="margin-top: 18px;">Rooted in Granada since 2001.</h2>
        <p>
          El Zaguán was founded as a family-owned restaurant dedicated to grilled meats
          and Nicaraguan cuisine. Over more than two decades beside the Cathedral, our
          commitment has remained straightforward: welcoming service and dependable flavor.
        </p>
        <a class="button button-light" href="/our-story">Explore Our Heritage →</a>
      </div>

      <div class="story-milestones">
        <?php foreach ($timelineEvents as $ev): ?>
          <div class="story-milestone-row">
            <span><?= Html::e((string) $ev['year_label']) ?></span>
            <div>
              <strong><?= Html::e((string) $ev['title']) ?></strong>
              <p><?= Html::e((string) $ev['description']) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 6. The Art of the Grill -->
  <section class="grill-band" id="grill">
    <div class="editorial-split-head">
      <div>
        <div class="section-label section-label--light"><span>04</span> The Art of the Grill</div>
        <h2 style="margin-top: 18px;">Precision, heat, and Nicaraguan character.</h2>
      </div>
      <div>
        <a class="button button-copper" href="/steaks-and-grill">Read About Our Grill →</a>
      </div>
    </div>

    <div class="grill-pillars">
      <article>
        <span>01</span>
        <h3>Signature Cuts</h3>
        <p>From Filete Don Bernando and Filete Mignon to 8 oz Filete Jalapeño and Filete a la Pimienta, every cut is prepared to order.</p>
      </article>
      <article>
        <span>02</span>
        <h3>Churrasco &amp; Parrillada</h3>
        <p>Traditional Nicaraguan churrasco and generous mixed parrillada platters built for sharing with family and friends.</p>
      </article>
      <article>
        <span>03</span>
        <h3>Coastal &amp; Local Balance</h3>
        <p>Fresh Costa Brava Corvina, citrus-cured ceviche, and Vigorón Granadino complement the richness of the grill.</p>
      </article>
    </div>
  </section>

  <!-- 7. Discover Our Menu -->
  <section class="menu-preview-band" id="menu-preview">
    <div class="editorial-split-head">
      <div>
        <div class="section-label"><span>05</span> Discover Our Menu</div>
        <h2 style="margin-top: 18px;">Featured from the kitchen.</h2>
      </div>
      <p class="lead">
        Every price below is synced from our database and verified against our live
        OlaClick catalog. View all categories on the full menu page or order online.
      </p>
    </div>

    <div class="menu-preview-list">
      <?php foreach ($featuredMenuItems as $item): ?>
        <article class="menu-preview-row">
          <span class="menu-preview-cat"><?= Html::e((string) $item['category_name']) ?></span>
          <div>
            <h3><?= Html::e((string) $item['name']) ?></h3>
            <?php if ((string) $item['description'] !== ''): ?>
              <p><?= Html::e((string) $item['description']) ?></p>
            <?php endif; ?>
          </div>
          <span class="menu-preview-price">
            <?= (string) $item['price_usd'] !== '' ? 'US$ ' . Html::e((string) $item['price_usd']) : 'Market' ?>
          </span>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="hero-actions">
      <a class="button button-dark" href="/menu">View Complete Menu →</a>
      <a class="button button-copper" href="<?= Html::safeHref($olaClickUrl) ?>" target="_blank" rel="noopener noreferrer">Order Online via OlaClick ↗</a>
      <a class="line-link" href="/drinks-and-desserts">Drinks &amp; Desserts →</a>
    </div>
  </section>

  <!-- 8. Dining in Granada -->
  <section class="granada-band" id="granada">
    <div class="granada-band-photo">
      <picture>
        <source srcset="/assets/media/authentic/granada-cathedral-landmark-1200w.webp" type="image/webp">
        <img src="/assets/media/authentic/granada-cathedral-landmark-1200w.jpg"
             alt="Granada Cathedral in the historic center of Granada, Nicaragua"
             loading="lazy" width="1200" height="800">
      </picture>
    </div>
    <div class="granada-band-copy">
      <div class="section-label section-label--light"><span>06</span> Dining in Granada</div>
      <h2 style="margin-top: 18px;">Beside the Cathedral, in the historic center.</h2>
      <p>
        Granada’s colonial architecture, plazas, and vibrant culinary heritage draw
        travelers from around the world. Step off the Cathedral square onto Av. la Sirena
        for an authentic Nicaraguan meal.
      </p>
      <div>
        <a class="button button-light" href="/granada">Explore Granada Guide →</a>
      </div>
    </div>
  </section>

  <!-- 9 & 10. Guest Reviews + Private Dining & Events -->
  <section class="reputation-events-band">
    <div class="split-panel split-panel--cream">
      <div class="section-label"><span>07</span> Guest Reviews</div>
      <h2 style="margin-top: 18px;">Read verified diner feedback.</h2>
      <p>
        Instead of fabricated quotes, we link directly to our public profiles on
        Tripadvisor and Google Maps so you can read independent traveler and local reviews.
      </p>
      <div class="review-platforms">
        <a class="button button-dark" href="/guest-reviews">Guest Reviews Page →</a>
        <a class="button button-outline" href="<?= Html::safeHref($tripadvisorUrl) ?>" target="_blank" rel="noopener noreferrer">Tripadvisor ↗</a>
      </div>
    </div>

    <div class="split-panel split-panel--ivory">
      <div class="section-label"><span>08</span> Private Dining &amp; Catering</div>
      <h2 style="margin-top: 18px;">Family gatherings, group dinners &amp; events.</h2>
      <p>
        Planning a celebration, business lunch, or group dinner in Granada? Share your
        preferred date and details with our team for tailored coordination.
      </p>
      <div class="review-platforms">
        <a class="button button-dark" href="/private-events">Private Events →</a>
        <a class="button button-outline" href="/catering">Catering Services →</a>
      </div>
    </div>
  </section>

  <!-- 11. Location & Reservations -->
  <section class="reservations-band" id="reservations">
    <div class="reservations-grid">
      <div class="reservations-info">
        <div class="section-label"><span>09</span> Location &amp; Reservations</div>
        <h2 style="margin-top: 18px;">Request a table.</h2>
        <p class="reservations-lead">
          Submit your preferred date, time, and party size below. <strong>Please note:
          this form sends a reservation request—your table is confirmed only after our
          staff reviews and accepts it.</strong>
        </p>
        <p class="reservations-note">
          Ordering food for takeaway or delivery? Use our
          <a href="<?= Html::safeHref($olaClickUrl) ?>" target="_blank" rel="noopener noreferrer">OlaClick ordering menu</a>—a
          table reservation is not an online food order.
        </p>

        <div class="phone-cards">
          <a class="phone-card" href="tel:<?= Html::e(preg_replace('/[^\d+]/', '', $phone1)) ?>">
            <span>Reservations Line</span>
            <strong><?= Html::e($phone1) ?></strong>
          </a>
          <a class="phone-card" href="tel:<?= Html::e(preg_replace('/[^\d+]/', '', $phone2)) ?>">
            <span>Direct Mobile</span>
            <strong><?= Html::e($phone2) ?></strong>
          </a>
        </div>

        <div class="hero-actions">
          <a class="button button-outline" href="<?= Html::safeHref($mapsUrl) ?>" target="_blank" rel="noopener noreferrer">Google Maps ↗</a>
          <a class="line-link" href="/contact">Full Location &amp; Contact Page →</a>
        </div>
      </div>

      <div class="reservations-form-wrap">
        <?php if ($reservationSubmitted): ?>
          <div class="alert alert-success" role="status">
            <strong>Reservation request received (#<?= (int) $reservationId ?>).</strong>
            <p>Our host team will review your request and contact you to confirm availability.</p>
          </div>
        <?php endif; ?>

        <?php if ($rateLimitError !== null): ?>
          <div class="alert alert-error" role="alert"><?= Html::e($rateLimitError) ?></div>
        <?php endif; ?>

        <form method="post" action="/reservations#reservations" class="res-form" novalidate>
          <input type="hidden" name="csrf_token" value="<?= Html::e($csrfToken) ?>">
          <input type="hidden" name="form_rendered_at" value="<?= (int) $formRenderedAt ?>">

          <div class="hp-field" aria-hidden="true">
            <label for="company_website">Leave this field blank</label>
            <input type="text" id="company_website" name="company_website" tabindex="-1" autocomplete="off">
          </div>

          <div class="form-row">
            <label for="guest_name">Full Name *</label>
            <input type="text" id="guest_name" name="guest_name" required maxlength="120"
                   placeholder="e.g., Maria Gonzalez"
                   value="<?= Html::e($formOld['guest_name'] ?? '') ?>">
            <?php if (!empty($formErrors['guest_name'])): ?>
              <span class="field-error"><?= Html::e($formErrors['guest_name']) ?></span>
            <?php endif; ?>
          </div>

          <div class="form-row">
            <label for="contact_value">Phone Number or Email *</label>
            <input type="text" id="contact_value" name="contact_value" required maxlength="160"
                   placeholder="+505 8888 0000 or name@example.com"
                   value="<?= Html::e($formOld['contact_value'] ?? '') ?>">
            <?php if (!empty($formErrors['contact_value'])): ?>
              <span class="field-error"><?= Html::e($formErrors['contact_value']) ?></span>
            <?php endif; ?>
          </div>

          <div class="form-split">
            <div class="form-row">
              <label for="requested_date">Date *</label>
              <input type="date" id="requested_date" name="requested_date" required
                     min="<?= Html::e($todayMin) ?>" max="<?= Html::e($maxDate) ?>"
                     value="<?= Html::e($formOld['requested_date'] ?? '') ?>">
              <?php if (!empty($formErrors['requested_date'])): ?>
                <span class="field-error"><?= Html::e($formErrors['requested_date']) ?></span>
              <?php endif; ?>
            </div>

            <div class="form-row">
              <label for="requested_time">Time *</label>
              <input type="time" id="requested_time" name="requested_time" required
                     value="<?= Html::e($formOld['requested_time'] ?? '') ?>">
              <?php if (!empty($formErrors['requested_time'])): ?>
                <span class="field-error"><?= Html::e($formErrors['requested_time']) ?></span>
              <?php endif; ?>
            </div>
          </div>

          <div class="form-row">
            <label for="party_size">Party Size (1–20 guests) *</label>
            <input type="number" id="party_size" name="party_size" required min="1" max="20"
                   value="<?= Html::e($formOld['party_size'] ?? '2') ?>">
            <?php if (!empty($formErrors['party_size'])): ?>
              <span class="field-error"><?= Html::e($formErrors['party_size']) ?></span>
            <?php endif; ?>
          </div>

          <div class="form-row">
            <label for="notes">Optional Notes</label>
            <textarea id="notes" name="notes" rows="3" maxlength="500"
                      placeholder="Seating preference, celebration, or dietary notes"><?= Html::e($formOld['notes'] ?? '') ?></textarea>
          </div>

          <p class="privacy-notice">
            Privacy notice: Data is used solely to coordinate your table request and purged 90 days after the requested date.
          </p>

          <button type="submit" class="button button-dark form-submit">
            Send Reservation Request <span aria-hidden="true">→</span>
          </button>
        </form>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
