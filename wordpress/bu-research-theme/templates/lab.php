<?php
/**
 * One layout for the draft lab profiles (bur_lab_profiles()). Ported from site/src/pages/facilities/[lab].astro.
 * The words come from the lab's "Page text" entry (content/pages/<lab>.yaml); the name and summary from its
 * facility entry (facilities.csv); the services from services.csv. Every profile here is a draft from public
 * sources until the lab checks it.
 */
defined('ABSPATH') || exit;

$lab = get_query_var('bur_profile');
$t = get_query_var('bur_text');
$f = bur_facility($lab);
if (!$f) throw new RuntimeException("No published facility \"$lab\".");
$services = bur_services_for($lab);
$e = fn($s) => esc_html((string) $s);
$a = fn($s) => esc_attr((string) $s);
$mailto = fn($subject) => esc_url('mailto:' . $t['contact']['email'] . '?subject=' . bur_encode_uri_component($subject));
$type = bur_space_types()[$t['type']];
// Outside access is what the services offer, in the order of BUR_SERVICE_KINDS.
$offered = implode(' or ', array_values(array_filter(
	['Paid service' => 'paid service', 'Collaboration' => 'collaboration', 'Booking' => 'bookings'],
	fn($k) => in_array($k, array_column($services, 'kind'), true), ARRAY_FILTER_USE_KEY)));
$access = $offered ? ucfirst($offered) : 'Ask the department';
$facts = array_merge([$t['facts'][0], ['label' => 'Outside access', 'value' => $access]], array_slice($t['facts'], 1));
// One main button: a quote form when a service has one, otherwise an email.
$quote = current(array_filter(array_column($services, 'quote_url')));
$cta = $quote ? ['label' => 'Request a quote', 'href' => esc_url($quote)] : ['label' => 'Send an inquiry', 'href' => $mailto('Inquiry: ' . $f['name'])];
$numbered = $t['in_the_lab']['numbered'] ?? true;
// A photo above each item, as on the Suite page, once any item has one.
$step_photos = (bool) array_filter(array_column($t['in_the_lab']['steps'], 'photo'));
$people = $t['people'] ?? [];
// Columns for a grid of n items, so none is left alone on a row: 4 items make 2 by 2.
$cols = fn(int $n) => '--cols: ' . ($n === 4 ? 2 : max(1, min($n, 3)));
$h2 = 'margin: 0 0 16px; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.15; color: #003057; letter-spacing: -0.005em';
$h2_0 = str_replace('0 0 16px', '0', $h2);
$band = 'max-width: 1200px; margin: 0 auto; padding: 64px 32px 0; box-sizing: border-box';

set_query_var('bur_title', $f['name']);
get_header(null, ['current' => 'Facilities']);
?>
<nav aria-label="Breadcrumb" class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 12px 32px; box-sizing: border-box; font-family: Figtree, Calibri, sans-serif; font-size: 14px; color: #404040"><a href="<?= esc_url(bur_url('facilities')) ?>">Facilities</a> / <?= $e($f['department']) ?> / <?= $e($f['name']) ?></nav>
<section class="on-navy" style="background: #003057; color: #FFFFFF">
<div class="<?= $f['photo'] ? 'wrap hero-pad hero-grid' : 'wrap hero-pad' ?>" style="max-width: 1200px; margin: 0 auto; padding: 56px 32px; box-sizing: border-box">
<div style="min-width: 0; display: flex; flex-direction: column; gap: 20px">
<p class="draft-tag">Draft profile · from public sources · not yet checked</p>
<h1 class="h1 h1-lab" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 60px; line-height: 1.02; letter-spacing: -0.005em; max-width: 900px"><?= $e($f['name']) ?></h1>
<p style="margin: -8px 0 0; font-family: Figtree, Calibri, sans-serif; font-size: 17px; font-weight: 500; color: #FDBF42"><?= $e($type['label']) ?> · <?= $e($t['department']) ?></p>
<p class="lead" style="margin: 0; font-size: 26px; line-height: 1.35; max-width: 760px"><?= $e($f['summary']) ?></p>
<div style="display: flex; flex-wrap: wrap; gap: 8px 28px; align-items: center; margin-top: 4px; font-family: Figtree, Calibri, sans-serif">
<a href="<?= $cta['href'] ?>" style="background: #EAAA00; color: #003057; text-decoration: none; font-weight: 600; font-size: 15px; letter-spacing: 0.075em; text-transform: uppercase; padding: 14px 28px; min-height: 48px; box-sizing: border-box; display: inline-flex; align-items: center"><?= $e($cta['label']) ?></a>
<?php if ($services): ?><a href="#services" style="color: #FFFFFF; font-size: 16px; text-underline-offset: 4px; display: inline-flex; align-items: center; min-height: 44px">See <?= $e(strtolower($type['services'])) ?></a><?php endif; ?>
</div>
<dl class="facts" style="margin: 20px 0 0; padding-top: 24px; border-top: 1px solid #2F5B85; display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 16px 32px; font-family: Figtree, Calibri, sans-serif">
<?php foreach ($facts as $x): ?><div><dt style="font-size: 14px; font-weight: 500; color: #FDBF42"><?= $e($x['label']) ?></dt><dd style="margin: 2px 0 0; font-size: 17px"><?= $e($x['value']) ?></dd></div><?php endforeach; ?>
</dl>
</div>
<?php if ($f['photo']): ?><img class="hero-photo" src="<?= esc_url(bur_photo($f['photo'])) ?>" alt="<?= $a($f['photo_alt']) ?>" width="800" height="600"><?php endif; ?>
</div>
</section>

