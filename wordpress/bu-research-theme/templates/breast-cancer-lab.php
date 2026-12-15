<?php
/**
 * The breast cancer lab's page. Ported from site/src/pages/facilities/breast-cancer-lab.astro.
 * The words come from its "Page text" entry (content/pages/breast-cancer-lab.yaml); its name, intro line,
 * email and website from its research record (records.csv). Layout only.
 */
defined('ABSPATH') || exit;

$t = get_query_var('bur_text');
$r = bur_record('breast-cancer-lab');
if (!$r) throw new RuntimeException('No published research record "breast-cancer-lab".');
$e = fn($s) => esc_html((string) $s);
$a = fn($s) => esc_attr((string) $s);
$img = fn($file) => esc_url(bur_asset('img/' . $file));
[$top] = $t['breadcrumb'];
$mid = array_slice($t['breadcrumb'], 1, -1);
$here = end($t['breadcrumb']);
$mailto = esc_url('mailto:' . $r['email']);
$h2 = 'margin: 0 0 16px; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.15; color: #003057; letter-spacing: -0.005em';
$h3 = 'margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 500; font-size: 22px; color: #003057; padding-bottom: 10px; border-bottom: 3px solid #EAAA00; display: inline-block; max-width: 100%';
$item = fn($x) => '<li style="min-width: 0"><p style="margin: 0 0 4px; font-family: Figtree, Calibri, sans-serif; font-size: 18px; font-weight: 500; line-height: 1.3; color: #003057">' . esc_html($x['name']) . '</p><p style="margin: 0; font-size: 18px; line-height: 1.45">' . bur_inline($x['text']) . '</p></li>';
$w = $t['working_with'];

set_query_var('bur_title', $r['name']);
get_header(null, ['current' => 'Facilities']);
?>
<nav aria-label="Breadcrumb" class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 12px 32px; box-sizing: border-box; font-family: Figtree, Calibri, sans-serif; font-size: 14px; color: #404040"><a href="<?= esc_url(bur_url('facilities')) ?>"><?= $e($top) ?></a> / <?php foreach ($mid as $c): ?><a href="#"><?= $e($c) ?></a> / <?php endforeach; ?><?= $e($here) ?></nav>
<section class="on-navy" style="background: #003057; color: #FFFFFF">
<div class="wrap hero-pad hero-wrap" style="max-width: 1200px; margin: 0 auto; padding: 56px 32px; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 48px; align-items: center">
<div style="flex: 1 1 460px; min-width: 0; display: flex; flex-direction: column; gap: 20px">
<h1 class="h1 h1-lab" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 52px; line-height: 1.06; letter-spacing: -0.005em"><?= $e($r['name']) ?></h1>
<p style="margin: -8px 0 0; font-family: Figtree, Calibri, sans-serif; font-size: 17px; font-weight: 500; color: #FDBF42"><?= $e($t['department']) ?></p>
<p class="lead" style="margin: 0; font-size: 26px; line-height: 1.35; max-width: 560px"><?= $e($r['intro']) ?></p>
<div style="display: flex; flex-wrap: wrap; gap: 8px 28px; align-items: center; margin-top: 4px; font-family: Figtree, Calibri, sans-serif">
<a href="#access" style="background: #EAAA00; color: #003057; text-decoration: none; font-weight: 600; font-size: 15px; letter-spacing: 0.075em; text-transform: uppercase; padding: 14px 28px; min-height: 48px; box-sizing: border-box; display: inline-flex; align-items: center"><?= $e($t['buttons']['primary']) ?></a>
<a href="#work-in-lab" style="color: #FFFFFF; font-size: 16px; text-underline-offset: 4px; display: inline-flex; align-items: center; min-height: 44px"><?= $e($t['buttons']['secondary']) ?></a>
</div>
<dl class="facts" style="margin: 20px 0 0; padding-top: 24px; border-top: 1px solid #2F5B85; display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 16px 32px; font-family: Figtree, Calibri, sans-serif">
<?php foreach ($t['facts'] as $f): ?><div><dt style="font-size: 14px; font-weight: 500; color: #FDBF42"><?= $e($f['label']) ?></dt><dd style="margin: 2px 0 0; font-size: 17px"><?= $e($f['value']) ?></dd></div><?php endforeach; ?>
</dl>
</div>
<img src="<?= $img($t['hero_photo']['file']) ?>" alt="<?= $a($t['hero_photo']['alt']) ?>" width="1024" height="683" style="display: block; flex: 1 1 400px; min-width: 0; max-width: 100%; height: auto; aspect-ratio: 4 / 3; object-fit: cover; object-position: 8% 50%; background: #11426E; border-bottom: 6px solid #EAAA00">
</div>
</section>

