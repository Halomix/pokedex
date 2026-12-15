<?php
/**
 * Dr. Majumder's profile. Ported from site/src/pages/people/mousumi-majumder.astro.
 * The words come from her "Page text" entry (content/pages/mousumi-majumder.yaml); her intro line,
 * email and links from her research record (records.csv). This file is the layout only.
 */
defined('ABSPATH') || exit;

$t = get_query_var('bur_text');
$r = bur_record('mousumi-majumder') ?? [];
$e = fn($s) => esc_html((string) $s);
$a = fn($s) => esc_attr((string) $s);
$crumbs = array_slice($t['breadcrumb'], 0, -1);
$here = end($t['breadcrumb']);
$h2 = 'margin: 0 0 16px; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.15; color: #003057; letter-spacing: -0.005em';
$email = $r['email'] ?? '';

/** A quote box's caption: source, then its link if it has one. */
$cite = function (array $q) use ($e, $a) {
	$out = $e($q['source']);
	if (!empty($q['link'])) $out .= ' <a href="' . esc_url($q['link']['url']) . '" target="_blank" rel="noopener" aria-label="'
		. $a(bur_new_tab($q['link']['aria'] ?? $q['link']['label'])) . '">' . $e($q['link']['label']) . '</a>';
	return $out;
};

/** The "Links" block, from the link columns of her research record. As ProfileLinks.astro. */
$links = [];
foreach ([['website', 'Website'], ['orcid', 'ORCID'], ['google_scholar', 'Google Scholar'], ['linkedin', 'LinkedIn'],
	['x', 'X'], ['youtube', 'YouTube'], ['instagram', 'Instagram'], ['researchgate', 'ResearchGate']] as [$k, $label]) {
	if (!empty($r[$k])) $links[] = ['label' => $label, 'url' => $r[$k],
		'aria' => ($k === 'website' ? "Website of {$r['name']}" : "{$r['name']} on $label") . ' (opens in a new tab)'];
}

get_header(null, ['current' => 'People']);
?>
<nav class="wrap" aria-label="Breadcrumb" style="max-width: 1200px; margin: 0 auto; padding: 12px 32px; font-family: Figtree, Calibri, sans-serif; font-size: 14px; color: #404040"><?php foreach ($crumbs as $c): ?><a href="#"><?= $e($c) ?></a> / <?php endforeach; ?><?= $e($here) ?></nav>

<section class="on-navy" style="background: #003057; color: #FFFFFF">
<div class="wrap hero-pad prof-hero" style="max-width: 1200px; margin: 0 auto; padding: 56px 32px; display: flex; flex-wrap: wrap; gap: 56px; align-items: center">
<img src="<?= esc_url(bur_asset('img/' . $t['photo']['file'])) ?>" alt="<?= $a($t['photo']['alt']) ?>" width="260" height="325" style="display: block; width: 260px; height: auto; aspect-ratio: 4 / 5; object-fit: cover; object-position: 50% 30%; background: #11426E; flex: 0 0 auto; border-bottom: 6px solid #EAAA00">
<div style="flex: 1 1 520px; min-width: 0; display: flex; flex-direction: column; gap: 20px">
<p style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-size: 14px; letter-spacing: 0.075em; text-transform: uppercase; color: #FDBF42; display: flex; flex-wrap: wrap; align-items: center; gap: 6px 14px" class="kick"><?php foreach ($t['kicker'] as $i => $k): ?><?php if ($i > 0): ?><span class="kick-sep" aria-hidden="true" style="width: 1px; height: 14px; background: #5B7894"></span><?php endif; ?><span><?= $e($k) ?></span><?php endforeach; ?></p>
<h1 class="h1" style="margin: -6px 0 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 60px; line-height: 1.02; letter-spacing: -0.005em"><?= $e($t['name']) ?><?php if (!empty($t['name_suffix'])): ?><span style="font-size: 30px; font-weight: 400; color: #C9D3DF; letter-spacing: 0"><?= $e($t['name_suffix']) ?></span><?php endif; ?></h1>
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