<section class="band wrap" aria-labelledby="about" style="<?= $band ?>">
<h2 class="h2" id="about" style="<?= $h2 ?>">About</h2>
<div style="display: flex; flex-wrap: wrap; gap: 20px 56px; align-items: flex-start">
<?php foreach ($t['about'] as $i => $p): ?><p style="flex: 1 1 420px; min-width: 0; margin: 0; font-size: <?= $i ? 19 : 22 ?>px; line-height: 1.5"><?= bur_inline($p) ?></p><?php endforeach; ?>
</div>
</section>

<section id="work-in-lab" class="band wrap" aria-labelledby="inlab" style="<?= $band ?>">
<h2 class="h2" id="inlab" style="<?= $h2 ?>">What happens here</h2>
<p style="margin: 0 0 28px; font-size: 20px; line-height: 1.55; max-width: 760px"><?= bur_inline($t['in_the_lab']['intro']) ?></p>
<<?= $numbered ? 'ol' : 'ul' ?> class="<?= $step_photos ? 'steps has-photos' : 'steps' ?>" style="<?= $cols(count($t['in_the_lab']['steps'])) ?>">
<?php foreach ($t['in_the_lab']['steps'] as $i => $st): ?><li class="step"><?php if ($step_photos): ?><?php if (!empty($st['photo'])): ?><img class="step-photo" src="<?= esc_url(bur_photo($st['photo']['file'])) ?>" alt="<?= $a($st['photo']['alt']) ?>" loading="lazy"><?php else: ?><div class="step-photo photo-to-come" aria-hidden="true"><span>Photo to come</span></div><?php endif; ?><?php endif; ?><?php if ($numbered): ?><span aria-hidden="true" class="step-n"><?= $i + 1 ?></span><?php endif; ?><span style="min-width: 0; font-size: 18px; line-height: 1.5"><span style="display: block; font-family: Figtree, Calibri, sans-serif; font-size: 19px; font-weight: 500; color: #003057"><?= $e($st['title']) ?></span><?= bur_inline($st['text']) ?></span></li><?php endforeach; ?>
</<?= $numbered ? 'ol' : 'ul' ?>>
</section>

<?php if ($services): ?>
<section id="services" aria-labelledby="svc"<?php if (count($services) > 1): ?> style="background: #F5F5F5; margin-top: 64px"<?php endif; ?>>
<div class="band wrap" style="max-width: 1200px; margin: 0 auto; padding: <?= count($services) > 1 ? '64px 32px' : '64px 32px 0' ?>; box-sizing: border-box">
<div style="display: flex; flex-wrap: wrap; align-items: baseline; justify-content: space-between; gap: 4px 40px; margin-bottom: 28px">
<h2 id="svc" class="h2" style="<?= $h2_0 ?>"><?= $e($type['services']) ?></h2>
<a href="<?= esc_url(bur_url('services')) ?>" style="font-family: Figtree, Calibri, sans-serif; font-size: 16px; display: inline-flex; align-items: center; min-height: 44px">All services</a>
</div>
<ul class="<?= count($services) > 1 ? 'grid' : 'grid one-service' ?>" style="margin: 0; padding: 0; list-style: none; gap: 28px 40px; <?= $cols(count($services)) ?>">
<?php foreach ($services as $s): ?><li style="min-width: 0; display: flex; flex-direction: column; gap: 4px"><a href="<?= esc_url(bur_url('services', $s['id'] . '/')) ?>" style="font-family: Figtree, Calibri, sans-serif; font-size: 20px; font-weight: 500; line-height: 1.3; display: inline-flex; align-items: center; min-height: 44px; align-self: flex-start"><?= $e($s['name']) ?></a><span style="font-family: Figtree, Calibri, sans-serif; font-size: 14px; font-weight: 500; color: #003057"><?= $e(BUR_SERVICE_KINDS[$s['kind']]) ?></span><span style="font-size: 17px; line-height: 1.45"><?= $e($s['summary']) ?></span></li><?php endforeach; ?>
</ul>
<p style="margin: 24px 0 0; font-family: Figtree, Calibri, sans-serif; font-size: 14px; color: #5C5C5C">Written from public sources. What is offered, to whom and at what cost is still to be confirmed.</p>
</div>
</section>
<?php endif; ?>

