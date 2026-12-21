<?php
/**
 * Business builder packages: a joint offer with YPTE (David's tax practice).
 * Lauren's side (brand, website, or both) comes from content/packages/;
 * YPTE's monthly plans are in includes/config.php under 'business_builder'.
 */
$title = 'Business builder packages: brand, website, tax and accounts';
$description = 'Start your business with a brand or website from Green Smoke Studio, plus company set-up and monthly tax and accounts from YPTE, both in Ponteland.';
require __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/content.php';

$builder = $site['business_builder'];

// Lauren's packages that can be part of a business builder, in this order.
$designSlugs = ['branding', 'websites', 'brand-and-websites'];
$design = [];
foreach (packages() as $package) {
    if (in_array($package['slug'], $designSlugs, true)) {
        $design[array_search($package['slug'], $designSlugs, true)] = $package;
    }
}
ksort($design);

// "Email us both": to Lauren, copied to David.
$mailto = 'mailto:' . $site['email'] . '?cc=' . rawurlencode($builder['email'])
    . '&subject=' . rawurlencode('Business builder enquiry');
?>
  <div class="wrapper m100-80 gs-icon-flow">
    <div class="section">
      <div class="layout-grid headline-grid gs-icon-hero">
        <div class="gs-icon-art" aria-hidden="true"></div>
        <div class="page-intro">
          <p class="label">Business builder packages</p>
          <h1>Your brand, website <em>and</em> accounts, sorted together.</h1>
          <h5>Starting a business means connecting lots of dots at once. Business builder packages pair a brand or website from me with company set-up and monthly tax and accounts from YPTE, a Chartered Tax Advisor’s practice just down the road in Ponteland.</h5>
        </div>
      </div>
    </div>
  </div>

  <div class="section rates-band">
    <div class="content-grid">
      <div class="third-col">
        <h3>How it works</h3>
      </div>
      <div class="two-thirds-col">
        <div class="dash-item"><div class="deco-dot"></div><div>
          <h6>1. Choose your design</h6>
          <p>A brand, a website, or both, from me.</p>
        </div></div>
        <div class="dash-item"><div class="deco-dot"></div><div>
          <h6>2. Choose your plan</h6>
          <p>A monthly tax and accounts plan from YPTE. They can also register your new company at Companies House.</p>
        </div></div>
        <div class="dash-item"><div class="deco-dot"></div><div>
          <h6>3. We work together</h6>
          <p>Your website, payments and accounts are planned together from the start, by two local people who talk to each other, so you don’t have to pass messages between us.</p>
        </div></div>
      </div>
    </div>
  </div>

  <div class="section wrapper m100" id="design">
    <div class="content-grid">
      <div class="third-col">
        <h3>1. Your design</h3>
        <p>From me, Green Smoke Studio. Paid to me, with a <?= e($site['rates']['deposit']) ?>% deposit or a monthly payment plan.</p>
      </div>
<?php foreach ($design as $package): ?>
      <div class="full-col package-rule"><div class="divider"></div></div>
      <div class="third-col package-name">
        <h2><?= e_italic($package['title']) ?></h2>
<?php if ($package['options']): ?>
<?php foreach ($package['options'] as $option): ?>
        <p class="package-option"><span class="package-option-name"><?= e_italic($option['name']) ?></span> <span class="package-details"><?= e($option['details']) ?></span></p>
<?php endforeach; ?>
<?php else: ?>
        <p class="package-details"><?= e($package['details']) ?></p>
<?php endif; ?>
      </div>
      <div class="two-thirds-col package-text">
        <?= markdown($package['body']) ?>
<?php foreach ($package['examples'] as $example): ?>
<?php if ($example['link']): ?>
        <p class="package-example">Example<?= $example['label'] !== '' ? ' (' . e($example['label']) . ')' : '' ?>: <a href="<?= e($example['link']) ?>"<?= preg_match('#^https?://#', $example['link']) ? ' target="_blank" rel="noopener"' : '' ?>><?= e($example['name']) ?></a></p>
<?php endif; ?>
<?php endforeach; ?>
      </div>
<?php endforeach; ?>
    </div>
  </div>

  <div class="section wrapper m100" id="plans">
    <div class="content-grid">
      <div class="third-col">
        <h3>2. Your plan</h3>
        <p>From YPTE, paid monthly to them on a 12-month term. Extras like Director and Shareholder Tax Returns can be added. <a href="<?= e($builder['plans_url']) ?>" target="_blank" rel="noopener">See every plan in full</a>.</p>
      </div>
<?php foreach ($builder['plans'] as $plan): ?>
      <div class="full-col package-rule"><div class="divider"></div></div>
      <div class="third-col package-name">
        <h2><?= e_italic($plan['name']) ?></h2>
        <p class="package-details"><?= e($plan['price']) ?></p>
      </div>
      <div class="two-thirds-col package-text">
        <p><?= e($plan['text']) ?></p>
      </div>
<?php endforeach; ?>
    </div>
  </div>

  <div class="section rates-band next-band">
    <div class="content-grid">
      <div class="half-col">
        <h3>Let’s get you started</h3>
      </div>
      <div class="half-col">
        <p>Tell us a little about your business idea and we’ll arrange a chat, over coffee in Ponteland or on a call. No such thing as a silly question.</p>
        <a href="<?= e($mailto) ?>" class="button-small inline-block">
          <div class="">Email us both</div><img src="/images/arrow-light2x.svg" alt="" class="button-arrow">
        </a>
      </div>
    </div>
  </div>
<?php include __DIR__ . '/includes/footer.php'; ?>
