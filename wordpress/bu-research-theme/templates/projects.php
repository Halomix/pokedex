<?php
/**
 * The projects list. Ported from site/src/pages/projects/index.astro.
 * Every project entry (projects.csv), in file order.
 */
defined('ABSPATH') || exit;

$projects = bur_entries('bur_project', 'title');
$e = fn($s) => esc_html((string) $s);

$lead = 'Research under way and recently finished at Brandon University, with the people and equipment behind it.';
set_query_var('bur_title', 'Projects');
set_query_var('bur_description', $lead);
get_header(null, ['current' => 'Projects']);
?>
<section class="wrap hero-sec" style="max-width: 1200px; margin: 0 auto; padding: 48px 32px 32px; display: flex; flex-wrap: wrap; gap: 24px 64px; align-items: flex-end; justify-content: space-between">
<div style="flex: 1 1 520px; min-width: 0; display: flex; flex-direction: column; gap: 14px">
<h1 class="h1" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 60px; line-height: 1.02; letter-spacing: -0.005em; color: var(--navy)">Projects</h1>
<p class="lead" style="margin: 0; font-size: 22px; line-height: 1.4; max-width: 680px"><?= esc_html($lead) ?></p>
</div>
</section>

<div class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 0 32px 64px; box-sizing: border-box; display: flex; flex-direction: column; gap: 32px">


<section aria-label="Results" style="display: flex; flex-direction: column; gap: 24px">
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 320px), 1fr)); gap: 44px 32px">
<?php foreach ($projects as $p): ?>
<a class="card" href="<?= $p['page'] ? esc_url(bur_url($p['page'])) : '#' ?>" style="display: flex; flex-direction: column; gap: 10px; text-decoration: none; color: var(--text); min-width: 0">
<span style="margin-top: 4px; display: flex; flex-wrap: wrap; align-items: center; gap: 4px 8px; font-family: Figtree, Calibri, sans-serif; font-size: 13px; font-weight: 600; letter-spacing: 0.075em; text-transform: uppercase; color: var(--link)"><?= $e($p['department']) ?></span>
<span class="card-title" style="font-family: Figtree, Calibri, sans-serif; font-size: 22px; line-height: 1.25; color: var(--navy)"><?= $e($p['title']) ?></span>
<span style="font-size: 19px; line-height: 1.45"><?= $e($p['summary']) ?></span>
<span style="font-family: Figtree, Calibri, sans-serif; font-size: 15px; color: var(--text)"><?= $e($p['people']) ?></span>
</a>
<?php endforeach; ?>
</div>
</section>

<p style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-size: 15px; max-width: 720px">Working on a project that isn't listed? Tell BU Communications and we'll add it. <a href="#">Contact BU Communications</a></p>
</div>

<div aria-hidden="true" class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 0 32px 56px; box-sizing: border-box"><img src="<?= esc_url(bur_asset('img/wheat-navy.webp')) ?>" alt="" style="display: block; width: 100%; max-width: 720px; height: auto; margin: 0 auto"></div>
<?php get_footer(); ?>
