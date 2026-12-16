// Search, filters and sort on the Equipment page. Copied from the <script> in
// site/src/pages/equipment/index.astro (types removed). Without JavaScript every row shows.
const $ = (s) => document.querySelector(s);
const q = $('#eq-search'), sort = $('#eq-sort');
const list = $('#eq-list'), countEl = $('#eq-count'), none = $('#eq-none');
const rows = [...list.querySelectorAll('.eq-row')];
const boxes = [...document.querySelectorAll('.f-opt input')];
const name = (r) => r.querySelector('.eq-name').textContent;

function apply() {
  const words = q.value.trim().toLowerCase().split(/\s+/).filter(Boolean);
  const ticked = {};
  for (const b of boxes) if (b.checked) (ticked[b.name] ??= []).push(b.value);
  let shown = 0;
  for (const r of rows) {
    const ok = Object.entries(ticked).every(([k, vals]) => vals.includes(r.dataset[k]))
      && words.every(w => r.dataset.text.includes(w));
    r.hidden = !ok;
    if (ok) shown++;
  }
  countEl.textContent = shown === rows.length ? `Showing ${shown} entries` : `Showing ${shown} of ${rows.length} entries`;
  none.hidden = shown > 0;
}
function order() {
  const by = sort.value;
  const sorted = by === 'file' ? rows : [...rows].sort((a, b) =>
    (by === 'building' ? a.dataset.building.localeCompare(b.dataset.building) : 0) || name(a).localeCompare(name(b)));
  list.append(...sorted);
}
function reset() { for (const b of boxes) b.checked = false; q.value = ''; apply(); q.focus(); }

$('#eq-form').addEventListener('submit', e => { e.preventDefault(); apply(); });
q.addEventListener('input', apply);
for (const b of boxes) b.addEventListener('change', apply);
sort.addEventListener('change', order);
none.querySelector('[data-clear]').addEventListener('click', reset);
