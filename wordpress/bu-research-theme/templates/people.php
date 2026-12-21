<?php
/**
 * People directory: every researcher record. Ported from site/src/pages/people/index.astro.
 * The list, search and filters are drawn by assets/people-directory.js from the data printed below.
 */
defined('ABSPATH') || exit;

// JSON_HEX_TAG: a "</script>" in someone's text can't end the script element early.
$json = wp_json_encode(bur_directory(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
$lead = 'Brandon University researchers you can contact about their work.';
set_query_var('bur_title', 'People');
set_query_var('bur_description', $lead);
get_header(null, ['current' => 'People']);
?>
<section class="wrap hero-sec" style="max-width:1200px;margin:0 auto;padding:48px 32px 32px;display:flex;flex-wrap:wrap;gap:24px 64px;align-items:flex-end;justify-content:space-between">
<div style="flex:1 1 520px;min-width:0;display:flex;flex-direction:column;gap:14px">
<h1 class="h1" style="margin:0;font-family:Figtree,Calibri,sans-serif;font-weight:300;font-size:60px;line-height:1.02;letter-spacing:-0.005em;color:var(--navy)">People</h1>
<p class="lead" style="margin:0;font-size:22px;line-height:1.4;max-width:680px"><?= esc_html($lead) ?></p>
</div>
<form role="search" data-live="1" onsubmit="return false" style="flex:1 1 360px;min-width:0;display:flex;flex-direction:column;gap:8px;font-family:Figtree,Calibri,sans-serif">
<label for="pp-search" style="font-size:15px;font-weight:600;color:var(--navy)">Search people</label>
<div class="search-row" style="display:flex;gap:8px">
<input id="pp-search" type="search" autocomplete="off" enterkeyhint="search" placeholder='Try a name or a topic, like "cancer"' style="flex:1 1 auto;min-width:0;font:17px Figtree,Calibri,sans-serif;padding:12px 14px;border:1px solid #8A8A8A;color:var(--text);background:#FFFFFF">
<button type="submit" style="flex:0 0 auto;background:var(--navy);color:#FFFFFF;border:0;font:600 15px Figtree,Calibri,sans-serif;letter-spacing:0.075em;text-transform:uppercase;padding:0 20px;min-height:48px;cursor:pointer">Search</button>
</div>
</form>
</section>
<div class="wrap pd-main" style="max-width:1200px;margin:0 auto">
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
</div>
<script type="application/json" id="people-data"><?= $json ?></script>
<?php get_footer();
