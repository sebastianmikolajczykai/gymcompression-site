/* Newsletter w stopce: sprawdzenie pól i wysyłka bez przeładowania strony (bez JS formularz działa zwykłym wysłaniem). */
(function () {
  var form = document.querySelector('[data-nl]');
  if (!form || !window.fetch || !window.FormData) return;
  var msg = form.querySelector('.nl__msg');
  var email = form.querySelector('input[type=email]');
  var consent = form.querySelector('input[name=consent]');
  var btn = form.querySelector('button[type=submit]');
  function text(k) { var t = form.querySelector('template[data-msg="' + k + '"]'); return t ? t.content.textContent.trim() : ''; }
  function say(t, cls) { msg.hidden = false; msg.className = 'nl__msg ' + cls; msg.textContent = t; }
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    email.removeAttribute('aria-invalid'); consent.removeAttribute('aria-invalid');
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email.value.trim())) { email.setAttribute('aria-invalid', 'true'); say(text('email'), 'is-err'); email.focus(); return; }
    if (!consent.checked) { consent.setAttribute('aria-invalid', 'true'); say(text('consent'), 'is-err'); consent.focus(); return; }
    btn.disabled = true;
    fetch(form.getAttribute('action'), { method: 'POST', body: new FormData(form), credentials: 'same-origin', headers: { Accept: 'application/json' } })
      .then(function (r) { return r.json(); })
      .then(function (d) {
        say(d.msg || text('fail'), d.ok ? 'is-ok' : 'is-err');
        if (d.ok) { form.classList.add('is-done'); form.reset(); }
      })
      .catch(function () { say(text('fail'), 'is-err'); })
      .then(function () { btn.disabled = false; });
  });
})();