<div>
<section class="band wrap" aria-labelledby="about" style="max-width: 1200px; margin: 0 auto; padding: 72px 32px 0; box-sizing: border-box">
<h2 class="h2" id="about" style="<?= $h2 ?>">About the facility</h2>
<div style="display: flex; flex-wrap: wrap; gap: 20px 56px; align-items: flex-start">
<p style="flex: 1 1 420px; min-width: 0; margin: 0; font-size: 23px; line-height: 1.45"><?= bur_inline($t['about']['lead']) ?></p>
<p style="flex: 1 1 420px; min-width: 0; margin: 0; font-size: 19px; line-height: 1.55"><?= bur_inline($t['about']['text']) ?></p>
</div>
</section>

<section id="work-in-lab" class="band wrap" aria-labelledby="inlab" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px 72px; box-sizing: border-box">
<h2 class="h2" id="inlab" style="<?= $h2 ?>">What happens in the lab</h2>
<div style="display: flex; flex-wrap: wrap; gap: 36px 56px; align-items: flex-start">
<figure style="flex: 1 1 340px; min-width: 0; margin: 0; position: sticky; top: 24px">
<img src="<?= $img($t['in_the_lab']['photo']['file']) ?>" alt="<?= $a($t['in_the_lab']['photo']['alt']) ?>" width="640" height="437" style="display: block; width: 100%; height: auto; aspect-ratio: 640 / 437; background: #ECECEC">
<figcaption style="margin-top: 10px; font-family: Figtree, Calibri, sans-serif; font-size: 14px; color: #5C5C5C"><?= $e($t['in_the_lab']['photo']['caption']) ?></figcaption>
</figure>
<div style="flex: 1.4 1 440px; min-width: 0">
<p style="margin: 0 0 28px; font-size: 20px; line-height: 1.55; max-width: 620px"><?= bur_inline($t['in_the_lab']['intro']) ?></p>
<ol style="margin: 0; padding: 0; list-style: none; display: flex; flex-direction: column; gap: 22px; max-width: 640px">
<?php foreach ($t['in_the_lab']['steps'] as $i => $st): ?><li class="step"><span aria-hidden="true" class="step-n"><?= $i + 1 ?></span><span style="min-width: 0; font-size: 19px; line-height: 1.5"><span style="display: block; font-family: Figtree, Calibri, sans-serif; font-size: 19px; font-weight: 500; color: #003057"><?= $e($st['title']) ?></span><?= bur_inline($st['text']) ?></span></li><?php endforeach; ?>
</ol>
<p style="margin: 22px 0 0; font-family: Figtree, Calibri, sans-serif; font-size: 14px; color: #5C5C5C"><?= $e($t['in_the_lab']['note']) ?></p>
</div>
</div>
</section>

