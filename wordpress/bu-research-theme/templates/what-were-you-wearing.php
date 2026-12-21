<?php
/**
 * The "What Were You Wearing?" project page. Ported from site/src/pages/projects/what-were-you-wearing.astro.
 * The words come from its "Page text" entry (content/pages/what-were-you-wearing.yaml); its title, summary and
 * department from its project entry (projects.csv). Layout only.
 */
defined('ABSPATH') || exit;

$t = get_query_var('bur_text');
$p = bur_project('what-were-you-wearing');
if (!$p) throw new RuntimeException('No published project "what-were-you-wearing".');
$e = fn($s) => esc_html((string) $s);
$href = fn($route) => $route ? esc_url(bur_url($route)) : '#';
$sep = '<span aria-hidden="true" style="display: inline-block; width: 1px; height: 10px; background: #9AA6B2; margin: 0 6px; vertical-align: -1px"></span>';
$h2 = 'margin: 0 0 16px; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; color: var(--navy); letter-spacing: -0.005em';
$h2_side = 'margin: 0 0 12px; font-family: Figtree, Calibri, sans-serif; font-weight: 400; font-size: 22px; color: var(--navy)';
$todo = 'margin: 0; font-size: 15px; line-height: 1.45; border: 1px dashed #B5B5B5; color: var(--muted); padding: 14px 16px; box-sizing: border-box';
$dt3 = 'font-size: 13px; letter-spacing: 0.075em; text-transform: uppercase; color: var(--gold-light)';
$row = 'display: flex; gap: 16px; padding: 10px 0; border-bottom: 1px solid var(--rule)';
$dt = 'width: 96px; flex: 0 0 auto; font-size: 13px; font-weight: 600; letter-spacing: 0.075em; text-transform: uppercase; color: var(--muted); padding-top: 3px';

set_query_var('bur_title', $p['title']);
set_query_var('bur_description', $p['summary']);
get_header(null, ['current' => 'Projects']);
?>
<nav aria-label="Breadcrumb" class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 12px 32px; box-sizing: border-box; font-family: Figtree, Calibri, sans-serif; font-size: 15px; color: var(--text)"><a href="<?= esc_url(bur_url('projects')) ?>">Projects</a> / <?= $e($p['title']) ?></nav>

<section class="on-navy" style="background: var(--navy); color: #FFFFFF">
<div class="wrap hero-pad proj-hero" style="max-width: 1200px; margin: 0 auto; padding: 56px 32px; box-sizing: border-box; display: flex; flex-wrap: wrap-reverse; gap: 48px; align-items: center">
<div style="flex: 1 1 480px; min-width: 0; display: flex; flex-direction: column; gap: 20px">
<h1 class="h1" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 60px; line-height: 1.02; letter-spacing: -0.005em"><?= $e($p['title']) ?></h1>
<p class="lead" style="margin: 0; font-size: 28px; line-height: 1.35; max-width: 600px"><?= $e($p['summary']) ?></p>
<dl class="dl3" style="margin: 4px 0 0; display: grid; grid-template-columns: auto auto minmax(0, 1fr); gap: 16px 40px; font-family: Figtree, Calibri, sans-serif; border-top: 1px solid #23507A; padding-top: 16px">
<div><dt style="<?= $dt3 ?>">Status</dt><dd style="margin: 4px 0 0; font-size: 17px; display: flex; align-items: center; gap: 8px"><span aria-hidden="true" style="width: 9px; height: 9px; border-radius: 50%; background: var(--gold); display: inline-block"></span><?= $e($t['status']) ?></dd></div>
<div><dt style="<?= $dt3 ?>"><?= $e($t['lead']['label']) ?></dt><dd style="margin: 4px 0 0; font-size: 17px"><a href="<?= esc_url(bur_url($t['lead']['person'])) ?>" style="color: #FFFFFF; text-underline-offset: 4px; display: inline-flex; align-items: center; min-height: 24px"><?= $e($t['lead']['name']) ?></a></dd></div>
<div><dt style="<?= $dt3 ?>"><?= $e($t['working_with']['label']) ?></dt><dd style="margin: 4px 0 0; font-size: 17px"><a href="<?= $href($t['working_with']['person'] ?? null) ?>" style="color: #FFFFFF; text-underline-offset: 4px; display: inline-flex; align-items: center; min-height: 24px"><?= $e($t['working_with']['name']) ?></a></dd></div>
</dl>
<div style="display: flex; flex-wrap: wrap; gap: 12px 28px; align-items: center; margin-top: 8px; font-family: Figtree, Calibri, sans-serif">
<a href="#contact" style="background: var(--gold); color: var(--navy); text-decoration: none; font-weight: 600; font-size: 15px; letter-spacing: 0.075em; text-transform: uppercase; padding: 14px 28px; min-height: 48px; box-sizing: border-box; display: inline-flex; align-items: center"><?= $e($t['buttons']['primary']) ?></a>
<a href="<?= esc_url(bur_url('equipment')) ?>" style="color: #FFFFFF; font-size: 15px; text-underline-offset: 4px; display: inline-flex; align-items: center; min-height: 44px"><?= $e($t['buttons']['secondary']) ?></a>
</div>
</div>
<div data-picture-slot="" style="flex: 1 1 420px; aspect-ratio: 16 / 9; background: var(--navy-2); color: #C9D3DF; display: flex; align-items: center; justify-content: center; font-family: Figtree, Calibri, sans-serif; font-size: 15px; border-bottom: 6px solid var(--gold)"><?= $e($t['hero_photo']) ?></div>
</div>
</section>

