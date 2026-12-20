<?php
$title = 'Pricing for web design and branding';
$description = 'Ways to work with Green Smoke Studio in Ponteland: one-off projects, an in-house designer or a Power Hour. £45 an hour, with day and week caps.';
require __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/content.php';

$rates = $site['rates'];
$money = function ($amount) {
    return '£' . number_format($amount);
};
?>
  <div class="wrapper m100-80">
    <div class="section">
      <div class="w-layout-grid headline-grid">
        <div id="w-node-_5a48a308-2426-3bd2-d7b0-9b78e8791812-1936834c">
          <p class="label">Pricing</p>
          <h1>Working together: <em>flexible</em>, and built around you.</h1>
          <h5>What I want most is for you to get the most from the time and money you spend with me. So nothing here is set in stone. These are starting points, just here to give you an example, and every project is shaped around your business.</h5>
        </div>
      </div>
    </div>
  </div>

  <div class="section wrapper m100">
    <div class="content-grid">
      <div class="half-col">
        <h3>Ways to work together</h3>
      </div>
      <div class="half-col">
        <div class="content19-item-wrap"><div class="deco-dot"></div><div>
          <h6>A one-off project</h6>
          <p>A website, a brand, a set of flyers. We agree what’s included, then I get to work.</p>
        </div></div>
        <div class="content19-item-wrap"><div class="deco-dot"></div><div>
          <h6>Your in-house designer</h6>
          <p>A set number of days each month for whatever comes up: print, social media, emails, website updates.</p>
        </div></div>
        <div class="content19-item-wrap"><div class="deco-dot"></div><div>
          <h6>An extra pair of hands</h6>
          <p>Busy spell? I can slot into your team or project for as long as you need.</p>
        </div></div>
        <div class="content19-item-wrap"><div class="deco-dot"></div><div>
          <h6>Help to do it yourself</h6>
          <p>I set you up with templates and guidelines, show you how to use them, and I’m here if you get stuck.</p>
        </div></div>
      </div>
    </div>
  </div>

  <div class="section wrapper m100">
    <div class="content-grid">
      <div class="half-col">
        <h3>My rates</h3>
      </div>
      <div class="half-col rates-panel">
        <h4><?= e($money($rates['hour'])) ?> an hour</h4>
        <h4><?= e($money($rates['day'])) ?> a day <span class="rate-note">(for up to 7 hours)</span></h4>
        <h4><?= e($money($rates['week'])) ?> a week <span class="rate-note">(for up to 30 hours)</span></h4>
        <p>The caps apply to the total hours we agree, so bigger pieces of work cost less per hour. A <?= e($rates['deposit']) ?>% deposit gets us started.</p>
      </div>
    </div>
  </div>

  <div class="section wrapper m100" id="examples">
    <div class="content-grid">
      <div class="half-col">
        <h3>Example projects</h3>
      </div>
      <div class="half-col">
        <p>These are real projects, to give you an idea. Yours will be shaped around what you need.</p>
      </div>
<?php foreach (packages() as $package): ?>
      <div class="half-col package-name">
        <div class="divider"></div>
        <h2><?= e($package['title']) ?><?= $package['draft'] === true ? ' (Draft)' : '' ?></h2>
        <p class="package-details"><?= e($package['details']) ?></p>
      </div>
      <div class="half-col package-text">
        <div class="divider"></div>
        <?= markdown($package['body']) ?>
<?php if ($package['example']): ?>
        <p class="package-example">Example: <?php if ($package['example_link']): ?><a href="<?= e($package['example_link']) ?>"<?= preg_match('#^https?://#', $package['example_link']) ? ' target="_blank" rel="noopener"' : '' ?>><?= e($package['example']) ?></a><?php else: ?><?= e($package['example']) ?><?php endif; ?></p>
<?php endif; ?>
      </div>
<?php endforeach; ?>
    </div>
  </div>

  <div class="section wrapper m100">
    <div class="content-grid">
      <div class="half-col">
        <h3>What happens next</h3>
      </div>
      <div class="half-col">
        <div class="content19-item-wrap"><div class="deco-dot"></div><div>
          <h6>1. Say hello</h6>
          <p>Email me, or message me on Instagram or Facebook.</p>
        </div></div>
        <div class="content19-item-wrap"><div class="deco-dot"></div><div>
          <h6>2. Let’s chat</h6>
          <p>A coffee if you’re local (Ponteland, Darras Hall and nearby), or a call. I’ll ask what you want to achieve, your budget and your timings.</p>
        </div></div>
        <div class="content19-item-wrap"><div class="deco-dot"></div><div>
          <h6>3. Your proposal</h6>
          <p>A clear, plain-English plan with what’s included, how long it takes and what it costs.</p>
        </div></div>
        <div class="content19-item-wrap"><div class="deco-dot"></div><div>
          <h6>4. We begin</h6>
          <p>A <?= e($rates['deposit']) ?>% deposit, and we’re off.</p>
        </div></div>
        <a href="/contact" class="button-small w-inline-block">
          <div class="button-h6">Say hello</div><img src="/images/arrow-light2x.svg" alt="" class="button-arrow">
        </a>
      </div>
    </div>
  </div>
<?php include __DIR__ . '/includes/footer.php'; ?>
