<?php
/**
 * The Knowledge Mobilization Suite's page. Ported from site/src/pages/facilities/knowledge-mobilization-suite.astro.
 * The words come from its "Page text" entry (content/pages/knowledge-mobilization-suite.yaml); its name from
 * research record "kms" (records.csv). Layout only.
 */
defined('ABSPATH') || exit;

$t = get_query_var('bur_text');
$r = bur_record('kms');
if (!$r) throw new RuntimeException('No published research record "kms".');
$e = fn($s) => esc_html((string) $s);
$a = fn($s) => esc_attr((string) $s);
$img = fn($file) => esc_url(bur_asset('img/' . $file));
[$top] = $t['breadcrumb'];
$mid = array_slice($t['breadcrumb'], 1, -1);
$here = end($t['breadcrumb']);
$h2_0 = 'margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.1; color: #003057; letter-spacing: -0.005em';
$quote = esc_url($t['quote_url']);

set_query_var('bur_title', $r['name']);
get_header(null, ['current' => 'Facilities']);
?>
<nav aria-label="Breadcrumb" class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 12px 32px; box-sizing: border-box; font-family: Figtree, Calibri, sans-serif; font-size: 14px; color: #404040"><a href="<?= esc_url(bur_url('facilities')) ?>"><?= $e($top) ?></a> / <?php foreach ($mid as $c): ?><a href="#"><?= $e($c) ?></a> / <?php endforeach; ?><?= $e($here) ?></nav>
<section class="on-navy" style="background: #003057; color: #FFFFFF">
<div class="wrap hero-pad hero-wrap" style="max-width: 1200px; margin: 0 auto; padding: 56px 32px; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 48px; align-items: center">
<div style="flex: 1 1 460px; min-width: 0; display: flex; flex-direction: column; gap: 20px">
<h1 class="h1" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 60px; line-height: 1.02; letter-spacing: -0.005em"><?= $e($r['name']) ?></h1>
<p style="margin: -8px 0 0; font-family: Figtree, Calibri, sans-serif; font-size: 17px; font-weight: 500; color: #FDBF42"><?= $e($t['department']) ?></p>
<p class="lead" style="margin: 0; font-size: 26px; line-height: 1.35; max-width: 560px"><?= $e($t['lead']) ?></p>
<div style="display: flex; flex-wrap: wrap; gap: 8px 28px; align-items: center; margin-top: 4px; font-family: Figtree, Calibri, sans-serif">
<a href="<?= $quote ?>" target="_blank" rel="noopener" style="background: #EAAA00; color: #003057; text-decoration: none; font-weight: 600; font-size: 15px; letter-spacing: 0.075em; text-transform: uppercase; padding: 14px 28px; min-height: 48px; box-sizing: border-box; display: inline-flex; align-items: center"><?= $e($t['buttons']['primary']) ?></a>
<a href="#ways" style="color: #FFFFFF; font-size: 16px; text-underline-offset: 4px; display: inline-flex; align-items: center; min-height: 44px"><?= $e($t['buttons']['secondary']) ?></a>
</div>
<dl class="facts" style="margin: 20px 0 0; padding-top: 24px; border-top: 1px solid #2F5B85; display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 16px 32px; font-family: Figtree, Calibri, sans-serif">
<?php foreach ($t['facts'] as $f): ?><div><dt style="font-size: 14px; font-weight: 500; color: #FDBF42"><?= $e($f['label']) ?></dt><dd style="margin: 2px 0 0; font-size: 17px"><?= $e($f['value']) ?></dd></div><?php endforeach; ?>
</dl>
</div>
<img src="<?= $img($t['hero_photo']['file']) ?>" alt="<?= $a($t['hero_photo']['alt']) ?>" style="flex: 1 1 400px; min-width: 0; display: block; width: 100%; aspect-ratio: 4 / 3; object-fit: cover; background: #11426E; border-bottom: 6px solid #EAAA00">
</div>
</section>

<section class="band wrap" style="max-width: 1200px; margin: 0 auto; padding: 72px 32px 0; box-sizing: border-box">
<h2 class="h2" style="margin: 0 0 16px; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.1; color: #003057; letter-spacing: -0.005em">About the suite</h2>
<div style="display: flex; flex-wrap: wrap; gap: 20px 56px; align-items: flex-start">
<p style="flex: 1 1 420px; min-width: 0; margin: 0; font-size: 23px; line-height: 1.45"><?= bur_inline($t['about']['lead']) ?></p>
<p style="flex: 1 1 420px; min-width: 0; margin: 0; font-size: 19px; line-height: 1.55"><?= bur_inline($t['about']['text']) ?></p>
</div>
</section>