<section id="services" aria-labelledby="svc" style="background: #F5F5F5">
<div class="band wrap" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px; box-sizing: border-box">
<div style="display: flex; flex-wrap: wrap; align-items: baseline; justify-content: space-between; gap: 4px 40px; margin-bottom: 36px">
<h2 id="svc" class="h2" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.1; color: #003057; letter-spacing: -0.005em">Working with the lab</h2>
<p style="margin: 0; font-size: 18px; line-height: 1.4; max-width: 520px"><?= $e($w['intro']) ?></p>
</div>
<div style="display: flex; flex-wrap: wrap; gap: 44px 56px; align-items: flex-start">
<div style="flex: 2 1 440px; min-width: 0">
<h3 style="<?= $h3 ?>"><?= $e($w['collaboration']['title']) ?></h3>
<p style="margin: 12px 0 22px; font-size: 18px"><?= $e($w['collaboration']['intro']) ?></p>
<ul style="margin: 0; padding: 0; list-style: none; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 230px), 1fr)); gap: 24px 40px">
<?= implode('', array_map($item, $w['collaboration']['items'])) ?>
</ul>
</div>
<div style="flex: 1 1 240px; min-width: 0">
<h3 style="<?= $h3 ?>"><?= $e($w['training']['title']) ?></h3>
<p style="margin: 12px 0 22px; font-size: 18px"><?= $e($w['training']['intro']) ?></p>
<ul style="margin: 0; padding: 0; list-style: none; display: flex; flex-direction: column; gap: 24px">
<?= implode('', array_map($item, $w['training']['items'])) ?>
</ul>
</div>
<div style="flex: 1 1 240px; min-width: 0">
<h3 style="<?= $h3 ?>"><?= $e($w['services']['title']) ?></h3>
<div class="empty-box" style="margin-top: 22px; font-size: 17px; line-height: 1.5"><p style="margin: 0 0 8px; font-family: Figtree, Calibri, sans-serif; font-size: 18px; font-weight: 500; color: #003057"><?= $e($w['services']['heading']) ?></p><p style="margin: 0"><?= bur_inline($w['services']['text']) ?></p></div>
</div>
</div>
</div>
</section>

<section id="equipment" class="band wrap" aria-labelledby="eq" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px; box-sizing: border-box">
<h2 class="h2" id="eq" style="<?= $h2 ?>">Equipment</h2>
<div class="empty-box" style="background: #FFFFFF; display: flex; flex-wrap: wrap; gap: 16px 48px; align-items: center; justify-content: space-between">
<div style="flex: 1 1 420px; min-width: 0"><p style="margin: 0 0 8px; font-family: Figtree, Calibri, sans-serif; font-size: 24px; font-weight: 400; color: #003057"><?= $e($t['equipment']['heading']) ?></p><p style="margin: 0; font-size: 19px; line-height: 1.5; max-width: 620px"><?= bur_inline($t['equipment']['text']) ?></p></div>
<a href="#work-in-lab" style="font-family: Figtree, Calibri, sans-serif; font-size: 16px; display: inline-flex; align-items: center; min-height: 44px"><?= $e($t['equipment']['link']) ?></a>
</div>
</section>