<div class="wrap main-pad" style="max-width: 1200px; margin: 0 auto; padding: 56px 32px 72px; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 64px; align-items: flex-start">
<div style="flex: 999 1 560px; min-width: 0; display: flex; flex-direction: column; gap: 56px">

<section>
<h2 class="h2" style="<?= $h2 ?>">About the project</h2>
<div style="font-size: 19px; line-height: 1.6; display: flex; flex-direction: column; gap: 12px; max-width: 700px">
<?php foreach ($t['about'] as $x): ?><p style="margin: 0"><?= bur_inline($x) ?></p><?php endforeach; ?>
<?php if (!empty($t['about_todo'])): ?><p style="margin: 0; border: 1px dashed #B5B5B5; color: var(--muted); padding: 14px 16px; box-sizing: border-box"><?= $e($t['about_todo']) ?></p><?php endif; ?>
</div>
</section>

<section>
<h2 class="h2" style="<?= $h2 ?>">Photos and video</h2>
<div style="display: flex; flex-direction: column; gap: 20px">
<div data-picture-slot="" style="width: 100%; aspect-ratio: 16 / 9; background: var(--grey-1); color: var(--text); display: flex; align-items: center; justify-content: center; font-family: Figtree, Calibri, sans-serif; font-size: 15px; text-align: center; padding: 0 16px; box-sizing: border-box"><?= $e($t['media']['video']) ?></div>
<div class="two" style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px">
<?php foreach ($t['media']['photos'] as $x): ?><div data-picture-slot="" style="width: 100%; aspect-ratio: 3 / 2; background: var(--grey-1); color: var(--text); display: flex; align-items: center; justify-content: center; font-family: Figtree, Calibri, sans-serif; font-size: 13px"><?= $e($x) ?></div><?php endforeach; ?>
</div>
</div>
</section>

<section>
<h2 class="h2" style="<?= $h2 ?>">People involved</h2>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr)); gap: 24px; font-family: Figtree, Calibri, sans-serif">
<?php foreach ($t['people'] as $x): ?>
<a class="card" href="<?= $href($x['person'] ?? null) ?>" style="display: flex; gap: 14px; align-items: center; text-decoration: none; color: var(--text)">
<?php if (!empty($x['photo'])): ?><img src="<?= esc_url(bur_photo($x['photo'])) ?>" alt="" style="display: block; width: 72px; height: 72px; flex: 0 0 auto; border-radius: 50%; object-fit: cover; object-position: 50% 30%; background: var(--grey-1)"><?php else: ?><div data-picture-slot="" style="width: 72px; height: 72px; border-radius: 50%; flex: 0 0 auto; background: var(--grey-1); color: var(--text); display: flex; align-items: center; justify-content: center; font-size: 13px">Photo</div><?php endif; ?>
<span style="display: flex; flex-direction: column; gap: 2px"><span style="font-size: 13px; font-weight: 600; letter-spacing: 0.075em; text-transform: uppercase; color: var(--link)"><?= $e($x['label']) ?></span><span class="card-title" style="font-size: 19px; color: var(--navy)"><?= $e($x['name']) ?></span><span style="font-size: 15px"><?= $e($x['role']) ?></span></span>
</a>
<?php endforeach; ?>
</div>
</section>

