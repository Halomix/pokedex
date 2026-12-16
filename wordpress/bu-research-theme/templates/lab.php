<?php
/**
 * One layout for every facility page (bur_lab_profiles()). Ported from site/src/pages/facilities/[lab].astro:
 * change both. The words come from the page's "Page text" entry (content/pages/<lab>.yaml); the name and
 * summary from its facility entry (facilities.csv); the services from services.csv; and, when the page
 * names a `record`, the hero line, email, website and costs from that research record (records.csv).
 * Every section below the hero is hidden when the page has nothing for it.
 */
defined('ABSPATH') || exit;

$lab = get_query_var('bur_profile');
$t = get_query_var('bur_text');
$f = bur_facility($lab);
if (!$f) throw new RuntimeException("No published facility \"$lab\".");
$record = !empty($t['record']) ? bur_record($t['record']) : null;
if (!empty($t['record']) && !$record) throw new RuntimeException("$lab: no published research record \"{$t['record']}\".");
$email = ($t['contact']['email'] ?? '') ?: ($record['email'] ?? '');
$services = bur_services_for($lab);
$e = fn($s) => esc_html((string) $s);
$a = fn($s) => esc_attr((string) $s);
$mailto = fn($subject) => esc_url('mailto:' . $email . '?subject=' . bur_encode_uri_component($subject));
$type = bur_space_types()[$t['type']];
$draft = $t['draft'] ?? true;
$lead = ($t['lead'] ?? '') ?: (($record['intro'] ?? '') ?: $f['summary']);
$hero = $t['hero_photo'] ?? ($f['photo'] ? ['file' => $f['photo'], 'alt' => $f['photo_alt']] : null);
$lab_t = $t['in_the_lab'];
$numbered = $lab_t['numbered'] ?? true;
// A photo above each item, as on the Suite page, once any item has one.
$step_photos = (bool) array_filter(array_column($lab_t['steps'], 'photo'));
// Outside access is what the services offer, in the order of BUR_SERVICE_KINDS.
$offered = implode(' or ', array_values(array_filter(
	['Paid service' => 'paid service', 'Collaboration' => 'collaboration', 'Booking' => 'bookings'],
	fn($k) => in_array($k, array_column($services, 'kind'), true), ARRAY_FILTER_USE_KEY)));
$access = $offered ? ucfirst($offered) : 'Ask the department';
$facts = array_merge([$t['facts'][0], ['label' => 'Outside access', 'value' => $access]], array_slice($t['facts'], 1));
// One main button: a quote form when a service has one, otherwise an email.
$quote = current(array_filter(array_column($services, 'quote_url')));
if (!$quote && !$email) throw new RuntimeException("$lab: the contact needs an email (or a record with one), or a service needs a quote_url");
$cta = $quote ? ['label' => 'Request a quote', 'href' => esc_url($quote)] : ['label' => 'Send an inquiry', 'href' => $mailto('Inquiry: ' . $f['name'])];
$sv = ($t['services'] ?? []) + ['extra' => []];
$has_services = $services || $sv['extra'] || !empty($sv['pending']);
$groups = isset($sv['groups']) ? array_map(fn($g) => $g + ['items' => array_values(array_filter($services, fn($s) => $s['kind'] === $g['kind']))], $sv['groups']) : null;
$service_count = count($services) + count($sv['extra']) + (empty($sv['pending']) ? 0 : 1);
// "Access and costs" only once the lab has confirmed something for it.
$costs = $record && array_filter([$record['access_who'] ?? '', $record['booking'] ?? '', $record['rate_internal'] ?? '', $record['rate_academic'] ?? '', $record['rate_industry'] ?? ''], 'strlen');
$people = $t['people'] ?? [];
// Pronouns as the person wrote them on their own profile page, never typed here (as in the Astro page).
$pronouns = fn($p) => empty($p['page']) ? '' : (bur_page_text($p['page'])['pronouns'] ?? '');
$underway = $t['underway'] ?? [];
$sources = $t['sources'] ?? [];
$eq = $t['equipment'];
// Equipment: this facility's entries in equipment.csv, then the page's own items (things not in the inventory),
// at most 9 (facility-profile-template.md). Over that, the link to the Equipment page shows the full count.
$inventory = array_values(array_filter(bur_entries('bur_equipment'), fn($x) => $x['facility'] === $lab));
$multi_building = count(array_unique(array_column($inventory, 'building'))) > 1;
$all_equipment = array_merge(array_map(fn($x) => ['name' => $x['name'], 'text' => $x['summary'], 'place' => implode(' · ', array_filter([$x['make_model'], $multi_building ? $x['building'] : '']))], $inventory), $eq['items']);
$equipment = array_slice($all_equipment, 0, 9);
$equipment_link = ($eq['link'] ?? '') ?: (count($all_equipment) > 9 ? 'See all ' . count($all_equipment) : '');
// Columns for a grid of n items, so none is left alone on a row: 4 items make 2 by 2.
$cols = fn(int $n) => '--cols: ' . ($n === 4 ? 2 : max(1, min($n, 3)));
$h2 = 'margin: 0 0 16px; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.15; color: #003057; letter-spacing: -0.005em';
$h2_0 = str_replace('0 0 16px', '0', $h2);
$h3 = 'margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 500; font-size: 20px; line-height: 1.3; color: #003057';
$band = 'max-width: 1200px; margin: 0 auto; padding: 64px 32px 0; box-sizing: border-box';
$small = 'margin: 0; font-family: Figtree, Calibri, sans-serif; font-size: 14px; color: #5C5C5C';
$ext = 'font-family: Figtree, Calibri, sans-serif; font-size: 16px; display: inline-flex; align-items: center; min-height: 44px; align-self: flex-start';
$img = fn($file) => esc_url(bur_photo($file));
$ext_link = fn($url, $label, $aria, $style) => '<a href="' . esc_url($url) . '" target="_blank" rel="noopener" aria-label="' . $a(bur_new_tab($aria ?? $label)) . '" style="' . $style . '">' . $e($label) . '</a>';

