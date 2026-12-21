<?php
/** The Journal home page: recent posts and the category list. Called by the-journal.php. */
$posts = journal_posts();
$latest = null;
foreach ($posts as $p) {
    if ($p['has_page']) { $latest = $p; break; }
}
$title = 'The Journal';
$description = 'Design advice, small business support and studio updates from Green Smoke Studio, an independent design studio in Ponteland, Northumberland.';
require __DIR__ . '/../includes/head.php';
?>
  <div class="section">
    <div class="layout-grid page-hero">
      <div class="journal-hero-content page-hero-text">
        <div class="label">Writing</div>
        <h1>The Journal</h1>
        <h5>A place to share good news stories, updates from the studio, and some of our client work.</h5>
      </div>
      <div class="journal-hero-image page-hero-image"></div>
<?php if ($latest): ?>
      <a href="<?= e($latest['url']) ?>" class="journal-hero-button button-large hero-button inline-block">
        <div class="journal-latest-button-text">Jump into the latest from the Green Smoke Journal</div><img src="/images/arrow-light2x.svg" alt="" class="button-arrow">
      </a>
<?php endif; ?>
    </div>
  </div>
  <div class="section wrapper m100">
    <div class="layout-grid card-grid">
      <div class="journal-latest-headline list-headline-wrap">
        <h4>Green Smoke Studio Journal</h4>
        <h3>Recent Posts</h3>
      </div>
      <div class="journal-categories-headline list-headline-wrap">
        <h4>Explore more</h4>
        <h3>Categories</h3>
      </div>
      <div class="journal-category-list category-list-wrap">
<?php foreach ($posts as $post): include __DIR__ . '/journal-card.php'; endforeach; ?>
      </div>
      <div class="journal-post-list">
        <div>
          <div class="journal-nav-items-wrap">
            <div class="journal-nav-lists">
<?php foreach (journal_categories_in_use() as $key => $cat): ?>
              <a href="/the-journal/<?= e($key) ?>" class="journal-category-link journal-all-items"><?= e($cat['name']) ?></a>
<?php endforeach; ?>
            </div>
          </div>
        </div>
        <div class="list-divider"></div>
          <div>
          <h4>Have you considered?</h4>
          <p class="blog">Each edition of the Newsletter, I share a short guide to an improvement for your website, marketing, processes and more. Always free, and always with a summary the advice in 100 words or less.</p>
          <a href="#newsletter" class="button-text inline-block">
            <div class="button-label">Join the Newsletter</div><img src="/images/arrow-dark2x.svg" alt="" class="button-arrow">
          </a>
        </div>
        <div class="blog-end-divider"></div>
      </div>
    </div>
  </div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
