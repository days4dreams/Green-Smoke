<?php
$title = 'Pricing for web design and branding in Ponteland';
$description = 'Ways to work with Green Smoke Studio in Ponteland: one-off projects, an in-house designer or a Power Hour. £45 an hour, with day and week caps.';
require __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/content.php';

$rates = $site['rates'];
$money = function ($amount) {
    return '£' . number_format($amount);
};

// Example projects come from content/packages/. ?tag=web shows only that tag,
// and the page jumps straight to the first matching project (#first-match).
$allPackages = packages();
$activeTag = valid_slug($_GET['tag'] ?? '') ? $_GET['tag'] : '';
$tagNames = [];
foreach ($allPackages as $package) {
    foreach ($package['tags'] as $tag) {
        $tagNames[tag_slug($tag)] = $tag;
    }
}
$shownPackages = array_filter($allPackages, function ($p) use ($activeTag) {
    return $activeTag === '' || in_array($activeTag, array_map('tag_slug', $p['tags']), true);
});
?>
  <div class="wrapper m100-80 gs-icon-flow">
    <div class="section">
      <div class="layout-grid headline-grid gs-icon-hero">
        <div class="gs-icon-art" aria-hidden="true"></div>
        <div class="page-intro">
          <p class="label">Pricing</p>
          <h1>Working together: <em>flexible</em>, and built around you.</h1>
          <h5>What I want most is for you to get the most from the time and money you spend with me. So nothing here is set in stone. These are starting points, just here to give you an example, and every project is shaped around your business.</h5>
        </div>
      </div>
    </div>
  </div>

  <div class="section wrapper m100">
    <div class="ways-grid">
      <div class="ways-text">
        <h3>Ways we can work together</h3>
        <div class="ways-list">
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
      <div class="ways-image-wrap">
        <span class="ways-ampersand" aria-hidden="true">&amp;</span>
        <div class="ways-image" role="img" aria-label="Lauren, the designer behind Green Smoke Studio"></div>
      </div>
    </div>
  </div>

  <div class="section rates-band">
    <div class="content-grid">
      <div class="third-col">
        <h3>My rates</h3>
        <p>Finding the money to start up or scale up isn’t always easy. Choose to pay a <?= e($rates['deposit']) ?>% deposit, or split the cost of bigger projects with a monthly payment plan.</p>
      </div>
      <div class="two-thirds-col rates-panel">
        <h4><?= e($money($rates['hour'])) ?> an hour</h4>
        <h4><?= e($money($rates['day'])) ?> a day <span class="rate-note">(for up to 7 hours)</span></h4>
        <h4><?= e($money($rates['week'])) ?> a week <span class="rate-note">(for up to 30 hours)</span></h4>
        <p>The caps apply to the total hours we agree, so bigger pieces of work cost less per hour.</p>
      </div>
    </div>
  </div>

  <div class="section wrapper m100" id="examples">
    <div class="content-grid">
      <div class="third-col">
        <h3>Example projects</h3>
        <p>These are real projects, to give you an idea. Yours will be shaped around what you need.</p>
      </div>
<?php if ($tagNames): ?>
      <div class="full-col package-filters">
        <a href="/pricing#examples" class="package-filter<?= $activeTag === '' ? ' is-active' : '' ?>">All</a>
<?php foreach ($tagNames as $slug => $name): ?>
        <a href="/pricing?tag=<?= e($slug) ?>#first-match" class="package-filter<?= $activeTag === $slug ? ' is-active' : '' ?>"><?= e($name) ?></a>
<?php endforeach; ?>
      </div>
<?php endif; ?>
<?php $first = true; foreach ($shownPackages as $package): ?>
      <div class="full-col package-rule"<?= ($first && $activeTag !== '') ? ' id="first-match"' : '' ?>><div class="divider"></div></div>
<?php $first = false; ?>
      <div class="third-col package-name">
        <h2><?= e_italic($package['title']) ?><?= $package['draft'] === true ? ' (Draft)' : '' ?></h2>
<?php if ($package['options']): ?>
<?php foreach ($package['options'] as $option): ?>
        <p class="package-option"><span class="package-option-name"><?= e_italic($option['name']) ?></span> <span class="package-details"><?= e($option['details']) ?></span></p>
<?php endforeach; ?>
<?php else: ?>
        <p class="package-details"><?= e($package['details']) ?></p>
<?php endif; ?>
<?php if ($package['tags']): ?>
        <div class="package-tags"><?= e(implode(' · ', $package['tags'])) ?></div>
<?php endif; ?>
      </div>
      <div class="two-thirds-col package-text">
        <?= markdown($package['body']) ?>
<?php foreach ($package['examples'] as $example): ?>
        <p class="package-example">Example<?= $example['label'] !== '' ? ' (' . e($example['label']) . ')' : '' ?>: <?php if ($example['link']): ?><a href="<?= e($example['link']) ?>"<?= preg_match('#^https?://#', $example['link']) ? ' target="_blank" rel="noopener"' : '' ?>><?= e($example['name']) ?></a><?php else: ?><strong><?= e($example['name']) ?></strong><?php endif; ?></p>
<?php if ($example['note'] !== ''): ?>
        <p class="package-example-note"><?= e($example['note']) ?></p>
<?php endif; ?>
<?php endforeach; ?>
<?php if ($package['link_text'] !== '' && $package['link_text'] !== true): ?>
<?php if (is_string($package['link']) && $package['link'] !== ''): ?>
        <p class="package-example"><a href="<?= e($package['link']) ?>"><?= e($package['link_text']) ?></a></p>
<?php else: ?>
        <p class="package-example"><strong><?= e($package['link_text']) ?></strong> (coming soon)</p>
<?php endif; ?>
<?php endif; ?>
      </div>
<?php endforeach; ?>
    </div>
  </div>

  <div class="section rates-band next-band">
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
          <p>A <?= e($rates['deposit']) ?>% deposit or an agreed monthly payment plan, and we’re off.</p>
        </div></div>
        <a href="/contact" class="button-small inline-block">
          <div class="button-h6">Say hello</div><img src="/images/arrow-light2x.svg" alt="" class="button-arrow">
        </a>
      </div>
    </div>
  </div>
<?php include __DIR__ . '/includes/footer.php'; ?>
