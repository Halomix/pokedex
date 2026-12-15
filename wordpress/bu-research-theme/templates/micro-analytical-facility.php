<?php
/**
 * The Micro-Analytical Facility's page. Ported from site/src/pages/facilities/micro-analytical-facility.astro.
 * The words come from its "Page text" entry (content/pages/micro-analytical-facility.yaml); its name, intro
 * line and email from research record "maf" (records.csv); its services from services.csv. Layout only.
 */
defined('ABSPATH') || exit;

$t = get_query_var('bur_text');
$r = bur_record('maf');
if (!$r) throw new RuntimeException('No published research record "maf".');
$offered = bur_services_for('micro-analytical-facility');
$paid = array_filter($offered, fn($x) => $x['kind'] === 'Paid service');
$collab = array_filter($offered, fn($x) => $x['kind'] === 'Collaboration');
$e = fn($s) => esc_html((string) $s);
[$top] = $t['breadcrumb'];
$mid = array_slice($t['breadcrumb'], 1, -1);
$here = end($t['breadcrumb']);
$h2 = 'margin: 0 0 16px; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.15; color: #003057; letter-spacing: -0.005em';
$h2_0 = 'margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.1; color: #003057; letter-spacing: -0.005em';
$h3 = 'margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 500; font-size: 22px; color: #003057; padding-bottom: 10px; border-bottom: 3px solid #EAAA00; display: inline-block; max-width: 100%';
$service = fn($x) => '<li style="min-width: 0"><p style="margin: 0 0 4px; font-family: Figtree, Calibri, sans-serif; font-size: 18px; font-weight: 500; line-height: 1.3; color: #003057"><a href="'
	. esc_url(bur_url('services', $x['id'] . '/')) . '" style="color: inherit">' . esc_html($x['name']) . '</a></p><p style="margin: 0; font-size: 18px; line-height: 1.45">' . esc_html($x['summary']) . '</p></li>';
$eq_url = esc_url(bur_url('equipment'));

set_query_var('bur_title', $r['name']);
get_header(null, ['current' => 'Facilities']);
?>
<nav aria-label="Breadcrumb" class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 12px 32px; box-sizing: border-box; font-family: Figtree, Calibri, sans-serif; font-size: 14px; color: #404040"><a href="<?= esc_url(bur_url('facilities')) ?>"><?= $e($top) ?></a> / <?php foreach ($mid as $c): ?><a href="#"><?= $e($c) ?></a> / <?php endforeach; ?><?= $e($here) ?></nav>
<section class="on-navy" style="background: #003057; color: #FFFFFF">
<div class="wrap hero-pad hero-wrap" style="max-width: 1200px; margin: 0 auto; padding: 56px 32px; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 48px; align-items: center">
<div style="flex: 1 1 460px; min-width: 0; display: flex; flex-direction: column; gap: 20px">
<h1 class="h1" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 60px; line-height: 1.02; letter-spacing: -0.005em"><?= $e($r['name']) ?></h1>
<p style="margin: -8px 0 0; font-family: Figtree, Calibri, sans-serif; font-size: 17px; font-weight: 500; color: #FDBF42"><?= $e($t['department']) ?></p>
<p class="lead" style="margin: 0; font-size: 26px; line-height: 1.35; max-width: 560px"><?= $e($r['intro']) ?></p>
<div style="display: flex; flex-wrap: wrap; gap: 8px 28px; align-items: center; margin-top: 4px; font-family: Figtree, Calibri, sans-serif">
<a href="#access" style="background: #EAAA00; color: #003057; text-decoration: none; font-weight: 600; font-size: 15px; letter-spacing: 0.075em; text-transform: uppercase; padding: 14px 28px; min-height: 48px; box-sizing: border-box; display: inline-flex; align-items: center"><?= $e($t['buttons']['primary']) ?></a>
<a href="#services" style="color: #FFFFFF; font-size: 16px; text-underline-offset: 4px; display: inline-flex; align-items: center; min-height: 44px"><?= $e($t['buttons']['secondary']) ?></a>
</div>
<dl class="facts" style="margin: 20px 0 0; padding-top: 24px; border-top: 1px solid #2F5B85; display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 16px 32px; font-family: Figtree, Calibri, sans-serif">
<?php foreach ($t['facts'] as $f): ?><div><dt style="font-size: 14px; font-weight: 500; color: #FDBF42"><?= $e($f['label']) ?></dt><dd style="margin: 2px 0 0; font-size: 17px"><?= $e($f['value']) ?></dd></div><?php endforeach; ?>
</dl>
</div>
<div data-picture-slot="" style="flex: 1 1 400px; min-width: 0; aspect-ratio: 4 / 3; background: #11426E; color: #D6DFE8; display: flex; align-items: center; justify-content: center; text-align: center; padding: 16px; box-sizing: border-box; font-family: Figtree, Calibri, sans-serif; font-size: 14px; border-bottom: 6px solid #EAAA00"><?= $e($t['hero_photo']) ?></div>
</div>
</section>

