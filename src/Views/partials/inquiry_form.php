<?php

declare(strict_types=1);

use App\Support\Html;

/**
 * @var string $inquiryType
 * @var string $formAction
 * @var string $submitLabel
 * @var bool $showEventFields
 * @var string $csrfToken
 * @var int $formRenderedAt
 * @var array<string, string> $inquiryErrors
 * @var array<string, string> $inquiryOld
 * @var bool $inquirySubmitted
 * @var string|null $inquiryRateError
 */
$showEventFields = $showEventFields ?? true;
?>
<div class="editorial-form-panel" id="inquiry-form">
  <?php if ($inquirySubmitted): ?>
    <div class="alert alert-success" role="status">
      <strong>Thank you — your inquiry has been received.</strong>
      <p>Our team will review your message and respond using the contact details provided. For urgent requests, please call <a href="tel:+50525522522">+505 2552-2522</a>.</p>
    </div>
  <?php endif; ?>

  <?php if (!empty($inquiryRateError)): ?>
    <div class="alert alert-error" role="alert"><?= Html::e($inquiryRateError) ?></div>
  <?php endif; ?>

  <form method="post" action="<?= Html::e($formAction) ?>#inquiry-form" class="res-form" novalidate>
    <input type="hidden" name="csrf_token" value="<?= Html::e($csrfToken) ?>">
    <input type="hidden" name="inquiry_type" value="<?= Html::e($inquiryType) ?>">
    <input type="hidden" name="form_rendered_at" value="<?= (int) $formRenderedAt ?>">

    <div class="hp-field" aria-hidden="true">
      <label for="company_website_inq">Leave blank</label>
      <input type="text" id="company_website_inq" name="company_website" tabindex="-1" autocomplete="off">
    </div>

    <div class="form-row">
      <label for="inq_full_name">Full Name *</label>
      <input type="text" id="inq_full_name" name="full_name" required maxlength="120"
             value="<?= Html::e($inquiryOld['full_name'] ?? '') ?>">
      <?php if (!empty($inquiryErrors['full_name'])): ?>
        <span class="field-error"><?= Html::e($inquiryErrors['full_name']) ?></span>
      <?php endif; ?>
    </div>

    <div class="form-row">
      <label for="inq_contact">Phone Number or Email *</label>
      <input type="text" id="inq_contact" name="contact_value" required maxlength="160"
             placeholder="+505 8888 0000 or name@example.com"
             value="<?= Html::e($inquiryOld['contact_value'] ?? '') ?>">
      <?php if (!empty($inquiryErrors['contact_value'])): ?>
        <span class="field-error"><?= Html::e($inquiryErrors['contact_value']) ?></span>
      <?php endif; ?>
    </div>

    <?php if ($showEventFields): ?>
      <div class="form-split">
        <div class="form-row">
          <label for="inq_date">Preferred Date (optional)</label>
          <input type="date" id="inq_date" name="event_date"
                 value="<?= Html::e($inquiryOld['event_date'] ?? '') ?>">
          <?php if (!empty($inquiryErrors['event_date'])): ?>
            <span class="field-error"><?= Html::e($inquiryErrors['event_date']) ?></span>
          <?php endif; ?>
        </div>
        <div class="form-row">
          <label for="inq_guests">Estimated Guests (optional)</label>
          <input type="number" id="inq_guests" name="guest_count" min="1" max="500"
                 value="<?= Html::e($inquiryOld['guest_count'] ?? '') ?>">
          <?php if (!empty($inquiryErrors['guest_count'])): ?>
            <span class="field-error"><?= Html::e($inquiryErrors['guest_count']) ?></span>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>

    <div class="form-row">
      <label for="inq_message">Message &amp; Details *</label>
      <textarea id="inq_message" name="message" rows="4" required maxlength="1500"
                placeholder="Share your preferred timing, occasion, or questions"><?= Html::e($inquiryOld['message'] ?? '') ?></textarea>
      <?php if (!empty($inquiryErrors['message'])): ?>
        <span class="field-error"><?= Html::e($inquiryErrors['message']) ?></span>
      <?php endif; ?>
    </div>

    <button type="submit" class="button button-dark form-submit">
      <?= Html::e($submitLabel) ?> <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i>
    </button>
  </form>
</div>
