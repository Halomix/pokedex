<?php
/**
 * The projects list. Ported from site/src/pages/projects/index.astro.
 * Every project entry (projects.csv), in file order; entries marked sample are design placeholders. Layout only.
 */
defined('ABSPATH') || exit;

$projects = bur_entries('bur_project', 'title');
$departments = array_values(array_unique(array_filter(array_column($projects, 'department'), 'strlen')));
class_exists('Collator') ? (new Collator('root'))->sort($departments) : sort($departments, SORT_STRING);
$e = fn($s) => esc_html((string) $s);

$lead = 'Research under way and recently finished at Brandon University, with the people and equipment behind it.';
set_query_var('bur_title', 'Projects');
set_query_var('bur_description', $lead);
get_header(null, ['current' => 'Projects']);
?>
<section class="wrap hero-sec" style="max-width: 1200px; margin: 0 auto; padding: 48px 32px 32px; display: flex; flex-wrap: wrap; gap: 24px 64px; align-items: flex-end; justify-content: space-between">
<div style="flex: 1 1 520px; min-width: 0; display: flex; flex-direction: column; gap: 14px">
<h1 class="h1" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 60px; line-height: 1.02; letter-spacing: -0.005em; color: #003057">Projects</h1>
<p class="lead" style="margin: 0; font-size: 24px; line-height: 1.4; max-width: 680px"><?= esc_html($lead) ?></p>
</div>
<form role="search" style="flex: 1 1 360px; min-width: 0; display: flex; flex-direction: column; gap: 8px; font-family: Figtree, Calibri, sans-serif">
<label for="pj-search" style="font-size: 14px; font-weight: 600; color: #003057">Search projects</label>
<div class="search-row" style="display: flex; gap: 8px">
<input id="pj-search" type="search" placeholder="Try &quot;gallery&quot; or a researcher's name" style="flex: 1 1 auto; min-width: 0; font: 16px Figtree, Calibri, sans-serif; padding: 12px 14px; border: 1px solid #8A8A8A; color: #404040; background: #FFFFFF">
<button type="submit" style="flex: 0 0 auto; background: #003057; color: #FFFFFF; border: 0; font: 600 14px Figtree, Calibri, sans-serif; letter-spacing: 0.075em; text-transform: uppercase; padding: 0 20px; min-height: 48px; cursor: pointer">Search</button>
</div>
</form>
</section>

<div class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 0 32px 64px; box-sizing: border-box; display: flex; flex-direction: column; gap: 32px">

<div class="tool" style="display: flex; flex-wrap: wrap; gap: 12px 32px; align-items: center; justify-content: space-between; border-bottom: 1px solid #D0D0D0; font-family: Figtree, Calibri, sans-serif">
<p style="margin: 0; font-size: 15px; padding-bottom: 8px">Showing <?= count($projects) ?> projects</p>
<label style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center; font-size: 15px; padding-bottom: 8px">Department
<select style="font: 15px Figtree, Calibri, sans-serif; padding: 8px 10px; border: 1px solid #8A8A8A; background: #FFFFFF; color: #404040; min-height: 44px; min-width: 0; max-width: 100%">
<option>All departments</option><?php foreach ($departments as $d): ?><option><?= $e($d) ?></option><?php endforeach; ?>
</select></label>
</div>

<section aria-label="Results" style="display: flex; flex-direction: column; gap: 24px">
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 320px), 1fr)); gap: 44px 32px">
<?php foreach ($projects as $p): ?>
<a class="card" href="<?= $p['page'] ? esc_url(bur_url($p['page'])) : '#' ?>" style="display: flex; flex-direction: column; gap: 10px; text-decoration: none; color: #404040; min-width: 0">
<div style="width: 100%; aspect-ratio: 16 / 9; background: #ECECEC; color: #404040; display: flex; align-items: center; justify-content: center; font-family: Figtree, Calibri, sans-serif; font-size: 14px">Project photo</div>
<span style="margin-top: 4px; display: flex; flex-wrap: wrap; align-items: center; gap: 4px 8px; font-family: Figtree, Calibri, sans-serif; font-size: 12px; font-weight: 600; letter-spacing: 0.075em; text-transform: uppercase; color: #005283"><?= $e($p['department']) ?></span>
<span class="card-title" style="font-family: Figtree, Calibri, sans-serif; font-size: 22px; line-height: 1.25; color: #003057"><?= $e($p['title']) ?></span>
<span style="font-size: 18px; line-height: 1.45"><?= $e($p['summary']) ?></span>
<span style="font-family: Figtree, Calibri, sans-serif; font-size: 14px; color: #404040"><?= $e($p['people']) ?></span>
</a>
<?php endforeach; ?>
</div>
<a href="#" style="align-self: center; margin-top: 12px; border: 1px solid #003057; color: #003057; text-decoration: none; font-family: Figtree, Calibri, sans-serif; font-weight: 600; font-size: 14px; letter-spacing: 0.075em; text-transform: uppercase; padding: 13px 28px; min-height: 48px; box-sizing: border-box; display: inline-flex; align-items: center">Show more</a>
</section>

<p style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-size: 14px; max-width: 720px">Working on a project that isn't listed? Tell BU Communications and we'll add it. <a href="#">Contact BU Communications</a></p>
</div>

<div aria-hidden="true" class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 0 32px 56px; box-sizing: border-box"><img src="<?= esc_url(bur_asset('img/wheat-navy.webp')) ?>" alt="" style="display: block; width: 100%; max-width: 720px; height: auto; margin: 0 auto"></div>
<?php get_footer(); ?>
