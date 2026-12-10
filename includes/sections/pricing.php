<?php
/** Epic 4: Pricing (display only, no payment processing). */
$plans = [
    [
        'name'     => 'Basic',
        'price'    => '19',
        'tagline'  => 'For a single small shop getting started.',
        'features' => ['1 register', 'Up to 500 products', 'Sales reports', 'Email support'],
        'cta'      => 'Start free trial',
        'featured' => false,
    ],
    [
        'name'     => 'Pro',
        'price'    => '49',
        'tagline'  => 'For growing stores that need more insight.',
        'features' => ['Up to 5 registers', 'Unlimited products', 'Advanced analytics', 'Customer loyalty', 'Priority support'],
        'cta'      => 'Start free trial',
        'featured' => true,
    ],
    [
        'name'     => 'Enterprise',
        'price'    => null,
        'tagline'  => 'For chains and multi-location businesses.',
        'features' => ['Unlimited registers', 'Multi-store inventory', 'API & custom integrations', 'Dedicated account manager'],
        'cta'      => 'Contact sales',
        'featured' => false,
    ],
];
?>
    <section class="section pricing" id="pricing" aria-labelledby="pricing-title">
      <div class="container">
        <header class="section__head">
          <p class="eyebrow">Pricing</p>
          <h2 id="pricing-title">Simple plans that grow with you</h2>
          <p>Every plan includes a 14-day free trial. No setup fees, cancel anytime.</p>
        </header>
        <div class="pricing__grid">
<?php foreach ($plans as $plan): ?>
          <article class="plan<?= $plan['featured'] ? ' plan--featured' : '' ?>">
<?php if ($plan['featured']): ?>
            <span class="plan__badge">Most popular</span>
<?php endif; ?>
            <h3 class="plan__name"><?= e($plan['name']) ?></h3>
            <p class="plan__tagline"><?= e($plan['tagline']) ?></p>
            <p class="plan__price">
<?php if ($plan['price'] !== null): ?>
              <span class="plan__currency">$</span><span class="plan__amount"><?= e($plan['price']) ?></span><span class="plan__period">/month</span>
<?php else: ?>
              <span class="plan__amount plan__amount--custom">Custom</span>
<?php endif; ?>
            </p>
            <ul class="plan__features">
<?php foreach ($plan['features'] as $item): ?>
              <li><?= e($item) ?></li>
<?php endforeach; ?>
            </ul>
            <a class="btn <?= $plan['featured'] ? 'btn--primary' : 'btn--outline' ?> btn--block" href="#contact" data-plan="<?= e($plan['name']) ?>"><?= e($plan['cta']) ?></a>
          </article>
<?php endforeach; ?>
        </div>
      </div>
    </section>
