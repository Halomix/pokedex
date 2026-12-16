<?php
/**
 * Nick Brown's profile. Ported from site/src/pages/people/nick-brown.astro.
 * The words come from his "Page text" entry (content/pages/nick-brown.yaml); his name, intro line,
 * website and links from his research record (records.csv); projects from projects.csv. Layout only.
 */
defined('ABSPATH') || exit;

$t = get_query_var('bur_text');
$r = bur_record('nick-brown');
if (!$r) throw new RuntimeException('No published research record "nick-brown".');
$e = fn($s) => esc_html((string) $s);
$a = fn($s) => esc_attr((string) $s);
// Media formats (TV, Radio…): shown only once the record's cell is filled and confirmed.
$media = array_values(array_filter(array_map('trim', explode(';', $r['media_formats'] ?? '')), 'strlen'));
$crumbs = array_slice($t['breadcrumb'], 0, -1);
$here = end($t['breadcrumb']);
$h2 = 'margin: 0 0 16px; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; color: #003057; letter-spacing: -0.005em';
$chev = fn($size, $color) => '<svg aria-hidden="true" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="' . $color . '" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex: 0 0 auto"><path d="M9 6l6 6-6 6"></path></svg>';

set_query_var('bur_title', $r['name']);
set_query_var('bur_description', $r['short_description'] ?? '');
set_query_var('bur_image', $t['photo']['file']);
get_header(null, ['current' => 'People']);
?>
<nav class="wrap" aria-label="Breadcrumb" style="max-width: 1200px; margin: 0 auto; padding: 12px 32px; font-family: Figtree, Calibri, sans-serif; font-size: 14px; color: #404040"><?php foreach ($crumbs as $c): ?><a href="#"><?= $e($c) ?></a> / <?php endforeach; ?><?= $e($here) ?></nav>

<section class="on-navy" style="background: #003057; color: #FFFFFF">
<div class="wrap hero-pad prof-hero" style="max-width: 1200px; margin: 0 auto; padding: 56px 32px; display: flex; flex-wrap: wrap; gap: 56px; align-items: center">
<img src="<?= esc_url(bur_photo($t['photo']['file'])) ?>" alt="<?= $a($t['photo']['alt']) ?>" style="display: block; width: 260px; aspect-ratio: 4 / 5; object-fit: cover; object-position: 50% 40%; background: #11426E; flex: 0 0 auto; border-bottom: 6px solid #EAAA00">
<div style="flex: 1 1 520px; min-width: 0; display: flex; flex-direction: column; gap: 20px">
<p style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-size: 14px; letter-spacing: 0.075em; text-transform: uppercase; color: #FDBF42; display: flex; flex-wrap: wrap; align-items: center; gap: 6px 14px" class="kick"><?php foreach ($t['kicker'] as $i => $k): ?><?php if ($i > 0): ?><span class="kick-sep" aria-hidden="true" style="width: 1px; height: 14px; background: #5B7894"></span><?php endif; ?><span><?= $e($k) ?></span><?php endforeach; ?></p>
<div style="margin: -6px 0 0; display: flex; flex-wrap: wrap; align-items: baseline; gap: 4px 20px">
<h1 class="h1" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 60px; line-height: 1.02; letter-spacing: -0.005em"><?= $e($r['name']) ?></h1>
<p style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-size: 20px; color: #C9D3DF"><span style="position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap">Pronouns: </span><?= $e($t['pronouns']) ?></p>
</div>

<p class="lead" style="margin: 0; font-size: 26px; line-height: 1.35; max-width: 640px"><?= $e($r['short_description'] ?? '') ?></p>
<div style="margin-top: 4px; display: flex; flex-wrap: wrap; gap: 10px 12px; align-items: center; font-family: Figtree, Calibri, sans-serif">
<span style="font-size: 15px; color: #C9D3DF; margin-right: 4px">This researcher is available for</span>
<ul style="margin: 0; padding: 0; list-style: none; display: flex; flex-wrap: wrap; gap: 8px">
<?php foreach ($t['available_for'] as $c): $p = !empty($c['pending']); ?>
<li style="display: inline-flex; gap: 8px; align-items: center; border: 1px <?= $p ? 'dashed #8FA6BC' : 'solid #5B7894' ?>; padding: 6px 12px; font-size: 15px; color: #FFFFFF"><?= bur_tick(14, '#EAAA00') ?><?= $e($c['label']) ?><?= $p ? ' (to confirm)' : '' ?></li>
<?php endforeach; ?>
</ul>
</div>
<div style="display: flex; flex-wrap: wrap; gap: 12px 28px; align-items: center; margin-top: 8px; font-family: Figtree, Calibri, sans-serif">
<a href="#contact" style="background: #EAAA00; color: #003057; text-decoration: none; font-weight: 600; font-size: 15px; letter-spacing: 0.075em; text-transform: uppercase; padding: 14px 28px; min-height: 48px; box-sizing: border-box; display: inline-flex; align-items: center">Work with me</a>
</div>
</div>
</div>
</section>

