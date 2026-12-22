<?php
/**
 * Site footer: newsletter sign-up, footer links, legal line, scripts.
 * Ends the page, so nothing should come after it.
 */
?>
  <div class="wrapper m0-50">
<footer>
    <div class="section">
    <div class="layout-grid footer-form-grid">
        <div class="footer-newsletter-text size3-text size3-full-clear">For easy ways to delight your customers, join the newsletter.</div>
        <div class="footer-form-area">
        <div class="footer-form form-block">
            <form id="newsletter" name="newsletter" action="https://greensmokestudio.us22.list-manage.com/subscribe/post?u=8ed0eaeb16e10303bff1715e7&amp;amp;id=7fa3a154c0&amp;amp;f_id=0027cbe1f0" method="post" class="footer-form-inner">
            <div class="wrapper m0-20">Email address</div>
            <div class="newsletter-row"><input class="text-field right-margin-field form-input" maxlength="256" name="EMAIL" placeholder="" type="email" id="newsletter-email" aria-label="Email address" autocomplete="email" required=""><input type="submit" class="button-small form-centered-button form-button" value="Subscribe"></div>
            </form>
        </div>
        </div>
    </div>
    <div class="content">
    </div>
    <div class="layout-grid footer-links-grid"><img src="/images/GreenSmokeStudio_WebLogo.png" loading="lazy" alt="<?= e($site['name']) ?>" class="footer-logo image">
        <div class="footer-links-main footer-links-column">
        <a href="/" class="footer-link">Home</a>
        <a href="/work" class="footer-link">Work</a>
        <a href="/services" class="footer-link">Services</a>
        <a href="/pricing" class="footer-link">Pricing</a>
        <a href="/about" class="footer-link">About</a>
        </div>
        <div class="footer-links-more footer-links-column">
        <a href="/business-builder" class="footer-link">Business builder</a>
        <a href="/the-journal" class="footer-link">The Journal</a>
        <a href="/contact" class="footer-link">Contact</a>
        <a href="/privacy-policy" class="footer-link">Privacy Policy</a>
        <a href="/terms" class="footer-link">Terms</a>
        </div>
    </div>
    </div>
</footer>
<div class="section">
    <div class="layout-grid footer-bottom-grid">
    <div class="footer-bottom-left footer-bottom-left-column">
        <p class="small">© <?= e($site['name']) ?> <?= e($site['year']) ?>. An independent design studio based in <?= e($site['location']) ?>. <?= e($site['name']) ?> delivers graphic, digital and web design services.</p>
        <p class="small">Registered Address <?= e(address_line($site)) ?>. Company number <?= e($site['company_number']) ?>.</p>
    </div>
    <div class="footer-bottom-right">
        <div class="footer-badge-wrap support-grid">
        <div id="wcb" class="carbonbadge wcb-d"></div><script src="https://unpkg.com/website-carbon-badges@1.1.3/b.min.js" defer></script>
        </div>
    </div>
    </div>
</div>
  </div>
  <!-- Opens and closes the menu on phones -->
  <script src="/js/site.js?v=<?= filemtime(__DIR__ . '/../js/site.js') ?>" defer></script>
</body>
</html>
