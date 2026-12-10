<?php
/** Epic 1: Navigation & Header */
$navLinks = [
    'Features' => '#features',
    'Pricing'  => '#pricing',
    'Contact'  => '#contact',
];
?>
  <header class="site-header" id="top">
    <div class="container site-header__inner">
      <a class="brand" href="#top" aria-label="QuickPOS home">
        <span class="brand__mark" aria-hidden="true">
          <svg viewBox="0 0 32 32" width="32" height="32"><rect width="32" height="32" rx="9" fill="currentColor"/><path d="M9 11h14M9 16h9M9 21h6" stroke="#fff" stroke-width="2.6" stroke-linecap="round"/><circle cx="22.5" cy="21" r="2.6" fill="#fff"/></svg>
        </span>
        <span class="brand__name">Quick<strong>POS</strong></span>
      </a>

      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="Open menu">
        <span></span><span></span><span></span>
      </button>

      <nav class="site-nav" id="site-nav" aria-label="Main">
        <ul class="site-nav__list">
<?php foreach ($navLinks as $label => $href): ?>
          <li><a class="site-nav__link" href="<?= e($href) ?>"><?= e($label) ?></a></li>
<?php endforeach; ?>
        </ul>
        <a class="btn btn--primary btn--sm site-nav__cta" href="#pricing">Sign Up</a>
      </nav>
    </div>
  </header>
