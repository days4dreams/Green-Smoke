<?php
/**
 * Site footer: newsletter sign-up, footer links, legal line, scripts.
 * Ends the page, so nothing should come after it.
 */
?>
  <div class="wrapper m0-50">
<footer>
    <div class="section">
    <div class="layout-grid footer2-form-grid">
        <div class="footer-signup-text size3-text size3-full-clear">For easy ways to delight your customers, join the newsletter.</div>
        <div class="footer-signup-form">
        <div class="footer2-form form">
            <form id="newsletter" action="https://greensmokestudio.us22.list-manage.com/subscribe/post?u=8ed0eaeb16e10303bff1715e7&amp;amp;id=7fa3a154c0&amp;amp;f_id=0027cbe1f0" method="post" class="footer2-form-wrap">
            <div class="wrapper m0-20">Email address</div>
            <div class="div-block"><input class="text-field right-margin-field input" maxlength="256" name="EMAIL" placeholder="" type="email" id="EMAIL-4" aria-label="Email address" autocomplete="email" required=""><input type="submit" class="button-small form-centered-button button" value="Subscribe"></div>
            </form>
            <div class="success-message form-done">
            <div>Thank you! Your submission has been received!</div>
            </div>
            <div class="error-message form-fail">
            <div>Oops! Something went wrong while submitting the form.</div>
            </div>
        </div>
        </div>
    </div>
    <div class="content">
    </div>
    <div class="layout-grid footer2-links-grid"><img src="/images/GreenSmokeStudio_WebLogo.png" loading="lazy" alt="<?= e($site['name']) ?>" class="footer-logo image">
        <div class="footer-links-1 footer2-links-wrap">
        <a href="/work" class="footer2-link">Work</a>
        <a href="/services" class="footer2-link">Services</a>
        <a href="/pricing" class="footer2-link">Pricing</a>
        <a href="/about" class="footer2-link">About</a>
        <a href="/contact" class="footer2-link">Contact</a>
        </div>
        <div class="footer-links-2 footer2-links-wrap">
        <a href="/the-journal" class="footer2-link">The Journal</a>
        <a href="/privacy-policy" class="footer2-link">Privacy Policy</a>
        <a href="/terms" class="footer2-link">Terms</a>
        </div>
    </div>
    </div>
</footer>
<div class="section">
    <div class="layout-grid footer2-bottom-grid">
    <div class="footer-legal footer2-bottom-left-column">
        <p class="small">© <?= e($site['name']) ?> <?= e($site['year']) ?>. An independent design studio based in <?= e($site['location']) ?>. <?= e($site['name']) ?> delivers graphic, digital and web design services.</p>
        <p class="small">Registered Address <?= e(address_line($site)) ?>. Company number <?= e($site['company_number']) ?>.</p>
    </div>
    <div class="footer-badge">
        <div class="footer2-disclaimer-wrap support-grid">
        <div id="wcb" class="carbonbadge wcb-d"></div><script src="https://unpkg.com/website-carbon-badges@1.1.3/b.min.js" defer></script>
        </div>
    </div>
    </div>
</div>
  </div>
  <!-- The site's only script of its own: opens and closes the mobile menu. -->
  <script src="/js/site.js?v=<?= filemtime(__DIR__ . '/../js/site.js') ?>" defer></script>
</body>
</html>
