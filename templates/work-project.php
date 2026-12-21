<?php
/** One Work project page, e.g. /work/staying-season. Called by work.php, which sets $project. */
$title = $project['title'];
$description = $project['summary'];
$ogImage = $project['image'] ?: null;
require __DIR__ . '/../includes/head.php';
$websites = array_filter(array_map('trim', explode(',', (string) $project['website'])));
?>
  <div class="wrapper m100-50">
    <div class="section">
      <div class="layout-grid headline-grid">
        <div class="article-header">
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
<?php if ($project['location']): ?>
            <div><dt>Location</dt><dd><?= e($project['location']) ?></dd></div>
<?php endif; ?>
<?php if ($project['year']): ?>
            <div><dt>Year</dt><dd><?= e($project['year']) ?></dd></div>
<?php endif; ?>
<?php if ($project['tags']): ?>
            <div><dt>Services</dt><dd><?= e(implode(', ', $project['tags'])) ?></dd></div>
<?php endif; ?>
<?php if ($project['scope']): ?>
            <div class="project-scope"><dt>Project scope</dt><dd><ul><?php foreach ($project['scope'] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul></dd></div>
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