set_query_var('bur_title', $f['name']);
set_query_var('bur_description', $lead);
set_query_var('bur_image', $hero['file'] ?? '');
get_header(null, ['current' => 'Facilities']);
?>
<nav aria-label="Breadcrumb" class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 12px 32px; box-sizing: border-box; font-family: Figtree, Calibri, sans-serif; font-size: 14px; color: #404040"><a href="<?= esc_url(bur_url('facilities')) ?>">Facilities</a> / <?= $e($f['department']) ?> / <?= $e($f['name']) ?></nav>

<section class="on-navy" style="background: #003057; color: #FFFFFF">
<div class="<?= $hero ? 'wrap hero-pad hero-grid' : 'wrap hero-pad' ?>" style="max-width: 1200px; margin: 0 auto; padding: 56px 32px; box-sizing: border-box">
<div style="min-width: 0; display: flex; flex-direction: column; gap: 20px">
<?php if ($draft): ?><p class="draft-tag">Draft profile · from public sources · not yet checked</p><?php endif; ?>
<h1 class="h1 h1-lab" style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 60px; line-height: 1.02; letter-spacing: -0.005em; max-width: 900px"><?= $e($f['name']) ?></h1>
<p style="margin: -8px 0 0; font-family: Figtree, Calibri, sans-serif; font-size: 17px; font-weight: 500; color: #FDBF42"><?= $e($type['label']) ?> · <?= $e($t['department']) ?></p>
<p class="lead" style="margin: 0; font-size: 26px; line-height: 1.35; max-width: 760px"><?= $e($lead) ?></p>
<div style="display: flex; flex-wrap: wrap; gap: 8px 28px; align-items: center; margin-top: 4px; font-family: Figtree, Calibri, sans-serif">
<a href="<?= $cta['href'] ?>" style="background: #EAAA00; color: #003057; text-decoration: none; font-weight: 600; font-size: 15px; letter-spacing: 0.075em; text-transform: uppercase; padding: 14px 28px; min-height: 48px; box-sizing: border-box; display: inline-flex; align-items: center"><?= $e($cta['label']) ?></a>
<?php if ($has_services): ?><a href="#services" style="color: #FFFFFF; font-size: 16px; text-underline-offset: 4px; display: inline-flex; align-items: center; min-height: 44px">See <?= $e(strtolower($type['services'])) ?></a><?php endif; ?>
</div>
<dl class="facts" style="margin: 20px 0 0; padding-top: 24px; border-top: 1px solid #2F5B85; display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 16px 32px; font-family: Figtree, Calibri, sans-serif">
<?php foreach ($facts as $x): ?><div><dt style="font-size: 14px; font-weight: 500; color: #FDBF42"><?= $e($x['label']) ?></dt><dd style="margin: 2px 0 0; font-size: 17px"><?= $e($x['value']) ?></dd></div><?php endforeach; ?>
</dl>
</div>
<?php if ($hero): ?><img class="hero-photo" src="<?= $img($hero['file']) ?>" alt="<?= $a($hero['alt']) ?>" width="800" height="600"><?php endif; ?>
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
<div class="<?= empty($lab_t['photo']) ? '' : 'side-photo' ?>">
<?php if (!empty($lab_t['photo'])): ?><figure style="margin: 0; min-width: 0"><img class="fig" src="<?= $img($lab_t['photo']['file']) ?>" alt="<?= $a($lab_t['photo']['alt']) ?>" loading="lazy"><?php if (!empty($lab_t['photo']['caption'])): ?><figcaption style="<?= $small ?>; margin-top: 8px"><?= $e($lab_t['photo']['caption']) ?></figcaption><?php endif; ?></figure><?php endif; ?>
<div style="min-width: 0">
<?php if (!empty($lab_t['intro'])): ?><p style="margin: 0 0 28px; font-size: 20px; line-height: 1.55; max-width: 760px"><?= bur_inline($lab_t['intro']) ?></p><?php endif; ?>
<<?= $numbered ? 'ol' : 'ul' ?> class="<?= $step_photos ? 'steps has-photos' : 'steps' ?>" style="<?= empty($lab_t['photo']) ? $cols(count($lab_t['steps'])) : '--cols: 1' ?>">
<?php foreach ($lab_t['steps'] as $i => $st): ?><li class="step"><?php if ($step_photos): ?><?php if (!empty($st['photo'])): ?><img class="step-photo" src="<?= $img($st['photo']['file']) ?>" alt="<?= $a($st['photo']['alt']) ?>" loading="lazy"><?php else: ?><div class="step-photo photo-to-come" aria-hidden="true"><span>Photo to come</span></div><?php endif; ?><?php endif; ?><?php if ($numbered): ?><span aria-hidden="true" class="step-n"><?= $i + 1 ?></span><?php endif; ?><span style="min-width: 0; font-size: 18px; line-height: 1.5"><span style="display: block; font-family: Figtree, Calibri, sans-serif; font-size: 19px; font-weight: 500; color: #003057"><?= $e($st['title']) ?></span><?= bur_inline($st['text']) ?></span></li><?php endforeach; ?>
</<?= $numbered ? 'ol' : 'ul' ?>>
<?php if (!empty($lab_t['note'])): ?><p style="<?= $small ?>; margin-top: 24px"><?= $e($lab_t['note']) ?></p><?php endif; ?>
</div>
</div>
</section>

