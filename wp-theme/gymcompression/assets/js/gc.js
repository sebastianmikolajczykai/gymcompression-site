/* Gym Compression: menu mobilne, karuzele produktów, stopka na telefonie, podpowiedzi wyszukiwarki (Store API WooCommerce). */
(function () {
  'use strict';
  var D = window.gcData || {};

  // Karuzele produktów: strzałki przewijają o szerokość widocznych kart
  document.querySelectorAll('[data-rail]').forEach(function (r) {
    var tr = r.querySelector('.rail__track'), pv = r.querySelector('.rail__btn--prev'), nx = r.querySelector('.rail__btn--next');
    if (!tr || !pv || !nx) return;
    function upd() { pv.disabled = tr.scrollLeft < 4; nx.disabled = tr.scrollLeft + tr.clientWidth >= tr.scrollWidth - 4; }
    // Krok = widoczna szerokość bez marginesów wewnętrznych + odstęp, więc po kliknięciu zawsze widać pełne kafelki (telefon: dokładnie dwa)
    function step() { var cs = getComputedStyle(tr); return tr.clientWidth - (parseFloat(cs.paddingLeft) || 0) - (parseFloat(cs.paddingRight) || 0) + (parseFloat(cs.columnGap) || 0); }
    pv.addEventListener('click', function () { tr.scrollBy({ left: -step(), behavior: 'smooth' }); });
    nx.addEventListener('click', function () { tr.scrollBy({ left: step(), behavior: 'smooth' }); });
    tr.addEventListener('scroll', upd, { passive: true }); window.addEventListener('resize', upd); upd();
  });

  // Menu mobilne: szuflada z zakładkami i podmenu na drugim ekranie
  var btn = document.querySelector('[data-menu-open]'), dr = document.querySelector('[data-drawer]');
  if (btn && dr) {
    var main = dr.querySelector('[data-dmain]'), last = null;
    var sub = function (i) {
      dr.querySelectorAll('[data-dsub]').forEach(function (el) { el.hidden = el.dataset.dsub !== i; });
      dr.querySelectorAll('[data-dsub-open]').forEach(function (b) { b.setAttribute('aria-expanded', String(b.dataset.dsubOpen === i)); });
      main.hidden = i !== null;
      var f = i !== null ? dr.querySelector('[data-dsub="' + i + '"] [data-dsub-back]') : dr.querySelector('[data-dsub-open="' + last + '"]');
      if (f) f.focus();
    };
    var tab = function (name) {
      dr.querySelectorAll('[data-tab]').forEach(function (b) { var on = b.dataset.tab === name; b.setAttribute('aria-selected', String(on)); b.tabIndex = on ? 0 : -1; });
      dr.querySelectorAll('[data-pane]').forEach(function (p) { p.hidden = p.dataset.pane !== name; });
    };
    var close = function () { dr.hidden = true; btn.setAttribute('aria-expanded', 'false'); document.documentElement.style.overflow = ''; btn.focus(); };
    btn.addEventListener('click', function () { tab('menu'); last = null; sub(null); dr.hidden = false; btn.setAttribute('aria-expanded', 'true'); document.documentElement.style.overflow = 'hidden'; dr.querySelector('[data-tab="menu"]').focus(); });
    dr.addEventListener('click', function (e) {
      var t = e.target;
      if (t === dr || t.closest('[data-menu-close]')) return close();
      var o = t.closest('[data-dsub-open]'); if (o) { last = o.dataset.dsubOpen; return sub(last); }
      if (t.closest('[data-dsub-back]')) return sub(null);
      var tb = t.closest('[data-tab]'); if (tb) return tab(tb.dataset.tab);
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !dr.hidden) close(); });
  }

  // Stopka: na telefonie kolumny linków zwinięte
  var cols = document.querySelectorAll('[data-fcol]');
  if (cols.length) {
    var mq = window.matchMedia('(max-width: 520px)');
    var set = function () { cols.forEach(function (d) { d.open = !mq.matches; }); };
    set(); if (mq.addEventListener) mq.addEventListener('change', set);
  }

  // Cień pod przyklejonym menu po przewinięciu
  var nav = document.querySelector('.nav');
  if (nav && 'IntersectionObserver' in window) {
    var s = document.createElement('div'); s.style.height = '1px'; nav.parentNode.insertBefore(s, nav);
    new IntersectionObserver(function (en) { nav.classList.toggle('is-stuck', !en[0].isIntersecting); }).observe(s);
  }

  // Wyszukiwarka z podpowiedziami: kategorie z motywu, produkty ze Store API WooCommerce
  var norm = function (x) { return String(x || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/ł/g, 'l').replace(/\s+/g, ' ').trim(); };
  var esc = function (x) { return String(x || '').replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); };
  var fmt = new Intl.NumberFormat('pl-PL', { style: 'currency', currency: 'PLN' });
  var L = D.l || {};
  document.querySelectorAll('[data-search]').forEach(function (form) {
    var input = form.querySelector('input[name=s]'), pop = form.querySelector('[data-pop]');
    form.addEventListener('submit', function (e) { if (!input.value.trim()) { e.preventDefault(); input.focus(); } });
    if (!pop || !D.store) return;
    var seq = 0, timer = null, ctrl = null;
    var hide = function () { pop.hidden = true; input.setAttribute('aria-expanded', 'false'); };
    var render = function (q, items) {
      var words = norm(q).split(' ').filter(Boolean);
      var cats = (D.cats || []).filter(function (c) { var h = norm(c.n); return words.every(function (w) { return h.indexOf(w) > -1; }); }).slice(0, 3);
      var html = '';
      if (cats.length) html += '<p class="search__h">' + esc(L.cats) + '</p>' + cats.map(function (c) { return '<a class="search__cat" role="option" href="' + esc(c.u) + '">' + esc(c.n) + ' <small>' + c.q + '</small></a>'; }).join('');
      if (items.length) html += '<p class="search__h">' + esc(L.products) + '</p>' + items.slice(0, 5).map(function (p) {
        var img = p.images && p.images[0] ? (p.images[0].thumbnail || p.images[0].src) : '';
        var pr = p.prices ? Number(p.prices.price) / Math.pow(10, p.prices.currency_minor_unit || 0) : 0;
        var name = document.createElement('textarea'); name.innerHTML = p.name;
        return '<a class="search__item" role="option" href="' + esc(p.permalink) + '">' + (img ? '<img src="' + esc(img) + '" alt="" width="48" height="60" loading="lazy">' : '') + '<span><strong>' + esc(name.value) + '</strong></span><span class="price">' + fmt.format(pr) + '</span></a>';
      }).join('');
      if (items.length > 5) html += '<button type="submit" class="search__all">' + esc(L.all) + '</button>';
      if (!html) html = '<p class="search__none">' + esc(L.none) + '</p>';
      pop.innerHTML = html; pop.hidden = false; input.setAttribute('aria-expanded', 'true');
    };
    var update = function () {
      var q = input.value.trim(), my = ++seq;
      clearTimeout(timer);
      if (q.length < 2) return hide();
      timer = setTimeout(function () {
        if (ctrl) ctrl.abort();
        ctrl = window.AbortController ? new AbortController() : null;
        fetch(D.store + (D.store.indexOf('?') > -1 ? '&' : '?') + 'per_page=6&search=' + encodeURIComponent(q), ctrl ? { signal: ctrl.signal } : {})
          .then(function (r) { return r.ok ? r.json() : []; })
          .then(function (items) { if (my === seq) render(q, Array.isArray(items) ? items : []); })
          .catch(function () {});
      }, 180);
    };
    input.addEventListener('input', update);
    input.addEventListener('focus', function () { if (input.value.trim().length > 1) update(); });
    input.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') return hide();
      if (e.key === 'ArrowDown' && !pop.hidden) { e.preventDefault(); var f = pop.querySelector('a,button'); if (f) f.focus(); }
    });
    pop.addEventListener('keydown', function (e) {
      var items = Array.prototype.slice.call(pop.querySelectorAll('a,button')), i = items.indexOf(document.activeElement);
      if (e.key === 'ArrowDown') { e.preventDefault(); (items[Math.min(i + 1, items.length - 1)] || input).focus(); }
      if (e.key === 'ArrowUp') { e.preventDefault(); (i <= 0 ? input : items[i - 1]).focus(); }
      if (e.key === 'Escape') { hide(); input.focus(); }
    });
    document.addEventListener('click', function (e) { if (!form.contains(e.target)) hide(); });
  });
})();

