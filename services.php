<?php
$title = 'Web design, branding and print services in Ponteland';
$description = 'Websites, branding, print and digital design from your own handy designer in Ponteland, Northumberland, plus help with domains, email, booking platforms and more.';
require __DIR__ . '/includes/head.php';
?>
  <div class="section">
    <div class="photo-hero-wrap">
      <div class="layout-grid photo-hero-grid">
        <div class="photo-hero-title-area photo-hero-title">
          <div class="label">Services</div>
          <h1>Your own <em>handy</em> designer.</h1>
          <h5>I design and build websites, brands, print and digital marketing for small businesses. And because I’m a developer too, I can help with the techy bits behind the scenes. I’m based in Ponteland, and love working with local businesses, from Darras Hall to Newcastle.</h5>
        </div>
        <div class="photo-hero-image-area photo-hero-image-wrap">
          <div class="photo-hero-image"></div>
        </div>
      </div>
    </div>
  </div>
  <div class="section wrapper">
    <div class="layout-grid link-strip-grid">
      <a href="#newsletter" class="notice-strip-link inline-block">
        <div class="notice-strip-content notification-content">
          <div class="link-strip-text"><h5>For free advice on easy user experience improvements, <u>join the newsletter</u>.</h5></div><img src="/images/arrow-light2x.svg" alt="" class="button-arrow">
        </div>
      </a>
    </div>
  </div>
  <div class="section wrapper m100">
    <div class="layout-grid headline-grid">
      <div class="intro-headline">
        <h2>Tell me what you want to <em>achieve</em>.</h2>
        <p>People often come to me with something specific in mind (“I need 500 flyers”). I’m happy to help with that. I’m also interested in what’s behind it. What’s the bigger goal? And how can your time and money with me do the most to get you there?</p>
      </div>
    </div>
  </div>
  <div class="section">
    <div class="layout-grid two-column-grid">
      <div class="services-gallery gallery-panel"></div>
    </div>
  </div>
  <div class="section wrapper m100">
    <div class="layout-grid headline-grid">
      <div class="services-websites">
        <div class="label">Web design and development</div>
        <h3>Websites</h3>
        <p>A website that’s easy to use, easy to update and brings you enquiries. I design it, build it and show you how to look after it. No gatekeeping, no silly questions, just plain English and someone to call when you’re not sure.</p>
      </div>
      <div class="services-ux">
        <div class="label">User experience (UX)</div>
        <h3>UX design</h3>
        <p>Making your website easier to use, faster or more reliable, so customers find what they need, book sooner or get in touch.</p>
      </div>
    </div>
  </div>
  <div class="section wrapper m100">
    <div class="layout-grid headline-grid">
      <div class="services-print">
        <div class="label">Digital and print design</div>
        <h3>Print and digital design</h3>
        <p>Business signage, flyers, emails, social media posts and templates you can edit yourself.</p>
      </div>
      <div class="services-branding">
        <div class="label">Brands and consultancy</div>
        <h3>Branding</h3>
        <p>A logo and look that fits who you are, with simple brand guidelines so everything you make looks like it belongs together. I’ll cover what you need and leave out what you don’t. No cookie-cutter stuff, just value for your money.</p>
      </div>
    </div>
  </div>
  <div class="section cream-band">
    <div class="content-grid">
      <div class="third-col">
        <h3>So much more than <em>just design</em></h3>
        <p>The bits that sit around design can be the trickiest.</p>
      </div>
      <div class="two-thirds-col">
        <div class="dash-item"><div class="deco-dot"></div><p>Buying, configuring or just figuring out domains and hosting (think of your domain as your plot, and hosting as the council tax)</p></div>
        <div class="dash-item"><div class="deco-dot"></div><p>Setting up business email, with as many inboxes as you need, and handling things like forwarding mail or getting it working on your phone. I’m here to help.</p></div>
        <div class="dash-item"><div class="deco-dot"></div><p>Choosing and integrating booking platforms and online shops, and processing customer data. I’m here for you.</p></div>
        <div class="dash-item"><div class="deco-dot"></div><p>Making your website search engine and AI engine friendly, from Google Business Profiles to structured page markup</p></div>
        <div class="dash-item"><div class="deco-dot"></div><p>How much to write, and which pictures to use. I’ll help you structure what you want to say, and how best to say it.</p></div>
        <div class="dash-item"><div class="deco-dot"></div><p>Connecting the dots: payment providers, automated emails, marketing and more</p></div>
        <a href="/pricing" class="button-small inline-block">
          <div class="">See prices and ways to work together</div><img src="/images/arrow-light2x.svg" alt="" class="button-arrow">
        </a>
      </div>
    </div>
  </div>
  <div class="section wrapper m100">
    <div class="layout-grid question-grid">
      <div class="question-headline question-headline-wrap">
        <h3>There’s no such thing as a <em>silly question</em>. I’ll guide you through it.</h3>
      </div>
      <div class="question-image image-wrap">
        <div class="question-photo"></div>
      </div>
      <div class="question-name">
      <h4>Daniel Capobasso, MD of Delta Capital</h4>
          <div>
            <a href="https://www.linkedin.com/in/lauren-jane-young/" target="_blank" class="button-text inline-block">
            <div class="button-label">Read recent LinkedIn reviews</div><img src="/images/arrow-dark2x.svg" alt="" class="button-arrow">
          </a>
      </div>
    </div>
            <div class="question-quote">
        <p class="">&quot;Lauren has been absolutely fantastic in designing and creating a fantastic website for my company. She is extremely thorough and took the time necessary to understand my business needs, before guiding me through the process. I would highly recommend Lauren anyone!&quot;</p>
      </div>
    </div>
  </div>
  <?php require_once __DIR__ . '/includes/business-builder-parts.php'; ?>
  <div class="section rates-band builder-band">
    <div class="content-grid">
      <div class="half-col">
        <p class="label">Business builder packages</p>
        <h2><?= builder_headline() ?></h2>
        <?= builder_logos() ?>
      </div>
      <div class="half-col builder-band-text">
<?php foreach (builder_intro(true) as $paragraph): ?>
        <p><?= $paragraph ?></p>
<?php endforeach; ?>
        <a href="/business-builder" class="button-text inline-block">
          <div class="button-label">Explore business builder packages</div><img src="/images/arrow-dark2x.svg" alt="" class="button-arrow">
        </a>
      </div>
    </div>
  </div>
<?php include __DIR__ . '/includes/footer.php'; ?>