<?php if ($has_services): ?>
<section id="services" aria-labelledby="svc"<?php if ($service_count > 1): ?> style="background: #F5F5F5; margin-top: 64px"<?php endif; ?>>
<div class="band wrap" style="max-width: 1200px; margin: 0 auto; padding: <?= $service_count > 1 ? '64px 32px' : '64px 32px 0' ?>; box-sizing: border-box">
<div style="display: flex; flex-wrap: wrap; align-items: baseline; justify-content: space-between; gap: 4px 40px; margin-bottom: 28px">
<h2 id="svc" class="h2" style="<?= $h2_0 ?>"><?= $e($type['services']) ?></h2>
<div style="display: flex; flex-wrap: wrap; align-items: baseline; gap: 4px 24px; font-family: Figtree, Calibri, sans-serif; font-size: 16px">
<?php if (!empty($sv['intro'])): ?><span><?= $e($sv['intro']) ?></span><?php endif; ?>
<?php if (!empty($sv['link'])): ?><?= $ext_link($sv['link']['url'], $sv['link']['label'], $sv['link']['aria'] ?? null, 'display: inline-flex; align-items: center; min-height: 44px') ?><?php endif; ?>
<a href="<?= esc_url(bur_url('services')) ?>" style="display: inline-flex; align-items: center; min-height: 44px">All services</a>
</div>
</div>
<?php if ($groups !== null): ?>
<div class="groups">
<?php foreach ($groups as $g): if (!$g['items']) continue; ?>
<div class="group" style="flex: <?= count($g['items']) ?> 1 300px">
<h3 class="group-h" style="<?= $h3 ?>"><?= $e($g['title']) ?></h3>
<p style="margin: 0 0 20px; font-size: 17px; line-height: 1.45"><?= $e($g['intro']) ?></p>
<ul class="grid" style="margin: 0; padding: 0; list-style: none; gap: 24px 32px; --cols: <?= count($g['items']) > 2 ? 2 : 1 ?>">
<?php foreach ($g['items'] as $s): ?><li style="min-width: 0; display: flex; flex-direction: column; gap: 4px"><a href="<?= esc_url(bur_url('services', $s['id'] . '/')) ?>" style="font-family: Figtree, Calibri, sans-serif; font-size: 18px; font-weight: 500; line-height: 1.3; display: inline-flex; align-items: center; min-height: 44px; align-self: flex-start"><?= $e($s['name']) ?></a><span style="font-size: 17px; line-height: 1.45"><?= $e($s['summary']) ?></span></li><?php endforeach; ?>
</ul>
</div>
<?php endforeach; ?>
<?php foreach ($sv['extra'] as $g): ?>
<div class="group" style="flex: <?= count($g['items']) ?> 1 260px">
<h3 class="group-h" style="<?= $h3 ?>"><?= $e($g['title']) ?></h3>
<p style="margin: 0 0 20px; font-size: 17px; line-height: 1.45"><?= $e($g['intro']) ?></p>
<ul style="margin: 0; padding: 0; list-style: none; display: flex; flex-direction: column; gap: 16px">
<?php foreach ($g['items'] as $x): ?><li><span style="display: block; font-family: Figtree, Calibri, sans-serif; font-size: 18px; font-weight: 500; color: #003057"><?= $e($x['name']) ?></span><span style="font-size: 17px; line-height: 1.45"><?= bur_inline($x['text']) ?></span></li><?php endforeach; ?>
</ul>
</div>
<?php endforeach; ?>
<?php if (!empty($sv['pending'])): ?>
<div class="group" style="flex: 1 1 260px">
<h3 class="group-h" style="<?= $h3 ?>"><?= $e($sv['pending']['title']) ?></h3>
<div style="border: 1px solid #D4D4D4; background: #FFFFFF; padding: 20px">
<p style="margin: 0 0 8px; font-family: Figtree, Calibri, sans-serif; font-size: 18px; font-weight: 500; color: #003057"><?= $e($sv['pending']['heading']) ?></p>
<p style="margin: 0; font-size: 17px; line-height: 1.45"><?= $e($sv['pending']['text']) ?></p>
</div>
</div>
<?php endif; ?>
</div>
<?php else: ?>
<ul class="<?= count($services) > 1 ? 'grid' : 'grid one-service' ?>" style="margin: 0; padding: 0; list-style: none; gap: 28px 40px; <?= $cols(count($services)) ?>">
<?php foreach ($services as $s): ?><li style="min-width: 0; display: flex; flex-direction: column; gap: 4px"><a href="<?= esc_url(bur_url('services', $s['id'] . '/')) ?>" style="font-family: Figtree, Calibri, sans-serif; font-size: 20px; font-weight: 500; line-height: 1.3; display: inline-flex; align-items: center; min-height: 44px; align-self: flex-start"><?= $e($s['name']) ?></a><span style="font-family: Figtree, Calibri, sans-serif; font-size: 14px; font-weight: 500; color: #003057"><?= $e(BUR_SERVICE_KINDS[$s['kind']]) ?></span><span style="font-size: 17px; line-height: 1.45"><?= $e($s['summary']) ?></span></li><?php endforeach; ?>
</ul>
<?php endif; ?>
<?php if ($draft): ?><p style="<?= $small ?>; margin-top: 24px">Written from public sources. What is offered, to whom and at what cost is still to be confirmed.</p><?php endif; ?>
</div>
</section>
<?php endif; ?>