/* Kasa: błędny kod rabatowy nie blokuje zamówienia po cichu (16.12.2026).
   W kasie blokowej WooCommerce nieistniejący kod zostaje w polu jako błąd i przycisk „Kupuję i płacę” nic nie robi, bez komunikatu.
   Przy pierwszym kliknięciu usuwamy błędny kod i nad przyciskiem piszemy, co się stało. Drugie kliknięcie składa zamówienie bez rabatu.
   Poprawny kod działa jak dotąd. */
(function () {
  'use strict';
  if (!document.querySelector('.wp-block-woocommerce-checkout, .wc-block-checkout')) return;
  document.addEventListener('click', function (e) {
    var btn = e.target.closest && e.target.closest('.wc-block-components-checkout-place-order-button');
    if (!btn) return;
    var d = window.wp && window.wp.data;
    if (!d || !d.select || !d.dispatch) return;
    var v = d.select('wc/store/validation');
    if (!v || !v.getValidationError || !v.getValidationError('coupon')) return;
    e.preventDefault();
    e.stopImmediatePropagation();
    d.dispatch('wc/store/validation').clearValidationError('coupon');
    var inp = document.querySelector('.wc-block-components-totals-coupon__input input');
    if (inp) {
      Object.getOwnPropertyDescriptor(window.HTMLInputElement.prototype, 'value').set.call(inp, '');
      inp.dispatchEvent(new Event('input', { bubbles: true }));
    }
    var host = btn.parentNode;
    if (host && !host.querySelector('.gc-coupon-note')) {
      var p = document.createElement('p');
      p.className = 'gc-coupon-note';
      p.setAttribute('role', 'alert');
      p.textContent = 'Wpisany kod rabatowy jest nieprawidłowy, więc go usunęliśmy. Kliknij jeszcze raz, aby złożyć zamówienie bez rabatu.';
      p.style.cssText = 'margin:0 0 .75em;font-size:.9em;color:#b3261e';
      host.insertBefore(p, btn);
    }
  }, true);
})();