<section style="background: #F5F5F5" aria-labelledby="people">
<div class="band wrap" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px; box-sizing: border-box">
<div style="display: flex; flex-wrap: wrap; gap: 44px 64px; align-items: flex-start">
<div style="flex: 1 1 380px; min-width: 0">
<h2 class="h2" id="people" style="<?= $h2 ?>">People</h2>
<?php $lead = $t['people']['lead']; ?>
<a class="person" href="<?= esc_url(bur_url($lead['page'])) ?>" style="display: flex; gap: 20px; align-items: center; text-decoration: none; color: #404040; font-family: Figtree, Calibri, sans-serif; min-height: 44px">
<img src="<?= $img($lead['photo']) ?>" alt="" style="display: block; width: 104px; height: 104px; border-radius: 50%; flex: 0 0 auto; object-fit: cover; object-position: 50% 18%; background: #ECECEC">
<span style="display: flex; flex-direction: column; gap: 2px; min-width: 0"><span class="card-title" style="font-size: 24px; color: #003057; text-decoration: underline; text-underline-offset: 4px; text-decoration-color: #9DB2C5"><?= $e($lead['name']) ?></span><span style="font-size: 16px"><?= $e($lead['role']) ?></span><span style="font-size: 15px; color: #5C5C5C"><?= $e($lead['note']) ?></span></span>
</a>
<?php foreach ($t['people']['others'] as $o): ?><div style="margin-top: 20px; font-family: Figtree, Calibri, sans-serif; padding-top: 16px; border-top: 1px solid #D4D4D4"><p style="margin: 0; font-size: 20px; color: #003057"><?= $e($o['name']) ?></p><p style="margin: 2px 0 0; font-size: 16px"><?= $e($o['role']) ?></p><p style="margin: 0; font-size: 15px; color: #5C5C5C"><?= $e($o['note']) ?></p></div><?php endforeach; ?>
<p style="margin: 20px 0 0; font-size: 18px; line-height: 1.5"><?= bur_inline($t['people']['rest']) ?></p>
</div>
<div style="flex: 1 1 380px; min-width: 0">
<h2 id="underway" class="h2" style="<?= $h2 ?>">Research under way</h2>
<ul style="margin: 0; padding: 0; list-style: none; border-bottom: 1px solid #D4D4D4">
<?php foreach ($t['underway'] as $u): ?><li class="job"><span style="font-family: Figtree, Calibri, sans-serif; font-size: 12px; font-weight: 600; letter-spacing: 0.075em; text-transform: uppercase; color: #5C5C5C"><?= $e($u['kind']) ?></span><span style="font-family: Figtree, Calibri, sans-serif; font-size: 20px; line-height: 1.3; color: #003057"><?= $e($u['title']) ?></span><span style="font-size: 18px; line-height: 1.45"><?= bur_inline($u['text']) ?></span></li><?php endforeach; ?>
</ul>
</div>
</div>
<figure style="margin: 52px 0 0">
<img src="<?= $img($t['people']['group_photo']['file']) ?>" alt="<?= $a($t['people']['group_photo']['alt']) ?>" width="1400" height="801" style="display: block; width: 100%; height: auto; aspect-ratio: 2.1 / 1; object-fit: cover; object-position: 50% 42%; background: #ECECEC">
<figcaption style="margin-top: 10px; font-family: Figtree, Calibri, sans-serif; font-size: 14px; color: #5C5C5C"><?= $e($t['people']['group_photo']['caption']) ?></figcaption>
</figure>
</div>
</section>

<section class="band wrap" aria-labelledby="backed" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 32px 56px; align-items: center">
<img src="<?= $img($t['support']['photo']['file']) ?>" alt="<?= $a($t['support']['photo']['alt']) ?>" width="744" height="583" style="display: block; flex: 1 1 360px; min-width: 0; max-width: 100%; height: auto; aspect-ratio: 744 / 583; background: #ECECEC">
<div style="flex: 1 1 400px; min-width: 0; display: flex; flex-direction: column; gap: 14px; align-items: flex-start">
<h2 id="backed" class="h2" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.15; color: #003057; letter-spacing: -0.005em"><?= $e($t['support']['heading']) ?></h2>
<?php foreach ($t['support']['text'] as $i => $p): ?><p style="margin: 0; font-size: <?= $i ? 19 : 20 ?>px; line-height: 1.55"><?= bur_inline($p) ?></p><?php endforeach; ?>
<?php $l = $t['support']['link']; ?>
<a href="<?= esc_url($l['url']) ?>" target="_blank" rel="noopener" aria-label="<?= $a(bur_new_tab($l['aria'] ?? $l['label'])) ?>" style="font-family: Figtree, Calibri, sans-serif; font-size: 16px; font-weight: 500; display: inline-flex; align-items: center; min-height: 44px"><?= $e($l['label']) ?> ↗</a>
</div>
</section>

<?= bur_access_costs('breast-cancer-lab', $r['email']) ?>