<?php if (!empty($t['featured'])): $ft = $t['featured']; ?>
<section class="band wrap" aria-labelledby="featured" style="<?= $band ?>">
<div class="<?= empty($ft['photo']) ? '' : 'side-photo' ?>" style="align-items: center">
<?php if (!empty($ft['photo'])): ?><img class="fig" src="<?= $img($ft['photo']['file']) ?>" alt="<?= $a($ft['photo']['alt']) ?>" loading="lazy"><?php endif; ?>
<div style="min-width: 0; max-width: 760px; display: flex; flex-direction: column; gap: 12px">
<h2 class="h2" id="featured" style="<?= $h2_0 ?>"><?= $e($ft['name']) ?></h2>
<p style="margin: 0; font-size: 19px; line-height: 1.5"><?= bur_inline($ft['text']) ?></p>
<a href="<?= esc_url(bur_url('equipment')) ?>" style="<?= $ext ?>"><?= $e($ft['link']) ?></a>
</div>
</div>
</section>
<?php endif; ?>

<?php if ($equipment || !empty($eq['intro']) || !empty($eq['empty'])): ?>
<section id="equipment" class="band wrap" aria-labelledby="eq" style="<?= $band ?>">
<div style="display: flex; flex-wrap: wrap; align-items: baseline; justify-content: space-between; gap: 4px 40px">
<h2 class="h2" id="eq" style="<?= $h2 ?>">Equipment</h2>
<?php if ($equipment_link): ?><a href="<?= esc_url(bur_url('equipment')) ?>" style="<?= $ext ?>"><?= $e($equipment_link) ?></a><?php endif; ?>
</div>
<?php if (!empty($eq['intro'])): ?><p style="margin: 0 0 20px; font-size: 19px; line-height: 1.5; max-width: 760px"><?= bur_inline($eq['intro']) ?></p><?php endif; ?>
<?php if ($equipment): ?>
<ul class="grid" style="margin: 0; padding: 0; list-style: none; gap: 0 40px; border-top: 1px solid #D4D4D4; <?= $cols(count($equipment)) ?>">
<?php foreach ($equipment as $x): ?><li style="padding: 14px 0; border-bottom: 1px solid #D4D4D4; min-width: 0"><span style="display: block; font-family: Figtree, Calibri, sans-serif; font-size: 18px; font-weight: 500; color: #003057"><?= $e($x['name']) ?></span><?php if (!empty($x['place'])): ?><span style="display: block; font-family: Figtree, Calibri, sans-serif; font-size: 14px; color: #5C5C5C"><?= $e($x['place']) ?></span><?php endif; ?><?php if (!empty($x['text'])): ?><span style="font-size: 16px; line-height: 1.45"><?= bur_inline($x['text']) ?></span><?php endif; ?></li><?php endforeach; ?>
</ul>
<?php endif; ?>
<?php if (!empty($eq['empty'])): ?>
<div style="border: 1px solid #D4D4D4; padding: 24px; display: flex; flex-wrap: wrap; gap: 12px 40px; align-items: center; justify-content: space-between">
<div style="flex: 1 1 420px; min-width: 0">
<p style="margin: 0 0 6px; font-family: Figtree, Calibri, sans-serif; font-size: 20px; font-weight: 500; color: #003057"><?= $e($eq['empty']['heading']) ?></p>
<p style="margin: 0; font-size: 17px; line-height: 1.45"><?= $e($eq['empty']['text']) ?></p>
</div>
<a href="#work-in-lab" style="<?= $ext ?>"><?= $e($eq['empty']['link']) ?></a>
</div>
<?php endif; ?>
</section>
<?php endif; ?>

