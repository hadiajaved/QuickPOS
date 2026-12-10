<?php
declare(strict_types=1);

session_start();
require __DIR__ . '/includes/validation.php';

$name = $_SESSION['contact_success_name'] ?? null;
unset($_SESSION['contact_success_name']);

$pageTitle = 'Thank you | QuickPOS';
require __DIR__ . '/includes/head.php';
?>
<body class="thanks-page">
  <main class="thanks">
    <div class="thanks__card">
      <div class="thanks__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
      </div>
      <h1><?= $name !== null ? 'Thanks, ' . e($name) . '!' : 'Thank you!' ?></h1>
      <p>Your message has been received. A member of the QuickPOS team will get back to you within one business day.</p>
      <p class="thanks__note">This is a demo: no email was actually sent and nothing was stored.</p>
      <a class="btn btn--primary" href="index.php">Back to QuickPOS</a>
    </div>
  </main>
</body>
</html>
