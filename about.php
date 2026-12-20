<?php
$title = 'About Lauren, designer and developer in Ponteland';
$description = 'Hello, I’m Lauren: a designer and developer in Ponteland, Northumberland, helping local businesses look as good as they actually are.';
require __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/content.php';
?>
  <div class="section wrapper m100 about-hero">
    <div class="content-grid">
      <div class="half-col about-intro">
        <p class="label">About</p>
        <h1>Hello, I’m <em>Lauren</em>.</h1>
        <h5>I’m a designer and developer, and the person behind Green Smoke Studio. I’ve been designing for two decades, and I’m based in Ponteland.</h5>
      </div>
      <div class="half-col">
        <?= image_tag('/images/lauren-about.jpg', 'Lauren smiling as she works on a laptop at home', 'about-photo', false) ?>
      </div>
    </div>
  </div>

  <div class="section wrapper m100">
    <div class="content-grid">
      <div class="half-col">
        <h3>A hop, skip and jump through the world of design</h3>
      </div>
      <div class="half-col">
        <p>After studying Graphic Design at Northumbria University, I started out at Northern Print in Newcastle’s Ouseburn. Then came publishing house Living North, web design and development at Sage, and two years freelancing in New Zealand. Now I’m home in Northumberland, helping local businesses look as good as they actually are.</p>
      </div>
      <div class="half-col">
        <h3>Who I work with</h3>
      </div>
      <div class="half-col">
        <p>Small businesses, clubs and independents who want a helpful designer on their side. Some know exactly what they need. Others just know something feels a bit off. Both are welcome.</p>
      </div>
      <div class="half-col">
        <h3>Where I work</h3>
      </div>
      <div class="half-col">
        <p>Ponteland first (Darras Hall and NE20), then across Northumberland and Newcastle. Local? Let’s meet for a coffee. Further afield? Email and video calls work brilliantly too.</p>
      </div>
      <div class="half-col">
        <h3>How I work</h3>
      </div>
      <div class="half-col">
        <p>I fit work around family life, which is a privilege, not a pressure. You’ll get honest advice, plain English and no jargon. I’m also a member of Ladies, Wine &amp; Design, and you’ll often find me out running with Ponteland Runners.</p>
        <div class="button-row">
          <a href="/work" class="button-small w-inline-block">
            <div class="button-h6">See my work</div><img src="/images/arrow-light2x.svg" alt="" class="button-arrow">
          </a>
          <a href="/contact" class="button-small w-inline-block">
            <div class="button-h6">Say hello</div><img src="/images/arrow-light2x.svg" alt="" class="button-arrow">
          </a>
        </div>
      </div>
    </div>
  </div>
<?php include __DIR__ . '/includes/footer.php'; ?>
