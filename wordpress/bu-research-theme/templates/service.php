<?php
/**
 * One service's page: what it is, how it works, what it uses, price and who to contact.
 * Ported from site/src/pages/services/[id].astro. The service entry (services.csv) is set by functions.php;
 * its lab comes from the facility entries, its contact from the research records. Layout only.
 */
defined('ABSPATH') || exit;

$s = get_query_var('bur_item');
$lab = bur_facility($s['facility']);
$c = bur_record($s['contact']);
if (!$lab || !$c) throw new RuntimeException("Service \"{$s['id']}\": its facility or contact is not published.");
$equipment = array_column(bur_entries('bur_equipment'), 'name', 'id');
$steps = bur_list($s['steps']);
$uses = array_map(fn($id) => ['name' => $equipment[$id] ?? $id, 'listed' => isset($equipment[$id])], bur_list($s['equipment']));
$related = array_filter(bur_services_for($s['facility']), fn($x) => $x['id'] !== $s['id']);
$is_pdf = (bool) preg_match('/\.pdf($|\?)/i', $s['source']);
$who = $c['type'] === 'facility' ? "the {$c['name']}" : $c['name'];
$contact_href = $c['email'] ? 'mailto:' . $c['email'] . '?subject=' . bur_encode_uri_component('Inquiry: ' . $s['name'])
	: ($lab['page'] ? bur_url($lab['page'], '#contact') : bur_url('partner'));
$lab_name = $lab['short_name'] ?: $lab['name'];
$h2 = 'margin: 0 0 12px; font-family: Figtree, Calibri, sans-serif; font-weight: 500; font-size: 22px; color: var(--navy)';
$e = fn($v) => esc_html((string) $v);

set_query_var('bur_title', $s['name']);
set_query_var('bur_description', $s['summary']);
get_header(null, ['current' => 'Services']);
?>
<nav aria-label="Breadcrumb" class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 12px 32px; box-sizing: border-box; font-family: Figtree, Calibri, sans-serif; font-size: 15px; color: var(--text)"><a href="<?= esc_url(bur_url('services')) ?>">Services</a> / <?= $e($lab_name) ?></nav>

<div class="wrap svc-page" style="max-width: 1200px; margin: 0 auto; padding: 32px 32px 72px; box-sizing: border-box; display: grid; grid-template-columns: minmax(0, 1.7fr) minmax(0, 1fr); gap: 40px 72px; align-items: start">
<article style="display: flex; flex-direction: column; gap: 36px; min-width: 0">
<header style="display: flex; flex-direction: column; gap: 14px">
<h1 class="h1" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 48px; line-height: 1.08; color: var(--navy)"><?= $e($s['name']) ?></h1>
<p style="margin: 0; font: 500 15px Figtree, Calibri, sans-serif; color: var(--navy); display: flex; flex-wrap: wrap; gap: 4px 16px"><span><?= $e(BUR_SERVICE_KINDS[$s['kind']]) ?>: <?= $e(strtolower(rtrim(BUR_SERVICE_KIND_TEXT[$s['kind']], '.'))) ?></span><span style="color: var(--muted); font-weight: 400"><?= $e(bur_field_of($lab['department'])) ?></span></p>
<p class="lead" style="margin: 0; font-size: 22px; line-height: 1.4; max-width: 62ch"><?= $e($s['summary']) ?></p>
<?php if ($s['who']): ?><p style="margin: 0; font: 17px/1.5 Figtree, Calibri, sans-serif"><strong style="font-weight: 600; color: var(--navy)">For:</strong> <?= $e($s['who']) ?></p><?php endif; ?>
</header>

<?php if ($steps): ?>
<section aria-labelledby="how">
<h2 id="how" style="<?= $h2 ?>">How it works</h2>
<ol class="steps"><?php foreach ($steps as $x): ?><li><?= $e($x) ?></li><?php endforeach; ?></ol>
</section>
<?php endif; ?>