<section aria-labelledby="pf">
<h2 id="pf" class="h2" style="<?= $h2 ?>">Partners and funding</h2>
<div class="two" style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; font-family: Figtree, Calibri, sans-serif">
<div><h3 style="<?= $h2_side ?>">Partners</h3><p style="<?= $todo ?>"><?= $e($t['partners_todo']) ?></p></div>
<div><h3 style="<?= $h2_side ?>">Funding</h3><p style="<?= $todo ?>"><?= $e($t['funding_todo']) ?></p></div>
</div>
</section>
</div>

<aside style="flex: 1 1 320px; min-width: 0; display: flex; flex-direction: column; gap: 36px">
<section class="on-gold" id="contact" style="background: var(--gold); color: var(--navy); padding: 24px; display: flex; flex-direction: column; gap: 12px">
<h2 style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 500; font-size: 28px; letter-spacing: -0.005em"><?= $e($t['contact']['heading']) ?></h2>
<p style="margin: 0; font-size: 17px; line-height: 1.45"><?= bur_inline($t['contact']['text']) ?></p>
<a href="<?= esc_url(bur_url($t['lead']['person'], '#contact')) ?>" style="background: var(--navy); color: #FFFFFF; text-decoration: none; font-family: Figtree, Calibri, sans-serif; font-weight: 600; font-size: 15px; letter-spacing: 0.075em; text-transform: uppercase; padding: 13px 18px; text-align: center; min-height: 46px; box-sizing: border-box"><?= $e($t['contact']['button']) ?></a>
</section>

<section id="equipment">
<h2 style="<?= $h2_side ?>">Facility and equipment used</h2>
<div style="border-top: 1px solid var(--rule); font-family: Figtree, Calibri, sans-serif">
<?php foreach ($t['used'] as $u): ?><a class="card" href="<?= esc_url(bur_url($u['link'])) ?>" style="display: flex; gap: 14px; align-items: center; padding: 10px 0; border-bottom: 1px solid var(--rule); text-decoration: none; color: var(--text)"><img src="<?= esc_url(bur_photo($u['photo'])) ?>" alt="" style="display: block; width: 56px; height: 56px; flex: 0 0 auto; object-fit: cover; background: var(--grey-1)"><div style="flex: 1 1 auto; display: flex; flex-direction: column; gap: 2px; min-width: 0"><span class="card-title" style="font-size: 17px; color: var(--navy)"><?= $e($u['name']) ?></span><span style="font-size: 13px"><?= implode($sep, array_map($e, $u['place'])) ?></span></div><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#003057" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex: 0 0 auto"><path d="M9 6l6 6-6 6"></path></svg></a><?php endforeach; ?>
</div>
<p style="margin: 10px 0 0; font-family: Figtree, Calibri, sans-serif; font-size: 13px; color: var(--muted)"><?= $e($t['used_note']) ?></p>
</section>

<section style="font-family: Figtree, Calibri, sans-serif">
<h2 style="<?= $h2_side ?>">Project details</h2>
<dl style="margin: 0; border-top: 1px solid var(--rule); font-size: 17px">
<div style="<?= $row ?>"><dt style="<?= $dt ?>">Status</dt><dd style="margin: 0"><?= $e($t['status']) ?></dd></div>
<div style="<?= $row ?>"><dt style="<?= $dt ?>">Started</dt><dd style="margin: 0; color: var(--muted)"><?= $e($t['started']) ?></dd></div>
<div style="<?= $row ?>"><dt style="<?= $dt ?>">Department</dt><dd style="margin: 0"><?= $e($p['department']) ?></dd></div>
</dl>
</section>

<p style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-size: 13px; color: var(--muted)"><?= $e($t['updated']) ?></p>
</aside>
</div>

<?php /* Divider lines up with the main column, not the page: the sidebar ends higher up. */ ?>
<div aria-hidden="true" class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 0 32px 56px; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 0 64px"><div style="flex: 999 1 560px; min-width: 0"><img src="<?= esc_url(bur_asset('img/wheat-navy.webp')) ?>" alt="" style="display: block; width: 100%; max-width: 720px; height: auto; margin: 0 auto"></div><div style="flex: 1 1 320px"></div></div>
<?php get_footer(); ?>
