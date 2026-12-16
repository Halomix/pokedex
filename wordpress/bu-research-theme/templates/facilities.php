<?php
/**
 * The facilities list. Ported from site/src/pages/facilities/index.astro.
 * Everything listed comes from the facility entries (facilities.csv), in file order. Layout only.
 */
defined('ABSPATH') || exit;

$all = bur_entries('bur_facility');
$profiles = array_filter($all, fn($f) => $f['kind'] === 'profile');
$centres = array_filter($all, fn($f) => $f['kind'] === 'centre');
// "More labs and spaces": two columns of building groups, each a list of labs.
$columns = [];
foreach (['1', '2'] as $col) {
	$groups = [];
	foreach ($all as $f) if ($f['kind'] === 'short' && $f['column'] === $col) $groups[$f['group']][] = $f;
	$columns[] = $groups;
}
$e = fn($s) => esc_html((string) $s);
$a = fn($s) => esc_attr((string) $s);
$link = fn($f) => $f['page'] ? esc_url(bur_url($f['page'])) : '#';

$lead = 'Labs, studios and spaces at Brandon University where you can get research done, book time or visit.';
set_query_var('bur_title', 'Facilities');
set_query_var('bur_description', $lead);
get_header(null, ['current' => 'Facilities']);
?>
<section class="wrap hero-sec" style="max-width: 1200px; margin: 0 auto; padding: 48px 32px 36px; box-sizing: border-box; display: flex; flex-direction: column; gap: 20px">
<h1 class="h1" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 60px; line-height: 1.02; letter-spacing: -0.005em; color: #003057">Facilities</h1>
<p class="lead" style="margin: 0; font-size: 24px; line-height: 1.4; max-width: 680px"><?= esc_html($lead) ?></p>
<form role="search" style="display: flex; flex-direction: column; gap: 8px; max-width: 720px; margin-top: 4px; font-family: Figtree, Calibri, sans-serif">
<label for="fac-search" style="font-size: 16px; font-weight: 600; color: #003057">Search facilities</label>
<div class="search-row" style="display: flex; gap: 8px">
<input id="fac-search" type="search" placeholder="Try &quot;microscope&quot; or &quot;recording&quot;" style="flex: 1 1 auto; min-width: 0; font: 16px Figtree, Calibri, sans-serif; padding: 12px 14px; min-height: 48px; box-sizing: border-box; border: 1px solid #6B6B6B; color: #404040; background: #FFFFFF">
<button class="btn-solid" type="submit" style="flex: 0 0 auto; background: #003057; color: #FFFFFF; border: 0; font: 600 15px Figtree, Calibri, sans-serif; letter-spacing: 0.075em; text-transform: uppercase; padding: 0 28px; min-height: 48px; cursor: pointer">Search</button>
</div>
</form>
</section>

<div class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 24px 32px 72px; box-sizing: border-box; display: flex; flex-direction: column; gap: 88px">

<section aria-labelledby="t1" style="display: flex; flex-direction: column; gap: 32px">
<div style="display: flex; flex-direction: column; gap: 8px">
<h2 class="h2" id="t1" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.2; letter-spacing: -0.005em; color: #003057">Research facilities</h2>
<p style="margin: 0; font-size: 20px; line-height: 1.4">Full profiles with services, people and how to get access.</p>
</div>
<div class="fac-grid">
<?php foreach ($profiles as $f): $wide = (bool) $f['wide']; ?>
<a class="<?= $wide ? 'fac wide' : 'fac' ?>" href="<?= $link($f) ?>" style="display: flex; flex-direction: column; gap: 14px; text-decoration: none; color: #404040; min-width: 0">
<?php if ($f['photo']): ?><img class="ph" src="<?= esc_url(bur_photo($f['photo'])) ?>" alt="<?= $a($f['photo_alt']) ?>" style="display: block; width: 100%; object-fit: cover; background: #11426E">
<?php else: ?><div class="ph" data-picture-slot="" aria-hidden="true" style="width: 100%; background: #003057; position: relative; overflow: hidden"><img src="<?= esc_url(bur_asset('img/chevron.png')) ?>" alt="" style="position: absolute; left: 0; bottom: 0; height: 40%; width: auto"></div>
<?php endif; ?>
<span class="fac-t" style="font-family: Figtree, Calibri, sans-serif; font-weight: 400; font-size: <?= $wide ? 'clamp(26px, 3vw, 34px)' : 'clamp(23px, 2.4vw, 26px)' ?>; line-height: 1.3; color: #003057; margin-top: 2px"><?= $e($f['name']) ?></span>
<span style="font-size: 19px; line-height: 1.4; max-width: <?= $wide ? 52 : 36 ?>ch"><?= $e($f['summary']) ?></span>
<span style="font-family: Figtree, Calibri, sans-serif; font-size: 15px; line-height: 1.4; color: #595959"><span style="font-weight: 600; color: #404040"><?= $e($f['department']) ?></span></span>
</a>
<?php endforeach; ?>
</div>
</section>

