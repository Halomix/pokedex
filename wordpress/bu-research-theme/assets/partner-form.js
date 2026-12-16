// Partner page: the "Describe your challenge" form. Prototype only: validates, then shows a confirmation.
// Ported from legacy/build/partner.client.js; it now runs on a real page instead of a shadow root.
// Nothing is sent, stored or logged; the entries stay in the form fields until the page is left.
// WordPress only: once the form has data-send (an address is set, inc/inquiry.php), it posts the message
// and shows "sent" or the error. Without JavaScript the form posts itself and the page shows the result.
(() => {
  const RULES = {
    'f-name': {label: 'Your name', ok: v => v.trim() !== '', msg: 'Enter your name.'},
    'f-email': {label: 'Email', ok: v => /^[^\s@<>"]+@[^\s@<>"]+\.[^\s@<>"]+$/.test(v.trim()),
      msg: v => v.trim() === '' ? 'Enter your email address.' : 'Enter an email address in the form name@example.com.'},
    'f-what': {label: 'What are you trying to solve?', ok: v => v.trim() !== '', msg: 'Describe what you are trying to solve.'},
  };
  function init(root = document) {
    const $ = id => root.getElementById(id);
    const form = $('pt-form'); if (!form) return;
    const summary = $('pt-summary'), list = $('pt-summary-l'), done = $('pt-done');
    const msgOf = (id, v) => { const r = RULES[id]; return typeof r.msg === 'function' ? r.msg(v) : r.msg; };
    const bad = new Map();
    function mark(id, text) {
      const input = $(id), err = $('e-' + id), wrap = input.closest('.pt-field');
      if (text) { bad.set(id, text); err.textContent = 'Error: ' + text; err.hidden = false; wrap.setAttribute('data-bad', ''); input.setAttribute('aria-invalid', 'true'); }
      else { bad.delete(id); err.hidden = true; err.textContent = ''; wrap.removeAttribute('data-bad'); input.removeAttribute('aria-invalid'); }
    }
    function renderSummary() {
      list.innerHTML = '';
      for (const [id, text] of bad) { const li = document.createElement('li'), a = document.createElement('a'); a.href = '#' + id; a.textContent = text; li.append(a); list.append(li); }
      summary.hidden = bad.size === 0;
    }
    form.addEventListener('submit', e => {
      e.preventDefault();
      for (const id of Object.keys(RULES)) { const v = $(id).value; mark(id, RULES[id].ok(v) ? '' : msgOf(id, v)); }
      renderSummary();
      if (bad.size) { summary.focus(); summary.scrollIntoView({block: 'nearest'}); return; }
      const first = $('f-name').value.trim().split(/\s+/)[0];
      const finish = title => {
        $('pt-done-h').textContent = title;
        form.hidden = true; done.hidden = false; done.scrollIntoView({block: 'nearest'}); $('pt-done-h').focus({preventScroll: true});
      };
      if (!('send' in form.dataset)) return finish(first ? `Thanks, ${first}. Nothing has been sent.` : 'Thanks. Nothing has been sent.');
      const button = form.querySelector('[type=submit]'), body = new FormData(form);
      body.set('js', '1'); button.disabled = true;
      fetch(form.getAttribute('action'), {method: 'POST', body}).then(r => r.json()).catch(() => ({ok: false})).then(r => {
        button.disabled = false;
        if (r.ok) return finish(first ? form.dataset.doneTitle.replace(/^Thanks\./, `Thanks, ${first}.`) : form.dataset.doneTitle);
        list.innerHTML = ''; const li = document.createElement('li'); li.textContent = form.dataset.failed; list.append(li);
        summary.hidden = false; summary.focus();
      });
    });
    // once a field with an error is fixed, its error goes away
    form.addEventListener('input', e => {
      const id = e.target.id;
      if (bad.has(id) && RULES[id].ok(e.target.value)) { mark(id, ''); renderSummary(); }
    });
    $('pt-edit').addEventListener('click', () => { done.hidden = true; form.hidden = false; $('f-name').focus(); });
    $('pt-reset').addEventListener('click', () => {
      form.reset(); for (const id of Object.keys(RULES)) mark(id, ''); renderSummary();
      done.hidden = true; form.hidden = false; $('f-name').focus();
    });
  }
  init();
})();
