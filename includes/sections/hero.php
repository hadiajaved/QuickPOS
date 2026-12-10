<?php
/** Epic 2: Hero, with a POS software mockup built in HTML/CSS (no external image). */
$cartItems = [
    ['Flat White',        2, 4.50],
    ['Blueberry Muffin',  1, 3.25],
    ['Cold Brew (L)',     1, 5.00],
];
$subtotal = array_reduce($cartItems, static fn(float $sum, array $i): float => $sum + $i[1] * $i[2], 0.0);
$tax      = round($subtotal * 0.08, 2);
$total    = $subtotal + $tax;
$money    = static fn(float $v): string => '$' . number_format($v, 2);
?>
    <section class="hero" aria-labelledby="hero-title">
      <div class="container hero__inner">
        <div class="hero__copy">
          <p class="eyebrow">Point of Sale for shops, cafes &amp; restaurants</p>
          <h1 id="hero-title">Ring up sales in seconds. <span class="accent">Run your store</span> from one screen.</h1>
          <p class="hero__lead">QuickPOS brings checkout, inventory, customers and reports together in one simple app that works on any tablet, laptop or counter terminal.</p>
          <div class="hero__actions">
            <a class="btn btn--primary btn--lg" href="#pricing">Get Started</a>
            <a class="btn btn--ghost btn--lg" href="#features">See features</a>
          </div>
          <ul class="hero__stats" aria-label="QuickPOS highlights">
            <li><strong>2s</strong><span>average checkout</span></li>
            <li><strong>14-day</strong><span>free trial</span></li>
            <li><strong>24/7</strong><span>support</span></li>
          </ul>
        </div>

        <div class="hero__visual">
          <figure class="mockup" aria-label="QuickPOS checkout screen mockup">
            <div class="mockup__bar">
              <span class="dot"></span><span class="dot"></span><span class="dot"></span>
              <span class="mockup__title">QuickPOS · Register 1</span>
            </div>
            <div class="mockup__body">
              <div class="mockup__grid" aria-hidden="true">
<?php foreach (['Coffee', 'Tea', 'Bakery', 'Cold Drinks', 'Snacks', 'Merch'] as $i => $cat): ?>
                <div class="tile tile--<?= $i % 3 ?>"><span><?= e($cat) ?></span></div>
<?php endforeach; ?>
              </div>
              <div class="mockup__cart">
                <p class="mockup__cart-head">Current order <span>#1042</span></p>
                <ul>
<?php foreach ($cartItems as [$item, $qty, $price]): ?>
                  <li><span><?= (int) $qty ?>× <?= e($item) ?></span><span><?= $money($qty * $price) ?></span></li>
<?php endforeach; ?>
                </ul>
                <dl>
                  <div><dt>Subtotal</dt><dd><?= $money($subtotal) ?></dd></div>
                  <div><dt>Tax 8%</dt><dd><?= $money($tax) ?></dd></div>
                  <div class="total"><dt>Total</dt><dd><?= $money($total) ?></dd></div>
                </dl>
                <span class="mockup__pay">Charge <?= $money($total) ?></span>
              </div>
            </div>
          </figure>
          <div class="float-card float-card--sales" aria-hidden="true">
            <span class="float-card__label">Today's sales</span>
            <strong>$2,184</strong>
            <span class="float-card__trend">▲ 12%</span>
          </div>
          <div class="float-card float-card--stock" aria-hidden="true">
            <span class="float-card__label">Low stock</span>
            <strong>Oat milk · 4 left</strong>
          </div>
        </div>
      </div>
    </section>
