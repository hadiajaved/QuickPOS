<?php
/**
 * Epic 5: Contact. Posts to contact.php for server-side validation.
 * Expects $contactErrors and $contactOld from index.php.
 * The `novalidate` attribute is deliberate: validation is done in PHP so it can be demonstrated.
 */
$fieldError = static function (string $field) use ($contactErrors): string {
    if (!isset($contactErrors[$field])) {
        return '';
    }
    return '<p class="field__error" id="' . $field . '-error">' . e($contactErrors[$field]) . '</p>';
};
$invalidAttrs = static fn(string $field): string => isset($contactErrors[$field])
    ? ' aria-invalid="true" aria-describedby="' . $field . '-error"'
    : '';
?>
    <section class="section contact" id="contact" aria-labelledby="contact-title">
      <div class="container contact__inner">
        <div class="contact__intro">
          <p class="eyebrow">Contact</p>
          <h2 id="contact-title">Talk to the QuickPOS team</h2>
          <p>Questions about plans, hardware or switching from another system? Send us a message and we'll reply within one business day.</p>
          <ul class="contact__points">
            <li>Free onboarding and data import</li>
            <li>Works with your existing card reader</li>
            <li>Local support team</li>
          </ul>
        </div>

        <form class="contact-form" action="contact.php" method="post" novalidate>
<?php if ($contactErrors !== []): ?>
          <div class="form-alert" role="alert">
            <strong>Please fix the highlighted fields.</strong>
          </div>
<?php endif; ?>
          <div class="field<?= isset($contactErrors['name']) ? ' field--invalid' : '' ?>">
            <label for="name">Name</label>
            <input id="name" name="name" type="text" autocomplete="name" maxlength="<?= CONTACT_NAME_MAX ?>" value="<?= e($contactOld['name']) ?>"<?= $invalidAttrs('name') ?>>
            <?= $fieldError('name') ?>
          </div>
          <div class="field<?= isset($contactErrors['email']) ? ' field--invalid' : '' ?>">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" autocomplete="email" value="<?= e($contactOld['email']) ?>"<?= $invalidAttrs('email') ?>>
            <?= $fieldError('email') ?>
          </div>
          <div class="field<?= isset($contactErrors['message']) ? ' field--invalid' : '' ?>">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" maxlength="<?= CONTACT_MESSAGE_MAX ?>"<?= $invalidAttrs('message') ?>><?= e($contactOld['message']) ?></textarea>
            <?= $fieldError('message') ?>
          </div>
          <div class="hp" aria-hidden="true">
            <label for="website">Leave this field empty</label>
            <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
          </div>
          <button class="btn btn--primary btn--block btn--lg" type="submit">Send message</button>
        </form>
      </div>
    </section>
