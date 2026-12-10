<?php
/** Epic 6: Footer */
$footerColumns = [
    'Product' => ['Features' => '#features', 'Pricing' => '#pricing', 'Get Started' => '#pricing'],
    'Company' => ['Contact us' => '#contact', 'Book a demo' => '#contact', 'Back to top' => '#top'],
];
$socials = [
    'Facebook'  => ['https://facebook.com/',  '<path d="M14 8h3V4h-3a4 4 0 0 0-4 4v2H8v4h2v7h4v-7h3l1-4h-4V8Z"/>'],
    'X'         => ['https://x.com/',         '<path d="m4 4 16 16M20 4 4 20"/>'],
    'LinkedIn'  => ['https://linkedin.com/',  '<path d="M4 9h4v11H4zM6 4a2 2 0 1 1 0 4 2 2 0 0 1 0-4ZM10 9h4v2c1-2 6-2.5 6 2v7h-4v-6c0-2-3-2-3 0v6h-3z"/>'],
    'Instagram' => ['https://instagram.com/', '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/>'],
];
?>
  <footer class="site-footer">
    <div class="container site-footer__inner">
      <div class="site-footer__brand">
        <a class="brand brand--light" href="#top" aria-label="QuickPOS home">
          <span class="brand__mark" aria-hidden="true">
            <svg viewBox="0 0 32 32" width="32" height="32"><rect width="32" height="32" rx="9" fill="currentColor"/><path d="M9 11h14M9 16h9M9 21h6" stroke="#fff" stroke-width="2.6" stroke-linecap="round"/><circle cx="22.5" cy="21" r="2.6" fill="#fff"/></svg>
          </span>
          <span class="brand__name">Quick<strong>POS</strong></span>
        </a>
        <p>Fast, friendly point-of-sale software for independent stores.</p>
        <ul class="socials" aria-label="QuickPOS on social media">
<?php foreach ($socials as $label => [$url, $icon]): ?>
          <li><a href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e($label) ?>"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><?= $icon ?></svg></a></li>
<?php endforeach; ?>
        </ul>
      </div>
<?php foreach ($footerColumns as $heading => $links): ?>
      <nav class="site-footer__col" aria-label="<?= e($heading) ?>">
        <h3><?= e($heading) ?></h3>
        <ul>
<?php foreach ($links as $label => $href): ?>
          <li><a href="<?= e($href) ?>"><?= e($label) ?></a></li>
<?php endforeach; ?>
        </ul>
      </nav>
<?php endforeach; ?>
    </div>
    <div class="container site-footer__bottom">
      <p>&copy; <?= date('Y') ?> QuickPOS. All rights reserved.</p>
      <p>A CS4002 Software Project Management semester project.</p>
    </div>
  </footer>
