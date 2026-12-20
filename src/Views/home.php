<?php

declare(strict_types=1);

use App\Data\PressData;
use App\Data\ReviewsData;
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

$whatsappUrl = Html::whatsappOrderUrl();
$mapsUrl = $siteConfig['google_maps_url'] ?? ReviewsData::GOOGLE_MAPS_PLACE_URL;
$tripadvisorUrl = $siteConfig['tripadvisor_url'] ?? 'https://www.tripadvisor.es/Restaurant_Review-g580113-d1148320-Reviews-Restaurante_El_Zaguan-Granada_Granada_Department.html';
$phone1 = $siteConfig['phone_primary'] ?? '+505 2552-2522';
$phone2 = $siteConfig['phone_secondary'] ?? '+505 8886-6099';
$deliveryInfo = $siteConfig['delivery_info'] ?? 'Dine-in, takeaway, and local delivery available (30–90 min estimated delivery, starting from US$ 0.75).';

$todayMin = (new DateTimeImmutable('now', new DateTimeZone('America/Managua')))->format('Y-m-d');
$maxDate = (new DateTimeImmutable('now', new DateTimeZone('America/Managua')))->modify('+90 days')->format('Y-m-d');
$tripadvisorReviews = ReviewsData::tripadvisorReviews();
$googleReviews = ReviewsData::googleMapsReviews();
$pressMentions = PressData::mentions();
?>
<main>
  <!-- 2. Cinematic Hero -->
  <section class="hero" aria-label="Introduction">
    <div class="hero-editorial-col">
      <p class="eyebrow">Granada, Nicaragua · Since 2001</p>
      <h1>Where Nicaragua <em>Meets the Grill.</em></h1>
      <p class="hero-copy">
        Located on Av. la Sirena on the east side of Granada Cathedral in Granada, Nicaragua, Restaurante El Zaguán has served charcoal-grilled steaks, Nicaraguan churrasco, house-made chorizo, seafood, and traditional Nicaraguan dishes since 2001.
      </p>
      <div class="hero-actions">
        <a class="button button-light" href="https://elzaguangranada.com/menu/">Explore Our Menu <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
        <a class="button button-outline-light" href="#reservations" data-open-reserve>Request a Table</a>
        <a class="button button-outline-light" href="https://elzaguangranada.com/contact/#directions">Get Directions</a>
      </div>
      <div class="hero-meta-strip">
        <span>Av. la Sirena · Beside Granada Cathedral</span>
        <span>Open Daily · 12:00 – 21:00</span>
        <span>Dine-In · Takeaway · Local Delivery</span>
      </div>
    </div>
    <div class="hero-photo-col">
      <img src="<?= Html::e(Html::asset('/assets/media/hero-el-zaguan-facade.jpg')) ?>"
           alt="Colonial facade of Restaurante El Zaguán on Av. la Sirena in Granada, Nicaragua"
           width="1408" height="768">
      <div class="hero-photo-caption">Av. la Sirena · Granada, Nicaragua</div>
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
        <h3 style="font-size: 22px; margin-bottom: 8px;">Where can I eat near Granada Cathedral in Granada, Nicaragua?</h3>
        <p>
          Restaurante El Zaguán is located on Av. la Sirena on the east side of Granada Cathedral in Granada, Nicaragua, steps from Central Park. Join us daily from 12:00 PM to 9:00 PM, <a class="inline-link" href="https://elzaguangranada.com/contact/#directions">view directions</a>, or <a class="inline-link" href="#reservations">request a table online</a>.
        </p>
        <h3 style="font-size: 22px; margin-top: 20px; margin-bottom: 8px;">What kind of food does El Zaguán serve?</h3>
        <p>
          We specialize in charcoal-grilled steaks, Nicaraguan churrasco, house-made chorizo, fresh seafood, and traditional Nicaraguan plates prepared to order. Browse our full <a class="inline-link" href="https://elzaguangranada.com/menu/">menu and prices</a> or order takeaway and local delivery via WhatsApp.
        </p>
        <a class="line-link" href="https://elzaguangranada.com/our-story/">Read Our Story <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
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
        Verified photographs of dishes plated in our kitchen in Granada, Nicaragua.
      </p>
    </div>

    <div class="food-magazine-grid">
      <figure class="food-feature-card">
        <div class="food-img-wrap">
          <img src="<?= Html::e(Html::asset('/assets/media/chorizo-el-zaguan-cenital.jpg')) ?>"
               alt="Chorizo El Zaguán served with homemade chimichurri sauce and toasted bread"
               loading="lazy" width="1500" height="1000">
        </div>
        <figcaption class="food-caption">
          <span class="food-caption-cat">Appetizers &amp; Grill</span>
          <h3><a href="<?= Html::e(Html::url('/menu/chorizo-el-zaguan')) ?>">Chorizo El Zaguán <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a></h3>
          <p>Homemade grilled chorizo sausages served with chimichurri sauce and toasted bread.</p>
        </figcaption>
      </figure>

      <div class="food-support-stack">
        <figure class="food-support-card">
          <div class="food-img-wrap">
            <img src="<?= Html::e(Html::asset('/assets/media/corte-res-romero.jpg')) ?>"
                 alt="Grilled steak with fresh rosemary, roasted potato, and ripe plantain at Restaurante El Zaguán"
                 loading="lazy" width="1080" height="1920">
          </div>
          <figcaption class="food-caption">
            <span class="food-caption-cat">Steaks &amp; Grill</span>
            <h3><a href="<?= Html::e(Html::url('/menu/churrasco')) ?>">Churrasco &amp; Grilled Cuts <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a></h3>
            <p>Char-grilled steaks paired with roasted potato and ripe plantains in their skin.</p>
          </figcaption>
        </figure>

        <figure class="food-support-card">
          <div class="food-img-wrap">
            <img src="<?= Html::e(Html::asset('/assets/media/carpaccio-de-salmon.jpg')) ?>"
                 alt="Carpaccio de Salmón with capers, olives, red onion, and pitahaya dressing"
                 loading="lazy" width="1080" height="1080">
          </div>
          <figcaption class="food-caption">
            <span class="food-caption-cat">Appetizers &amp; Seafood</span>
            <h3><a href="<?= Html::e(Html::url('/menu/carpaccio-de-salmon')) ?>">Carpaccio de Salmón <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a></h3>
            <p>Salmon with lime slush, capers, black olives, parmesan, and pitahaya dressing.</p>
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
        <a class="button button-light" href="https://elzaguangranada.com/our-story/">Explore Our Heritage <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
      </div>

      <div class="story-milestones">
        <?php foreach ($timelineEvents as $ev): ?>
          <div class="story-milestone-row">
            <span><?= Html::e((string) $ev['year_label']) ?></span>
            <div>
              <strong><?= Html::e((string) $ev['title']) ?></strong>
              <p><?= Html::e((string) $ev['description']) ?></p>
              <?php if (!empty($ev['source_url']) && !empty($ev['source_label'])): ?>
                <a class="line-link" style="margin-top: 10px;" href="<?= Html::safeHref((string) $ev['source_url']) ?>" target="_blank" rel="noopener noreferrer">
                  <?= Html::e((string) $ev['source_label']) ?> <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i>
                </a>
              <?php endif; ?>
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
        <a class="button button-copper" href="https://elzaguangranada.com/steaks-and-grill/">Read About Our Grill <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
      </div>
    </div>

    <div class="ez-video-strip">
      <video class="ez-loop-video" autoplay muted loop playsinline preload="metadata"
             poster="<?= Html::e(Html::asset('/assets/media/parrilla-en-vivo.jpg')) ?>"
             aria-label="Glowing charcoal embers on Restaurante El Zaguán's grill">
        <source src="<?= Html::e(Html::asset('/assets/media/videos/brasas-parrilla.webm')) ?>" type="video/webm">
      </video>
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
        <p>Corvina en Papillote, grilled salmon, citrus-cured ceviche, and Vigorón Granadino complement the richness of the grill.</p>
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
        Select any dish to view its full description and preparation notes. <?= Html::e($deliveryInfo) ?>
      </p>
    </div>

    <div class="menu-preview-list">
      <?php foreach ($featuredMenuItems as $item): ?>
        <article class="menu-preview-row">
          <span class="menu-preview-cat"><?= Html::e((string) $item['category_name']) ?></span>
          <div>
            <h3>
              <a href="<?= Html::e(Html::url('/menu/' . (string) $item['slug'])) ?>"><?= Html::e((string) $item['name']) ?></a>
              <?= Html::renderDietaryIcons((string) ($item['dietary_tags'] ?? '')) ?>
            </h3>
            <?php if ((string) $item['description'] !== ''): ?>
              <p><?= Html::e((string) $item['description']) ?></p>
            <?php endif; ?>
          </div>
          <span class="menu-preview-price">
            <a href="<?= Html::e(Html::url('/menu/' . (string) $item['slug'])) ?>">
              <?= Html::renderDualPrice((string) $item['price_usd'], (string) ($item['price_usd_alt'] ?? ''), (string) ($item['portion_label'] ?? '')) ?>
            </a>
          </span>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="hero-actions">
      <a class="button button-dark" href="<?= Html::e(Html::url('/menu')) ?>">View Complete Menu <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
      <a class="button button-copper" href="<?= Html::safeHref($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer">Order via WhatsApp <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
      <a class="line-link" href="<?= Html::e(Html::url('/beverages')) ?>">Beverages &amp; Bar <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
    </div>
  </section>

  <!-- 8. Dining in Granada -->
  <section class="granada-band" id="granada">
    <div class="granada-band-photo">
      <img src="<?= Html::e(Html::asset('/assets/media/parrilla-en-vivo.jpg')) ?>"
           alt="Live charcoal grill at Restaurante El Zaguán with steaks, chorizo, corn, and potatoes"
           loading="lazy" width="1080" height="1920">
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
        <a class="button button-light" href="https://elzaguangranada.com/granada/">Explore Granada Guide <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
      </div>
    </div>
  </section>

  <!-- 9. Guest Reviews (Tripadvisor & Google Maps in English) -->
  <section class="editorial-section" id="reviews">
    <div class="editorial-split-head">
      <div>
        <div class="section-label"><span>07</span> Guest Reviews</div>
        <h2 style="margin-top: 18px;">Voices from Tripadvisor &amp; Google Maps.</h2>
      </div>
      <div class="review-platforms">
        <a class="button button-dark" href="<?= Html::safeHref($tripadvisorUrl) ?>" target="_blank" rel="noopener noreferrer">Tripadvisor <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
        <a class="button button-outline" href="<?= Html::safeHref($mapsUrl) ?>" target="_blank" rel="noopener noreferrer">Google Maps <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
        <a class="line-link" href="https://elzaguangranada.com/guest-reviews/">All Guest Reviews <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
      </div>
    </div>

    <div class="grill-pillars" style="margin-top: 0;">
      <?php foreach (array_slice($tripadvisorReviews, 0, 3) as $rev): ?>
        <article>
          <span><?= Html::e($rev['date']) ?> · <?= Html::e($rev['rating']) ?></span>
          <h3 style="font-size: 28px; margin: 18px 0 12px;"><?= Html::e($rev['title']) ?></h3>
          <p class="review-summary">“<?= Html::e($rev['summary']) ?>”</p>
          <p class="review-author"><strong><?= Html::e($rev['author']) ?></strong></p>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="reviews-mini-grid">
      <?php foreach (array_slice($googleReviews, 0, 3) as $gr): ?>
        <div>
          <span style="font-size: 10px; font-weight: 600; letter-spacing: .16em; text-transform: uppercase; color: var(--copper);"><?= Html::e($gr['date']) ?> · <?= Html::e($gr['rating']) ?></span>
          <h4 style="font-size: 22px; margin: 8px 0 6px;"><?= Html::e($gr['author']) ?></h4>
          <p style="margin: 0; font-size: 13px; color: var(--muted);">“<?= Html::e($gr['summary']) ?>”</p>
        </div>
      <?php endforeach; ?>
    </div>

    <div style="margin-top: 40px; padding-top: 24px; border-top: 1px solid var(--line); display: flex; flex-wrap: wrap; align-items: center; gap: 14px 26px;">
      <span style="font-size: 10px; font-weight: 600; letter-spacing: .2em; text-transform: uppercase; color: var(--copper);">Featured In</span>
      <?php foreach ($pressMentions as $pm): ?>
        <a class="line-link" href="<?= Html::safeHref($pm['url']) ?>" target="_blank" rel="noopener noreferrer">
          <?= Html::e($pm['publication']) ?> (<?= Html::e($pm['year']) ?>) <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 10. Private Dining & Catering -->
  <section class="reputation-events-band">
    <div class="split-panel split-panel--cream">
      <div class="section-label"><span>08</span> Private Dining &amp; Events</div>
      <h2 style="margin-top: 18px;">Family gatherings &amp; group dining.</h2>
      <p>
        Hosting a family celebration, business lunch, or group evening in Granada?
        Submit an inquiry to coordinate seating directly with our team.
      </p>
      <a class="button button-dark" href="https://elzaguangranada.com/private-events/">Inquire About Private Events <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
    </div>

    <div class="split-panel split-panel--ivory">
      <div class="section-label"><span>09</span> Catering Services</div>
      <h2 style="margin-top: 18px;">El Zaguán at your event.</h2>
      <p>
        Coordinate custom grilled platters, Nicaraguan starters, and desserts for
        off-site events and celebrations in Granada.
      </p>
      <a class="button button-dark" href="https://elzaguangranada.com/catering/">Explore Catering <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
    </div>
  </section>

  <!-- 11. Location & Reservations -->
  <section class="reservations-band" id="reservations">
    <div class="reservations-grid">
      <div class="reservations-info">
        <div class="section-label"><span>10</span> Location &amp; Reservations</div>
        <h2 style="margin-top: 18px;">Request a table.</h2>
        <p class="reservations-lead">
          Submit your preferred date, time, and party size below. <strong>Please note:
          this form sends a reservation request—your table is confirmed only after our
          staff reviews and accepts it.</strong>
        </p>
        <p class="reservations-note">
          Ordering food for takeaway or delivery? Message us directly on
          <a href="<?= Html::safeHref($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>—a
          table reservation is not a delivery order.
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
          <a class="button button-outline" href="<?= Html::safeHref($mapsUrl) ?>" target="_blank" rel="noopener noreferrer">Google Maps <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
          <a class="button button-outline" href="<?= Html::safeHref($tripadvisorUrl) ?>" target="_blank" rel="noopener noreferrer">Tripadvisor <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
          <a class="line-link" href="https://elzaguangranada.com/contact/">Full Location &amp; Contact Page <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
        </div>
      </div>

      <div class="reservations-form-wrap">
        <?php if ($reservationSubmitted): ?>
          <div class="alert alert-success" role="status" data-reservation-received-id="<?= (int) $reservationId ?>">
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

          <div class="form-split">
            <div class="form-row">
              <label for="contact_email">Email Address *</label>
              <input type="email" id="contact_email" name="contact_email" required maxlength="160" autocomplete="email"
                     placeholder="name@example.com"
                     value="<?= Html::e($formOld['contact_email'] ?? '') ?>">
              <?php if (!empty($formErrors['contact_email'])): ?>
                <span class="field-error"><?= Html::e($formErrors['contact_email']) ?></span>
              <?php endif; ?>
            </div>

            <div class="form-row">
              <label for="contact_phone">Phone Number *</label>
              <input type="tel" id="contact_phone" name="contact_phone" required maxlength="40" autocomplete="tel"
                     placeholder="+505 8888 0000"
                     value="<?= Html::e($formOld['contact_phone'] ?? '') ?>">
              <?php if (!empty($formErrors['contact_phone'])): ?>
                <span class="field-error"><?= Html::e($formErrors['contact_phone']) ?></span>
              <?php endif; ?>
            </div>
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
              <label for="requested_time">Time (12:00 PM – 8:30 PM) *</label>
              <select id="requested_time" name="requested_time" required>
                <option value="">Select time</option>
                <?php $selectedTime = (string) ($formOld['requested_time'] ?? ''); ?>
                <?php foreach (\App\Models\Reservation::timeSlots() as $val => $label): ?>
                  <option value="<?= Html::e($val) ?>"<?= $selectedTime === $val ? ' selected' : '' ?>><?= Html::e($label) ?></option>
                <?php endforeach; ?>
              </select>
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
            Send Reservation Request <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i>
          </button>
        </form>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
