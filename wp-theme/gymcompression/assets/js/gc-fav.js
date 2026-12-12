/* Gym Compression: ulubione (serduszko). Gość: lista w tej przeglądarce. Zalogowany: lista na koncie (REST gc/v1/favorites).
   Po zalogowaniu lista z przeglądarki dopisuje się do konta i znika z przeglądarki. */
(function () {
  'use strict';
  var C = window.gcFav || {}, L = C.l || {}, KEY = 'gc-fav-v1', MAX = C.max || 100;

  function readLocal() {
    try { var a = JSON.parse(localStorage.getItem(KEY) || '[]'); return Array.isArray(a) ? a.map(Number).filter(function (n) { return n > 0; }) : []; } catch (e) { return []; }
  }
  function writeLocal(a) { try { if (a.length) localStorage.setItem(KEY, JSON.stringify(a)); else localStorage.removeItem(KEY); } catch (e) {} }
  function api(body) {
    return fetch(C.rest, { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': C.nonce }, body: JSON.stringify(body) })
      .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); });
  }

  var ids = C.user ? (C.ids || []).map(Number) : readLocal();
  var has = function (id) { return ids.indexOf(id) > -1; };

  function paint() {
    var n = ids.length;
    document.querySelectorAll('[data-fav-count]').forEach(function (el) { el.textContent = n ? String(n) : ''; });
    document.querySelectorAll('[data-fav]').forEach(function (b) {
      var on = has(Number(b.dataset.fav));
      b.setAttribute('aria-pressed', String(on));
      if (b.classList.contains('fav')) { var t = on ? L.remove : L.add; b.setAttribute('aria-label', t); b.title = t; }
    });
    document.dispatchEvent(new CustomEvent('gc:fav', { detail: ids.slice() }));
  }
  function set(next) { ids = next; if (!C.user) writeLocal(ids); paint(); }

  // Krótki komunikat na dole ekranu (ważne na telefonie: widać, że kliknięcie zadziałało).
  var toast, tt;
  function say(text, link) {
    if (!toast) { toast = document.createElement('div'); toast.className = 'fav-toast'; toast.setAttribute('role', 'status'); document.body.appendChild(toast); }
    toast.textContent = text;
    if (link && C.url && location.href.split('#')[0] !== C.url) { var a = document.createElement('a'); a.href = C.url; a.textContent = L.view; toast.appendChild(a); }
    toast.classList.add('is-on'); clearTimeout(tt); tt = setTimeout(function () { toast.classList.remove('is-on'); }, 3200);
  }

  function toggle(id, btn) {
    var prev = ids.slice(), on = !has(id);
    if (on && ids.length >= MAX) { say(L.full); return; }
    set(on ? [id].concat(ids) : ids.filter(function (x) { return x !== id; }));
    if (btn) { btn.classList.remove('is-pop'); void btn.offsetWidth; btn.classList.add('is-pop'); }
    say(on ? L.added : L.removed, on);
    if (!on) dropCard(id);
    if (C.user) api(on ? { add: [id] } : { remove: [id] }).then(function (r) { set(r.ids.map(Number)); }).catch(function () { set(prev); say(L.error); });
  }

  document.addEventListener('click', function (e) {
    var b = e.target.closest && e.target.closest('[data-fav]');
    if (!b) return;
    e.preventDefault(); e.stopPropagation();
    toggle(Number(b.dataset.fav), b);
  });

  // ----- Lista ulubionych (strona /ulubione/ i Moje konto > Ulubione) -----
  var box = document.querySelector('[data-fav-list]');
  var grid = box && box.querySelector('[data-fav-grid]'), empty = box && box.querySelector('[data-fav-empty]'), load = box && box.querySelector('[data-fav-load]'), total = box && box.querySelector('[data-fav-total]');
  function plural(n) { var a = n % 10, b = n % 100; return n === 1 ? L.one : (a >= 2 && a <= 4 && (b < 12 || b > 14)) ? L.few : L.many; }
  function state() {
    if (!box) return;
    var n = grid.children.length;
    load.hidden = true; empty.hidden = n > 0; total.hidden = n === 0;
    total.textContent = n + ' ' + plural(n);
  }
  function dropCard(id) {
    if (!grid) return;
    var b = grid.querySelector('[data-fav="' + id + '"]'), li = b && b.closest('li');
    if (li) li.remove();
    state();
  }
  function renderList() {
    if (!box) return;
    if (!ids.length) { grid.innerHTML = ''; state(); return; }
    fetch(C.cards + (C.cards.indexOf('?') > -1 ? '&' : '?') + 'ids=' + ids.join(','), { credentials: 'same-origin' })
      .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
      .then(function (r) { grid.innerHTML = r.html || ''; paint(); state(); })
      .catch(function () { load.textContent = L.error; });
  }

  // Po zalogowaniu: lista z przeglądarki trafia na konto (raz), potem znika z przeglądarki.
  var guest = C.user ? readLocal() : [];
  if (C.user && guest.length && C.nonce) {
    api({ add: guest }).then(function (r) { writeLocal([]); set(r.ids.map(Number)); renderList(); }).catch(function () { paint(); renderList(); });
  } else {
    paint(); renderList();
  }

  // Inna karta przeglądarki zmieniła listę gościa.
  window.addEventListener('storage', function (e) { if (e.key === KEY && !C.user) { ids = readLocal(); paint(); renderList(); } });
})();
