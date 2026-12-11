// People directory: data (from the master list) + page markup + styles. Behaviour lives in people.client.js.
const path = require('path');
const REC = process.env.RECORDS_JS || '/home/user/pokedex/pipeline/records.js';
const HIDE_UNITS = new Set(['Other']);            // directory placeholder, not a real department
const PARTICLES = new Set(['di', 'de', 'van', 'von', 'du', 'la', 'le']);
const list = s => (s || '').split(';').map(x => x.trim()).filter(Boolean);

function loadPeople() {
  const recs = Object.values(require(REC).loadRecords()).filter(r => r.type === 'researcher');
  return recs.map(r => {
    const bare = r.name.replace(/^(Dr|Prof)\.\s+/, '').split(/\s+/);
    let s = bare.length - 1;
    for (let i = 1; i < bare.length - 1; i++) if (PARTICLES.has(bare[i].toLowerCase())) { s = i; break; }
    const seen = new Set(), kw = [];
    for (const k of list(r.keywords)) if (!seen.has(k.toLowerCase())) { seen.add(k.toLowerCase()); kw.push(k); }
    const units = [...new Set([r.department, ...list(r.fields)].filter(u => u && !HIDE_UNITS.has(u)))];
    const frag = (r.page_url.split('#')[1] || '');
    return {
      id: r.id, name: r.name, role: r.role_or_location, units, area: r.research_area, kw,
      bio: r.research_interests || r.short_description, bioLabel: r.research_interests ? 'research interests' : 'bio',
      avail: list(r.available_for), email: r.email, site: r.website, orcid: r.orcid,
      photo: r.photo ? 'img/' + r.photo : '', route: frag,
      sort: bare.slice(s).join(' ').toLowerCase() + ' ' + bare.slice(0, s).join(' ').toLowerCase(),
      initials: (bare[0][0] + bare[s][0]).toUpperCase(),
    };
  });
}