<div>
<section class="band wrap" style="max-width: 1200px; margin: 0 auto; padding: 72px 32px 0; box-sizing: border-box">
<h2 class="h2" style="margin: 0 0 16px; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.1; color: #003057; letter-spacing: -0.005em">About the facility</h2>
<div style="display: flex; flex-wrap: wrap; gap: 20px 56px; align-items: flex-start">
<p style="flex: 1 1 420px; min-width: 0; margin: 0; font-size: 23px; line-height: 1.45"><?= bur_inline($t['about']['lead']) ?></p>
<p style="flex: 1 1 420px; min-width: 0; margin: 0; font-size: 19px; line-height: 1.55"><?= bur_inline($t['about']['text']) ?></p>
</div>
</section>

<section class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 40px 32px 72px; box-sizing: border-box">
<h2 style="position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); margin: -1px; padding: 0; white-space: nowrap">The two labs</h2>
<div style="display: flex; flex-wrap: wrap; gap: 32px">
<?php foreach ($t['labs'] as $l): ?>
<figure style="flex: 1 1 420px; min-width: 0; margin: 0">
<div data-picture-slot="" style="width: 100%; aspect-ratio: 16 / 10; background: #ECECEC; color: #404040; display: flex; align-items: center; justify-content: center; text-align: center; padding: 16px; box-sizing: border-box; font-family: Figtree, Calibri, sans-serif; font-size: 14px"><?= $e($l['photo']) ?></div>
<figcaption style="margin-top: 16px"><h3 style="margin: 0 0 4px; font-family: Figtree, Calibri, sans-serif; font-weight: 500; font-size: 21px; color: #003057"><?= $e($l['title']) ?></h3><p style="margin: 0; font-size: 18px; line-height: 1.5"><?= bur_inline($l['text']) ?></p></figcaption>
</figure>
<?php endforeach; ?>
</div>
</section>

<section id="services" style="background: #F5F5F5">
<div class="band wrap" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px; box-sizing: border-box">
<div style="display: flex; flex-wrap: wrap; align-items: baseline; justify-content: space-between; gap: 4px 40px; margin-bottom: 36px">
<h2 class="h2" style="<?= $h2_0 ?>">Services</h2>
<p style="margin: 0; font-size: 18px; line-height: 1.4; display: flex; flex-wrap: wrap; align-items: center; gap: 0 16px"><?= $e($t['services']['intro']) ?> <a href="<?= esc_url($t['services']['fee_schedule']['url']) ?>" target="_blank" rel="noopener" style="font-family: Figtree, Calibri, sans-serif; font-size: 16px; display: inline-flex; align-items: center; min-height: 44px"><?= $e($t['services']['fee_schedule']['label']) ?></a> <a href="<?= esc_url(bur_url('services')) ?>" style="font-family: Figtree, Calibri, sans-serif; font-size: 16px; display: inline-flex; align-items: center; min-height: 44px"><?= $e($t['services']['how_link']) ?></a></p>
</div>
<div style="display: flex; flex-wrap: wrap; gap: 44px 56px; align-items: flex-start">
<div style="flex: 2 1 520px; min-width: 0">
<h3 style="<?= $h3 ?>"><?= $e($t['services']['paid']['title']) ?></h3>
<p style="margin: 12px 0 22px; font-size: 18px"><?= $e($t['services']['paid']['intro']) ?></p>
<ul style="margin: 0; padding: 0; list-style: none; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 230px), 1fr)); gap: 24px 40px">
<?= implode('', array_map($service, $paid)) ?>
</ul>
</div>
<div style="flex: 1 1 280px; min-width: 0">
<h3 style="<?= $h3 ?>"><?= $e($t['services']['collaboration']['title']) ?></h3>
<p style="margin: 12px 0 22px; font-size: 18px"><?= $e($t['services']['collaboration']['intro']) ?></p>
<ul style="margin: 0; padding: 0; list-style: none; display: flex; flex-direction: column; gap: 24px">
<?= implode('', array_map($service, $collab)) ?>
</ul>
</div>
</div>
</div>
</section>

