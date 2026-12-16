<?php
/**
 * The chemistry instrument labs' short profile. Ported from site/src/pages/facilities/chemistry-labs.astro.
 * The words come from its "Page text" entry (content/pages/chemistry-labs.yaml); the name from its facility
 * entry (facilities.csv). Layout only.
 */
defined('ABSPATH') || exit;

$t = get_query_var('bur_text');
$fac = bur_facility('chemistry-labs');
if (!$fac) throw new RuntimeException('No published facility "chemistry-labs".');
$name = $fac['name'];
$e = fn($s) => esc_html((string) $s);
[$top] = $t['breadcrumb'];
$mid = array_slice($t['breadcrumb'], 1, -1);
$here = end($t['breadcrumb']);
$h2_0 = 'margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.1; color: #003057; letter-spacing: -0.005em';

set_query_var('bur_title', $name);
set_query_var('bur_description', $t['lead']);
get_header(null, ['current' => 'Facilities']);
?>
<nav aria-label="Breadcrumb" class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 12px 32px; box-sizing: border-box; font-family: Figtree, Calibri, sans-serif; font-size: 14px; color: #404040"><a href="<?= esc_url(bur_url('facilities')) ?>"><?= $e($top) ?></a> / <?php foreach ($mid as $c): ?><a href="#"><?= $e($c) ?></a> / <?php endforeach; ?><?= $e($here) ?></nav>
<section class="on-navy" style="background: #003057; color: #FFFFFF">
<div class="wrap hero-pad hero-wrap" style="max-width: 1200px; margin: 0 auto; padding: 56px 32px; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 32px 64px; align-items: flex-end; justify-content: space-between">
<div style="flex: 1 1 520px; min-width: 0; display: flex; flex-direction: column; gap: 20px">
<h1 class="h1" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 60px; line-height: 1.02; letter-spacing: -0.005em"><?= $e($name) ?></h1>
<p style="margin: -8px 0 0; font-family: Figtree, Calibri, sans-serif; font-size: 17px; font-weight: 500; color: #FDBF42"><?= $e($t['kind']) ?><span aria-hidden="true" style="display:inline-block;width:1px;height:14px;background:#8FA6BD;margin:0 8px;vertical-align:-1px"></span><?= $e($t['department']) ?></p>
<p class="lead" style="margin: 0; font-size: 26px; line-height: 1.35; max-width: 620px"><?= $e($t['lead']) ?></p>
</div>
<div style="flex: 0 1 380px; min-width: 0; display: flex; flex-direction: column; gap: 22px; font-family: Figtree, Calibri, sans-serif">
<dl class="facts" style="margin: 0; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px 32px; border-top: 1px solid #2F5B85; padding-top: 20px">
<?php foreach ($t['facts'] as $f): ?><div><dt style="font-size: 14px; font-weight: 500; color: #FDBF42"><?= $e($f['label']) ?></dt><dd style="margin: 2px 0 0; font-size: 17px"><?= $e($f['value']) ?></dd></div><?php endforeach; ?>
</dl>
<a href="#ask" style="align-self: flex-start; background: #EAAA00; color: #003057; text-decoration: none; font-weight: 600; font-size: 15px; letter-spacing: 0.075em; text-transform: uppercase; padding: 14px 28px; min-height: 48px; box-sizing: border-box; display: inline-flex; align-items: center"><?= $e($t['button']) ?></a>
</div>
</div>
</section>

