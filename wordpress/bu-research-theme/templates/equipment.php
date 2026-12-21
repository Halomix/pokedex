<?php
/**
 * The equipment list. Ported from site/src/pages/equipment/index.astro.
 * The showcase items are the equipment entries (equipment.csv), in file order. assets/equipment.js
 * runs the search, filters and sort; without JavaScript every row shows.
 */
defined('ABSPATH') || exit;

$items = bur_entries('bur_equipment');
$facility_name = fn($id) => bur_facility($id)['name'] ?? $id;
// "Ask about this" goes to the facility page's email (as its contact block), else its booking or quote form,
// else the Partner page. Entries with no facility page only name a department, so they go to Partner too.
// As in site/src/pages/equipment/index.astro.
$contact = [];
foreach (bur_lab_profiles() as $lab) {
	$t = bur_page_text($lab);
	$record = !empty($t['record']) ? bur_record($t['record']) : null;
	$contact[$lab] = [
		'email' => ($t['contact']['email'] ?? '') ?: ($record['email'] ?? ''),
		'form' => current(array_filter(array_column(bur_services_for($lab), 'quote_url'))),
	];
}
$ask_href = function ($x) use ($contact) {
	$c = $contact[$x['facility']] ?? null;
	if ($c && $c['email']) return esc_url('mailto:' . $c['email'] . '?subject=' . bur_encode_uri_component('Inquiry: ' . $x['name']));
	return esc_url(($c && $c['form']) ? $c['form'] : bur_url('partner'));
};
foreach ($items as &$x) $x['text'] = mb_strtolower(implode(' ', [$x['name'], $x['summary'], $x['make_model'], $x['building'], $x['unit'], $x['kind'],
	$x['facility'] ? $facility_name($x['facility']) : '']));
unset($x);
// Each filter lists the values in the data, most entries first, with its count (as in the Astro page).
$tally = function ($key) use ($items) {
	$n = array_count_values(array_column($items, $key));
	uksort($n, fn($a, $b) => $n[$b] <=> $n[$a] ?: strcmp($a, $b));
	return $n;
};
$groups = ['access' => 'Can I use it?', 'building' => 'Building', 'kind' => 'Kind of equipment'];
$e = fn($s) => esc_html((string) $s);
$a = fn($s) => esc_attr((string) $s);
$legend = 'padding: 0 0 4px; font-size: 19px; font-weight: 600; color: var(--navy)';

$lead = 'Instruments, collections and specialist gear across campus. If it\'s here, you can ask about it.';
set_query_var('bur_title', 'Equipment');
set_query_var('bur_description', $lead);
get_header(null, ['current' => 'Equipment']);
?>
<section class="wrap hero-sec" style="max-width: 1200px; margin: 0 auto; padding: 48px 32px 36px; box-sizing: border-box; display: flex; flex-direction: column; gap: 20px">
<h1 class="h1" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 60px; line-height: 1.02; letter-spacing: -0.005em; color: var(--navy)">Equipment</h1>
<p class="lead" style="margin: 0; font-size: 22px; line-height: 1.4; max-width: 680px"><?= esc_html($lead) ?></p>
<form id="eq-form" role="search" style="display: flex; flex-direction: column; gap: 8px; max-width: 720px; margin-top: 4px; font-family: Figtree, Calibri, sans-serif">
<label for="eq-search" style="font-size: 17px; font-weight: 600; color: var(--navy)">Search equipment</label>
<div class="search-row" style="display: flex; gap: 8px">
<input id="eq-search" type="search" placeholder="Try &quot;spectrometer&quot;, &quot;piano&quot; or &quot;3D&quot;" style="flex: 1 1 auto; min-width: 0; font: 17px Figtree, Calibri, sans-serif; padding: 12px 14px; min-height: 48px; box-sizing: border-box; border: 1px solid #6B6B6B; color: var(--text); background: #FFFFFF">
<button class="btn-solid" type="submit" style="flex: 0 0 auto; background: var(--navy); color: #FFFFFF; border: 0; font: 600 15px Figtree, Calibri, sans-serif; letter-spacing: 0.075em; text-transform: uppercase; padding: 0 28px; min-height: 48px; cursor: pointer">Search</button>
</div>
</form>
</section>

<div class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 16px 32px 64px; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 32px 64px; align-items: flex-start">

<aside class="f-aside" aria-label="Filters" style="flex: 1 1 240px; max-width: 300px; min-width: 0; font-family: Figtree, Calibri, sans-serif">
<details class="filters">
<summary class="f-sum"><span>Filters</span><svg class="f-chev" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#003057" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"></path></svg></summary>
<div class="filters-body" style="display: flex; flex-direction: column; gap: 28px">
<?php foreach ($groups as $key => $title): ?><fieldset style="margin: 0; padding: 0; border: 0; min-width: 0">
<legend style="<?= $legend ?>"><?= $e($title) ?></legend>
<?php foreach ($tally($key) as $x => $n): ?><label class="f-opt"><input type="checkbox" name="<?= $key ?>" value="<?= $a($x) ?>"><span style="flex: 1 1 auto"><?= $e($x) ?></span><span style="color: var(--muted); font-size: 15px"><?= $n ?></span></label>
<?php endforeach; ?>
</fieldset>
<?php endforeach; ?>
</div>
</details>
</aside>

