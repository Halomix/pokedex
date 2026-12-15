<?php
/**
 * The equipment list. Ported from site/src/pages/equipment/index.astro.
 * The showcase items are the equipment entries (equipment.csv), in file order. Layout only.
 */
defined('ABSPATH') || exit;

$items = bur_entries('bur_equipment');
$facility_name = fn($id) => bur_facility($id)['name'] ?? $id;
// The filter counts and "of 376" are from the full inventory triage (PLAN.md §1), not from the equipment
// entries. They stay as written until the triaged list is imported (as in the Astro page).
$access = ['Paid service', 'Collaboration', 'Bookable', 'Teaching use only', 'On display'];
$buildings = ['Brodie Building' => 251, 'Queen Elizabeth II Music Building' => 71, 'Library Building' => 18, 'Health Studies Building' => 10,
	'Healthy Living Centre' => 10, 'Clark Hall' => 8, 'Geology Core Facility' => 3, 'Education Building' => 2, 'McMaster Hall' => 2, 'McKenzie Building' => 1];
$kinds = ['Imaging and microscopy' => 80, 'Music and performance' => 69, 'Life sciences' => 49, 'Earth and field' => 46,
	'Analytical chemistry' => 43, 'Physics and astronomy' => 26];
$e = fn($s) => esc_html((string) $s);
$legend = 'padding: 0 0 4px; font-size: 18px; font-weight: 600; color: #003057';
$counted = fn($label, $n) => '<label class="f-opt"><input type="checkbox"><span style="flex: 1 1 auto">' . esc_html($label) . '</span><span style="color: #5C5C5C; font-size: 15px">' . $n . "</span></label>\n";

set_query_var('bur_title', 'Equipment');
get_header(null, ['current' => 'Equipment']);
?>
<section class="wrap hero-sec" style="max-width: 1200px; margin: 0 auto; padding: 48px 32px 36px; box-sizing: border-box; display: flex; flex-direction: column; gap: 20px">
<h1 class="h1" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 60px; line-height: 1.02; letter-spacing: -0.005em; color: #003057">Equipment</h1>
<p class="lead" style="margin: 0; font-size: 24px; line-height: 1.4; max-width: 680px">Instruments, collections and specialist gear across campus. If it's here, you can ask about it.</p>
<form role="search" style="display: flex; flex-direction: column; gap: 8px; max-width: 720px; margin-top: 4px; font-family: Figtree, Calibri, sans-serif">
<label for="eq-search" style="font-size: 16px; font-weight: 600; color: #003057">Search equipment</label>
<div class="search-row" style="display: flex; gap: 8px">
<input id="eq-search" type="search" placeholder="Try &quot;spectrometer&quot;, &quot;piano&quot; or &quot;3D&quot;" style="flex: 1 1 auto; min-width: 0; font: 16px Figtree, Calibri, sans-serif; padding: 12px 14px; min-height: 48px; box-sizing: border-box; border: 1px solid #6B6B6B; color: #404040; background: #FFFFFF">
<button class="btn-solid" type="submit" style="flex: 0 0 auto; background: #003057; color: #FFFFFF; border: 0; font: 600 15px Figtree, Calibri, sans-serif; letter-spacing: 0.075em; text-transform: uppercase; padding: 0 28px; min-height: 48px; cursor: pointer">Search</button>
</div>
</form>
</section>

<div class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 16px 32px 64px; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 32px 64px; align-items: flex-start">

<aside class="f-aside" aria-label="Filters" style="flex: 1 1 240px; max-width: 300px; min-width: 0; font-family: Figtree, Calibri, sans-serif">
<details class="filters">
<summary class="f-sum"><span>Filters</span><svg class="f-chev" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#003057" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"></path></svg></summary>
<div class="filters-body" style="display: flex; flex-direction: column; gap: 28px">
<fieldset style="margin: 0; padding: 0; border: 0; min-width: 0">
<legend style="<?= $legend ?>">Can I use it?</legend>
<?php foreach ($access as $x): ?><label class="f-opt"><input type="checkbox"><span><?= $e($x) ?></span></label>
<?php endforeach; ?>
</fieldset>
<fieldset style="margin: 0; padding: 0; border: 0; min-width: 0">
<legend style="<?= $legend ?>">Building</legend>
<?php foreach ($buildings as $x => $n) echo $counted($x, $n); ?>
</fieldset>
<fieldset style="margin: 0; padding: 0; border: 0; min-width: 0">
<legend style="<?= $legend ?>">Kind of equipment</legend>
<?php foreach ($kinds as $x => $n) echo $counted($x, $n); ?>
<a href="#" style="display: inline-flex; align-items: center; min-height: 44px; font-size: 16px">Show all 12 kinds</a>
</fieldset>
</div>
</details>
</aside>

