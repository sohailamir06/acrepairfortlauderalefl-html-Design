/* AC Repair Fort Lauderdale — small, dependency-free site script */
(function () {
  'use strict';

  /* Sticky header shadow */
  var header = document.querySelector('.site-header');
  var toTop = document.querySelector('.to-top');
  function onScroll() {
    var y = window.scrollY || window.pageYOffset;
    if (header) header.classList.toggle('is-scrolled', y > 8);
    if (toTop) toTop.classList.toggle('is-visible', y > 600);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  if (toTop) {
    toTop.addEventListener('click', function () { window.scrollTo({ top: 0 }); });
  }

  /* Mobile menu drawer */
  var toggle = document.querySelector('.nav-toggle');
  var drawer = document.getElementById('mobile-menu');
  if (toggle && drawer) {
    var closeBtn = drawer.querySelector('.drawer__close');
    var scrim = drawer.querySelector('.drawer__scrim');
    var open = function () {
      drawer.classList.add('is-open');
      drawer.removeAttribute('hidden');
      toggle.setAttribute('aria-expanded', 'true');
      document.body.classList.add('no-scroll');
      var first = drawer.querySelector('a, button');
      if (first) first.focus();
    };
    var close = function () {
      drawer.classList.remove('is-open');
      drawer.setAttribute('hidden', '');
      toggle.setAttribute('aria-expanded', 'false');
      document.body.classList.remove('no-scroll');
      toggle.focus();
    };
    toggle.addEventListener('click', open);
    if (closeBtn) closeBtn.addEventListener('click', close);
    if (scrim) scrim.addEventListener('click', close);
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && drawer.classList.contains('is-open')) close();
    });
  }

  /* Estimate / contact forms: basic validation.
     The forms are not connected to email yet — WordPress will connect them
     through the chosen form plugin. Until then a message explains this. */
  Array.prototype.forEach.call(document.querySelectorAll('form[data-estimate-form]'), function (form) {
    form.addEventListener('submit', function (e) {
      var ok = true;
      Array.prototype.forEach.call(form.querySelectorAll('[required]'), function (f) {
        var bad = !f.value.trim() || (f.type === 'email' && f.value && !/^\S+@\S+\.\S+$/.test(f.value));
        f.setAttribute('aria-invalid', bad ? 'true' : 'false');
        if (bad && ok) { f.focus(); ok = false; }
      });
      if (!ok) { e.preventDefault(); return; }
      if (form.getAttribute('action') === '#') {
        e.preventDefault();
        var status = form.querySelector('.form__status');
        if (status) {
          status.textContent = 'Thank you. This form is not connected yet — please call 954-606-5434 for your free estimate.';
          status.classList.add('is-visible');
        }
      }
    });
  });

  /* Current year in footer */
  Array.prototype.forEach.call(document.querySelectorAll('[data-year]'), function (el) {
    el.textContent = new Date().getFullYear();
  });
})();
