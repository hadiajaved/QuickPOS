<?php
declare(strict_types=1);

session_start();
require __DIR__ . '/includes/validation.php';

$pageTitle = 'QuickPOS | Point of Sale software for modern stores';
require __DIR__ . '/includes/head.php';
?>
<body>
  <a class="skip-link" href="#main">Skip to content</a>
<?php require __DIR__ . '/includes/sections/header.php'; ?>
  <main id="main">
<?php require __DIR__ . '/includes/sections/hero.php'; ?>
<?php require __DIR__ . '/includes/sections/features.php'; ?>
<?php require __DIR__ . '/includes/sections/pricing.php'; ?>
  </main>
  <script src="assets/js/main.js" defer></script>
</body>
</html>
