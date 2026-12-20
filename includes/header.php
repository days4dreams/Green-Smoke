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
  <header class="navigation-bar active-navigation nav">
    <div class="navigation-wrap">
      <a href="/"<?= $homeCurrent ?> class="nav-logo brand nav-brand<?= is_current('/') ? ' is-current' : '' ?>"><img src="/images/green-smoke-r.png" sizes="(max-width: 479px) 70vw, (max-width: 991px) 31vw, 23vw" width="618" height="80" alt="Green Smoke Studio logo" srcset="/images/green-smoke-r-p-500.png 500w, /images/green-smoke-r.png 618w" class="logo"></a>
      <div class="nav-menu-area navigation-menu-wrap">
        <nav id="site-menu" class="navigation-menu nav-menu" aria-label="Main">
<?php foreach ($navLinks as $href => $label): $current = is_current($href); ?>
          <a href="<?= $href ?>"<?= $current ? ' aria-current="page"' : '' ?> class="navigation-link nav-link<?= $current ? ' is-current' : '' ?>"><?= e($label) ?></a>
<?php endforeach; ?>
        </nav>
        <button type="button" class="menu-button nav-button" aria-controls="site-menu" aria-expanded="false"><img src="/images/menu-icon.png" width="20" alt="Menu" class="menu-icon"></button>
      </div>
    </div>
  </header>
