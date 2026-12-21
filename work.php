<?php
// /work/{project} shows one project's page (.htaccess passes ?slug=...).
if (isset($_GET['slug'])) {
    require_once __DIR__ . '/includes/content.php';
    if ($project = find_project($_GET['slug'])) {
        require __DIR__ . '/templates/work-project.php';
    } else {
        http_response_code(404);
        require __DIR__ . '/404.php';
    }
    return;
}

$title = 'Design and web projects';
$description = 'Websites, branding, print and digital design for businesses in Ponteland, Northumberland and beyond, by Green Smoke Studio.';
$wfPage = '663f662d6aff4cbce581dee9';
require __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/content.php';

// Projects come from content/work/. ?tag=web-design shows only that tag.
$allProjects = work_projects();
$activeTag = valid_slug($_GET['tag'] ?? '') ? $_GET['tag'] : '';
$projects = array_values(array_filter($allProjects, function ($p) use ($activeTag) {
    return $activeTag === '' || in_array($activeTag, array_map('tag_slug', $p['tags']), true);
}));

// Filter buttons: the tags from config.php that at least one project uses.
$usedTags = array_map('tag_slug', array_merge([], ...array_column($allProjects, 'tags')));
$tagsInUse = array_filter($workTags, function ($tag) use ($usedTags) {
    return in_array(tag_slug($tag), $usedTags, true);
});
?>
  <div class="section">
  <div class="wrapper m0-100">
    <div class="w-layout-grid hero3">
      <div id="w-node-b19f3a35-5a6e-9d07-f59d-77ddb478b140-e581dee9" class="hero3-content">
        <div class="label">work</div>
        <h1>Two decades of design</h1>
        <h5>I craft beautiful goods and services for businesses and individuals. I work across print and digital design, web and user experience.</h5>
      </div>
      <div id="w-node-b19f3a35-5a6e-9d07-f59d-77ddb478b147-e581dee9" class="hero3-image"></div>
      <a id="w-node-b19f3a35-5a6e-9d07-f59d-77ddb478b148-e581dee9" data-w-id="b19f3a35-5a6e-9d07-f59d-77ddb478b148" href="#projects" class="button-large hero2-button w-inline-block">
        <div class="text-block-7">Jump to selected work</div><img src="/images/arrow-light2x.svg" alt="" class="button-arrow">
      </a>
    </div>
  </div>
</div>
</div>
  <div class="section wrapper m100">
    <div class="w-layout-grid content-grid">
      <div id="w-node-af15f62c-5bbc-7199-15f4-0afa6f264623-e581dee9"><h2 class="heading-large">A hop, skip and jump through <em>the world</em> of design.</h2></div>
      <div id="w-node-af15f62c-5bbc-7199-15f4-0afa6f264626-e581dee9" class="content22-content-wrap">
        <div class="content22-text-wrap">
          <p>After studying Graphic Design at Northumbria University, my first role took me to the wonderful Northern Print studios in Newcastle&#x27;s Ouseburn. After a hop to publishing house Living North, a skip to web design and development with SaaS provider Sage and rather large jump into freelance and two years in New Zealand, it&#x27;s safe to say I&#x27;ve worked my way around the (design) world. It&#x27;s provided a well rounded, insightful look into a variety of businesses, cultures and contracts.</p>
        </div>
        <div>
          <a data-w-id="af15f62c-5bbc-7199-15f4-0afa6f26462b" href="https://www.behance.net/greensmokestudio" target="_blank" class="button-text w-inline-block">
            <div class="button-label">See my recent work</div><img src="/images/arrow-dark2x.svg" alt="" class="button-arrow">
          </a>
        </div>
      </div>
    </div>
  </div>
  <div class="section wrapper m100" id="projects">
    <div class="work-container">
    <div class="blog1-headline-wrap">
      <h4>Selected work</h4>
      <h3>Studio work</h3>
    </div>
    <nav class="work-filters" aria-label="Filter projects by type">
      <a href="/work#projects" class="journal-category-link"<?= $activeTag === '' ? ' aria-current="page"' : '' ?>>All</a>
<?php foreach ($tagsInUse as $tag): ?>
      <a href="/work?tag=<?= e(tag_slug($tag)) ?>#projects" class="journal-category-link"<?= $activeTag === tag_slug($tag) ? ' aria-current="page"' : '' ?>><?= e($tag) ?></a>
<?php endforeach; ?>
    </nav>
    <div class="work-grid">
<?php foreach ($projects as $project): include __DIR__ . '/templates/work-card.php'; endforeach; ?>
<?php if (!$projects): ?>
      <p>No projects with this tag yet. <a href="/work#projects">See all projects</a>.</p>
<?php endif; ?>
    </div>
    <div class="content1-quote-wrap">
      <div class="content-quote"><quote>“Always able to offer advice, inspiration or technical guidance. Lauren is <em>patient</em>, <em>kind</em> and <em>talented</em>.”</quote></div>
      <h6>EMILY CULYER - DEPARTMENT FOR EDUCATION</h6>
    </div>
    </div>
  </div>
  <div class="section wrapper m100">
    <div class="w-layout-grid content14-grid">
      <a id="w-node-_732c29ce-6a4a-2d5b-9b4d-6adca51c2dc7-e581dee9" href="https://www.behance.net/greensmokestudio" target="_blank" class="content14-image content14-image1 w-inline-block"></a>
      <a id="w-node-_732c29ce-6a4a-2d5b-9b4d-6adca51c2dc8-e581dee9" href="https://www.behance.net/greensmokestudio" target="_blank" class="content14-image content14-image2 w-inline-block"></a>
      <a id="w-node-_732c29ce-6a4a-2d5b-9b4d-6adca51c2dc9-e581dee9" href="https://www.behance.net/greensmokestudio" target="_blank" class="content14-image content14-image3 w-inline-block"></a>
    </div>
  </div>
  <div class="section wrapper m100">
    <div class="w-layout-grid content24-grid">
      <div id="w-node-_9f9f099e-f62c-774b-4081-0445d42c2469-e581dee9" class="content-quote"><quote>&quot;Unfailingly kind, friendly and encouraging, infectious in her good humour and enthusiasm, while always producing top-quality work.&quot;</quote></div>
      <div id="w-node-_9f9f099e-f62c-774b-4081-0445d42c246b-e581dee9" class="content24-image"></div>
      <div id="w-node-_9f9f099e-f62c-774b-4081-0445d42c246c-e581dee9">
        <div class="content24-item-wrap">
          <div class="deco-dot"></div>
          <div>
            <h6>lynsey crofts, cowell&#x27;s garden centre</h6>
            <p>&quot;Lauren is great to work with and has created a fresh, contemporary style for us... we&#x27;re very happy.&quot;<br></p>
          </div>
        </div>
        <div class="content24-item-wrap">
          <div class="deco-dot"></div>
          <div>
            <h6>laura mace, reverie massage</h6>
            <p>&quot;Lauren&#x27;s eye for detail is second to none. Her great design is holistic and considered.&quot;<br></p>
          </div>
        </div>
        <div class="content24-item-wrap">
          <div class="deco-dot"></div>
          <div>
            <h6>david keats-croft, SAGE<br></h6>
            <p>&quot;Lauren has the rare ability to make everyone around her better by sharing her enthusiasm. Lauren is a true master of her UX craft.&quot;<br></p>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php include __DIR__ . '/includes/footer.php'; ?>
