<?php
/** A Journal category page, e.g. /the-journal/design. Called by the-journal.php, which sets $categoryKey. */
$cat = $categories[$categoryKey];
$posts = journal_posts_in($categoryKey);

// Links to the other categories that have posts, for the "You can also read..." line.
$otherLinks = [];
foreach (journal_categories_in_use() as $key => $other) {
    if ($key !== $categoryKey) {
        $otherLinks[] = '<a href="/the-journal/' . e($key) . '">' . e($other['name']) . '</a>';
    }
}
$lastLink = array_pop($otherLinks);
$otherText = $otherLinks ? implode(', ', $otherLinks) . ' and ' . $lastLink : $lastLink;

$title = $cat['name'];
$description = $cat['intro'];
require __DIR__ . '/../includes/head.php';
?>
  <div id="Hero" class="section">
    <div class="layout-grid grid">
      <div class="category-headline elements-headline-wrap">
        <h1><?= e($cat['name']) ?></h1>
        <p class="subheadline-paragraph"><?= e($cat['intro']) ?></p>
      </div>
    </div>
  </div>
  <div class="section wrapper">
    <div class="layout-grid link-strip-grid">
      <a href="#newsletter" class="notice-strip-link inline-block">
        <div class="notice-strip-content notification-content">
          <div class="link-strip-text"><h5>For free advice on easy user experience improvements, join the newsletter</h5></div><img src="/images/arrow-light2x.svg" alt="" class="button-arrow">
        </div>
      </a>
    </div>
  </div>
  <div class="section wrapper m100">
    <div class="layout-grid article-grid">
      <div class="category-cta category-cta-wrap">
        <a href="/the-journal" class="button-text inline-block">
          <div class="button-label">The Journal</div><img src="/images/arrow-dark2x.svg" alt="" class="button-arrow"><div class="second-button-label"><?= e($cat['name']) ?></div>
        </a>
        <h3>Recent articles</h3>
        <p><?= e($cat['blurb']) ?><?php if ($otherText): ?> You can also read <?= $otherText ?>, too.<?php endif; ?></p>
      </div>
<?php if (!$posts): ?>
      <div class="article-option-wrap article-item">
        <div class="article-summary">
          <h5>Coming soon</h5>
          <p>The first articles in this category are on their way.</p>
        </div>
      </div>
<?php endif; ?>
<?php foreach ($posts as $post): ?>
      <div class="article-option-wrap article-item">
        <div class="article-summary">
          <h5><?= $post['has_page'] ? '' : 'Coming soon: ' ?><?= e($post['title']) ?><?= $post['draft'] === true ? ' (Draft)' : '' ?></h5>
          <p><?= e($post['summary']) ?></p>
        </div>
<?php if ($post['has_page']): ?>
        <a href="<?= e($post['url']) ?>" class="button-small inline-block">
          <div class="button-label">Read the post</div><img src="/images/arrow-light2x.svg" alt="" class="button-arrow">
        </a>
<?php endif; ?>
      </div>
<?php endforeach; ?>
    </div>
  </div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
