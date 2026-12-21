<?php
$title = 'Your helpful designer in Ponteland, Northumberland';
$description = 'Green Smoke Studio: your own handy designer and developer in Ponteland, Northumberland, for websites, branding, print and digital design.';
require __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/content.php';

// The newest published Journal post, for the "latest" link in the hero.
$latest = null;
foreach (journal_posts() as $p) {
    if ($p['has_page'] && $p['draft'] !== true) { $latest = $p; break; }
}
?>
  <div class="wrapper m0-100">
    <div class="hero-with-background-wrap hero2-wrap">
      <div class="layout-grid hero2-grid">
        <div class="home-hero-content hero2-content">
          <div class="hero-title">
            <h1>Your business deserves to look as <span class="text-span">good</span> as it actually is.</h1>
            <h5>Meet Green Smoke Studio: your own handy designer in Ponteland, Northumberland, for websites, brands, print and digital.</h5>
          </div>
          <a href="<?= $latest ? e($latest['url']) : '/the-journal' ?>" class="hero-latest inline-block">
            <div class="hero2-image-collection"></div>
            <div>
              <h5>The Journal</h5>
              <div class="text-block-12"><?= $latest ? e($latest['title']) : 'A place to share good news stories, updates from the studio and helpful advice on design and web topics.' ?></div>
            </div>
          </a>
          <a href="/the-journal" class="button-large hero3-button inline-block">
            <div class="text-block-5">Browse articles from The Journal</div><img src="/images/arrow-light2x.svg" alt="" class="button-arrow">
          </a>
        </div>
        <div class="home-hero-image-col hero-image">
          <a href="/services" class="hero-link-wrap inline-block">
            <div class="hero2-product-name">Explore services</div><img src="/images/arrow-dark2x.svg" alt="" class="button-arrow">
          </a>
        </div>
      </div>
      <div class="layout-grid hero2-background">
        <div class="home-hero-image hero2-image"></div>
      </div>
    </div>
  </div>
  <div class="section wrapper m100">
    <div class="content-grid">
      <div class="home-intro-left content16-left-column">
        <div class="content16-headline-wrap">
          <h6>Two decades of design experience</h6>
          <h2>The helpful designer, and <span class="text-span">so much more</span> than just design.</h2>
        </div>
        <a href="/work" class="button-small inline-block">
          <div class="button-h6">View recent work</div><img src="/images/arrow-light2x.svg" alt="" class="button-arrow">
        </a>
      </div>
    <p class="home-intro-right">Whether you’re starting out, refreshing your brand or have a website to sort, I’m here to help. I design and build, and I’ll guide you through the bits around it too: domains, email, booking systems and Google listings.<br><br>There’s no such thing as a silly question. Ask me anything, and I’ll explain it in plain English.</p>
    </div>
  </div>
  <div class="section wrapper m100">
    <div class="content-grid">
      <div class="whatido-image-area content19-sticky-wrap">
        <div class="content19-image"></div>
      </div>
      <div class="whatido-list-area">
        <div class="content19-items-wrap">
          <div class="content19-headline-wrap">
            <h3>What I do</h3>
          </div>
          <div class="content19-item-wrap">
            <div class="deco-dot"></div>
            <div>
              <h6>Websites</h6>
              <p>From a first site to a full refresh, built so you can update it yourself.</p>
            </div>
          </div>
          <div class="content19-item-wrap">
            <div class="deco-dot"></div>
            <div>
              <h6>User experience (UX)</h6>
              <p>Making your website easier to use, so customers book and buy sooner.</p>
            </div>
          </div>
          <div class="content19-item-wrap">
            <div class="deco-dot"></div>
            <div>
              <h6>Branding</h6>
              <p>A logo and look that fits who you are, used consistently everywhere.</p>
            </div>
          </div>
          <div class="content19-item-wrap">
            <div class="deco-dot"></div>
            <div>
              <h6>Print and digital</h6>
              <p>Business cards, flyers, signage, emails and social media posts.</p>
            </div>
          </div>
          <div class="content19-item-wrap">
            <div class="deco-dot"></div>
            <div>
              <h6>The bits in between</h6>
              <p>Domains, email, booking platforms and your Google Business Profile.</p>
            </div>
          </div>
        </div>
        <a href="/services" class="button-small inline-block">
          <div class="button-h6">Explore services</div><img src="/images/arrow-light2x.svg" alt="" class="button-arrow">
        </a>
        <p class="pricing-teaser">Pay for what you need: a one-off project, ongoing support or just an hour of my time.</p>
        <a href="/pricing" class="button-text inline-block">
          <div class="button-label">See pricing</div><img src="/images/arrow-dark2x.svg" alt="" class="button-arrow">
        </a>
      </div>
    </div>
  </div>
  <div class="section wrapper m100">
    <div class="layout-grid content-grid">
      <div class="transform-headline content-headline-wrap">
        <h3>The right design can transform any business.</h3>
      </div>
    </div>
    <div class="work-gallery">
