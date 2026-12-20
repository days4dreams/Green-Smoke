/*
 * Green Smoke Studio: mobile menu.
 * Below 992px wide the page links hide behind the menu button. Pressing the
 * button adds "is-open" to the header bar, and the CSS (see "Mobile menu" in
 * css/style.css) drops the links down. Escape, or a click anywhere else,
 * closes it again.
 */
(function () {
  var bar = document.querySelector('.nav');
  var button = bar && bar.querySelector('.nav-button');
  if (!button) return;

  function setOpen(open) {
    bar.classList.toggle('is-open', open);
    button.classList.toggle('is-open', open);
    button.setAttribute('aria-expanded', open ? 'true' : 'false');
  }

  button.addEventListener('click', function () {
    setOpen(!bar.classList.contains('is-open'));
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && bar.classList.contains('is-open')) {
      setOpen(false);
      button.focus();
    }
  });

  document.addEventListener('click', function (event) {
    if (!bar.contains(event.target)) setOpen(false);
  });
})();