<?php if ($uses): ?>
<section aria-labelledby="uses">
<h2 id="uses" style="<?= $h2 ?>">Equipment it uses</h2>
<ul style="margin: 0; padding-left: 20px; font-size: 19px; line-height: 1.5"><?php foreach ($uses as $u): ?><li><?= $e($u['name']) ?></li><?php endforeach; ?></ul>
<?php if (array_filter(array_column($uses, 'listed'))): ?><p style="margin: 10px 0 0; font: 15px Figtree, Calibri, sans-serif"><a href="<?= esc_url(bur_url('equipment')) ?>" class="tap">See it on the Equipment page</a></p><?php endif; ?>
</section>
<?php endif; ?>

<?php if ($related): ?>
<section aria-labelledby="more">
<h2 id="more" style="<?= $h2 ?>">More from <?= $e($lab_name) ?></h2>
<ul style="margin: 0; padding: 0; list-style: none; border-top: 1px solid var(--grey-2)"><?php foreach ($related as $r): ?><li style="border-bottom: 1px solid var(--grey-2)"><a href="<?= esc_url(bur_url('services', $r['id'] . '/')) ?>" style="display: flex; align-items: center; min-height: 48px; font: 500 17px Figtree, Calibri, sans-serif"><?= $e($r['name']) ?></a></li><?php endforeach; ?></ul>
</section>
<?php endif; ?>
</article>

<aside aria-label="Price and contact" class="svc-aside" style="display: flex; flex-direction: column; gap: 24px; background: var(--grey-0); padding: 28px; font-family: Figtree, Calibri, sans-serif">
<section aria-labelledby="price">
<h2 id="price" style="margin: 0 0 6px; font-weight: 600; font-size: 15px; color: var(--navy)">Price</h2>
<p style="margin: 0; font-size: 17px; line-height: 1.5"><?= $e($s['rate_text'] ?: 'No published rate. Rates are confirmed with the lab.') ?></p>
<?php if ($s['rate_text'] && $s['source']): ?><p style="margin: 4px 0 0; font-size: 15px"><a href="<?= esc_url($s['source']) ?>" target="_blank" rel="noopener" class="tap"><?= $is_pdf ? 'Fee schedule (PDF)' : 'Source' ?></a></p><?php endif; ?>
</section>
<section aria-labelledby="contact">
<h2 id="contact" style="margin: 0 0 6px; font-weight: 600; font-size: 15px; color: var(--navy)">Who to contact</h2>
<p style="margin: 0; font-size: 19px; color: var(--navy)"><?= $e($c['name']) ?></p>
<?php if (!empty($c['role_or_location'])): ?><p style="margin: 0; font-size: 15px"><?= $e($c['role_or_location']) ?></p><?php endif; ?>
<?php if ($c['email']): ?><p style="margin: 4px 0 0; font-size: 15px; overflow-wrap: anywhere"><?= $e($c['email']) ?></p><?php endif; ?>
<?php if ($s['quote_url']): ?><a href="<?= esc_url($s['quote_url']) ?>" target="_blank" rel="noopener" class="btn-navy" style="margin-top: 16px">Request a quote</a>
<?php if ($c['email']): ?><a href="<?= esc_url($contact_href) ?>" class="tap" style="font-size: 15px; margin-top: 8px">Or email <?= $e($who) ?></a><?php endif; ?>
<?php else: ?><a href="<?= esc_url($contact_href) ?>" class="btn-navy" style="margin-top: 16px"><?= $c['email'] ? 'Email ' . $e($who) : 'Contact the lab' ?></a>
<?php endif; ?>
</section>
<section aria-labelledby="lab">
<h2 id="lab" style="margin: 0 0 6px; font-weight: 600; font-size: 15px; color: var(--navy)">The lab</h2>
<p style="margin: 0; font-size: 17px"><?= $e($lab['name']) ?></p>
<?php if ($lab['page']): ?><a href="<?= esc_url(bur_url($lab['page'])) ?>" class="tap" style="font-size: 15px">See the lab</a><?php endif; ?>
</section>
<p style="margin: 0; font-size: 15px; line-height: 1.45; color: var(--muted)"><?= $s['confirmed'] ? 'Checked by the lab.' : "Drafted from the lab's public pages. Confirm the details when you get in touch." ?></p>
</aside>
</div>
<?php get_footer(); ?>