<section id="ways" class="band wrap" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px 72px; box-sizing: border-box; display: flex; flex-direction: column; gap: 32px">
<div style="display: flex; flex-direction: column; gap: 10px"><h2 class="h2" style="<?= $h2_0 ?>">Ways to use the suite</h2><p style="margin: 0; font-size: 19px; line-height: 1.5; max-width: 60ch"><?= $e($t['ways']['intro']) ?></p></div>
<ul class="ways">
<?php foreach ($t['ways']['list'] as $w): ?><li style="display: flex; flex-direction: column; gap: 12px; min-width: 0"><img src="<?= $img($w['photo']['file']) ?>" alt="<?= $a($w['photo']['alt']) ?>" loading="lazy"><h3 style="margin: 4px 0 0; font-family: Figtree, Calibri, sans-serif; font-weight: 400; font-size: 24px; line-height: 1.3; color: #003057"><?= $e($w['title']) ?></h3><p style="margin: 0; font-size: 19px; line-height: 1.45"><?= bur_inline($w['text']) ?></p></li><?php endforeach; ?>
</ul>
</section>

<section style="background: #F5F5F5">
<div class="band wrap" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px; box-sizing: border-box; display: flex; flex-direction: column; gap: 28px">
<h2 class="h2" style="<?= $h2_0 ?>">Made in the suite</h2>
<div class="gal">
<?php foreach ($t['gallery'] as $g): ?><figure><img src="<?= $img($g['file']) ?>" alt="<?= $a($g['alt']) ?>" loading="lazy"><figcaption><?= $e($g['caption']) ?></figcaption></figure><?php endforeach; ?>
</div>
</div>
</section>

<section class="band wrap" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px; box-sizing: border-box; display: flex; flex-direction: column; gap: 20px">
<h2 class="h2" style="<?= $h2_0 ?>">Equipment</h2>
<ul style="margin: 0; padding: 0; list-style: none; display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 0 32px; font-family: Figtree, Calibri, sans-serif; font-size: 18px; border-top: 1px solid #E3E3E3">
<?php foreach ($t['equipment'] as $x): ?><li style="border-bottom: 1px solid #E3E3E3"><a href="<?= esc_url(bur_url('equipment')) ?>" style="display: flex; align-items: center; min-height: 56px; text-decoration: none; color: #003057"><?= $e($x) ?></a></li><?php endforeach; ?>
</ul>
</section>

<section id="access" style="background: #EAAA00; color: #003057">
<div class="band wrap" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 32px 64px; align-items: flex-start">
<div style="flex: 1 1 300px; min-width: 0; display: flex; flex-direction: column; gap: 20px; align-items: flex-start">
<h2 class="h2" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.1; letter-spacing: -0.005em"><?= $e($t['how_to']['heading']) ?></h2>
<a href="<?= $quote ?>" target="_blank" rel="noopener" style="background: #003057; color: #FFFFFF; text-decoration: none; font-family: Figtree, Calibri, sans-serif; font-weight: 600; font-size: 15px; letter-spacing: 0.075em; text-transform: uppercase; padding: 14px 28px; min-height: 48px; box-sizing: border-box; display: inline-flex; align-items: center"><?= $e($t['how_to']['button']) ?></a>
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
<p style="margin: 0; font-size: 20px; color: #003057; font-weight: 500"><a href="<?= esc_url(bur_url($t['contact']['person'])) ?>" style="color: #003057"><?= $e($t['contact']['name']) ?></a></p>
<p style="margin: 0"><?= $e($t['contact']['role']) ?></p>
</div>
<p style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-size: 17px; line-height: 1.5"><?= implode('<br>', array_map($e, $t['contact']['address'])) ?></p>
</div>
<img src="<?= $img($t['contact']['photo']) ?>" alt="" loading="lazy" style="flex: 1 1 420px; min-width: 0; display: block; width: 100%; aspect-ratio: 2 / 1; object-fit: cover; background: #ECECEC">
</section>
<p class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 0 32px 32px; box-sizing: border-box; font-family: Figtree, Calibri, sans-serif; font-size: 14px; color: #5C5C5C"><?= $e($t['updated']) ?></p>
<div aria-hidden="true" class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 0 32px 56px; box-sizing: border-box"><img src="<?= esc_url(bur_asset('img/wheat-navy.webp')) ?>" alt="" style="display: block; width: 100%; max-width: 720px; height: auto; margin: 0 auto"></div>
<?php get_footer(); ?>