const CSS = `
[hidden]{display:none !important}
.sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}
input{caret-color:#003057}
.pd-main{padding:0 32px 72px}
.pd{display:grid;grid-template-columns:280px minmax(0,1fr);grid-template-areas:"f bar" "f list" "f pg";grid-template-rows:auto 1fr auto;gap:0 56px;align-items:start;font-family:Figtree,Calibri,sans-serif;color:#404040}
.pd-ftoggle{grid-area:tg;display:none;align-items:center;justify-content:space-between;gap:12px;width:100%;min-height:48px;padding:0 16px;background:#FFFFFF;color:#003057;border:2px solid #003057;font:600 14px Figtree,Calibri,sans-serif;letter-spacing:.075em;text-transform:uppercase;cursor:pointer}
.pd-ftoggle:hover{background:#ECECEC}
.pd-ftoggle svg{transition:transform .2s}
.pd-ftoggle[aria-expanded=true] svg{transform:rotate(180deg)}
.pd-filters{grid-area:f}
.pd-h2{margin:0 0 20px;font:300 28px/1.1 Figtree,Calibri,sans-serif;color:#003057}
.pd-group{margin:0 0 28px;border-top:3px solid #003057;padding-top:12px}
.pd-gh{margin:0 0 4px;font:600 17px/1.3 Figtree,Calibri,sans-serif;color:#003057}
.pd-opts{list-style:none;margin:0;padding:0}
.pd-opt{display:flex;align-items:center;gap:12px;min-height:44px;cursor:pointer;font-size:15px;line-height:1.3}
.pd-opt input{flex:0 0 auto;width:20px;height:20px;margin:0;accent-color:#003057;cursor:pointer}
.pd-opt .l{flex:1 1 auto}
.pd-opt .n{flex:0 0 auto;font-size:14px;color:#5C5C5C;font-variant-numeric:tabular-nums}
.pd-opt:hover .l{text-decoration:underline;text-underline-offset:3px}
.pd-opt.zero{color:#6B6B6B;cursor:default}.pd-opt.zero input{cursor:default}.pd-opt.zero:hover .l{text-decoration:none}
.pd-link{display:inline-flex;align-items:center;min-height:44px;padding:0;background:none;border:0;color:#005283;font:600 15px Figtree,Calibri,sans-serif;text-decoration:underline;text-underline-offset:3px;cursor:pointer}
.pd-link:hover{color:#003057}
.pd-hint{margin:0;font-size:14px;line-height:1.4;color:#5C5C5C}
.pd-done{display:none;width:100%;min-height:48px;background:#003057;color:#FFFFFF;border:0;font:600 14px Figtree,Calibri,sans-serif;letter-spacing:.075em;text-transform:uppercase;cursor:pointer}
.pd-done:hover{background:#004577}
.pd-bar{grid-area:bar;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:4px 24px;padding-bottom:10px;border-bottom:1px solid #D0D0D0}
.pd-bar-l{min-width:0}
.pd-applied{margin:2px 0 0;font-size:14px;line-height:1.4;color:#5C5C5C}
.pd-count{margin:0;font-size:16px;font-variant-numeric:tabular-nums}
.pd-bar-r{display:flex;flex-wrap:wrap;align-items:center;gap:4px 20px}
.pd-sort{display:flex;align-items:center;gap:8px;font-size:15px}
.pd-sort select{font:15px Figtree,Calibri,sans-serif;padding:8px 10px;border:1px solid #8A8A8A;background:#FFFFFF;color:#404040;min-height:44px}
.pd-list{grid-area:list;list-style:none;margin:0;padding:0;min-width:0}
.pd-item{border-bottom:1px solid #D0D0D0;padding:28px 0}
.pd-row{display:grid;grid-template-columns:72px minmax(0,1fr) 210px;grid-template-areas:"av id ct" "av body ct";gap:0 24px;align-items:start}
.pd-av{grid-area:av;width:72px;height:72px;border-radius:50%;background:#003057;color:#FFFFFF;display:flex;align-items:center;justify-content:center;font:500 25px/1 Figtree,Calibri,sans-serif;letter-spacing:.04em;object-fit:cover;object-position:50% 18%}
.pd-id{grid-area:id;min-width:0}
.pd-name{margin:0;font:400 25px/1.15 Figtree,Calibri,sans-serif}
.pd-name a{color:#003057;text-decoration:none}
.pd-name a:hover{text-decoration:underline;text-underline-offset:4px;text-decoration-thickness:1.5px}
.pd-unit{margin:4px 0 0;font-size:15px;line-height:1.4}
.pd-body{grid-area:body;min-width:0;display:flex;flex-direction:column;gap:10px;margin-top:10px}
.pd-bio{margin:0;max-width:64ch;font-family:"Crimson Text",Georgia,serif;font-size:18px;line-height:1.45;display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:3;overflow:hidden}
.pd-bio .f{display:none}
.pd-row.open .pd-bio{display:block;overflow:visible}
.pd-row.open .pd-bio .f{display:inline}.pd-row.open .pd-bio .s{display:none}
.pd-more{align-self:flex-start;margin:-6px 0 -6px}
.pd-more[hidden]{display:none}
.pd-avail{margin:0;font-size:14px;line-height:1.4}
.pd-avail b{font-weight:600;color:#003057}
.pd-tags{list-style:none;margin:0;padding:0;display:flex;flex-wrap:wrap;gap:6px}
.pd-tags li{border:1px solid #9AA6B2;background:#FFFFFF;padding:3px 10px;font-size:13px;line-height:1.4}
.pd-row:not(.open) .pd-tags li.x{display:none}
.pd-match{margin:0;font-size:13px;line-height:1.4;color:#5C5C5C}
mark{background:#FBE7B0;color:inherit;padding:0 1px}
.pd-contact{grid-area:ct;list-style:none;margin:0;padding:0;display:flex;flex-direction:column;font-size:15px}
.pd-contact a{display:inline-flex;align-items:center;gap:6px;min-height:44px;overflow-wrap:anywhere;text-decoration:underline;text-underline-offset:3px}
.pd-contact a.prof{font-weight:600}
.pd-contact svg,.pd-name svg{flex:0 0 auto}
.pd-name svg{margin-left:6px;vertical-align:-1px}
.pd-empty{padding:48px 0 24px;max-width:56ch}
.pd-empty h3{margin:0 0 12px;font:300 30px/1.15 Figtree,Calibri,sans-serif;color:#003057}
.pd-empty p{margin:0 0 16px;font-size:18px;line-height:1.45}
.pd-sugg{display:flex;flex-wrap:wrap;gap:8px}
.pd-sugg button,.pd-empty .pd-clear{min-height:44px;padding:0 16px;background:#FFFFFF;color:#003057;border:1.5px solid #003057;font:600 15px Figtree,Calibri,sans-serif;cursor:pointer}
.pd-sugg button:hover,.pd-empty .pd-clear:hover{background:#ECECEC}
.pd-empty .pd-clear{margin-top:16px}
.pd-pager{grid-area:pg;margin-top:32px}
.pd-pager ul{list-style:none;margin:0;padding:0;display:flex;flex-wrap:wrap;gap:8px}
.pd-pager button{min-width:44px;min-height:44px;padding:0 14px;background:#FFFFFF;color:#003057;border:1.5px solid #003057;font:600 15px Figtree,Calibri,sans-serif;cursor:pointer}
.pd-pager button:hover{background:#ECECEC}
.pd-pager button[aria-current="page"]{background:#003057;color:#FFFFFF;cursor:default}
.pd-pager button:focus-visible{outline:3px solid #005283;outline-offset:2px}
@media (prefers-reduced-motion:reduce){.pd-ftoggle svg{transition:none}}
@media (max-width:1180px){
.pd-row{grid-template-columns:72px minmax(0,1fr);grid-template-areas:"av id" "av body" "av ct"}
.pd-contact{flex-direction:row;flex-wrap:wrap;gap:0 24px}
}
@media (max-width:900px){
.pd{grid-template-columns:minmax(0,1fr);grid-template-areas:"tg" "f" "bar" "list" "pg";gap:0}
.pd-ftoggle{display:flex}
.pd-filters{display:none;margin:12px 0 0;padding:20px 20px 20px;background:#ECECEC}
.pd-filters.open{display:block}
.pd-h2{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap;margin:0}
.pd-done{display:block}
.pd-bar{margin-top:20px}
}
@media (max-width:640px){
.pd-main{padding-top:4px !important;padding-bottom:48px !important}
.pd-item{padding:24px 0}
.pd-row{grid-template-columns:56px minmax(0,1fr);grid-template-areas:"av id" "body body" "ct ct";gap:0 16px}
.pd-av{width:56px;height:56px;font-size:20px}
.pd-name{font-size:22px}
.pd-bar-r{width:100%;justify-content:space-between}
.pd-contact{gap:0 20px}
}
`;