<section class="band wrap" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 32px 56px; align-items: center">
<div data-picture-slot="" style="flex: 1 1 360px; min-width: 0; aspect-ratio: 3 / 2; background: #ECECEC; color: #404040; display: flex; align-items: center; justify-content: center; text-align: center; padding: 16px; box-sizing: border-box; font-family: Figtree, Calibri, sans-serif; font-size: 14px"><?= $e($t['instrument']['photo']) ?></div>
<div style="flex: 1 1 400px; min-width: 0; display: flex; flex-direction: column; gap: 14px; align-items: flex-start">
<h2 class="h2" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.15; color: #003057; letter-spacing: -0.005em"><?= $e($t['instrument']['name']) ?></h2>
<p style="margin: 0; font-size: 20px; line-height: 1.55"><?= bur_inline($t['instrument']['text']) ?></p>
<a href="<?= $eq_url ?>" style="font-family: Figtree, Calibri, sans-serif; font-size: 16px; font-weight: 500; display: inline-flex; align-items: center; min-height: 44px"><?= $e($t['instrument']['link']) ?></a>
</div>
</section>
<div class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 0 32px; box-sizing: border-box"><div style="border-top: 1px solid #D4D4D4"></div></div>

<section class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 56px 32px 72px; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 44px 64px; align-items: flex-start">
<div style="flex: 1 1 380px; min-width: 0">
<h2 class="h2" style="<?= $h2 ?>">People</h2>
<a href="#" style="display: flex; gap: 20px; align-items: center; text-decoration: none; color: #404040; font-family: Figtree, Calibri, sans-serif; min-height: 44px">
<div data-picture-slot="" style="width: 104px; height: 104px; border-radius: 50%; flex: 0 0 auto; background: #ECECEC; color: #404040; display: flex; align-items: center; justify-content: center; font-size: 13px; text-align: center">Photo</div>
<span style="display: flex; flex-direction: column; gap: 2px; min-width: 0"><span style="font-size: 24px; color: #003057; text-decoration: underline; text-underline-offset: 4px; text-decoration-color: #9DB2C5"><?= $e($t['people']['lead']['name']) ?></span><span style="font-size: 16px"><?= $e($t['people']['lead']['role']) ?></span><span style="font-size: 15px; color: #5C5C5C"><?= $e($t['people']['lead']['note']) ?></span></span>
</a>
<p style="margin: 20px 0 0; font-size: 18px; line-height: 1.5; color: #5C5C5C"><?= bur_inline($t['people']['rest']) ?></p>
</div>
<div style="flex: 1 1 380px; min-width: 0">
<h2 class="h2" style="<?= $h2 ?>">Research using the facility</h2>
<p style="margin: 0; font-size: 20px; line-height: 1.55"><?= bur_inline($t['research']) ?></p>
</div>
</section>

<section style="background: #F5F5F5">
<div class="band wrap" style="max-width: 1200px; margin: 0 auto; padding: 56px 32px 64px; box-sizing: border-box">
<div style="display: flex; flex-wrap: wrap; align-items: baseline; justify-content: space-between; gap: 0 40px; margin-bottom: 20px">
<h2 class="h2" style="<?= $h2_0 ?>">Equipment</h2>
<a href="<?= $eq_url ?>" style="font-family: Figtree, Calibri, sans-serif; font-size: 16px; display: inline-flex; align-items: center; min-height: 44px"><?= $e($t['equipment']['link']) ?></a>
</div>
<ul style="margin: 0; padding: 0; list-style: none; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 300px), 1fr)); gap: 0 48px">
<?php foreach ($t['equipment']['items'] as $x): ?><li style="border-top: 1px solid #D4D4D4"><a href="<?= $eq_url ?>" style="display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 14px 0; min-height: 44px; box-sizing: border-box; text-decoration: none; font-family: Figtree, Calibri, sans-serif; color: #404040">
<span style="min-width: 0"><span style="display: block; font-size: 17px; color: #003057"><?= $e($x['name']) ?></span><span style="display: block; font-size: 14px; color: #5C5C5C"><?= $e($x['place']) ?></span></span>
<svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#003057" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex: 0 0 auto"><path d="M9 6l6 6-6 6"></path></svg>
</a></li><?php endforeach; ?>
</ul>
</div>
</section>

