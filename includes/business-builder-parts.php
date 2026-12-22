<?php
/**
 * Pieces of the business builder packages that appear on more than one page
 * (/business-builder and the block at the end of /services). Change the
 * wording here and both pages update.
 */

/** The headline, with "and" in italics. */
function builder_headline()
{
    return 'Your brand, website <em>and</em> accounts, sorted together.';
}

/** The intro paragraph's text, with its link to YPTE. */
function builder_intro()
{
    return 'Starting a business means connecting lots of dots at once. Business builder packages pair a brand, website or design project from me with accounts services: company set-up, monthly tax, payroll or simply accounts from <a href="https://www.yourpersonaltaxexpert.co.uk/" target="_blank" rel="noopener">Your Personal Tax Expert (YPTE)</a>, a Chartered Tax Advisor’s practice also in Ponteland.';
}

/** The two logos side by side, joined by the large ampersand. */
function builder_logos()
{
    return '<div class="builder-logos">
          <img src="/images/business-builder/green-smoke-studio.jpg" alt="Green Smoke Studio logo" width="480" height="480" loading="lazy">
          <span class="builder-ampersand" aria-hidden="true">&amp;</span>
          <img src="/images/business-builder/ypte.jpg" alt="Your Personal Tax Expert (YPTE) logo" width="480" height="480" loading="lazy">
        </div>';
}