function page(frame) {
  const people = loadPeople();
  const arrow = '<svg width="12" height="12" viewBox="0 0 12 12" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 2h6v6M10 2 3 9"/></svg>';
  const html = frame(`
<div class="bu-braid" aria-hidden="true"></div>
<section class="wrap hero-sec" style="max-width:1200px;margin:0 auto;padding:48px 32px 32px;display:flex;flex-wrap:wrap;gap:24px 64px;align-items:flex-end;justify-content:space-between">
<div style="flex:1 1 520px;min-width:0;display:flex;flex-direction:column;gap:14px">
<h1 class="h1" style="margin:0;font-family:Figtree,Calibri,sans-serif;font-weight:300;font-size:60px;line-height:1.02;letter-spacing:-0.005em;color:#003057">People</h1>
<p class="lead" style="margin:0;font-size:24px;line-height:1.4;max-width:680px">Brandon University researchers you can contact about their work.</p>
</div>
<form role="search" data-live="1" style="flex:1 1 360px;min-width:0;display:flex;flex-direction:column;gap:8px;font-family:Figtree,Calibri,sans-serif">
<label for="pp-search" style="font-size:14px;font-weight:600;color:#003057">Search people</label>
<div class="search-row" style="display:flex;gap:8px">
<input id="pp-search" type="search" autocomplete="off" enterkeyhint="search" placeholder="Try a name or a topic, like &quot;cancer&quot;" style="flex:1 1 auto;min-width:0;font:16px Figtree,Calibri,sans-serif;padding:12px 14px;border:1px solid #8A8A8A;color:#404040;background:#FFFFFF">
<button type="submit" style="flex:0 0 auto;background:#003057;color:#FFFFFF;border:0;font:600 14px Figtree,Calibri,sans-serif;letter-spacing:0.075em;text-transform:uppercase;padding:0 20px;min-height:48px;cursor:pointer">Search</button>
</div>
</form>
</section>
<main class="wrap pd-main" style="max-width:1200px;margin:0 auto">
<div class="pd" data-live="1">
<button type="button" class="pd-ftoggle" id="pd-ftoggle" aria-expanded="false" aria-controls="pd-filters"><span id="pd-ftoggle-t">Filters</span><svg width="14" height="14" viewBox="0 0 14 14" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 5l5 5 5-5"/></svg></button>
<div class="pd-filters" id="pd-filters"><h2 class="pd-h2">Filters</h2><div id="pd-facets"></div><button type="button" class="pd-done" id="pd-done">Show people</button></div>
<div class="pd-bar" id="pd-bar">
<div class="pd-bar-l"><p class="pd-count" id="pd-count" role="status" aria-live="polite" aria-atomic="true"></p><p class="pd-applied" id="pd-applied" hidden></p></div>
<div class="pd-bar-r"><button type="button" class="pd-link" id="pd-clear" hidden>Clear all filters</button>
<label class="pd-sort">Sort by <select id="pd-sort"><option value="rel">Relevance</option><option value="name">Name A&#8211;Z</option></select></label></div>
</div>
<h2 class="sr">Results</h2>
<ul class="pd-list" id="pd-list"></ul>
</div>
</main>`);
  return { css: CSS, html, people, arrow };
}
module.exports = { page, CSS, loadPeople };
