<?php
/**
 * Site header: logo and main navigation.
 * The link for the section you're in is highlighted automatically (is_current in config.php).
 */
// The logo links to the homepage, so there's no separate Home link.
$navLinks = [
    '/work'        => 'Work',
    '/services'    => 'Services',
    '/pricing'     => 'Pricing',
    '/about'       => 'About',
    '/the-journal' => 'Journal',
    '/contact'     => 'Contact',
];
$homeCurrent = is_current('/') ? ' aria-current="page"' : '';
?>
  <div role="banner" class="navigation-bar active-navigation site-nav">
    <div class="navigation-wrap">
      <a href="/"<?= $homeCurrent ?> class="brand-area brand nav-brand<?= is_current('/') ? ' is-current' : '' ?>"><img src="/images/green-smoke-r.png" sizes="(max-width: 479px) 70vw, (max-width: 991px) 31vw, 23vw" width="618" height="80" alt="Green Smoke Studio logo" srcset="/images/green-smoke-r-p-500.png 500w, /images/green-smoke-r.png 618w" class="logo"></a>
      <div class="nav-menu-area navigation-menu-wrap">
        <nav id="site-menu" class="navigation-menu nav-menu" aria-label="Main">
<?php
// The link greys out ("is-current") only on that exact page, as it always has.
// Inside a section (a Journal post, a Work project) screen readers are still told
// which section they're in, but the link looks normal.
foreach ($navLinks as $href => $label):
    $exact = current_path() === $href;
    $inSection = is_current($href);
?>
          <a href="<?= $href ?>"<?= $exact ? ' aria-current="page"' : ($inSection ? ' aria-current="true"' : '') ?> class="navigation-link nav-link<?= $exact ? ' is-current' : '' ?>"><?= e($label) ?></a>
<?php endforeach; ?>
        </nav>
        <div class="menu-button nav-button" role="button" tabindex="0" aria-controls="site-menu" aria-expanded="false" aria-label="Menu"><img src="/images/menu-icon.png" width="20" alt="" class="menu-icon"></div>
      </div>
    </div>
  </div>