<div class="wrap main-pad" style="max-width: 1200px; margin: 0 auto; padding: 56px 32px 72px; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 56px 64px; align-items: flex-start">
<div style="flex: 999 1 560px; min-width: 0; display: flex; flex-direction: column; gap: 56px">
<section>
<h2 class="h2" style="margin: 0 0 16px; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.1; color: #003057; letter-spacing: -0.005em">About these labs</h2>
<p style="margin: 0; font-size: 20px; line-height: 1.55; max-width: 700px"><?= bur_inline($t['about']) ?></p>
</section>
<section>
<div style="display: flex; flex-wrap: wrap; gap: 6px 24px; align-items: baseline; justify-content: space-between; margin-bottom: 20px">
<h2 class="h2" style="<?= $h2_0 ?>">Equipment here</h2>
<p style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-size: 16px"><?= count($t['equipment']) ?> items</p>
</div>
<ul style="margin: 0; padding: 0; list-style: none; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 300px), 1fr)); gap: 0 48px">
<?php foreach ($t['equipment'] as $x): ?><li style="border-top: 1px solid #D4D4D4"><a class="gear-row" href="<?= esc_url(bur_url('equipment')) ?>" style="display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 14px 0; min-height: 44px; box-sizing: border-box; text-decoration: none; font-family: Figtree, Calibri, sans-serif; color: #404040">
<span style="min-width: 0; display: flex; flex-direction: column; gap: 3px"><span class="gear-name" style="font-size: 17px; color: #003057"><?= $e($x['name']) ?></span><span style="font-family: 'Crimson Text', Georgia, serif; font-size: 17px; line-height: 1.4"><?= bur_inline($x['text']) ?></span><span style="font-size: 14px; color: #5C5C5C"><?= $e($x['make']) ?></span></span>
<svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#003057" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex: 0 0 auto"><path d="M9 6l6 6-6 6"></path></svg>
</a></li><?php endforeach; ?>
</ul>
</section>
<section style="background: #F5F5F5; padding: 20px 28px; display: flex; flex-wrap: wrap; gap: 4px 32px; align-items: center; justify-content: space-between; font-family: Figtree, Calibri, sans-serif">
<p style="margin: 0; flex: 1 1 360px; font-size: 17px; line-height: 1.5; color: #404040"><?= bur_inline($t['coming_soon']['text']) ?></p>
<a href="#ask" style="font-size: 16px; display: inline-flex; align-items: center; min-height: 44px"><?= $e($t['coming_soon']['link']) ?></a>
</section>
</div>
<aside style="flex: 1 1 320px; min-width: 0; display: flex; flex-direction: column; gap: 40px">
<section id="ask" style="background: #EAAA00; color: #003057; padding: 28px; display: flex; flex-direction: column; gap: 14px; align-items: flex-start">
<h2 class="h2" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.15; letter-spacing: -0.005em"><?= $e($t['ask']['heading']) ?></h2>
<p style="margin: 0; font-size: 19px; line-height: 1.45"><?= bur_inline($t['ask']['text']) ?></p>
<a href="#" style="background: #003057; color: #FFFFFF; text-decoration: none; font-family: Figtree, Calibri, sans-serif; font-weight: 600; font-size: 15px; letter-spacing: 0.075em; text-transform: uppercase; padding: 14px 28px; margin-top: 6px; min-height: 48px; box-sizing: border-box; display: inline-flex; align-items: center"><?= $e($t['ask']['button']) ?></a>
</section>
<section style="font-family: Figtree, Calibri, sans-serif; display: flex; flex-direction: column; gap: 10px">
<h2 style="margin: 0; font-weight: 500; font-size: 22px; color: #003057"><?= $e($t['find_it']['heading']) ?></h2>
<p style="margin: 0; font-size: 17px; line-height: 1.5"><?= bur_inline($t['find_it']['text']) ?></p>
</section>
<section style="font-family: Figtree, Calibri, sans-serif; display: flex; flex-direction: column; gap: 4px">
<h2 style="margin: 0 0 6px; font-weight: 500; font-size: 22px; color: #003057"><?= $e($t['nearby']['heading']) ?></h2>
<?php foreach ($t['nearby']['list'] as $n): ?><a href="<?= !empty($n['facility']) ? esc_url(bur_url($n['facility'])) : '#' ?>" style="display: flex; align-items: center; padding: 10px 0; border-bottom: 1px solid #D4D4D4; font-size: 17px; text-decoration: none; min-height: 48px; box-sizing: border-box"><?= $e($n['name']) ?></a><?php endforeach; ?>
</section>
<p style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-size: 14px; color: #5C5C5C"><?= $e($t['updated']) ?></p>
</aside>
</div>
<?php /* Divider lines up with the main column, not the page: the sidebar ends higher up. */ ?>
<div aria-hidden="true" class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 0 32px 56px; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 0 64px"><div style="flex: 999 1 560px; min-width: 0"><img src="<?= esc_url(bur_asset('img/wheat-navy.webp')) ?>" alt="" style="display: block; width: 100%; max-width: 720px; height: auto; margin: 0 auto"></div><div style="flex: 1 1 320px"></div></div>
<?php get_footer(); ?>
