  (function () {
    var h = document.querySelector('[data-hero]'); if (!h) return;
    var vp = h.querySelector('.hero__viewport'), tr = h.querySelector('[data-hero-track]'), dots = h.querySelectorAll('[data-dot]'), pause = h.querySelector('[data-pause]');
    var slides = Array.prototype.slice.call(tr.querySelectorAll('[data-slide]'));
    var n = slides.length, cur = 0, timer = null, busy = false;
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var stopped = reduce; // użytkownik zatrzymał (albo ograniczony ruch)
    var held = false;      // chwilowa pauza: fokus klawiatury, ukryta karta
    var DUR = 5000;
    // Kopia pierwszego slajdu na końcu: przejście z ostatniego na pierwszy jedzie dalej w tę samą stronę (pętla jak w dużych sklepach).
    var clone = slides[0].cloneNode(true); clone.removeAttribute('id'); clone.setAttribute('aria-hidden', 'true'); clone.classList.remove('is-active');
    clone.querySelectorAll('a').forEach(function (a) { a.setAttribute('tabindex', '-1'); });
    var ci = clone.querySelector('img'); if (ci) { ci.removeAttribute('fetchpriority'); ci.loading = 'lazy'; }
    tr.appendChild(clone);
    h.classList.add('js');
    function setX(i, px, anim) { tr.classList.toggle('no-anim', !anim); tr.style.transform = 'translate3d(calc(' + (-i * 100) + '% + ' + (px || 0) + 'px),0,0)'; }
    // Zdjęcie następnego (i poprzedniego) slajdu ładujemy z wyprzedzeniem, ale dopiero po załadowaniu strony,
    // żeby nie spowalniać pierwszego ekranu. Wcześniej przy pierwszym przejściu wjeżdżał pusty slajd i zdjęcie doskakiwało.
    var loaded = document.readyState === 'complete';
    function warm(k) { var s = tr.children[k], im = s && s.querySelector('img'); if (im && im.loading === 'lazy') im.loading = 'eager'; }
    function warmAround(i) { if (!loaded) return; warm(i + 1); warm((i - 1 + n) % n); }
    window.addEventListener('load', function () { loaded = true; warmAround(cur); });
    function mark(i) {
      cur = i;
      warmAround(i);
      slides.forEach(function (s, k) { var on = k === i; s.classList.toggle('is-active', on); s.toggleAttribute('inert', !on); s.setAttribute('aria-hidden', on ? 'false' : 'true'); var a = s.querySelector('.btn-pill'); if (a) { if (on) a.removeAttribute('tabindex'); else a.setAttribute('tabindex', '-1'); } });
      dots.forEach(function (d, k) { if (k === i) d.setAttribute('aria-current', 'true'); else d.removeAttribute('aria-current'); });
      // restart paska postępu na aktywnym wskaźniku
      var sp = dots[i] && dots[i].querySelector('span'); if (sp) { sp.style.animation = 'none'; void sp.offsetWidth; sp.style.animation = ''; }
    }
    function go(i) {
      if (busy) return;
      if (i === n) { // na kopię pierwszego, potem bez animacji na prawdziwy pierwszy
        busy = !reduce; clone.classList.add('is-active'); slides[n - 1].classList.remove('is-active');
        setX(n, 0, !reduce); mark(0); slides[0].classList.remove('is-active');
        var done = function () { busy = false; setX(0, 0, false); clone.classList.remove('is-active'); void tr.offsetWidth; slides[0].classList.add('is-active'); };
        if (reduce) done(); else tr.addEventListener('transitionend', function te(e) { if (e.target !== tr) return; tr.removeEventListener('transitionend', te); done(); });
        return;
      }
      if (i < 0 && !reduce) { // z pierwszego wstecz: skok na kopię pierwszego (wygląda tak samo), potem płynnie na ostatni
        clone.classList.add('is-active'); setX(n, 0, false); void tr.offsetWidth; clone.classList.remove('is-active');
      }
      i = (i + n) % n; setX(i, 0, !reduce); mark(i);
    }
    function playing() { return !stopped && !held; }
    function tick() { clearTimeout(timer); timer = null; h.classList.toggle('is-playing', playing()); if (playing()) timer = setTimeout(function () { go(cur + 1); tick(); }, DUR); }
    dots.forEach(function (d) { d.addEventListener('click', function () { go(Number(d.dataset.dot)); tick(); }); });
    h.querySelector('[data-prev]').addEventListener('click', function () { if (!busy) { go(cur - 1); tick(); } });
    h.querySelector('[data-next]').addEventListener('click', function () { if (!busy) { go(cur + 1); tick(); } });
    pause.addEventListener('click', function () {
      stopped = !stopped; pause.setAttribute('aria-pressed', String(stopped));
      pause.setAttribute('aria-label', stopped ? pause.dataset.lPlay : pause.dataset.lPause);
      tr.setAttribute('aria-live', stopped ? 'polite' : 'off'); tick();
    });
    // Fokus klawiatury w banerze wstrzymuje przewijanie (czytniki ekranu, nawigacja Tab).
    h.addEventListener('focusin', function (e) { if (e.target === pause) return; var kb = true; try { kb = e.target.matches(':focus-visible'); } catch (_) {} if (!kb) return; held = true; tick(); });
    h.addEventListener('focusout', function () { setTimeout(function () { if (!h.contains(document.activeElement)) { held = false; tick(); } }, 0); });
    document.addEventListener('visibilitychange', function () { held = document.hidden; tick(); });
    h.addEventListener('keydown', function (e) { if (e.key === 'ArrowRight') { go(cur + 1); tick(); } else if (e.key === 'ArrowLeft') { go(cur - 1); tick(); } });
    // Przesuwanie palcem (i myszą): slajd jedzie za palcem, puszczenie po 15% szerokości albo szybkim ruchu zmienia slajd.
    var x0 = null, y0 = 0, dx = 0, t0 = 0, drag = false, moved = false;
    vp.addEventListener('pointerdown', function (e) { if (busy || (e.pointerType === 'mouse' && e.button !== 0)) return; x0 = e.clientX; y0 = e.clientY; dx = 0; t0 = Date.now(); drag = false; moved = false; });
    vp.addEventListener('pointermove', function (e) {
      if (x0 === null) return; var mx = e.clientX - x0, my = e.clientY - y0;
      if (!drag) { if (Math.abs(mx) < 8 || Math.abs(mx) < Math.abs(my)) { if (Math.abs(my) > 10) x0 = null; return; } drag = true; moved = true; pillsOff(); tr.classList.add('is-dragging'); clearTimeout(timer); h.classList.remove('is-playing'); try { vp.setPointerCapture(e.pointerId); } catch (_) {} }
      dx = mx; setX(cur, cur === 0 && dx > 0 ? dx / 3 : dx, false);
    });
    function end() {
      if (x0 === null) return; x0 = null; if (!drag) return; drag = false; tr.classList.remove('is-dragging');
      var w = vp.clientWidth, fast = Math.abs(dx) > 40 && Date.now() - t0 < 300;
      if ((dx < -w * .15 || (fast && dx < 0))) go(cur + 1); else if (dx > w * .15 || (fast && dx > 0)) go(cur - 1); else setX(cur, 0, true);
      tick();
    }
    vp.addEventListener('pointerup', end); vp.addEventListener('pointercancel', end);
    vp.addEventListener('click', function (e) { if (moved) { e.preventDefault(); e.stopPropagation(); moved = false; } }, true);
    window.addEventListener('resize', function () { setX(cur, 0, false); });
    // Przycisk w banerze: czerwone wypełnienie od razu po dotknięciu albo kliknięciu (na telefonie nie ma najechania),
    // także gdy klient kliknie w samo zdjęcie slajdu. Przy przeciąganiu slajdu wypełnienie znika. Po powrocie przyciskiem Wstecz czyścimy stan.
    function pillsOff() { h.querySelectorAll('.btn-pill.is-go').forEach(function (b) { b.classList.remove('is-go'); }); }
    h.addEventListener('pointerdown', function (e) { var b = e.target.closest && e.target.closest('.btn-pill'); if (b && !(e.pointerType === 'mouse' && e.button !== 0)) b.classList.add('is-go'); });
    h.addEventListener('click', function (e) { if (!e.target.closest || !e.target.closest('.slide__hit, .btn-pill')) return; var s = e.target.closest('.slide'); var b = s && s.querySelector('.btn-pill'); if (b) b.classList.add('is-go'); });
    window.addEventListener('pageshow', pillsOff);
    mark(0); setX(0, 0, false);
    if (reduce) { pause.setAttribute('aria-pressed', 'true'); pause.setAttribute('aria-label', pause.dataset.lPlay); tr.setAttribute('aria-live', 'polite'); }
    tick();
  })();
