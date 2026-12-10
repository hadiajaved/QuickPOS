<?php
declare(strict_types=1);

session_start();
require __DIR__ . '/includes/validation.php';

// Pull validation feedback from a previous POST (Post/Redirect/Get), then clear it.
$contactErrors = $_SESSION['contact_errors'] ?? [];
$contactOld    = $_SESSION['contact_old'] ?? ['name' => '', 'email' => '', 'message' => ''];
unset($_SESSION['contact_errors'], $_SESSION['contact_old']);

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
<?php require __DIR__ . '/includes/sections/contact.php'; ?>
  </main>
<?php require __DIR__ . '/includes/sections/footer.php'; ?>
  <script src="assets/js/main.js" defer></script>
</body>
</html>
