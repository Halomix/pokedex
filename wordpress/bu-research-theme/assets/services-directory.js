// Search, the kind menu and the field buttons on the Services page. Copied from the <script> in
// site/src/pages/services/index.astro (types removed). Without JavaScript every row shows.
const $ = (s) => document.querySelector(s);
const q = $('#svc-q'), kindSel = $('#svc-kind');
const countEl = $('#svc-count'), clear = $('#svc-clear'), none = $('#svc-none');
const rows = [...document.querySelectorAll('.dir-row')];
const fieldBtns = [...document.querySelectorAll('.field-btn')];
let field = 'all';
$('#svc-tools').hidden = false;

function apply() {
  const words = q.value.trim().toLowerCase().split(/\s+/).filter(Boolean);
  const kind = kindSel.value;
  let shown = 0;
  for (const r of rows) {
    const ok = (kind === 'all' || r.dataset.kind === kind) && (field === 'all' || r.dataset.field === field)
      && words.every(w => r.dataset.text.includes(w));
    r.hidden = !ok;
    if (ok) shown++;
  }
  for (const b of fieldBtns) b.setAttribute('aria-pressed', String(b.dataset.field === field));
  countEl.textContent = `Showing ${shown} of ${rows.length} services`;
  clear.hidden = kind === 'all' && field === 'all' && !words.length;
  none.hidden = shown > 0;
}
function reset() { field = 'all'; kindSel.value = 'all'; q.value = ''; apply(); q.focus(); }

for (const b of fieldBtns) b.addEventListener('click', () => { field = b.dataset.field; apply(); });

// Arrows page through the field tiles when they don't all fit; each hides at its end.
const track = $('.field-row'), prev = $('.field-arrow.prev'), next = $('.field-arrow.next');
const still = matchMedia('(prefers-reduced-motion: reduce)');
const ends = () => {
  prev.hidden = track.scrollLeft < 4;
  next.hidden = track.scrollLeft + track.clientWidth > track.scrollWidth - 4;
};
const page = (dir) => track.scrollBy({ left: dir * track.clientWidth * 0.8, behavior: still.matches ? 'auto' : 'smooth' });
prev.addEventListener('click', () => page(-1));
next.addEventListener('click', () => page(1));
track.addEventListener('scroll', ends, { passive: true });
addEventListener('resize', ends);
ends();
q.addEventListener('input', apply);
kindSel.addEventListener('change', apply);
clear.addEventListener('click', reset);
none.querySelector('[data-clear]').addEventListener('click', reset);
apply();