<?php if ($people || $underway): ?>
<div class="band wrap" style="<?= $band ?>; display: flex; flex-wrap: wrap; gap: 44px 64px; align-items: flex-start">
<?php if ($people): ?>
<div style="flex: 1 1 340px; min-width: 0">
<h2 class="h2" id="people" style="<?= $h2 ?>">People</h2>
<ul style="margin: 0; padding: 0; list-style: none; font-family: Figtree, Calibri, sans-serif; border-bottom: 1px solid #D4D4D4">
<?php foreach ($people as $p): ?><li style="padding: 14px 0; border-top: 1px solid #D4D4D4; display: flex; gap: 16px; align-items: center"><?php if (!empty($p['photo'])): ?><img src="<?= $img($p['photo']) ?>" alt="" width="64" height="64" style="flex: 0 0 auto; width: 64px; height: 64px; border-radius: 50%; object-fit: cover"><?php endif; ?><span style="min-width: 0"><span style="display: block; font-size: 20px; color: #003057"><?php if (!empty($p['page'])): ?><a href="<?= esc_url(bur_url($p['page'])) ?>"><?= $e($p['name']) ?></a><?php else: ?><?= $e($p['name']) ?><?php endif; ?><?php if ($pr = $pronouns($p)): ?><span class="pronouns"><span class="sr-only">Pronouns: </span><?= $e($pr) ?></span><?php endif; ?></span><span style="display: block; font-size: 16px"><?= $e($p['role']) ?></span><?php if (!empty($p['note'])): ?><span style="display: block; font-size: 14px; color: #5C5C5C"><?= $e($p['note']) ?></span><?php endif; ?></span></li><?php endforeach; ?>
</ul>
<?php if (!empty($t['people_note'])): ?><p style="margin: 16px 0 0; font-size: 17px; line-height: 1.45"><?= $e($t['people_note']) ?></p><?php endif; ?>
</div>
<?php endif; ?>
<?php if ($underway): ?>
<div style="flex: 1.3 1 420px; min-width: 0">
<h2 id="underway" class="h2" style="<?= $h2 ?>">Research under way</h2>
<ul style="margin: 0; padding: 0; list-style: none; border-bottom: 1px solid #D4D4D4">
<?php foreach ($underway as $u): ?><li class="job"><span style="font-family: Figtree, Calibri, sans-serif; font-size: 12px; font-weight: 600; letter-spacing: 0.075em; text-transform: uppercase; color: #5C5C5C"><?= $e($u['kind']) ?></span><span style="font-family: Figtree, Calibri, sans-serif; font-size: 20px; line-height: 1.3; color: #003057"><?= $e($u['title']) ?></span><span style="font-size: 18px; line-height: 1.45"><?= bur_inline($u['text']) ?></span></li><?php endforeach; ?>
</ul>
</div>
<?php endif; ?>
</div>
<?php endif; ?>

