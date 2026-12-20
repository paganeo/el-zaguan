<?php

declare(strict_types=1);

use App\Security\Csrf;
use App\Support\Html;

$modalCsrf = Csrf::token();
$modalRenderedAt = (int) ($_SESSION['form_rendered_at'] ?? time());
$tz = new DateTimeZone('America/Managua');
$modalMinDate = (new DateTimeImmutable('now', $tz))->format('Y-m-d');
$modalMaxDate = (new DateTimeImmutable('now', $tz))->modify('+90 days')->format('Y-m-d');
?>
<div id="ez-reserve-modal" class="ez-modal" role="dialog" aria-modal="true" aria-labelledby="ez-reserve-modal-title" hidden>
  <div class="ez-modal-backdrop" data-close-reserve></div>
  <div class="ez-modal-dialog">
    <div class="ez-modal-head">
      <div>
        <p class="kicker" style="margin-bottom: 6px;">Restaurante El Zaguán · Granada</p>
        <h2 id="ez-reserve-modal-title">Reserve a Table</h2>
      </div>
      <button type="button" class="ez-modal-close" data-close-reserve aria-label="Close reservation form">
        <i data-lucide="x" class="icon" aria-hidden="true"></i>
      </button>
    </div>

    <p class="ez-modal-lead">
      Submitting this form sends a reservation request—your table is confirmed only after restaurant staff accepts it.
    </p>

    <form method="post" action="/reservations" class="res-form" novalidate>
      <input type="hidden" name="csrf_token" value="<?= Html::e($modalCsrf) ?>">
      <input type="hidden" name="form_rendered_at" value="<?= (int) $modalRenderedAt ?>">

      <div class="hp-field" aria-hidden="true">
        <label for="modal_company_website">Leave this field blank</label>
        <input type="text" id="modal_company_website" name="company_website" tabindex="-1" autocomplete="off">
      </div>

      <div class="form-row">
        <label for="modal_guest_name">Full Name *</label>
        <input type="text" id="modal_guest_name" name="guest_name" required maxlength="120" placeholder="e.g., Maria Gonzalez">
      </div>

      <div class="form-split">
        <div class="form-row">
          <label for="modal_contact_email">Email Address *</label>
          <input type="email" id="modal_contact_email" name="contact_email" required maxlength="160" autocomplete="email" placeholder="name@example.com">
        </div>
        <div class="form-row">
          <label for="modal_contact_phone">Phone Number *</label>
          <input type="tel" id="modal_contact_phone" name="contact_phone" required maxlength="40" autocomplete="tel" placeholder="+505 8888 0000">
        </div>
      </div>

      <div class="form-split">
        <div class="form-row">
          <label for="modal_requested_date">Date *</label>
          <input type="date" id="modal_requested_date" name="requested_date" required min="<?= Html::e($modalMinDate) ?>" max="<?= Html::e($modalMaxDate) ?>">
        </div>
        <div class="form-row">
          <label for="modal_requested_time">Time (12:00 PM – 11:00 PM) *</label>
          <select id="modal_requested_time" name="requested_time" required>
            <option value="">Select time</option>
            <?php foreach (\App\Models\Reservation::timeSlots() as $val => $label): ?>
              <option value="<?= Html::e($val) ?>"><?= Html::e($label) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-row">
        <label for="modal_party_size">Party Size (1–20 guests) *</label>
        <input type="number" id="modal_party_size" name="party_size" required min="1" max="20" value="2">
      </div>

      <div class="form-row">
        <label for="modal_notes">Optional Notes</label>
        <textarea id="modal_notes" name="notes" rows="2" maxlength="500" placeholder="Seating preference, celebration, or dietary notes"></textarea>
      </div>

      <p class="privacy-notice">
        For immediate assistance or groups over 20, call <a class="inline-link" href="tel:+50525522522">+505 2552-2522</a> or <a class="inline-link" href="tel:+50588866099">+505 8886-6099</a>.
      </p>

      <button type="submit" class="button button-dark form-submit">
        Send Reservation Request <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i>
      </button>
    </form>
  </div>
</div>