<section id="equipment" class="band wrap" aria-labelledby="eq" style="<?= $band ?>">
<h2 class="h2" id="eq" style="<?= $h2 ?>">Equipment</h2>
<p style="margin: 0 0 20px; font-size: 19px; line-height: 1.5; max-width: 760px"><?= bur_inline($t['equipment']['intro']) ?></p>
<?php if ($t['equipment']['items']): ?>
<ul class="grid" style="margin: 0; padding: 0; list-style: none; gap: 0 40px; border-top: 1px solid #D4D4D4; <?= $cols(count($t['equipment']['items'])) ?>">
<?php foreach ($t['equipment']['items'] as $x): ?><li style="padding: 14px 0; border-bottom: 1px solid #D4D4D4; min-width: 0"><span style="display: block; font-family: Figtree, Calibri, sans-serif; font-size: 18px; font-weight: 500; color: #003057"><?= $e($x['name']) ?></span><?php if (!empty($x['text'])): ?><span style="font-size: 16px; line-height: 1.45"><?= bur_inline($x['text']) ?></span><?php endif; ?></li><?php endforeach; ?>
</ul>
<?php endif; ?>
</section>

<?php if ($people || $t['underway']): ?>
<div class="band wrap" style="<?= $band ?>; display: flex; flex-wrap: wrap; gap: 44px 64px; align-items: flex-start">
<?php if ($people): ?>
<div style="flex: 1 1 340px; min-width: 0">
<h2 class="h2" id="people" style="<?= $h2 ?>">People</h2>
<ul style="margin: 0; padding: 0; list-style: none; font-family: Figtree, Calibri, sans-serif; border-bottom: 1px solid #D4D4D4">
<?php foreach ($people as $p): ?><li style="padding: 14px 0; border-top: 1px solid #D4D4D4"><span style="display: block; font-size: 20px; color: #003057"><?= $e($p['name']) ?></span><span style="font-size: 16px"><?= $e($p['role']) ?></span></li><?php endforeach; ?>
</ul>
</div>
<?php endif; ?>
<?php if ($t['underway']): ?>
<div style="flex: 1.3 1 420px; min-width: 0">
<h2 id="underway" class="h2" style="<?= $h2 ?>">Research under way</h2>
<ul style="margin: 0; padding: 0; list-style: none; border-bottom: 1px solid #D4D4D4">
<?php foreach ($t['underway'] as $u): ?><li class="job"><span style="font-family: Figtree, Calibri, sans-serif; font-size: 12px; font-weight: 600; letter-spacing: 0.075em; text-transform: uppercase; color: #5C5C5C"><?= $e($u['kind']) ?></span><span style="font-family: Figtree, Calibri, sans-serif; font-size: 20px; line-height: 1.3; color: #003057"><?= $e($u['title']) ?></span><span style="font-size: 18px; line-height: 1.45"><?= bur_inline($u['text']) ?></span></li><?php endforeach; ?>
</ul>
</div>
<?php endif; ?>
</div>
<?php endif; ?>

