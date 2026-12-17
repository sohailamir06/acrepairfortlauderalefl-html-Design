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

  /* Home banner: the text stays still and the photos change, non-stop.
     The effect itself is in style.css (hero-reveal, hero-zoom). Visitors who turn
     animations off on their device keep the first photo. */
  Array.prototype.forEach.call(document.querySelectorAll('[data-hero]'), function (hero) {
    var DELAY = 5000;                    // time between photo changes (ms)
    var photos = hero.querySelectorAll('.hero__img');
    var current = 0;
    if (photos.length < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    function change() {
      var from = photos[current], next = (current + 1) % photos.length, to = photos[next];
      Array.prototype.forEach.call(photos, function (p) { p.classList.remove('is-prev'); });
      from.classList.remove('is-active', 'is-entering');
      from.classList.add('is-prev');
      to.classList.add('is-active', 'is-entering');
      current = next;
    }
    setInterval(function () {
      var to = photos[(current + 1) % photos.length];
      if (!document.hidden && to.complete && to.naturalWidth) change();   // never reveal a half-loaded photo
    }, DELAY);
  });

  /* Estimate / contact forms: check the fields, then send them to send-form.php,
     which emails the request. The result is shown under the form. */
  Array.prototype.forEach.call(document.querySelectorAll('form[data-estimate-form]'), function (form) {
    var status = form.querySelector('.form__status');
    var button = form.querySelector('[type="submit"]');
    var failText = 'Sorry, your request could not be sent. Please call 954-606-5434.';
    var show = function (text) {
      status.textContent = text;
      status.classList.add('is-visible');
    };
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var ok = true;
      Array.prototype.forEach.call(form.querySelectorAll('[required], [type="email"]'), function (f) {
        var value = f.value.trim();
        var bad = (f.required && !value) || (f.type === 'email' && value && !/^\S+@\S+\.\S+$/.test(value));
        f.setAttribute('aria-invalid', bad ? 'true' : 'false');
        if (bad && ok) { f.focus(); ok = false; }
      });
      if (!ok) { show('Please check the highlighted fields.'); return; }
      button.disabled = true;
      show('Sending…');
      fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } })
        .then(function (r) { return r.json(); })
        .then(function (d) {
          show(d.message || failText);
          if (d.ok) form.reset();
        })
        .catch(function () { show(failText); })
        .then(function () { button.disabled = false; });
    });
  });

  /* Current year in footer */
  Array.prototype.forEach.call(document.querySelectorAll('[data-year]'), function (el) {
    el.textContent = new Date().getFullYear();
  });
})();