<?php
// A "brick" gallery of recent work, one row per group below. Each photo is
// [file in images/home/gallery/, its description]. Photos in a row share
// the same height and are never cropped: wider photos simply get more room.
$galleryRows = [
    [
        ['staying-season-guides', 'Guide pages designed for the Staying Season holiday homes websites'],
        ['invitation-suite', 'A dark green wedding invitation suite with white script lettering'],
    ],
    [
        ['bespoke-millinery-box', 'A pale blue Bespoke Millinery gift box with a crystal hair vine and ribbon'],
        ['waiheke-marina-brand', 'Brand and design system pages for Waiheke Marina'],
    ],
    [
        ['cowells-brand-guidelines', 'Brand guideline pages designed for Cowell’s Garden Centre'],
        ['invitation-rsvp', 'Close-up of a printed wedding RSVP card'],
    ],
    [
        ['sage-design-system', 'Design system components created for Sage'],
        ['save-the-date', 'A black save the date card with white serif lettering'],
        ['hawkes-bay-suzuki-website', 'Website design for Hawke’s Bay Suzuki on desktop and mobile'],
    ],
    [
        ['wedding-stationery', 'Wedding stationery and envelopes with vintage stamps'],
        ['ypte-brand-guidelines', 'Brand guideline pages designed for Your Property Tax Expert'],
    ],
];
foreach ($galleryRows as $row):
?>
      <div class="work-gallery-row<?= count($row) > 2 ? ' is-trio' : '' ?>">
<?php foreach ($row as [$file, $alt]):
    $src = "/images/home/gallery/$file.jpg";
    $size = @getimagesize(__DIR__ . $src);
    $ratio = $size ? round($size[0] / $size[1], 3) : 1; // width ÷ height
?>
        <div class="work-gallery-item" style="--ratio: <?= $ratio ?>"><?= image_tag($src, $alt, '', true, '(max-width: 767px) 100vw, 60vw') ?></div>
<?php endforeach; ?>
      </div>
<?php endforeach; ?>
    </div>
  </div>
  <div class="section reviews-band">
    <div class="layout-grid content-grid">
      <div class="reviews-heading-area content-product-name-wrap">
        <h2>Kind words from recent clients.</h2>
      </div>
      <div class="reviews-list-area">
        <h4>“Lauren gave so much helpful advice along the way and <em>totally took the stress away</em>. Nothing was never too much bother.” </h4>
        <p>Martha Waterton – <a href="https://www.google.com/search?q=green+smoke+studio&amp;oq=green+smoke+studio&amp;gs_lcrp=EgZjaHJvbWUqBggAEEUYOzIGCAAQRRg7Mg0IARAAGIYDGIAEGIoFMg0IAhAAGIYDGIAEGIoFMg0IAxAAGIYDGIAEGIoFMgYIBBBFGEEyBggFEEUYPDIGCAYQRRhBMgYIBxBFGEHSAQg2OTAyajBqN6gCALACAA&amp;sourceid=chrome&amp;ie=UTF-8#" target="_blank"><em class="italic-text">Google Reviews</em></a></p>
          <h4>“Lauren has the rare ability to make everyone around her better. Lauren is a true master of her UX craft.”</h4><p>David Keats-Croft – </em>
          <a href="https://www.linkedin.com/in/lauren-jane-young/" target="_blank"><em class="italic-text">LinkedIn</em></a></p>
          <h4>“Lauren’s eye for detail is second to none. Her great design is holistic and considered. I found Lauren super approachable and lovely to work with.”</h4>
          <p>Laura Mace – </em>
          <a href="https://www.google.com/search?q=green+smoke+studio&amp;oq=green+smoke+studio&amp;gs_lcrp=EgZjaHJvbWUqBggAEEUYOzIGCAAQRRg7Mg0IARAAGIYDGIAEGIoFMg0IAhAAGIYDGIAEGIoFMg0IAxAAGIYDGIAEGIoFMgYIBBBFGEEyBggFEEUYPDIGCAYQRRhBMgYIBxBFGEHSAQg2OTAyajBqN6gCALACAA&amp;sourceid=chrome&amp;ie=UTF-8#" target="_blank"><em class="italic-text">Google Reviews</em></a></p>
      </div>
    </div>
  </div>
  <div class="section wrapper m100 mockups">
    <div class="layout-grid content-grid">
      <div class="content-headline-wrap">
        <h3>Websites that look good on every screen.</h3>
      </div>
    </div>
<?php
// Website mock-ups, drawn with CSS (see "Homepage: website mock-ups" in
// css/style.css). Screenshots live in images/home/mockups/.
// Delta Capital: a browser and a phone. Hover the browser to scroll the page.
?>
    <div class="mockup-pair">
      <div class="mockup-browser is-scroll">
        <div class="mockup-bar" aria-hidden="true"><span></span><span></span><span></span></div>
        <div class="mockup-screen"><?= image_tag('/images/home/mockups/delta-capital-desktop.jpg', 'The Delta Capital homepage on a desktop screen', '', true, '(max-width: 767px) 100vw, 75vw') ?></div>
      </div>
      <div class="mockup-phone">
        <div class="mockup-screen"><?= image_tag('/images/home/mockups/delta-capital-mobile.jpg', 'The Delta Capital website on a phone', '', true, '240px') ?></div>
      </div>
      <p class="mockup-caption">Delta Capital · website</p>
    </div>
<?php // New Zealand Green Building Council: two browser windows ?>
    <div class="mockup-pair is-flipped">
      <div class="mockup-browser">
        <div class="mockup-bar" aria-hidden="true"><span></span><span></span><span></span></div>
        <div class="mockup-screen"><?= image_tag('/images/home/mockups/nzgbc-home.jpg', 'The New Zealand Green Building Council homepage with its Membership menu open', '', true, '(max-width: 767px) 100vw, 75vw') ?></div>
      </div>
      <div class="mockup-browser is-small">
        <div class="mockup-bar" aria-hidden="true"><span></span><span></span><span></span></div>
        <div class="mockup-screen"><?= image_tag('/images/home/mockups/nzgbc-profile.jpg', 'A team profile page on the New Zealand Green Building Council website', '', true, '(max-width: 767px) 50vw, 30vw') ?></div>
      </div>
      <p class="mockup-caption">New Zealand Green Building Council · website</p>
    </div>
  </div>
<?php include __DIR__ . '/includes/footer.php'; ?>
