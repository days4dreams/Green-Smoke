<?php
/** One Journal article. Called by the-journal.php, which sets $post. */
$cat = $categories[$post['category']];
$intro = $post['intro'] ?? '' ?: $post['summary'];
$title = $post['title'];
$description = $intro;
$ogImage = $post['image'];
$ogType = 'article';
// Tells Google this page is an article, who wrote it and when.
$schemaExtra = [[
    '@type'         => 'BlogPosting',
    'headline'      => $post['title'],
    'description'   => $intro,
    'image'         => $site['url'] . $post['image'],
    'datePublished' => $post['date'],
    'author'        => ['@type' => 'Person', 'name' => $post['author']],
    'publisher'     => ['@id' => $site['url'] . '/#business'],
    'mainEntityOfPage' => $site['url'] . $post['url'],
]];
require __DIR__ . '/../includes/head.php';
?>
  <div class="wrapper m100-50">
    <div class="section">
      <div class="layout-grid headline-grid">
        <div class="article-header">
          <a href="/the-journal/<?= e($post['category']) ?>" class="button-text">
            <div class="button-label">The Journal</div><img src="/images/arrow-dark2x.svg" alt="" class="button-arrow"><div class="second-button-label"><?= e($cat['name']) ?></div>
          </a>
          <br><br><!-- two line breaks, as in the original design -->
          <div class="divider"></div>
          <p class="label"><?= $post['draft'] === true ? 'Draft, not yet published' : 'Written ' . e(nice_date($post['date'])) ?></p>
          <h1><?= e($post['title']) ?></h1>
          <p><?= e($intro) ?></p>
        </div>
      </div>
    </div>
  </div>
  <div class="section">
    <div class="divider"></div>
    <div class="layout-grid blog-detail-grid">
      <div class="article-body rich-text-block rich-text">
<?= article_body($post['body']) ?>
        <div class="article-author blog-detail-author-wrap">
          <div class="blog-detail-name-wrap">
            <h4>Written by <?= e($post['author']) ?></h4>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