<section id="access" class="on-gold" aria-labelledby="how" style="background: #EAAA00; color: #003057">
<div class="band wrap" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 32px 64px; align-items: flex-start">
<div style="flex: 1 1 300px; min-width: 0; display: flex; flex-direction: column; gap: 20px; align-items: flex-start">
<h2 id="how" class="h2" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.1; letter-spacing: -0.005em"><?= $e($t['how_to']['heading']) ?></h2>
<a class="btn-navy" href="<?= $mailto ?>"><?= $e($t['how_to']['button']) ?></a>
<a href="<?= esc_url(bur_url('partner')) ?>" style="font-family: Figtree, Calibri, sans-serif; font-size: 16px; font-weight: 500; color: #003057; display: inline-flex; align-items: center; min-height: 44px"><?= $e($t['how_to']['partner_link']) ?></a>
</div>
<ol style="flex: 2 1 480px; min-width: 0; margin: 0; padding: 0; list-style: none; display: flex; flex-direction: column; gap: 22px">
<?php foreach ($t['how_to']['steps'] as $i => $st): ?><li style="display: flex; gap: 20px; align-items: baseline"><span aria-hidden="true" style="flex: 0 0 auto; width: 36px; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 40px; line-height: 1"><?= $i + 1 ?></span><span style="font-size: 21px; line-height: 1.45; min-width: 0"><?= bur_inline($st) ?></span></li><?php endforeach; ?>
</ol>
</div>
</section>

<section class="band wrap" aria-labelledby="contact" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px 40px; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 32px 64px; align-items: flex-start">
<div style="flex: 1 1 320px; min-width: 0; display: flex; flex-direction: column; gap: 20px">
<h2 id="contact" class="h2" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.15; color: #003057; letter-spacing: -0.005em">Contact and location</h2>
<div style="font-family: Figtree, Calibri, sans-serif; font-size: 17px; line-height: 1.5">
<p style="margin: 0; font-size: 20px; color: #003057; font-weight: 500"><?= $e($t['contact']['name']) ?></p>
<p style="margin: 0"><?= $e($t['contact']['role']) ?></p>
<a href="<?= $mailto ?>" style="display: inline-flex; align-items: center; min-height: 44px"><?= $e($r['email']) ?></a>
</div>
<p style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-size: 17px; line-height: 1.5"><?= implode('<br>', array_map($e, $t['contact']['address'])) ?></p>
<p style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-size: 17px"><a href="<?= esc_url($r['website']) ?>" target="_blank" rel="noopener" aria-label="<?= $a(bur_new_tab($t['contact']['website']['aria'])) ?>" style="display: inline-flex; align-items: center; min-height: 44px"><?= $e($t['contact']['website']['label']) ?> ↗</a></p>
</div>
<section style="flex: 1 1 420px; min-width: 0; font-family: Figtree, Calibri, sans-serif; background: #F5F5F5; padding: 20px 24px" aria-labelledby="note">
<h2 id="note" style="margin: 0 0 8px; font-weight: 500; font-size: 16px; color: #003057"><?= $e($t['awaiting']['title']) ?></h2>
<ul style="margin: 0; padding: 0 0 0 18px; font-size: 14px; line-height: 1.5; color: #404040; display: flex; flex-direction: column; gap: 4px">
<?php foreach ($t['awaiting']['items'] as $x): ?><li><?= bur_inline($x) ?></li><?php endforeach; ?>
</ul>
<p style="margin: 10px 0 0; font-size: 13px; color: #5C5C5C"><?= $e($t['awaiting']['note']) ?></p>
</section>
</section>
</div>
<div aria-hidden="true" class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 0 32px 56px; box-sizing: border-box"><img src="<?= esc_url(bur_asset('img/wheat-navy.webp')) ?>" alt="" style="display: block; width: 100%; max-width: 720px; height: auto; margin: 0 auto"></div>
<?php get_footer(); ?>
