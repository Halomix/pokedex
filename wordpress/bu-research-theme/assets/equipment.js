// Search, filters and sort on the Equipment page. Copied from the <script> in
// site/src/pages/equipment/index.astro (types removed). Without JavaScript every row shows.
const $ = (s) => document.querySelector(s);
const q = $('#eq-search'), sort = $('#eq-sort');
const list = $('#eq-list'), countEl = $('#eq-count'), none = $('#eq-none');
const rows = [...list.querySelectorAll('.eq-row')];
const pager = $('#eq-pages');
const sumT = document.querySelector('.f-sum span');
const boxes = [...document.querySelectorAll('.f-opt input')];
const name = (r) => r.querySelector('.eq-name').textContent;

const PER = 20;
let page = 1;
function pageList(p, n) {
  if (n <= 7) return Array.from({ length: n }, (_, i) => i + 1);
  const keep = new Set([1, n, p - 1, p, p + 1]);
  if (p <= 4) [2, 3, 4, 5].forEach(x => keep.add(x));
  if (p >= n - 3) [n - 4, n - 3, n - 2, n - 1].forEach(x => keep.add(x));
  const out = [];
  let last = 0;
  for (const x of [...keep].filter(x => x >= 1 && x <= n).sort((a, b) => a - b)) {
    if (x - last > 1) out.push(0);
    out.push(x);
    last = x;
  }
  return out;
}
function btn(text, to, extra) {
  const b = document.createElement('button');
  b.type = 'button';
  b.textContent = text;
  b.dataset.page = String(to);
  if (extra) for (const [k, v] of Object.entries(extra)) b.setAttribute(k, v);
  return b;
}
function drawPager(pages) {
  pager.hidden = pages < 2;
  pager.textContent = '';
  if (pages < 2) return;
  pager.append(btn('Previous', page - 1, page === 1 ? { class: 'step', disabled: '' } : { class: 'step' }));
  for (const x of pageList(page, pages)) {
    if (!x) { const g = document.createElement('span'); g.className = 'gap'; g.textContent = '\u2026'; g.setAttribute('aria-hidden', 'true'); pager.append(g); continue; }
    pager.append(btn(String(x), x, x === page ? { class: 'num', 'aria-current': 'page', 'aria-label': 'Page ' + x } : { class: 'num', 'aria-label': 'Page ' + x }));
  }
  const of = document.createElement('span');
  of.className = 'of';
  of.textContent = 'Page ' + page + ' of ' + pages;
  pager.append(of, btn('Next', page + 1, page === pages ? { class: 'step', disabled: '' } : { class: 'step' }));
}
// Shows one page of the matching rows, in the current sort order. keep: stay on the same page.
function apply(keep = false) {
  const words = q.value.trim().toLowerCase().split(/\s+/).filter(Boolean);
  const ticked = {};
  for (const b of boxes) if (b.checked) (ticked[b.name] ??= []).push(b.value);
  const matched = [...list.children].filter(r =>
    Object.entries(ticked).every(([k, vals]) => vals.includes(r.dataset[k]))
    && words.every(w => r.dataset.text.includes(w)));
  const n = matched.length, pages = Math.max(1, Math.ceil(n / PER));
  page = keep ? Math.min(page, pages) : 1;
  const from = (page - 1) * PER, to = Math.min(from + PER, n);
  for (const r of rows) r.hidden = true;
  for (const r of matched.slice(from, to)) r.hidden = false;
  countEl.textContent = n <= PER
    ? (n === rows.length ? `Showing ${n} entries` : `Showing ${n} of ${rows.length} entries`)
    : `Showing ${from + 1}\u2013${to} of ${n}${n === rows.length ? ' entries' : ' matching entries'}`;
  none.hidden = n > 0;
  const on = boxes.filter(b => b.checked).length;
  sumT.textContent = on ? `Filters (${on})` : 'Filters';
  drawPager(pages);
}
function order() {
  const by = sort.value;
  const sorted = by === 'file' ? rows : [...rows].sort((a, b) =>
    (by === 'building' ? a.dataset.building.localeCompare(b.dataset.building) : 0) || name(a).localeCompare(name(b)));
  list.append(...sorted);
  apply();
}
function reset() { for (const b of boxes) b.checked = false; q.value = ''; apply(); q.focus(); }

$('#eq-form').addEventListener('submit', e => { e.preventDefault(); apply(); });
q.addEventListener('input', () => apply());
for (const b of boxes) b.addEventListener('change', () => apply());
sort.addEventListener('change', order);
none.querySelector('[data-clear]').addEventListener('click', reset);
pager.addEventListener('click', e => {
  const b = (e.target).closest('button');
  if (!b || b.disabled) return;
  page = Number(b.dataset.page);
  apply(true);
  countEl.scrollIntoView({ block: 'start' });
  countEl.focus({ preventScroll: true });
});
apply();