<div class="wrap main-pad" style="max-width: 1200px; margin: 0 auto; padding: 56px 32px 72px; display: flex; flex-wrap: wrap; gap: 64px; align-items: flex-start">

<div style="flex: 999 1 560px; min-width: 0; display: flex; flex-direction: column; gap: 56px">

<section>
<h2 class="h2" style="<?= $h2 ?>">About</h2>
<div style="font-size: 19px; line-height: 1.6; display: flex; flex-direction: column; gap: 12px; max-width: 700px">
<?php foreach ($t['about'] as $p): ?><p style="margin: 0"><?= bur_inline($p) ?></p><?php endforeach; ?>
</div>
<div style="display: flex; flex-wrap: wrap; gap: 8px; margin-top: 20px; font-family: Figtree, Calibri, sans-serif">
<?php foreach ($t['skills'] as $k): ?><span style="background: #ECECEC; padding: 6px 12px; font-size: 14px"><?= $e($k) ?></span><?php endforeach; ?>
</div>
<blockquote style="margin: 28px 0 0; padding: 2px 0 2px 18px; border-left: 4px solid #EAAA00; font-family: Figtree, Calibri, sans-serif; font-size: 21px; line-height: 1.4; color: #003057; max-width: 620px"><?= $e($t['quote']) ?></blockquote>
</section>

<section>
<h2 class="h2" style="<?= $h2 ?>">Where I work</h2>
<div style="border-top: 1px solid #E3E3E3; font-family: Figtree, Calibri, sans-serif">
<?php foreach ($t['where_i_work'] as $w): ?>
<a href="<?= esc_url(bur_url($w['facility'])) ?>" style="display: flex; gap: 18px; align-items: center; padding: 14px 0; border-bottom: 1px solid #E3E3E3; text-decoration: none; color: #404040">
<img src="<?= esc_url(bur_photo($w['thumb'])) ?>" alt="" style="display: block; width: 72px; height: 72px; flex: 0 0 auto; object-fit: cover; background: #ECECEC">
<div style="flex: 1 1 auto; min-width: 0; display: flex; flex-direction: column; gap: 4px">
<span style="font-size: 12px; font-weight: 600; letter-spacing: 0.075em; text-transform: uppercase; color: #005283"><?= $e($w['label']) ?></span>
<span style="font-size: 19px; color: #003057"><?= $e($w['name']) ?></span>
<span style="font-size: 14px; display: flex; gap: 6px; align-items: center"><svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#5C5C5C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-6.2-7-11a7 7 0 0114 0c0 4.8-7 11-7 11z"></path><circle cx="12" cy="10" r="2.5"></circle></svg><?= $e($w['building']) ?></span>
</div>
<?= $chev(20, '#003057') ?>
</a>
<?php endforeach; ?>
</div>
<div style="margin-top: 20px; font-family: Figtree, Calibri, sans-serif"><p style="margin: 0 0 10px; font-size: 12px; font-weight: 600; letter-spacing: 0.075em; text-transform: uppercase; color: #5C5C5C"><?= $e($t['gallery']['title']) ?></p><div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px"><?php foreach ($t['gallery']['photos'] as $i => $g): ?><figure style="margin: 0; display: flex; flex-direction: column; gap: 6px"><img src="<?= esc_url(bur_photo($g['file'])) ?>" alt="<?= $a($g['alt']) ?>"<?= $i >= 3 ? ' loading="lazy"' : '' ?> style="display: block; width: 100%; aspect-ratio: 16 / 9; object-fit: cover; background: #ECECEC"><figcaption style="font-size: 13px; color: #5C5C5C"><?= $e($g['caption']) ?></figcaption></figure><?php endforeach; ?></div></div>
</section>

<section>
<h2 class="h2" style="<?= $h2 ?>">What I'm working on</h2>
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 28px">
<?php foreach ($t['projects'] as $w): $p = bur_project($w['id']);
	if (!$p) throw new RuntimeException("nick-brown: no published project \"{$w['id']}\"."); ?>