<?php if (!empty($t['group_photo'])): $gp = $t['group_photo']; ?>
<figure class="band wrap" style="<?= $band ?>; margin-top: 0; margin-bottom: 0">
<img src="<?= $img($gp['file']) ?>" alt="<?= $a($gp['alt']) ?>" loading="lazy" style="display: block; width: 100%; height: auto">
<?php if (!empty($gp['caption'])): ?><figcaption style="<?= $small ?>; margin-top: 8px"><?= $e($gp['caption']) ?></figcaption><?php endif; ?>
</figure>
<?php endif; ?>

<?php if (!empty($t['gallery'])): $gl = $t['gallery']; ?>
<section aria-labelledby="gallery" style="background: #F5F5F5; margin-top: 64px">
<div class="band wrap" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px; box-sizing: border-box">
<h2 class="h2" id="gallery" style="<?= $h2 ?>"><?= $e($gl['heading']) ?></h2>
<div class="grid" style="gap: 24px; <?= $cols(count($gl['photos'])) ?>">
<?php foreach ($gl['photos'] as $g): ?><figure style="margin: 0; min-width: 0"><img class="gal" src="<?= $img($g['file']) ?>" alt="<?= $a($g['alt']) ?>" loading="lazy"><?php if (!empty($g['caption'])): ?><figcaption style="<?= $small ?>; margin-top: 8px"><?= $e($g['caption']) ?></figcaption><?php endif; ?></figure><?php endforeach; ?>
</div>
</div>
</section>
<?php endif; ?>

<?php if (!empty($t['support'])): $su = $t['support']; ?>
<section class="band wrap" aria-labelledby="support" style="<?= $band ?>">
<div class="side-photo" style="align-items: center">
<img class="fig" src="<?= $img($su['photo']['file']) ?>" alt="<?= $a($su['photo']['alt']) ?>" loading="lazy">
<div style="min-width: 0; display: flex; flex-direction: column; gap: 14px">
<h2 class="h2" id="support" style="<?= $h2_0 ?>"><?= $e($su['heading']) ?></h2>
<?php foreach ($su['text'] as $p): ?><p style="margin: 0; font-size: 18px; line-height: 1.5"><?= bur_inline($p) ?></p><?php endforeach; ?>
<?= $ext_link($su['link']['url'], $su['link']['label'], $su['link']['aria'] ?? null, $ext) ?>
</div>
</div>
</section>
<?php endif; ?>

<?php if ($costs && $email) echo bur_access_costs($t['record'], $email); ?>