<section id="access" class="on-gold" aria-labelledby="how" style="background: #EAAA00; color: #003057; margin-top: 64px">
<div class="band wrap" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 32px 64px; align-items: flex-start">
<div style="flex: 1 1 300px; min-width: 0; display: flex; flex-direction: column; gap: 20px; align-items: flex-start">
<h2 id="how" class="h2" style="<?= str_replace('color: #003057; ', '', $h2_0) ?>">How to work with us</h2>
<a class="btn-navy" href="<?= $cta['href'] ?>"><?= $e($cta['label']) ?></a>
<a href="<?= esc_url(bur_url('partner')) ?>" style="font-family: Figtree, Calibri, sans-serif; font-size: 16px; font-weight: 500; color: #003057; display: inline-flex; align-items: center; min-height: 44px">Funding and student help: Partner with BU</a>
</div>
<ol style="flex: 2 1 480px; min-width: 0; margin: 0; padding: 0; list-style: none; display: flex; flex-direction: column; gap: 22px">
<?php foreach ($t['how_to'] as $i => $st): ?><li style="display: flex; gap: 20px; align-items: baseline"><span aria-hidden="true" style="flex: 0 0 auto; width: 36px; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 40px; line-height: 1"><?= $i + 1 ?></span><span style="font-size: 21px; line-height: 1.45; min-width: 0"><?= bur_inline($st) ?></span></li><?php endforeach; ?>
</ol>
</div>
</section>

<section class="band wrap" aria-labelledby="contact" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px 40px; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 32px 64px; align-items: flex-start">
<div style="flex: 1 1 320px; min-width: 0; display: flex; flex-direction: column; gap: 20px">
<h2 id="contact" class="h2" style="<?= $h2_0 ?>">Contact and location</h2>
<div style="font-family: Figtree, Calibri, sans-serif; font-size: 17px; line-height: 1.5">
<p style="margin: 0; font-size: 20px; color: #003057; font-weight: 500"><?= $e($t['contact']['name']) ?></p>
<p style="margin: 0"><?= $e($t['contact']['role']) ?></p>
<a href="<?= $mailto('Inquiry: ' . $f['name']) ?>" style="display: inline-flex; align-items: center; min-height: 44px"><?= $e($t['contact']['email']) ?></a>
</div>
<p style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-size: 17px; line-height: 1.5"><?= implode('<br>', array_map($e, $t['contact']['address'])) ?></p>
<a href="https://www.brandonu.ca/campus-map/" target="_blank" rel="noopener" aria-label="<?= $a(bur_new_tab('Find it on the BU campus map')) ?>" style="font-family: Figtree, Calibri, sans-serif; font-size: 17px; display: inline-flex; align-items: center; min-height: 44px; align-self: flex-start">Find it on the BU campus map</a>
<p style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-size: 14px; color: #5C5C5C"><?= $e($t['updated']) ?></p>
</div>
<div style="flex: 1 1 420px; min-width: 0; display: flex; flex-direction: column; gap: 20px">
<section style="font-family: Figtree, Calibri, sans-serif; background: #F5F5F5; padding: 20px 24px; border-left: 4px solid #EAAA00" aria-labelledby="note">
<h3 id="note" style="margin: 0 0 8px; font-weight: 500; font-size: 18px; color: #003057"><?= $e($t['awaiting']['title']) ?></h3>
<ul style="margin: 0; padding: 0 0 0 18px; font-size: 16px; line-height: 1.5; color: #404040; display: flex; flex-direction: column; gap: 4px">
<?php foreach ($t['awaiting']['items'] as $x): ?><li><?= bur_inline($x) ?></li><?php endforeach; ?>
</ul>
<p style="margin: 10px 0 0; font-size: 14px; color: #5C5C5C"><?= $e($t['awaiting']['note']) ?></p>
</section>
<section style="font-family: Figtree, Calibri, sans-serif" aria-labelledby="sources">
<h3 id="sources" style="margin: 0 0 4px; font-weight: 500; font-size: 16px; color: #003057">Sources</h3>
<ul style="margin: 0; padding: 0 0 0 18px; font-size: 15px; line-height: 1.4">
<?php foreach ($t['sources'] as $s): ?><li><a href="<?= esc_url($s['url']) ?>" target="_blank" rel="noopener" aria-label="<?= $a(bur_new_tab($s['aria'] ?? $s['label'])) ?>" style="display: inline-flex; align-items: center; min-height: 44px"><?= $e($s['label']) ?></a></li><?php endforeach; ?>
</ul>
</section>
</div>
</section>
<div aria-hidden="true" class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 0 32px 56px; box-sizing: border-box"><img src="<?= esc_url(bur_asset('img/wheat-navy.webp')) ?>" alt="" style="display: block; width: 100%; max-width: 720px; height: auto; margin: 0 auto"></div>
<?php get_footer(); ?>