<a class="card" href="<?= esc_url(!empty($p['page']) ? bur_url($p['page']) : '#') ?>" style="display: flex; flex-direction: column; gap: 10px; text-decoration: none; color: #404040">
<div data-picture-slot="" style="width: 100%; aspect-ratio: 16 / 9; background: #ECECEC; color: #404040; display: flex; align-items: center; justify-content: center; font-family: Figtree, Calibri, sans-serif; font-size: 14px">Project photo</div>
<span style="margin-top: 4px; font-family: Figtree, Calibri, sans-serif; font-size: 12px; font-weight: 600; letter-spacing: 0.075em; text-transform: uppercase; color: #005283"><?= $e($p['department'] ?? '') ?></span>
<h3 class="card-title" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 400; font-size: 22px; line-height: 1.25; color: #003057"><?= $e($p['title']) ?></h3>
<p style="margin: 0; font-size: 18px; line-height: 1.45"><?= $e($p['summary'] ?? '') ?></p>
<span style="font-family: Figtree, Calibri, sans-serif; font-size: 14px"><?= $e($w['with']) ?></span>
</a>
<?php endforeach; ?>
</div>
</section>

<section>
<h2 class="h2" style="<?= $h2 ?>">Highlights</h2>
<ul style="margin: 0; padding: 0; list-style: none; border-top: 1px solid #E3E3E3">
<?php foreach ($t['highlights'] as $h): ?><li style="padding: 12px 0; border-bottom: 1px solid #E3E3E3; display: flex; flex-wrap: wrap; gap: 4px 16px; align-items: baseline"><span style="font-family: Figtree, Calibri, sans-serif; font-size: 12px; font-weight: 600; letter-spacing: 0.075em; text-transform: uppercase; color: #5C5C5C; width: 110px"><?= $e($h['kind']) ?></span><a href="<?= esc_url($h['url']) ?>" style="font-size: 18px; line-height: 1.45; flex: 1 1 300px"><?= bur_inline($h['text']) ?></a></li><?php endforeach; ?>
</ul>
</section>
</div>

<aside class="paside" style="flex: 1 1 320px; min-width: 0" aria-label="Equipment, links and contact">
<section>
<h2 style="margin: 0 0 12px; font-family: Figtree, Calibri, sans-serif; font-weight: 400; font-size: 22px; color: #003057">Equipment I use</h2>
<div style="border-top: 1px solid #E3E3E3; font-family: Figtree, Calibri, sans-serif">
<?php foreach ($t['equipment'] as $q): ?><a href="#" style="display: flex; gap: 14px; align-items: center; padding: 10px 0; border-bottom: 1px solid #E3E3E3; text-decoration: none; color: #404040"><img src="<?= esc_url(bur_photo($q['photo'])) ?>" alt="" style="display: block; width: 56px; height: 56px; flex: 0 0 auto; object-fit: cover; background: #ECECEC"><div style="flex: 1 1 auto; display: flex; flex-direction: column; gap: 2px; min-width: 0"><span style="font-size: 16px; color: #003057"><?= $e($q['name']) ?></span><span style="font-size: 13px"><?= $e($q['place']) ?></span></div><?= $chev(18, '#003057') ?></a><?php endforeach; ?>
</div>
</section>

<div class="psticky">

<?= bur_profile_links($r, 'font-family: Figtree, Calibri, sans-serif') ?>
<?php if ($media): ?><p style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-size: 16px"><span style="font-size: 12px; font-weight: 600; letter-spacing: 0.075em; text-transform: uppercase; color: #5C5C5C">Media:</span> <?= $e(implode(' · ', $media)) ?></p><?php endif; ?>

<section class="on-gold" id="contact" style="background: #EAAA00; color: #003057; padding: 24px; display: flex; flex-direction: column; gap: 12px">
<h2 style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 500; font-size: 26px; letter-spacing: -0.005em"><?= $e($t['contact']['heading']) ?></h2>
<p style="margin: 0; font-size: 17px; line-height: 1.45"><?= $e($t['contact']['text']) ?></p>
<a href="#" style="background: #003057; color: #FFFFFF; text-decoration: none; font-family: Figtree, Calibri, sans-serif; font-weight: 600; font-size: 14px; letter-spacing: 0.075em; text-transform: uppercase; padding: 13px 18px; text-align: center; min-height: 46px; box-sizing: border-box"><?= $e($t['contact']['button']) ?></a>
</section>
<p style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-size: 13px; color: #5C5C5C"><?php foreach ($t['status'] as $i => $x): ?><?php if ($i > 0): ?><span aria-hidden="true" style="display: inline-block; width: 1px; height: 10px; background: #9AA6B2; margin: 0 8px; vertical-align: -1px"></span><?php endif; ?><?= $e($x) ?><?php endforeach; ?></p>
</div>
</aside>
</div>

<?php /* Divider lines up with the main column, not the page: the sidebar ends higher up. */ ?>
<div class="wrap" aria-hidden="true" style="max-width: 1200px; margin: 0 auto; padding: 0 32px 56px; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 0 64px"><div style="flex: 999 1 560px; min-width: 0"><img src="<?= esc_url(bur_asset('img/wheat-navy.webp')) ?>" alt="" style="display: block; width: 100%; max-width: 720px; height: auto; margin: 0 auto"></div><div style="flex: 1 1 320px"></div></div>
<?php get_footer();
