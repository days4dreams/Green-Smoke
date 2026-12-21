/* Green Smoke Studio: the only script the site needs.
   It opens and closes the menu on phones and tablets (below 992px wide).
   Clicking the menu button adds the class "is-open" to the header bar,
   and css/base.css shows the menu while that class is there. */
(function () {
  var nav = document.querySelector('.site-nav');
  var button = nav && nav.querySelector('.menu-button');
  if (!button) return;

  function setOpen(open) {
    nav.classList.toggle('is-open', open);
    button.classList.toggle('is-open', open);
    button.setAttribute('aria-expanded', open ? 'true' : 'false');
  }

  // Click, Enter or Space on the menu button opens or closes the menu
  button.addEventListener('click', function () {
    setOpen(!nav.classList.contains('is-open'));
  });
  button.addEventListener('keydown', function (event) {
    if (event.key === 'Enter' || event.key === ' ') {
      event.preventDefault();
      button.click();
    }
  });

  // Close it when a link is chosen, Escape is pressed, or the window gets wide
  nav.querySelectorAll('.nav-link').forEach(function (link) {
    link.addEventListener('click', function () { setOpen(false); });
  });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && nav.classList.contains('is-open')) {
      setOpen(false);
      button.focus();
    }
  });
  window.addEventListener('resize', function () {
    if (window.innerWidth > 991) setOpen(false);
  });
})();