<section aria-label="Results" style="flex: 999 1 560px; min-width: 0; display: flex; flex-direction: column">
<div style="display: flex; flex-wrap: wrap; gap: 8px 24px; align-items: center; justify-content: space-between; padding-bottom: 12px; border-bottom: 2px solid var(--navy); font-family: Figtree, Calibri, sans-serif">
<p id="eq-count" tabindex="-1" role="status" aria-live="polite" aria-atomic="true" style="margin: 0; font-size: 17px">Showing <?= count($items) ?> entries</p>
<label style="display: flex; gap: 10px; align-items: center; font-size: 17px">Sort by <select id="eq-sort" style="font: 17px Figtree, Calibri, sans-serif; padding: 8px 10px; border: 1px solid #6B6B6B; background: #FFFFFF; color: var(--text); min-height: 44px"><option value="file">Most relevant</option><option value="name">Name A to Z</option><option value="building">Building</option></select></label>
</div>
<ul id="eq-list" style="margin: 0; padding: 0; list-style: none">
<?php foreach ($items as $x): $fac = $x['facility'] ? esc_url(bur_url($x['facility'])) : ''; ?>
<li class="eq-row" data-access="<?= $a($x['access']) ?>" data-building="<?= $a($x['building']) ?>" data-kind="<?= $a($x['kind']) ?>" data-text="<?= $a($x['text']) ?>" style="padding: 22px 0; border-bottom: 1px solid var(--grey-2); display: grid; grid-template-columns: minmax(0, 1fr) 168px; gap: 12px 32px; align-items: start">
<div style="min-width: 0; display: flex; flex-direction: column; gap: 4px">
<a class="eq-name" href="<?= $fac ?: '#' ?>" style="font-family: Figtree, Calibri, sans-serif; font-size: 19px; color: var(--navy); text-decoration: none; display: inline-flex; align-items: center; min-height: 44px; align-self: flex-start"><?= $e($x['name']) ?></a>
<span style="font-size: 19px; line-height: 1.45"><?= $e($x['summary']) ?></span>
<?php if ($x['make_model']): ?><span style="font-family: Figtree, Calibri, sans-serif; font-size: 15px; color: var(--muted)"><?= $e($x['make_model']) ?></span><?php endif; ?>
<?php if ($fac): ?><span style="margin-top: 6px; font-family: Figtree, Calibri, sans-serif; font-size: 17px; display: inline-flex; align-items: center; gap: 6px; flex-wrap: wrap"><span>In the</span><a href="<?= $fac ?>" style="display: inline-flex; align-items: center; gap: 4px; min-height: 44px"><?= $e($facility_name($x['facility'])) ?><svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"></path></svg></a></span>
<?php else: ?><span style="margin-top: 6px; font-family: Figtree, Calibri, sans-serif; font-size: 15px; color: var(--muted)"><?= $e($x['building']) ?><span aria-hidden="true" style="display:inline-block;width:1px;height:11px;background:#9AA6B2;margin:0 8px;vertical-align:-1px"></span><?= $e($x['unit']) ?></span>
<?php endif; ?>
</div>
<div class="eq-side" style="display: flex; flex-direction: column; gap: 4px; align-items: flex-end; text-align: right; font-family: Figtree, Calibri, sans-serif">
<span style="font-size: 15px; font-weight: 500; color: var(--text); min-height: 32px; display: inline-flex; align-items: center"><?= $e($x['access']) ?></span>
<a href="<?= $ask_href($x) ?>" aria-label="Ask about <?= esc_attr($x['name']) ?>" style="font-size: 17px; white-space: nowrap; min-height: 44px; display: inline-flex; align-items: center">Ask about this</a>
</div>
</li>
<?php endforeach; ?>
</ul>
<p id="eq-none" hidden style="margin: 24px 0 0; font-family: Figtree, Calibri, sans-serif; font-size: 19px">No equipment matches. <button type="button" class="link-btn" data-clear>Clear search and filters</button>.</p>
<nav id="eq-pages" class="eq-pages" aria-label="Equipment pages" hidden></nav>
<div aria-hidden="true" style="margin-top: 56px"><img src="<?= esc_url(bur_asset('img/wheat-navy.webp')) ?>" alt="" style="display: block; width: 100%; max-width: 720px; height: auto; margin: 0 auto"></div>
</section>
</div>
<?php get_footer(); ?>