<section aria-labelledby="backers" style="background: #F5F5F5">
<div class="wrap band" style="max-width: 1200px; margin: 0 auto; padding: 48px 32px 52px; box-sizing: border-box">
<div style="display: flex; flex-wrap: wrap; align-items: baseline; gap: 4px 32px; margin-bottom: 28px">
<h2 id="backers" class="h2" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.15; color: #003057; letter-spacing: -0.005em">Who backs this work</h2>
<p style="margin: 0; font-size: 19px; line-height: 1.4; max-width: 640px"><?= $e($t['backers']['intro']) ?></p>
</div>
<ul class="strip-grid" style="margin: 0; padding: 0; list-style: none">
<?php foreach ($t['backers']['list'] as $b): ?><li style="border-top: 3px solid #003057; padding-top: 14px; min-width: 0"><p style="margin: 0 0 4px; font-family: Figtree, Calibri, sans-serif; font-size: 19px; font-weight: 500; line-height: 1.3; color: #003057"><?= $e($b['name']) ?></p><p style="margin: 0; font-size: 18px; line-height: 1.45"><?= bur_inline($b['text']) ?></p></li><?php endforeach; ?>
</ul>
</div>
</section>

<div class="pclip"><div class="pshell"><section class="main-pad" aria-labelledby="about" style="padding: 64px 0 72px"><div>
<h2 class="h2" id="about" style="<?= $h2 ?>">About</h2>
<div style="font-size: 19px; line-height: 1.6; display: flex; flex-direction: column; gap: 12px; max-width: 700px">
<?php foreach ($t['about'] as $p): ?><p style="margin: 0"><?= bur_inline($p) ?></p><?php endforeach; ?>
</div>
<ul style="margin: 20px 0 0; padding: 0; list-style: none; display: flex; flex-wrap: wrap; gap: 8px; font-family: Figtree, Calibri, sans-serif">
<?php foreach ($t['topics'] as $k): ?><li style="background: #ECECEC; padding: 6px 12px; font-size: 14px"><?= $e($k) ?></li><?php endforeach; ?>
</ul>
<figure style="margin: 28px 0 0; background: #F5F5F5; padding: 24px 28px; max-width: 680px">
<blockquote style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-size: 21px; line-height: 1.4; color: #003057"><?= bur_inline($t['quote']['text']) ?></blockquote>
<figcaption style="margin-top: 12px; font-family: Figtree, Calibri, sans-serif; font-size: 14px; color: #5C5C5C"><?= $cite($t['quote']) ?></figcaption>
</figure>
</div></section><aside class="paside" aria-label="Profile summary">
<nav aria-label="On this page" style="font-family: Figtree, Calibri, sans-serif">
<p style="margin: 0 0 12px; font-weight: 400; font-size: 22px; color: #003057">On this page</p>
<ul style="margin: 0; padding: 0; list-style: none; border-top: 1px solid #E3E3E3; font-size: 16px">
<?php foreach ([['research', 'What her research is about'], ['milestones', 'Milestones'], ['pubs', 'Selected publications'], ['partners', 'Partners'],
	['news', 'In the news'], ['career', 'Career and education'], ['contact', $t['contact']['heading']]] as [$id, $label]): ?>