<?= bur_access_costs('maf', $r['email']) ?>

<section id="access" style="background: #EAAA00; color: #003057">
<div class="band wrap" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 32px 64px; align-items: flex-start">
<div style="flex: 1 1 300px; min-width: 0; display: flex; flex-direction: column; gap: 20px; align-items: flex-start">
<h2 class="h2" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.1; letter-spacing: -0.005em"><?= $e($t['how_to']['heading']) ?></h2>
<a href="#" style="background: #003057; color: #FFFFFF; text-decoration: none; font-family: Figtree, Calibri, sans-serif; font-weight: 600; font-size: 15px; letter-spacing: 0.075em; text-transform: uppercase; padding: 14px 28px; min-height: 48px; box-sizing: border-box; display: inline-flex; align-items: center"><?= $e($t['how_to']['button']) ?></a>
<a href="<?= esc_url(bur_url('partner')) ?>" style="font-family: Figtree, Calibri, sans-serif; font-size: 16px; font-weight: 500; color: #003057; display: inline-flex; align-items: center; min-height: 44px"><?= $e($t['how_to']['partner_link']) ?></a>
</div>
<ol style="flex: 2 1 480px; min-width: 0; margin: 0; padding: 0; list-style: none; display: flex; flex-direction: column; gap: 22px">
<?php foreach ($t['how_to']['steps'] as $i => $st): ?><li style="display: flex; gap: 20px; align-items: baseline"><span aria-hidden="true" style="flex: 0 0 auto; width: 36px; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 40px; line-height: 1"><?= $i + 1 ?></span><span style="font-size: 21px; line-height: 1.45; min-width: 0"><?= bur_inline($st) ?></span></li><?php endforeach; ?>
</ol>
</div>
</section>

<section class="band wrap" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px 40px; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 32px 64px; align-items: center">
<div style="flex: 1 1 320px; min-width: 0; display: flex; flex-direction: column; gap: 20px">
<h2 class="h2" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.15; color: #003057; letter-spacing: -0.005em">Contact and location</h2>
<div style="font-family: Figtree, Calibri, sans-serif; font-size: 17px; line-height: 1.5">
<p style="margin: 0; font-size: 20px; color: #003057; font-weight: 500"><?= $e($t['contact']['name']) ?></p>
<p style="margin: 0"><?= $e($t['contact']['role']) ?></p>
<a href="<?= esc_url('mailto:' . $r['email']) ?>" style="display: inline-flex; align-items: center; min-height: 44px"><?= $e($r['email']) ?></a>
</div>
<p style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-size: 17px; line-height: 1.5"><?= implode('<br>', array_map($e, $t['contact']['address'])) ?></p>
</div>
<div data-picture-slot="" style="flex: 1 1 420px; min-width: 0; aspect-ratio: 2 / 1; background: #ECECEC; color: #404040; display: flex; align-items: center; justify-content: center; text-align: center; padding: 16px; box-sizing: border-box; font-family: Figtree, Calibri, sans-serif; font-size: 14px"><?= $e($t['contact']['map']) ?></div>
</section>
<p class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 0 32px 32px; box-sizing: border-box; font-family: Figtree, Calibri, sans-serif; font-size: 14px; color: #5C5C5C"><?= $e($t['updated']) ?></p>
</div>
<div aria-hidden="true" class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 0 32px 56px; box-sizing: border-box"><img src="<?= esc_url(bur_asset('img/wheat-navy.webp')) ?>" alt="" style="display: block; width: 100%; max-width: 720px; height: auto; margin: 0 auto"></div>
<?php get_footer(); ?>
