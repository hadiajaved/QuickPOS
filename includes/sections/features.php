<?php
/** Epic 3: Features */
$features = [
    [
        'title' => 'Inventory',
        'text'  => 'Track stock across every location in real time and get alerts before best-sellers run out.',
        'icon'  => '<path d="M21 8 12 3 3 8v8l9 5 9-5V8Z"/><path d="m3 8 9 5 9-5M12 13v8"/>',
    ],
    [
        'title' => 'Analytics',
        'text'  => 'See daily sales, top products and peak hours on a live dashboard, with no spreadsheets needed.',
        'icon'  => '<path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 5-6"/>',
    ],
    [
        'title' => 'Customers',
        'text'  => 'Build customer profiles, reward loyal shoppers and send receipts by email or SMS.',
        'icon'  => '<circle cx="9" cy="8" r="4"/><path d="M2 21a7 7 0 0 1 14 0"/><path d="M17 11a3 3 0 1 0 0-6M22 21a5 5 0 0 0-4-4.9"/>',
    ],
    [
        'title' => 'Integrations',
        'text'  => 'Connect card readers, receipt printers, accounting tools and your online store in a few clicks.',
        'icon'  => '<path d="M9 7V3M15 7V3M7 7h10v4a5 5 0 0 1-10 0V7ZM12 16v5"/>',
    ],
];
?>
    <section class="section features" id="features" aria-labelledby="features-title">
      <div class="container">
        <header class="section__head">
          <p class="eyebrow">Features</p>
          <h2 id="features-title">Everything you need behind the counter</h2>
          <p>QuickPOS replaces your cash register, stock sheets and loyalty cards with one fast, reliable system.</p>
        </header>
        <div class="features__grid">
<?php foreach ($features as $f): ?>
          <article class="feature-card">
            <span class="feature-card__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><?= $f['icon'] ?></svg>
            </span>
            <h3><?= e($f['title']) ?></h3>
            <p><?= e($f['text']) ?></p>
          </article>
<?php endforeach; ?>
        </div>
      </div>
    </section>