<li style="border-bottom: 1px solid #E3E3E3"><a href="#<?= $id ?>" style="display: flex; align-items: center; min-height: 44px"><?= $e($label) ?></a></li>
<?php endforeach; ?>
</ul>
</nav>
<div class="psticky" style="font-family: Figtree, Calibri, sans-serif">
<section aria-labelledby="glance">
<h2 id="glance" style="margin: 0 0 12px; font-family: Figtree, Calibri, sans-serif; font-weight: 400; font-size: 22px; color: #003057">At a glance</h2>
<dl style="margin: 0; border-top: 1px solid #E3E3E3; font-size: 16px">
<?php foreach ([...$t['at_a_glance'], ['label' => 'Email', 'value' => $email]] as $g): ?><div style="display: flex; gap: 12px; padding: 10px 0; border-bottom: 1px solid #E3E3E3"><dt style="width: 84px; flex: 0 0 auto; font-size: 12px; font-weight: 600; letter-spacing: 0.075em; text-transform: uppercase; color: #5C5C5C; padding-top: 3px"><?= $e($g['label']) ?></dt><dd style="margin: 0; min-width: 0; overflow-wrap: anywhere"><?= $e($g['value']) ?></dd></div><?php endforeach; ?>
<div style="display: flex; gap: 12px; padding: 10px 0; border-bottom: 1px solid #E3E3E3"><dt style="width: 84px; flex: 0 0 auto; font-size: 12px; font-weight: 600; letter-spacing: 0.075em; text-transform: uppercase; color: #5C5C5C; padding-top: 7px">Open to</dt><dd style="margin: 0; min-width: 0"><ul style="margin: 0; padding: 0; list-style: none; display: flex; flex-wrap: wrap; gap: 6px">
<?php foreach ($t['available_for'] as $c): $p = !empty($c['pending']); ?><li class="<?= $p ? 'chip-a pending' : 'chip-a' ?>"><?= bur_tick(12, '#003057') ?><?= $e($c['label']) ?><?= $p ? ' (to confirm)' : '' ?></li><?php endforeach; ?>
</ul></dd></div>
</dl>
</section>
<?php if ($links): ?>
<section aria-labelledby="links">
<h2 id="links" style="margin: 0 0 4px; font-family: Figtree, Calibri, sans-serif; font-weight: 400; font-size: 22px; color: #003057">Links</h2>
<ul class="plist">
<?php foreach ($links as $l): ?><li style="border-bottom: 1px solid #E3E3E3"><a class="plink" href="<?= esc_url($l['url']) ?>" target="_blank" rel="noopener" aria-label="<?= $a($l['aria']) ?>"><span><?= $e($l['label']) ?></span><svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M8 7h9v9"></path></svg></a></li><?php endforeach; ?>
</ul>
</section>
<?php endif; ?>
</div>
</aside><section class="bleed" style="--bg: #F5F5F5"><div class="wrap band" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px 72px; box-sizing: border-box"><section aria-labelledby="research">
<h2 class="h2" id="research" style="<?= $h2 ?>">What her research is about</h2>
<p style="margin: 0 0 36px; font-size: 21px; line-height: 1.5; max-width: 760px"><?= $e($t['research']['intro']) ?></p>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 440px), 1fr)); gap: 48px 64px; align-items: start">
<?php foreach ($t['research']['themes'] as $th): ?>
<div>
<h3 style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 500; font-size: 24px; color: #003057; padding-bottom: 10px; border-bottom: 3px solid #EAAA00; display: inline-block; max-width: 100%"><?= $e($th['title']) ?></h3>
<div style="margin-top: 18px; font-size: 19px; line-height: 1.6; display: flex; flex-direction: column; gap: 12px; max-width: 700px">
<?php foreach ($th['text'] as $p): ?><p style="margin: 0"><?= bur_inline($p) ?></p><?php endforeach; ?>
</div>
<?php if (!empty($th['progress'])): $g = $th['progress']; ?>
<figure style="margin: 28px 0 0; max-width: 700px; font-family: Figtree, Calibri, sans-serif">
<div role="img" aria-label="<?= $a($g['label']) ?>" style="height: 16px; background: #DADADA"><div style="width: <?= (float) $g['percent'] ?>%; height: 100%; background: #003057"></div></div>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; gap: 4px 24px; margin-top: 8px; font-size: 16px; color: #003057"><span><b style="font-weight: 600"><?= $e($g['done']) ?></b> <?= $e($g['done_text']) ?></span><span><b style="font-weight: 600"><?= $e($g['goal']) ?></b> <?= $e($g['goal_text']) ?></span></div>
<figcaption style="margin-top: 10px; font-size: 14px; line-height: 1.45; color: #5C5C5C"><?= $e($g['caption']) ?></figcaption>
</figure>
<?php endif; ?>
<figure style="margin: 28px 0 0; background: #FFFFFF; padding: 24px 28px">
<blockquote style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-size: 21px; line-height: 1.4; color: #003057"><?= bur_inline($th['quote']['text']) ?></blockquote>
<figcaption style="margin-top: 12px; font-family: Figtree, Calibri, sans-serif; font-size: 14px; color: #5C5C5C"><?= $cite($th['quote']) ?></figcaption>
</figure>
</div>
<?php endforeach; ?>
</div>
</section></div></section><section><div class="wrap band" style="max-width: 1200px; margin: 0 auto; padding: 72px 32px 64px; box-sizing: border-box"><div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 420px), 1fr)); gap: 56px 72px; align-items: start"><section aria-labelledby="milestones">
<h2 class="h2" id="milestones" style="<?= $h2 ?>">Milestones</h2>
<ol class="tl">
<?php foreach ($t['milestones'] as $m): ?><li><p style="margin: 0 0 4px; font-family: Figtree, Calibri, sans-serif; font-size: 17px; font-weight: 600; color: #003057"><?= $e($m['date']) ?></p><p style="margin: 0; font-size: 19px; line-height: 1.5; max-width: 640px"><?= bur_inline($m['text']) ?></p></li><?php endforeach; ?>
</ol>
</section><section aria-labelledby="where">
<?php $w = $t['where_i_work']; ?>
<h2 class="h2" id="where" style="<?= $h2 ?>">Where I work</h2>
<div class="lab-split" style="display: flex; flex-direction: column; gap: 24px; align-items: stretch">
<img src="<?= esc_url(bur_asset('img/' . $w['photo']['file'])) ?>" alt="<?= $a($w['photo']['alt']) ?>" width="640" height="437" style="display: block; flex: 1 1 300px; min-width: 0; max-width: 100%; width: 100%; max-width: 560px; height: auto; background: #ECECEC">
<div style="flex: 1 1 320px; min-width: 0; display: flex; flex-direction: column; gap: 14px">
<p style="margin: 0; font-size: 19px; line-height: 1.55"><?= bur_inline($w['text']) ?></p>
<a class="lab-card" href="<?= esc_url(bur_url($w['facility'])) ?>" style="display: flex; gap: 14px; align-items: center; padding: 12px 0; border-top: 1px solid #E3E3E3; border-bottom: 1px solid #E3E3E3; text-decoration: none; color: #404040; font-family: Figtree, Calibri, sans-serif">
<img src="<?= esc_url(bur_asset('img/' . $w['thumb'])) ?>" alt="" style="display: block; width: 72px; height: 72px; flex: 0 0 auto; object-fit: cover; object-position: 78% 60%; background: #ECECEC">
<span style="flex: 1 1 auto; min-width: 0; display: flex; flex-direction: column; gap: 4px"><span style="font-size: 12px; font-weight: 600; letter-spacing: 0.075em; text-transform: uppercase; color: #005283"><?= $e($w['label']) ?></span><span class="card-title" style="font-size: 19px; line-height: 1.3; color: #003057"><?= $e($w['name']) ?></span></span>
<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#003057" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex: 0 0 auto"><path d="M9 6l6 6-6 6"></path></svg>
</a>
</div>
</div>
</section></div></div></section><section class="bleed bleed-top" style="--bg: #FFFFFF"><div class="wrap band" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px 72px; box-sizing: border-box"><section aria-labelledby="pubs">
<?php $pubs = $t['publications']; ?>
<h2 class="h2" id="pubs" style="<?= $h2 ?>">Selected publications</h2>
<p style="margin: 0 0 20px; font-size: 19px; line-height: 1.5; max-width: 700px"><?= $e($pubs['intro']) ?></p>
<ul style="margin: 0; padding: 0; list-style: none; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 480px), 1fr)); gap: 0 56px; border-top: 1px solid #E3E3E3">
<?php foreach ($pubs['list'] as $p): ?><li class="row-a"><span style="font-family: Figtree, Calibri, sans-serif; font-size: 16px; font-weight: 600; color: #003057"><?= $e($p['year']) ?></span>
<span style="min-width: 0; display: flex; flex-direction: column; gap: 2px"><a class="t" href="<?= esc_url($p['url']) ?>" target="_blank" rel="noopener" aria-label="<?= $a(bur_new_tab("{$p['title']} ({$p['journal']}, {$p['year']})")) ?>" style="font-family: Figtree, Calibri, sans-serif; font-size: 18px; line-height: 1.35"><?= $e($p['title']) ?> ↗</a>
<span style="font-family: Figtree, Calibri, sans-serif; font-size: 14px; color: #5C5C5C"><i><?= $e($p['journal']) ?></i></span>
<span style="font-size: 18px; line-height: 1.45; margin-top: 4px"><?= bur_inline($p['summary']) ?></span></span></li><?php endforeach; ?>
</ul>
<p style="margin: 16px 0 0; font-family: Figtree, Calibri, sans-serif; font-size: 16px; display: flex; flex-wrap: wrap; gap: 0 32px"><a href="<?= esc_url($pubs['more']['url']) ?>" target="_blank" rel="noopener" aria-label="<?= $a(bur_new_tab($pubs['more']['aria'] ?? $pubs['more']['label'])) ?>" style="display: inline-flex; align-items: center; min-height: 44px"><?= $e($pubs['more']['label']) ?> ↗</a></p>
</section></div></section><section class="bleed" style="--bg: #F5F5F5"><div class="wrap band" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px 72px; box-sizing: border-box"><section aria-labelledby="partners">
<h2 class="h2" id="partners" style="<?= $h2 ?>">Partners</h2>
<ul style="margin: 0; padding: 0; list-style: none; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr)); gap: 24px 40px">
<?php foreach ($t['partners'] as $p): ?><li style="min-width: 0; border-top: 1px solid #D4D4D4; padding-top: 12px"><p style="margin: 0 0 4px; font-family: Figtree, Calibri, sans-serif; font-size: 18px; font-weight: 500; line-height: 1.3; color: #003057"><?= $e($p['name']) ?></p><p style="margin: 0; font-size: 18px; line-height: 1.45"><?= bur_inline($p['text']) ?></p></li><?php endforeach; ?>
</ul>
</section></div></section><section><div class="wrap band" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px 72px; box-sizing: border-box"><section aria-labelledby="news">
<h2 class="h2" id="news" style="<?= $h2 ?>">In the news</h2>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 460px), 1fr)); gap: 36px 56px; align-items: start"><div><h3 style="margin: 0 0 4px; font-family: Figtree, Calibri, sans-serif; font-weight: 400; font-size: 22px; color: #003057">Brandon University News</h3>
<ul style="margin: 0; padding: 0; list-style: none; border-top: 1px solid #E3E3E3; margin-top: 12px">
<?php foreach ($t['news']['bu'] as $n): ?><li class="row-a"><span style="font-family: Figtree, Calibri, sans-serif; font-size: 14px; color: #5C5C5C"><?= $e($n['date']) ?></span><a class="t" href="<?= esc_url($n['url']) ?>" target="_blank" rel="noopener" aria-label="<?= $a(bur_new_tab("{$n['title']} (BU News)")) ?>" style="font-size: 18px; line-height: 1.4"><?= $e($n['title']) ?> ↗</a></li><?php endforeach; ?>
</ul>
</div><div><h3 style="margin: 0 0 4px; font-family: Figtree, Calibri, sans-serif; font-weight: 400; font-size: 22px; color: #003057">Other outlets</h3>
<ul style="margin: 12px 0 0; padding: 0; list-style: none; border-top: 1px solid #E3E3E3">
<?php foreach ($t['news']['other'] as $n): ?><li class="row-a"><span style="font-family: Figtree, Calibri, sans-serif; font-size: 14px; color: #5C5C5C"><?= $e($n['date']) ?></span><span style="min-width: 0; display: flex; flex-direction: column"><span style="font-family: Figtree, Calibri, sans-serif; font-size: 12px; font-weight: 600; letter-spacing: 0.075em; text-transform: uppercase; color: #5C5C5C"><?= $e($n['outlet']) ?></span><a class="t" href="<?= esc_url($n['url']) ?>" target="_blank" rel="noopener" aria-label="<?= $a(bur_new_tab("{$n['title']} ({$n['outlet']})")) ?>" style="font-size: 18px; line-height: 1.4"><?= $e($n['title']) ?> ↗</a></span></li><?php endforeach; ?>
</ul></div></div>
</section></div></section>
<section class="bleed" style="--bg: #F5F5F5" aria-labelledby="career"><div class="wrap band" style="max-width: 1200px; margin: 0 auto; padding: 56px 32px 64px; box-sizing: border-box">
<h2 class="h2" id="career" style="margin: 0 0 12px; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.15; color: #003057; letter-spacing: -0.005em">Career and education</h2>
<p style="margin: 0 0 20px; font-size: 19px; line-height: 1.5; max-width: 700px"><?= $e($t['career']['intro']) ?></p>
<details>
<summary class="cv-sum"><span class="cv-closed">Show degrees and positions</span><span class="cv-open">Hide degrees and positions</span><svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"></path></svg></summary>
<ol class="cv-list">
<?php foreach ($t['career']['list'] as $c): $y = $c['years'] ?? null; ?><li class="row-a"><span style="font-family: Figtree, Calibri, sans-serif; font-size: 16px; font-weight: 600; color: #003057" class="<?= $y ? '' : 'cv-omit' ?>"><?= $e($y ?? 'Year omitted') ?></span><span style="min-width: 0; display: flex; flex-direction: column; gap: 2px"><span style="font-family: Figtree, Calibri, sans-serif; font-size: 18px; line-height: 1.35; color: #003057"><?= $e($c['title']) ?></span><span style="font-size: 18px; line-height: 1.45"><?= bur_inline($c['text']) ?></span></span></li><?php endforeach; ?>
</ol>
</details>
</div></section>
</div></div>
<?php $ct = $t['contact']; ?>
<section id="contact" class="on-gold" aria-labelledby="work" style="background: #EAAA00; color: #003057">
<div class="wrap band" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px; box-sizing: border-box">
<div style="display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 20px 40px; margin-bottom: 40px">
<div style="display: flex; flex-direction: column; gap: 10px; max-width: 640px">
<h2 id="work" class="h2" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.1; letter-spacing: -0.005em"><?= $e($ct['heading']) ?></h2>
<p style="margin: 0; font-size: 20px; line-height: 1.4"><?= $e($ct['before']) ?> <a class="ul" href="mailto:<?= $a($email) ?>"><?= $e($email) ?></a> <?= $e($ct['after']) ?></p>
</div>
<a class="btn-navy" href="mailto:<?= $a($email) ?>"><?= $e($ct['button']) ?></a>
</div>
<div class="cta-grid">
<?php foreach ($ct['cards'] as $c): ?>
<div style="display: flex; flex-direction: column; gap: 10px; align-items: flex-start">
<h3 style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 600; font-size: 20px"><?= $e($c['title']) ?></h3>
<p style="margin: 0; font-size: 18px; line-height: 1.5"><?= bur_inline($c['text']) ?></p>
<?php if (!empty($c['link'])): ?><a class="ul" href="<?= esc_url($c['link']['url']) ?>" target="_blank" rel="noopener" aria-label="<?= $a(bur_new_tab($c['link']['aria'] ?? $c['link']['label'])) ?>" style="display: inline-flex; align-items: center; min-height: 44px; font-family: Figtree, Calibri, sans-serif; font-size: 16px"><?= $e($c['link']['label']) ?> ↗</a><?php endif; ?>
</div>
<?php endforeach; ?>
</div>
</div>
</section>

<div style="background: #FFFFFF"><div class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 40px 32px 40px; box-sizing: border-box"><section style="font-family: Figtree, Calibri, sans-serif; background: #F5F5F5; padding: 20px 24px; max-width: 720px" aria-labelledby="note">
<h2 id="note" style="margin: 0 0 8px; font-weight: 500; font-size: 15px; color: #003057"><?= $e($t['awaiting']['title']) ?></h2>
<ul style="margin: 0; padding: 0 0 0 18px; font-size: 13px; line-height: 1.5; color: #404040; display: flex; flex-direction: column; gap: 4px">
<?php foreach ($t['awaiting']['items'] as $x): ?><li><?= bur_inline($x) ?></li><?php endforeach; ?>
</ul>
<p style="margin: 10px 0 0; font-size: 13px; color: #5C5C5C"><?= $e($t['awaiting']['note']) ?></p>
</section></div></div>
<div class="wrap" aria-hidden="true" style="max-width: 1200px; margin: 0 auto; padding: 0 32px 56px; box-sizing: border-box"><img src="<?= esc_url(bur_asset('img/wheat-navy.webp')) ?>" alt="" style="display: block; width: 100%; max-width: 720px; height: auto; margin: 0 auto"></div>
<?php get_footer();
