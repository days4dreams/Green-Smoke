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
// Prices and examples come from content/packages/. The wording below is
// written for this page only, so the Pricing page keeps its own.
$designSlugs = ['branding', 'websites', 'brand-and-websites', 'in-house-designer'];
$designText = [
    'branding' => "A fresh look for new or established businesses, carried across everything they need and nothing they don't. This can span your website, emails, signage, printed stationery, social media… whatever you need.",
    'websites' => "A few well-designed pages, fully responsive and with everything you'd expect from a small site: contact forms, maps and simple SEO, built so you can update them yourself.\n\nNeed a bigger site? Whether it's many pages, logins for different people, a blog, events management, members' areas, payment processing or niche integrations, I'm on it.",
    'in-house-designer' => 'Regular design and technical support for marketing materials, emails, social media and anything ad hoc.',
];
$designTitle = ['brand-and-websites' => 'Brand & website'];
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
          <h5>Starting a business means connecting lots of dots at once. Business builder packages pair a brand, website or design project from me with accounts services: company set-up, monthly tax, payroll or simply accounts from <a href="https://www.yourpersonaltaxexpert.co.uk/" target="_blank" rel="noopener">Your Personal Tax Expert (YPTE)</a>, a Chartered Tax Advisor’s practice also in Ponteland.</h5>
        </div>
      </div>
    </div>
  </div>

  <div class="section rates-band">
    <div class="content-grid">
      <div class="third-col">
        <h3>How it works</h3>
        <div class="builder-logos">
          <img src="/images/business-builder/green-smoke-studio.jpg" alt="Green Smoke Studio logo" width="480" height="480">
          <span class="builder-ampersand" aria-hidden="true">&amp;</span>
          <img src="/images/business-builder/ypte.jpg" alt="Your Personal Tax Expert (YPTE) logo" width="480" height="480">
        </div>
      </div>
      <div class="two-thirds-col">
        <div class="dash-item"><div class="deco-dot"></div><div>
          <h6>1. Choose your design services</h6>
          <p>Whether it’s everything to get a new business going, or a few regular hours of tech or design support as you scale. Just tell me what you need.</p>
        </div></div>
        <div class="dash-item"><div class="deco-dot"></div><div>
          <h6>2. Choose your accounts plan</h6>
          <p>A monthly tax and accounts plan from YPTE can cover the basics for sole traders who need to comply with Making Tax Digital (MTD), all the way up to larger businesses, filing VAT, running payroll and more. <a href="https://www.yourpersonaltaxexpert.co.uk/" target="_blank" rel="noopener">YPTE</a> can register your new company at Companies House, offer a registered office, or be a helpful advisor as you weigh up the pros and cons of sole trader versus limited company.</p>
        </div></div>
        <div class="dash-item"><div class="deco-dot"></div><div>
          <h6>3. We work together</h6>
          <p>Your design, payments and accounts are planned together from the start, by two local people who talk to each other, so you don’t have to pass messages between us. One manageable payment each month saves you the need to find cash for things right away.</p>
        </div></div>
      </div>
    </div>
  </div>

  <div class="section wrapper m100" id="design">
    <div class="content-grid">
      <div class="third-col">
        <h3>1. Design requirements</h3>
        <p>Design and development, from me, Green Smoke Studio. Choose a <?= e($site['rates']['deposit']) ?>% deposit, a monthly payment plan, or add it to your YPTE plan as one monthly payment.</p>
      </div>
<?php foreach ($design as $package): ?>
      <div class="full-col package-rule"><div class="divider"></div></div>
      <div class="third-col package-name">
        <h2><?= e_italic($designTitle[$package['slug']] ?? $package['title']) ?></h2>
<?php if ($package['options']): ?>
<?php foreach ($package['options'] as $option): ?>
        <p class="package-option"><span class="package-option-name"><?= e_italic($option['name']) ?></span> <span class="package-details"><?= e($option['details']) ?></span></p>
<?php endforeach; ?>
<?php else: ?>
        <p class="package-details"><?= e($package['details']) ?></p>
<?php endif; ?>
      </div>
      <div class="two-thirds-col package-text">
        <?= markdown($designText[$package['slug']] ?? $package['body']) ?>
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
        <h3>2. Your accounting plan</h3>
        <p>With support from a dedicated Tax Advisor at YPTE, paid monthly on a 12-month term, together with your design work if you choose both. Extras like Director and Shareholder Tax Returns can be added. <a href="<?= e($builder['plans_url']) ?>" target="_blank" rel="noopener">See every plan in full</a>.</p>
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