<section id="access" class="on-gold" aria-labelledby="how" style="background: #EAAA00; color: #003057; margin-top: 64px">
<div class="band wrap" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 32px 64px; align-items: flex-start">
<div style="flex: 1 1 300px; min-width: 0; display: flex; flex-direction: column; gap: 20px; align-items: flex-start">
<h2 id="how" class="h2" style="<?= str_replace('color: #003057; ', '', $h2_0) ?>">How to work with us</h2>
<a class="btn-navy" href="<?= $cta['href'] ?>"><?= $e($cta['label']) ?></a>
<?php if ($t['partner_link'] ?? true): ?><a href="<?= esc_url(bur_url('partner')) ?>" style="font-family: Figtree, Calibri, sans-serif; font-size: 16px; font-weight: 500; color: #003057; display: inline-flex; align-items: center; min-height: 44px">Funding and student help: Partner with BU</a><?php endif; ?>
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
<?php if (!empty($t['contact']['person'])): ?><a href="<?= esc_url(bur_url($t['contact']['person'])) ?>" style="display: inline-block; font-size: 20px; font-weight: 500"><?= $e($t['contact']['name']) ?></a><?php else: ?><p style="margin: 0; font-size: 20px; color: #003057; font-weight: 500"><?= $e($t['contact']['name']) ?></p><?php endif; ?>
<p style="margin: 0"><?= $e($t['contact']['role']) ?></p>
<?php if ($email): ?><a href="<?= $mailto('Inquiry: ' . $f['name']) ?>" style="display: inline-flex; align-items: center; min-height: 44px"><?= $e($email) ?></a><?php endif; ?>
</div>
<p style="margin: 0; font-family: Figtree, Calibri, sans-serif; font-size: 17px; line-height: 1.5"><?= implode('<br>', array_map($e, $t['contact']['address'])) ?></p>
<?php if (!empty($t['contact']['website']) && !empty($record['website'])): ?><?= $ext_link($record['website'], $t['contact']['website']['label'], $t['contact']['website']['aria'], $ext . '; font-size: 17px') ?><?php endif; ?>
<a href="https://www.brandonu.ca/campus-map/" target="_blank" rel="noopener" aria-label="<?= $a(bur_new_tab('Find it on the BU campus map')) ?>" style="<?= $ext ?>; font-size: 17px">Find it on the BU campus map</a>
<p style="<?= $small ?>"><?= $e($t['updated']) ?></p>
</div>
<?php if (!empty($t['contact']['photo']) || !empty($t['awaiting']) || $sources): ?>
<div style="flex: 1 1 420px; min-width: 0; display: flex; flex-direction: column; gap: 20px">
<?php if (!empty($t['contact']['photo'])): ?><img class="fig" src="<?= $img($t['contact']['photo']) ?>" alt="" loading="lazy"><?php endif; ?>
<?php if (!empty($t['awaiting'])): ?>
<section style="font-family: Figtree, Calibri, sans-serif; background: #F5F5F5; padding: 20px 24px; border-left: 4px solid #EAAA00" aria-labelledby="note">
<h3 id="note" style="margin: 0 0 8px; font-weight: 500; font-size: 18px; color: #003057"><?= $e($t['awaiting']['title']) ?></h3>
<ul style="margin: 0; padding: 0 0 0 18px; font-size: 16px; line-height: 1.5; color: #404040; display: flex; flex-direction: column; gap: 4px">
<?php foreach ($t['awaiting']['items'] as $x): ?><li><?= bur_inline($x) ?></li><?php endforeach; ?>
</ul>
<p style="margin: 10px 0 0; font-size: 14px; color: #5C5C5C"><?= $e($t['awaiting']['note']) ?></p>
</section>
<?php endif; ?>
<?php if ($sources): ?>
<section style="font-family: Figtree, Calibri, sans-serif" aria-labelledby="sources">
<h3 id="sources" style="margin: 0 0 4px; font-weight: 500; font-size: 16px; color: #003057">Sources</h3>
<ul style="margin: 0; padding: 0 0 0 18px; font-size: 15px; line-height: 1.4">
<?php foreach ($sources as $s): ?><li><?= $ext_link($s['url'], $s['label'], $s['aria'] ?? null, 'display: inline-flex; align-items: center; min-height: 44px') ?></li><?php endforeach; ?>
</ul>
</section>
<?php endif; ?>
</div>
<?php endif; ?>
</section>
<div aria-hidden="true" class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 0 32px 56px; box-sizing: border-box"><img src="<?= esc_url(bur_asset('img/wheat-navy.webp')) ?>" alt="" style="display: block; width: 100%; max-width: 720px; height: auto; margin: 0 auto"></div>
<?php get_footer(); ?>
