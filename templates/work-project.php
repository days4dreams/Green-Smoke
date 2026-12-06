<?php
/** One Work project page, e.g. /work/staying-season. Called by work.php, which sets $project. */
$title = $project['title'];
$description = $project['summary'];
$ogImage = $project['image'] ?: null;
$wfPage = '6641f6461590de74e874a22d'; // same layout as a Journal article
require __DIR__ . '/../includes/head.php';
$websites = array_filter(array_map('trim', explode(',', (string) $project['website'])));
?>
  <div class="wrapper m100-50">
    <div class="section">
      <div class="w-layout-grid headline-grid">
        <div id="w-node-e7eaa082-df6d-6ff2-6a13-fda244d5bb5c-e874a22d">
          <a href="/work#projects" class="button-text">
            <div class="button-label">Work</div><img src="/images/arrow-dark2x.svg" alt="" class="button-arrow"><div class="second-button-label"><?= e($project['title']) ?></div>
          </a>
          <br><br>
          <div class="divider"></div>
<?php if ($project['draft'] === true): ?>
          <p class="label">Draft, not yet published</p>
<?php endif; ?>
          <h1><?= e($project['title']) ?></h1>
          <p><?= e($project['summary']) ?></p>
          <dl class="project-facts">
<?php if ($project['client']): ?>
            <div><dt>Client</dt><dd><?= e($project['client']) ?></dd></div>
<?php endif; ?>
<?php if ($project['year']): ?>
            <div><dt>Year</dt><dd><?= e($project['year']) ?></dd></div>
<?php endif; ?>
<?php if ($project['tags']): ?>
            <div><dt>Services</dt><dd><?= e(implode(', ', $project['tags'])) ?></dd></div>
<?php endif; ?>
<?php if ($websites): ?>
            <div><dt>Visit</dt><dd><?php foreach ($websites as $i => $url): ?><?= $i ? '<br>' : '' ?><a href="<?= e($url) ?>" target="_blank" rel="noopener"><?= e(preg_replace('#^https?://(www\.)?#', '', rtrim($url, '/'))) ?></a><?php endforeach; ?></dd></div>
<?php endif; ?>
          </dl>
        </div>
      </div>
    </div>
  </div>
  <div class="section project-section">
    <div class="project-body">
<?= project_body($project['body']) ?>
    </div>
    <div class="project-footer">
      <div class="divider"></div>
      <a href="/work#projects" class="button-text">
        <div class="button-label">See more work</div><img src="/images/arrow-dark2x.svg" alt="" class="button-arrow">
      </a>
    </div>
  </div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