<section aria-label="Results" style="flex: 999 1 560px; min-width: 0; display: flex; flex-direction: column">
<div style="display: flex; flex-wrap: wrap; gap: 8px 24px; align-items: center; justify-content: space-between; padding-bottom: 12px; border-bottom: 2px solid #003057; font-family: Figtree, Calibri, sans-serif">
<p style="margin: 0; font-size: 17px">Showing <?= count($items) ?> of 376 items</p>
<label style="display: flex; gap: 10px; align-items: center; font-size: 16px">Sort by <select style="font: 16px Figtree, Calibri, sans-serif; padding: 8px 10px; border: 1px solid #6B6B6B; background: #FFFFFF; color: #404040; min-height: 44px"><option>Most relevant</option><option>Name A to Z</option><option>Building</option></select></label>
</div>
<ul style="margin: 0; padding: 0; list-style: none">
<?php foreach ($items as $x): $fac = $x['facility'] ? esc_url(bur_url($x['facility'])) : ''; ?>
<li class="eq-row" style="padding: 22px 0; border-bottom: 1px solid #D4D4D4; display: grid; grid-template-columns: minmax(0, 1fr) 168px; gap: 12px 32px; align-items: start">
<div style="min-width: 0; display: flex; flex-direction: column; gap: 4px">
<a class="eq-name" href="<?= $fac ?: '#' ?>" style="font-family: Figtree, Calibri, sans-serif; font-size: 20px; color: #003057; text-decoration: none; display: inline-flex; align-items: center; min-height: 44px; align-self: flex-start"><?= $e($x['name']) ?></a>
<span style="font-size: 18px; line-height: 1.45"><?= $e($x['summary']) ?></span>
<?php if ($x['make_model']): ?><span style="font-family: Figtree, Calibri, sans-serif; font-size: 15px; color: #5C5C5C"><?= $e($x['make_model']) ?></span><?php endif; ?>
<?php if ($fac): ?><span style="margin-top: 6px; font-family: Figtree, Calibri, sans-serif; font-size: 16px; display: inline-flex; align-items: center; gap: 6px; flex-wrap: wrap"><span>In the</span><a href="<?= $fac ?>" style="display: inline-flex; align-items: center; gap: 4px; min-height: 44px"><?= $e($facility_name($x['facility'])) ?><svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"></path></svg></a></span>
<?php else: ?><span style="margin-top: 6px; font-family: Figtree, Calibri, sans-serif; font-size: 15px; color: #5C5C5C"><?= $e($x['building']) ?><span aria-hidden="true" style="display:inline-block;width:1px;height:11px;background:#9AA6B2;margin:0 8px;vertical-align:-1px"></span><?= $e($x['unit']) ?></span>
<?php endif; ?>
</div>
<div class="eq-side" style="display: flex; flex-direction: column; gap: 4px; align-items: flex-end; text-align: right; font-family: Figtree, Calibri, sans-serif">
<span style="font-size: 15px; font-weight: 500; color: #404040; min-height: 32px; display: inline-flex; align-items: center"><?= $e($x['access']) ?></span>
<a href="#" style="font-size: 16px; white-space: nowrap; min-height: 44px; display: inline-flex; align-items: center">Ask about this</a>
</div>
</li>
<?php endforeach; ?>
</ul>
<a class="btn-ghost" href="#" style="align-self: center; margin-top: 32px; border: 1px solid #003057; color: #003057; text-decoration: none; font-family: Figtree, Calibri, sans-serif; font-weight: 600; font-size: 15px; letter-spacing: 0.075em; text-transform: uppercase; padding: 14px 28px; min-height: 48px; box-sizing: border-box; display: inline-flex; align-items: center">Show more</a>
<div aria-hidden="true" style="margin-top: 56px"><img src="<?= esc_url(bur_asset('img/wheat-navy.webp')) ?>" alt="" style="display: block; width: 100%; max-width: 720px; height: auto; margin: 0 auto"></div>
</section>
</div>
<?php get_footer(); ?>