<section aria-labelledby="t2" style="display: flex; flex-direction: column; gap: 32px">
<div style="display: flex; flex-direction: column; gap: 8px">
<h2 class="h2" id="t2" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.2; letter-spacing: -0.005em; color: #003057">More labs and spaces</h2>
<p style="margin: 0; font-size: 20px; line-height: 1.4">Short pages with what is there and who to ask.</p>
</div>
<div class="t2-cols" style="font-family: Figtree, Calibri, sans-serif">
<?php foreach ($columns as $groups): ?>
<div class="t2-col">
<?php foreach ($groups as $group => $list): ?>
<div>
<h3 style="margin: 0 0 8px; font-size: 22px; line-height: 1.2; font-weight: 600; color: #003057"><?= $e($group) ?></h3>
<ul style="margin: 0; padding: 0; list-style: none; border-top: 1px solid #C8C8C8">
<?php foreach ($list as $f): ?><li style="border-bottom: 1px solid #E3E3E3"><a class="t2-link" href="<?= $link($f) ?>"><span><?= $e($f['name']) ?></span><svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#005283" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex: 0 0 auto"><path d="M9 6l6 6-6 6"></path></svg></a></li>
<?php endforeach; ?>
</ul>
</div>
<?php endforeach; ?>
</div>
<?php endforeach; ?>
</div>
</section>

<section aria-labelledby="rc" style="display: flex; flex-direction: column; gap: 32px">
<div style="display: flex; flex-direction: column; gap: 8px">
<h2 class="h2" id="rc" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.2; letter-spacing: -0.005em; color: #003057">Research centres</h2>
</div>
<ul style="margin: 0; padding: 0; list-style: none; border-top: 1px solid #C8C8C8; font-family: Figtree, Calibri, sans-serif">
<?php foreach ($centres as $c): ?><li class="rc-row"><span style="font-weight: 600; color: #003057"><?= $e($c['name']) ?></span><span><?= $e($c['summary']) ?></span><a href="<?= esc_url($c['website']) ?>" target="_blank" rel="noopener" aria-label="<?= $a("Visit the centre's site: " . ($c['short_name'] ?: $c['name']) . ' (opens in a new tab)') ?>">Visit the centre's site ↗</a></li>
<?php endforeach; ?>
</ul>
</section>
</div>

<section class="on-gold" style="background: #EAAA00; color: #003057">
<div class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 48px 32px; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 20px 56px; align-items: center; justify-content: space-between">
<div style="flex: 1 1 480px; min-width: 0; display: flex; flex-direction: column; gap: 8px">
<h2 style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 500; font-size: clamp(28px, 3.4vw, 34px); line-height: 1.15; letter-spacing: -0.005em">Looking for one instrument?</h2>
<p style="margin: 0; font-size: 20px; line-height: 1.45">Search 376 pieces of equipment across campus, from electron microscopes to a Steinway concert grand.</p>
</div>
<a class="band-btn btn-solid" href="<?= esc_url(bur_url('equipment')) ?>" style="flex: 0 0 auto; background: #003057; color: #FFFFFF; text-decoration: none; font-family: Figtree, Calibri, sans-serif; font-weight: 600; font-size: 15px; letter-spacing: 0.075em; text-transform: uppercase; padding: 14px 28px; min-height: 48px; box-sizing: border-box; display: inline-flex; align-items: center">Search equipment</a>
</div>
</section>

<div class="wrap" aria-hidden="true" style="max-width: 1200px; margin: 0 auto; padding: 48px 32px 56px; box-sizing: border-box"><img src="<?= esc_url(bur_asset('img/wheat-navy.webp')) ?>" alt="" style="display: block; width: 100%; max-width: 720px; height: auto; margin: 0 auto"></div>
<?php get_footer(); ?>
