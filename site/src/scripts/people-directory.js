// People directory: search, filters, sort and rendering.
// Ported unchanged from the prototype (legacy/site/index.html), except that it now runs on a real page
// (not inside a shadow root), profile links come ready-made from the data as `profile`, and filters
// live in a real query string: /people/?avail=Collaboration&dept=Biology&q=cancer.
export const BUPeople = (() => {
  const PEOPLE = JSON.parse(document.getElementById('people-data')?.textContent || '[]');
  const ARROW = '<svg width="12" height="12" viewBox="0 0 12 12" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 2h6v6M10 2 3 9"/></svg>';
  const fold = s => [...s].map(ch => { const f = ch.normalize('NFD').replace(/\p{M}/gu, '').toLowerCase(); return f.length === ch.length ? f : ch.toLowerCase().slice(0, ch.length); }).join('');
  const isW = c => c !== undefined && /[\p{L}\p{N}]/u.test(c);
  const esc = s => String(s).replace(/[&<>"]/g, c => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;'}[c]));
  const collator = new Intl.Collator('en', {sensitivity: 'base'});
  const tokens = q => fold(q).split(/[^\p{L}\p{N}]+/u).filter(Boolean);
  const wordAt = (f, t) => { for (let i = f.indexOf(t); i > -1; i = f.indexOf(t, i + 1)) if (!isW(f[i - 1])) return i; return -1; };

  for (const p of PEOPLE) {
    p.f = {name: fold(p.name), unit: fold([p.role, ...p.units, p.area].filter(Boolean).join(' | ')), bio: fold(p.bio), kw: fold(p.kw.join(' | '))};
    p.tagKeys = p.kw.map(k => k.toLowerCase());
  }
  const WEIGHT = {name: 100, kw: 30, unit: 40, bio: 10}, LABEL = {name: 'name', unit: 'department', kw: 'keywords'};

  // null when the person does not match every word of the query
  function search(p, toks) {
    const fields = new Set(); let score = 0, bioAt = -1;
    for (const t of toks) {
      let hit = false;
      for (const k of ['name', 'unit', 'kw', 'bio']) {
        const i = wordAt(p.f[k], t); if (i < 0) continue;
        hit = true; fields.add(k); score += WEIGHT[k] + (i === 0 ? 5 : 0);
        if (k === 'bio' && (bioAt < 0 || i < bioAt)) bioAt = i;
      }
      if (!hit) return null;
    }
    return {score, fields, bioAt};
  }
  function mark(text, toks) {
    if (!toks.length) return esc(text);
    const f = fold(text), r = [];
    for (const t of toks) for (let i = f.indexOf(t); i > -1; i = f.indexOf(t, i + 1)) if (!isW(f[i - 1])) r.push([i, i + t.length]);
    r.sort((a, b) => a[0] - b[0]);
    let out = '', at = 0;
    for (const [s, e] of r) { if (e <= at) continue; const s2 = Math.max(s, at); out += esc(text.slice(at, s2)) + '<mark>' + esc(text.slice(s2, e)) + '</mark>'; at = e; }
    return out + esc(text.slice(at));
  }
  const cut = (t, n) => { if (t.length <= n) return t; const i = t.lastIndexOf(' ', n); return t.slice(0, i > n * .6 ? i : n); };

  // Used by the home page: how many people does this text find?
  const count = q => { const t = tokens(q); return t.length ? PEOPLE.filter(p => search(p, t)).length : 0; };

  let curFit = null, w = innerWidth;
  addEventListener('resize', () => { if (innerWidth !== w) { w = innerWidth; curFit && curFit(); } });
  function init(root, q0 = '', params = new URLSearchParams()) {
    const $ = id => root.getElementById(id);
    const S = {q: '', sort: 'rel', f: {dept: new Set(), avail: new Set(), tag: new Set()}, open: new Set(), more: {dept: false, tag: false}, page: 1};
    const PER = 25;
    const input = $('pp-search'), list = $('pd-list'), countEl = $('pd-count'), sortEl = $('pd-sort'), clearEl = $('pd-clear');
    const FACETS = {
      dept: {title: 'Department or area', get: p => p.units, limit: 8, cap: 99, noun: 'departments', hide0: false},
      avail: {title: 'Available for', get: p => p.avail, limit: 99, cap: 99, noun: '', hide0: false},
      tag: {title: 'Topics', get: p => p.tagKeys, limit: 12, cap: 40, noun: 'topics', hide0: true},
    };
    // options: label + global count, ordered
    const labels = {}, tally = {dept: {}, avail: {}, tag: {}};
    for (const p of PEOPLE) {
      for (const u of p.units) tally.dept[u] = (tally.dept[u] || 0) + 1;
      for (const a of p.avail) tally.avail[a] = (tally.avail[a] || 0) + 1;
      p.kw.forEach((k, i) => { const key = p.tagKeys[i]; labels[key] = labels[key] || k; tally.tag[key] = (tally.tag[key] || 0) + 1; });
    }
    const AVAIL_ORDER = ['Media enquiries', 'Collaboration'];
    const opts = {
      dept: Object.keys(tally.dept).sort((a, b) => tally.dept[b] - tally.dept[a] || collator.compare(a, b)),
      avail: Object.keys(tally.avail).sort((a, b) => AVAIL_ORDER.indexOf(a) - AVAIL_ORDER.indexOf(b)),
      tag: Object.keys(tally.tag).sort((a, b) => tally.tag[b] - tally.tag[a] || collator.compare(labels[a], labels[b])),
    };
    const label = (k, o) => k === 'tag' ? labels[o][0].toUpperCase() + labels[o].slice(1) : o;

    $('pd-facets').innerHTML = Object.entries(FACETS).map(([k, F]) => `<div class="pd-group" role="group" aria-labelledby="gh-${k}"><h3 class="pd-gh" id="gh-${k}">${F.title}</h3>
<ul class="pd-opts" id="ol-${k}">${opts[k].map((o, i) => `<li data-o="${i}"><label class="pd-opt"><input type="checkbox" data-f="${k}" value="${esc(o)}"><span class="l">${esc(label(k, o))}</span><span class="n"></span></label></li>`).join('')}</ul>
${F.noun ? `<button type="button" class="pd-link" id="more-${k}" aria-expanded="false" hidden></button>` : ''}${k === 'tag' ? '<p class="pd-hint">Not listed? Search for any topic above.</p>' : ''}</div>`).join('');

    const matchRes = skip => {
      const toks = tokens(S.q), out = [];
      for (const p of PEOPLE) {
        let info = {score: 0, fields: new Set(), bioAt: -1};
        if (toks.length) { info = search(p, toks); if (!info) continue; }
        let ok = true;
        for (const [k, F] of Object.entries(FACETS)) {
          if (k === skip || !S.f[k].size) continue;
          const have = F.get(p); if (![...S.f[k]].some(v => have.includes(v))) { ok = false; break; }
        }
        if (ok) out.push({p, info});
      }
      return out;
    };

    function updateFacets() {
      for (const [k, F] of Object.entries(FACETS)) {
        const c = {};
        for (const {p} of matchRes(k)) for (const o of new Set(F.get(p))) c[o] = (c[o] || 0) + 1;
        if (k === 'tag') { // topics: most common among the people currently shown first
          const ul = $('ol-tag'), act = root.activeElement, rank = li => c[opts.tag[li.dataset.o]] || 0;
          [...ul.children].sort((a, b) => rank(b) - rank(a) || a.dataset.o - b.dataset.o).forEach(li => ul.append(li));
          if (act && act.tagName === 'INPUT') act.focus({preventScroll: true});
        }
        let shown = 0, extra = 0;
        const max = S.more[k] ? F.cap : F.limit;
        for (const li of $('ol-' + k).children) {
          const o = opts[k][li.dataset.o], n = c[o] || 0, cb = li.querySelector('input'), lab = li.firstChild;
          li.querySelector('.n').textContent = n;
          lab.classList.toggle('zero', n === 0 && !cb.checked); cb.disabled = n === 0 && !cb.checked;
          const live = !(F.hide0 && n === 0 && !cb.checked);
          const vis = live && (cb.checked || shown < max);
          if (live && !vis) extra++;
          if (live && !cb.checked) shown++;
          li.hidden = !vis;
        }
        const btn = F.noun && $('more-' + k);
        if (btn) {
          const total = shown + extra, capped = Math.min(total, F.cap);
          btn.hidden = !(S.more[k] || extra > 0);
          btn.textContent = S.more[k] ? 'Show fewer ' + F.noun : `Show ${Math.min(extra, F.cap - F.limit)} more ${F.noun}`;
          btn.setAttribute('aria-expanded', S.more[k]);
        }
      }
    }

    function personHTML({p, info}, toks) {
      const open = S.open.has(p.id);
      const units = p.units.slice(0, 3).join(' · ') + (p.units.length > 3 ? ` +${p.units.length - 3} more` : '');
      const unitLine = [p.role, units].filter(Boolean).join(' · ') || p.area;
      const ext = !p.profile;
      const href = p.profile || p.site;
      const nameInner = `<span id="n-${p.id}">${mark(p.name, toks)}</span>`;
      const sr = ext ? '<span class="sr"> (opens in a new tab)</span>' : '';
      const name = href ? `<a href="${esc(href)}"${ext ? ' target="_blank" rel="noopener noreferrer"' : ''}>${nameInner}${sr}${ext ? ARROW : ''}</a>` : nameInner;
      const av = p.photo ? `<img class="pd-av" src="${esc(p.photo)}" alt="" width="72" height="72" loading="lazy">` : `<div class="pd-av" aria-hidden="true">${esc(p.initials)}</div>`;
      // collapsed bio: the start, or a window around the first match when it falls further in
      let from = 0;
      if (toks.length && info.bioAt > 200) { const i = p.bio.lastIndexOf(' ', info.bioAt - 70); from = i < 0 ? 0 : i + 1; }
      const seg = cut(p.bio.slice(from), 260), trimmed = from > 0 || from + seg.length < p.bio.length;
      const bio = p.bio ? `<p class="pd-bio" id="b-${p.id}">${trimmed ? `<span class="s">${from ? '… ' : ''}${mark(seg, toks)}${from + seg.length < p.bio.length ? '…' : ''}</span><span class="f">${mark(p.bio, toks)}</span>` : mark(p.bio, toks)}</p>` : '';
      const kws = toks.length ? [...p.kw].sort((a, b) => toks.some(t => wordAt(fold(b), t) > -1) - toks.some(t => wordAt(fold(a), t) > -1)) : p.kw;
      const tags = p.kw.length ? `<ul class="pd-tags" aria-label="Topics">${kws.map((k, i) => `<li${i >= 4 ? ' class="x"' : ''}>${mark(k, toks)}</li>`).join('')}</ul>` : '';
      const avail = p.avail.length ? `<p class="pd-avail"><b>Availability:</b> ${p.avail.map(esc).join(' <span aria-hidden="true">•</span> ')}</p>` : '';
      const where = [...info.fields].map(f => f === 'bio' ? p.bioLabel : LABEL[f]);
      const match = toks.length && where.length ? `<p class="pd-match">Matched in: ${where.join(', ')}</p>` : '';
      const lk = [];
      if (p.profile) lk.push(`<a class="prof" href="${esc(p.profile)}">View profile</a>`);
      if (p.email) lk.push(`<a href="mailto:${esc(p.email)}">${esc(p.email)}</a>`);
      const out = (u, t) => `<a href="${esc(u)}" target="_blank" rel="noopener noreferrer">${t}<span class="sr"> for ${esc(p.name)} (opens in a new tab)</span>${ARROW}</a>`;
      if (p.site) lk.push(out(p.site, 'Website'));
      if (p.orcid) lk.push(out(p.orcid, 'ORCID'));
      return `<li class="pd-item"><article class="pd-row${open ? ' open' : ''}" data-id="${esc(p.id)}" aria-labelledby="n-${p.id}">${av}
<div class="pd-id"><h3 class="pd-name">${name}</h3>${unitLine ? `<p class="pd-unit">${mark(unitLine, toks)}</p>` : ''}</div>
<div class="pd-body">${bio}<button type="button" class="pd-link pd-more" hidden aria-expanded="${open}" aria-controls="b-${p.id}"><span class="t">${open ? 'Show less' : 'Show more'}</span><span class="sr"> about ${esc(p.name)}</span></button>${avail}${tags}${match}</div>
${lk.length ? `<ul class="pd-contact" aria-label="Contact ${esc(p.name)}">${lk.map(x => `<li>${x}</li>`).join('')}</ul>` : ''}</article></li>`;
    }

    function fit() {
      for (const row of list.querySelectorAll('.pd-row')) {
        const b = row.querySelector('.pd-more'), bio = row.querySelector('.pd-bio');
        const need = row.classList.contains('open') || (bio && (bio.querySelector('.f') || bio.scrollHeight > bio.clientHeight + 1)) || row.querySelector('.pd-tags li.x');
        b.hidden = !need;
      }
    }

    const active = () => S.q.trim() !== '' || Object.values(S.f).some(s => s.size);
    function update(keepPage) {
      if (keepPage !== true) S.page = 1;
      const toks = tokens(S.q);
      const res = matchRes(null);
      const byName = (a, b) => a.p.sort < b.p.sort ? -1 : a.p.sort > b.p.sort ? 1 : 0;
      const mode = toks.length ? S.sort : 'name';
      res.sort(mode === 'rel' ? (a, b) => b.info.score - a.info.score || byName(a, b) : byName);
      const total = PEOPLE.length;
      const pages = Math.max(1, Math.ceil(res.length / PER)); S.page = Math.min(S.page, pages);
      const a = (S.page - 1) * PER, shown = res.slice(a, a + PER);
      countEl.textContent = pages > 1 ? `Showing ${a + 1}–${a + shown.length} of ${res.length} people` + (res.length < total ? ` (${total} in all)` : '') : `Showing ${res.length} of ${total} people`;
      const applied = Object.keys(FACETS).flatMap(k => [...S.f[k]].map(v => label(k, v)));
      $('pd-applied').textContent = applied.length ? 'Filtered by: ' + applied.join(', ') : '';
      $('pd-applied').hidden = !applied.length;
      $('pd-done').textContent = res.length === 1 ? 'Show 1 person' : `Show ${res.length} people`;
      sortEl.value = mode; sortEl.options[0].disabled = !toks.length;
      clearEl.hidden = !active();
      const n = Object.values(S.f).reduce((a, s) => a + s.size, 0);
      $('pd-ftoggle-t').textContent = n ? `Filters (${n})` : 'Filters';
      let pager = $('pd-pager');
      if (!pager) { pager = document.createElement('nav'); pager.id = 'pd-pager'; pager.className = 'pd-pager'; pager.setAttribute('aria-label', 'Result pages'); list.after(pager); }
      pager.hidden = pages < 2;
      pager.innerHTML = pages < 2 ? '' : `<ul>${S.page > 1 ? `<li><button type="button" data-page="${S.page - 1}">Previous<span class="sr"> page</span></button></li>` : ''}${Array.from({length: pages}, (_, i) => i + 1).map(n => `<li><button type="button" data-page="${n}"${n === S.page ? ' aria-current="page"' : ''}><span class="sr">Page </span>${n}</button></li>`).join('')}${S.page < pages ? `<li><button type="button" data-page="${S.page + 1}">Next<span class="sr"> page</span></button></li>` : ''}</ul>`;
      if (res.length) list.innerHTML = shown.map(r => personHTML(r, toks)).join('');
      else {
        const q = S.q.trim(), narrowed = Object.values(S.f).some(s => s.size);
        list.innerHTML = `<li class="pd-empty"><h3>${q ? `No one matches &#8220;${esc(q)}&#8221;` : 'No one matches these filters'}</h3>
<p>${narrowed ? 'Try removing a filter, or search ' : 'Check the spelling, or try '}a broader word, such as a subject or a department.</p>
<div class="pd-sugg" role="group" aria-label="Searches to try">${['biology', 'music', 'rural', 'education'].map(s => `<button type="button" data-try="${s}">${s}</button>`).join('')}</div>
${active() ? '<button type="button" class="pd-clear" data-clear="1">Clear all filters</button>' : ''}</li>`;
      }
      updateFacets();
      requestAnimationFrame(fit);
    }

    let timer;
    const setQ = (v, now) => { S.q = v; clearTimeout(timer); now ? update() : timer = setTimeout(update, 140); };
    input.addEventListener('input', () => setQ(input.value));
    input.addEventListener('search', () => setQ(input.value, true));
    input.closest('form').addEventListener('submit', () => { setQ(input.value, true); const b = $('pd-bar'); b.scrollIntoView({behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth'}); });
    sortEl.addEventListener('change', () => { S.sort = sortEl.value; update(); });
    $('pd-facets').addEventListener('change', e => {
      const cb = e.target; if (!cb.dataset.f) return;
      cb.checked ? S.f[cb.dataset.f].add(cb.value) : S.f[cb.dataset.f].delete(cb.value); update(); syncUrl();
    });
    // Keep the address in step with the filters, so a reload or a shared link shows the same view.
    function syncUrl() {
      const p = new URLSearchParams();
      if (S.q.trim()) p.set('q', S.q.trim());
      for (const k of Object.keys(FACETS)) for (const v of S.f[k]) p.append(k, v);
      const q = p.toString(), url = location.pathname + (q ? '?' + q : '');
      if (location.pathname + location.search !== url) history.replaceState(null, '', url);
    }
    const clearAll = () => { S.q = ''; input.value = ''; for (const s of Object.values(S.f)) s.clear(); for (const cb of root.querySelectorAll('input[data-f]')) cb.checked = false; update(); syncUrl(); };
    root.addEventListener('click', e => {
      const t = e.composedPath().find(n => n.tagName === 'BUTTON'); if (!t) return;
      if (t === clearEl) { clearAll(); input.focus(); }
      else if (t.dataset.clear) { clearAll(); input.focus(); }
      else if (t.dataset.page) { S.page = +t.dataset.page; update(true); $('pd-bar').scrollIntoView(); countEl.setAttribute('tabindex', '-1'); countEl.focus({preventScroll: true}); }
      else if (t.dataset.try) { input.value = t.dataset.try; setQ(t.dataset.try, true); input.focus(); }
      else if (t.id === 'pd-ftoggle') { const o = $('pd-filters').classList.toggle('open'); t.setAttribute('aria-expanded', o); }
      else if (t.id === 'pd-done') { $('pd-filters').classList.remove('open'); $('pd-ftoggle').setAttribute('aria-expanded', 'false'); $('pd-ftoggle').focus(); $('pd-bar').scrollIntoView(); }
      else if (t.id.startsWith('more-')) { const k = t.id.slice(5); S.more[k] = !S.more[k]; updateFacets(); }
      else if (t.classList.contains('pd-more')) {
        const row = t.closest('.pd-row'), id = row.dataset.id, o = row.classList.toggle('open');
        o ? S.open.add(id) : S.open.delete(id);
        t.setAttribute('aria-expanded', o); t.querySelector('.t').textContent = o ? 'Show less' : 'Show more';
        if (!o) requestAnimationFrame(fit);
      }
    });
    curFit = fit;
    // Bios are measured to decide on "Show more"; measure again once the web fonts have replaced the narrower fallback.
    document.fonts?.ready.then(fit);
    // Filters handed over by a link such as /people/?avail=Collaboration&dept=Biology (unknown values are ignored)
    for (const k of Object.keys(FACETS)) for (const v of params.getAll(k)) if (opts[k].includes(v)) S.f[k].add(v);
    for (const cb of root.querySelectorAll('input[data-f]')) cb.checked = S.f[cb.dataset.f].has(cb.value);
    if (Object.values(S.f).some(s => s.size)) $('pd-filters').classList.remove('open');
    input.value = q0; S.q = q0; update(); if (params.toString()) syncUrl();
  }
  return {init, count};
})();

// The home page search sends people here as /people/?q=<words>. Other pages only use BUPeople.count().
if (document.getElementById('pd-list')) {
  const params = new URLSearchParams(location.search);
  BUPeople.init(document, params.get('q') || '', params);
}
