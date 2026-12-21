<?php
/**
 * The services directory. Ported from site/src/pages/services/index.astro.
 * One short row per service entry (services.csv), each linking to its own page (templates/service.php).
 * Search, the kind menu and the field buttons filter it in the browser (assets/services-directory.js);
 * without JavaScript every row shows. Layout only.
 */
defined('ABSPATH') || exit;

$equipment = array_column(bur_entries('bur_equipment'), 'name', 'id');
$rows = [];
foreach (bur_entries('bur_service') as $s) {
	$lab = bur_facility($s['facility']);
	$c = bur_record($s['contact']);
	if (!$lab || !$c) throw new RuntimeException("Service \"{$s['id']}\": its facility or contact is not published.");
	$field = bur_field_of($lab['department']);
	$person = $c['type'] === 'researcher' ? $c['name'] : '';
	$text = mb_strtolower(implode(' ', [$s['name'], $s['summary'], $s['steps'], $s['who'], BUR_SERVICE_KINDS[$s['kind']], $lab['name'], $field, $person,
		...array_map(fn($id) => $equipment[$id] ?? $id, bur_list($s['equipment']))]));
	$rows[] = $s + ['lab' => $lab['short_name'] ?: $lab['name'], 'field' => $field, 'person' => $person, 'text' => $text];
}
$kinds = array_values(array_filter(array_keys(BUR_SERVICE_KINDS), fn($k) => in_array($k, array_column($rows, 'kind'), true)));
$fields = array_values(array_unique(array_column($rows, 'field')));
// The field tiles: a photo, or the field's tone when it has none (FIELD_LOOK in site/src/lib/services.ts).
$look = ['Earth and minerals' => ['#5B4A3A', 'field-earth.jpg'], 'Life sciences' => ['#2F5D50', 'majumder-lab.jpg'],
	'Environment' => ['#3F5F2A', 'field-environment.jpg'], 'Space' => ['#1B2A4A', 'field-space.jpg'], 'Arts and media' => ['#003057', 'suite-live-music.jpg']];
$e = fn($s) => esc_html((string) $s);
$a = fn($s) => esc_attr((string) $s);

$lead = 'Hire a Brandon University lab to analyse your samples, start a research partnership, or book a space. For companies, community groups, schools and other universities.';
set_query_var('bur_title', 'Services');
set_query_var('bur_description', $lead);
get_header(null, ['current' => 'Services']);
?>
<section class="wrap hero-sec" style="max-width: 1200px; margin: 0 auto; padding: 48px 32px 8px; box-sizing: border-box; display: flex; flex-direction: column; gap: 12px">
<h1 class="h1" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 60px; line-height: 1.02; letter-spacing: -0.005em; color: var(--navy)">Services</h1>
<p class="lead" style="margin: 0; font-size: 22px; line-height: 1.4; max-width: 760px"><?= esc_html($lead) ?></p>
<p style="margin: 0; font: 15px/1.45 Figtree, Calibri, sans-serif; color: var(--muted)">Drafted from each lab's public pages. Labs are still confirming prices and details.</p>
</section>

<section id="find" class="wrap" aria-label="Find a service" data-live="1" style="max-width: 1200px; margin: 0 auto; padding: 28px 32px 0; box-sizing: border-box; font-family: Figtree, Calibri, sans-serif">
<div id="svc-tools" hidden style="display: flex; flex-direction: column; gap: 12px">
<form role="search" onsubmit="return false" class="tools">
<label for="svc-q" class="sr">Search services</label>
<input id="svc-q" type="search" autocomplete="off" enterkeyhint="search" placeholder="Search, e.g. XRD, soil, concert" class="tools-q">
<label for="svc-kind" class="sr">Kind of service</label>
<select id="svc-kind" class="tools-kind">
<option value="all">All kinds of service</option>
<?php foreach ($kinds as $k): ?><option value="<?= $a($k) ?>"><?= $e(BUR_SERVICE_KINDS[$k]) ?></option><?php endforeach; ?>
</select>
</form>
<div class="field-wrap" style="margin-top: 12px">
<button type="button" class="field-arrow prev" aria-label="Show previous fields" hidden><svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true"><path d="M12.5 4 6.5 10l6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
<div role="group" aria-label="Field of work" class="field-row">
<button type="button" class="field-btn" data-field="all" aria-pressed="true" style="background: var(--navy)"><img src="<?= esc_url(bur_photo('field-all.jpg')) ?>" alt="" loading="lazy"><span class="field-name">All fields</span></button>
<?php foreach ($fields as $f): [$tone, $photo] = $look[$f] ?? ['#404040', null]; ?>
<button type="button" class="field-btn" data-field="<?= $a($f) ?>" aria-pressed="false" style="background: <?= $tone ?>">
<?php if ($photo): ?><img src="<?= esc_url(bur_photo($photo)) ?>" alt="" loading="lazy"><?php endif; ?>
<span class="field-name"><?= $e($f) ?></span>
</button>
<?php endforeach; ?>
</div>
<button type="button" class="field-arrow next" aria-label="Show more fields" hidden><svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true"><path d="M7.5 4l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
</div>
<div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0 24px; min-height: 44px; font-size: 17px">
<p id="svc-count" role="status" aria-live="polite" aria-atomic="true" style="margin: 0; color: var(--text)"></p>
<button type="button" id="svc-clear" class="link-btn" hidden>Clear</button>
</div>
</div>
</section>

<div class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 8px 32px 72px; box-sizing: border-box">
<ul class="dir" aria-label="Services">
<?php foreach ($rows as $r): ?>
<li class="dir-row" data-kind="<?= $a($r['kind']) ?>" data-field="<?= $a($r['field']) ?>" data-text="<?= $a($r['text']) ?>">
<div style="display: flex; flex-direction: column; gap: 4px; min-width: 0">
<h2 style="margin: 0; font: 500 19px/1.3 Figtree, Calibri, sans-serif"><a href="<?= esc_url(bur_url('services', $r['id'] . '/')) ?>" class="dir-link"><?= $e($r['name']) ?></a></h2>
<p style="margin: 0; font-size: 19px; line-height: 1.4; max-width: 70ch"><?= $e($r['summary']) ?></p>
<p class="dir-meta"><?= $e($r['lab']) ?><?= $r['person'] ? ' · ' . $e($r['person']) : '' ?><?= $r['rate_text'] ? ' · Published rates' : '' ?></p>
</div>
<p class="kind-tag"><svg class="mark mark-<?= $r['kind'][0] ?>" width="12" height="12" viewBox="0 0 12 12" aria-hidden="true"><rect x="1" y="1" width="10" height="10" /><circle cx="6" cy="6" r="5" /></svg><?= $e(BUR_SERVICE_KINDS[$r['kind']]) ?></p>
</li>
<?php endforeach; ?>
</ul>
<p id="svc-none" hidden data-live="1" style="margin: 24px 0 0; font-family: Figtree, Calibri, sans-serif; font-size: 19px">No services match. <button type="button" class="link-btn" data-clear>Clear search and filters</button>.</p>
</div>
<?php get_footer(); ?>
