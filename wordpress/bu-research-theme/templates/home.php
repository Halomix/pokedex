<?php
/**
 * The home page. Ported from site/src/pages/index.astro.
 * The counts on the audience cards and field chips come from the research records (with BU People merged in),
 * worked out each time the page is shown. The search box is assets/home.js. Layout only.
 */
defined('ABSPATH') || exit;

$people = array_map('bur_directory_entry', array_values(array_filter(bur_records(), fn($r) => ($r['type'] ?? '') === 'researcher')));
$n_avail = fn($v) => count(array_filter($people, fn($p) => in_array($v, $p['avail'], true)));
$tally = [];
foreach ($people as $p) foreach ($p['units'] as $u) $tally[$u] = ($tally[$u] ?? 0) + 1;
$names = array_keys($tally);
$coll = class_exists('Collator') ? new Collator('root') : null;
usort($names, fn($a, $b) => $tally[$b] <=> $tally[$a] ?: ($coll ? $coll->compare($a, $b) : strcmp($a, $b)));
$fields = array_slice($names, 0, 8);
$q = fn($k, $v) => "?$k=" . bur_encode_uri_component($v);
$audiences = [
	['title' => 'Business and industry', 'href' => bur_url('partner'), 'go' => 'Partner with BU', 'text' => 'Bring us a problem. We will connect you with the right researcher, lab or student team.'],
	['title' => 'Media', 'href' => bur_url('people', $q('avail', 'Media enquiries')), 'go' => 'See available researchers', 'text' => 'Find researchers who take media enquiries. ' . $n_avail('Media enquiries') . ' are listed.'],
	['title' => 'Students', 'href' => bur_url('people'), 'go' => 'Browse researchers', 'text' => 'Find researchers in your field.'],
	['title' => 'Researchers and collaborators', 'href' => bur_url('people', $q('avail', 'Collaboration')), 'go' => 'See open collaborators', 'text' => 'Find colleagues who are open to collaboration. ' . $n_avail('Collaboration') . ' are listed.'],
];
// JSON_HEX_TAG: a "</script>" in someone's text can't end the script element early.
$flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG;
$routes = array_map(fn($r) => bur_url($r), array_combine(array_keys(bur_routes()), array_keys(bur_routes())));
$e = fn($s) => esc_html((string) $s);
$card = fn($route, $title, $text) => '<a class="card" href="' . esc_url(bur_url($route)) . '" style="display:flex;flex-direction:column;gap:8px;padding:24px 0;border-top:3px solid var(--navy);text-decoration:none;color:var(--text)"><span class="card-title" style="font-family:Figtree,Calibri,sans-serif;font-size:22px;color:var(--navy)">' . $title . ' &#8250;</span><span style="font-size:19px;line-height:1.45">' . $text . '</span></a>';

set_query_var('bur_title', 'Home');
get_header(null, ['braid' => false]);
?>
<section class="on-navy" style="background:var(--navy);color:#FFFFFF">
<div class="wrap hero-pad" style="max-width:1200px;margin:0 auto;padding:72px 32px 80px;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,420px),1fr));gap:40px 56px;align-items:center"><div style="display:flex;flex-direction:column;gap:22px">
<h1 class="h1" style="margin:0;font-family:Figtree,Calibri,sans-serif;font-weight:300;font-size:60px;line-height:1.05;max-width:16ch">Work with Brandon University researchers</h1>
<p class="lead" style="margin:0;font-size:22px;line-height:1.4;max-width:40ch;color:#E4E9EF">Find the people, equipment and spaces behind research at BU, and get in touch with them directly.</p>
<form data-go="equipment" class="search-row" style="display:flex;flex-wrap:wrap;gap:8px;max-width:640px;font-family:Figtree,Calibri,sans-serif">
<label for="q" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Search</label>
<input id="q" type="search" placeholder="Try &quot;microscope&quot; or a researcher's name" style="flex:1 1 280px;font:17px Figtree,Calibri,sans-serif;padding:12px 14px;border:0;min-height:48px">
<button style="background:var(--gold);color:var(--navy);border:0;font:600 15px Figtree,Calibri,sans-serif;letter-spacing:.075em;text-transform:uppercase;padding:0 26px;min-height:48px;cursor:pointer">Search</button>
</form></div><figure style="margin:0"><a href="<?= esc_url(bur_url('breast-cancer-lab')) ?>" style="display:block;line-height:0"><img src="<?= esc_url(bur_photo('bccmrl-group.jpg')) ?>" alt="Members of the Breast Cancer Cell and Molecular Research Laboratory standing together outdoors on campus in autumn light" style="display:block;width:100%;aspect-ratio:1400/801;object-fit:cover;border-bottom:6px solid var(--gold)"></a><figcaption style="margin-top:10px;font:15px Figtree,Calibri,sans-serif;color:#C9D3DF">Dr. Majumder&#39;s breast cancer research lab</figcaption></figure></div></section>
<div class="bu-braid"></div>
<div class="wrap main-pad" style="max-width:1200px;margin:0 auto;padding:64px 32px 88px;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,250px),1fr));gap:8px 40px">
<?= $card('people', 'People', 'Researchers and staff, what they work on and how to reach them.') ?>
<?= $card('equipment', 'Equipment', 'Search instruments and tools across campus, from microscopes to recording gear.') ?>
<?= $card('facilities', 'Facilities', 'Labs and spaces, with the services they offer to partners and the public.') ?>
<?= $card('projects', 'Projects', 'Research under way and recently finished, with the people behind it.') ?>
</div>
<section class="who" aria-labelledby="who-h" style="background:var(--grey-0)">
<div class="wrap main-pad" style="max-width:1200px;margin:0 auto;padding:64px 32px 72px;font-family:Figtree,Calibri,sans-serif">
<h2 id="who-h" class="h2" style="margin:0 0 8px;font-weight:300;font-size:32px;line-height:1.1;color:var(--navy);letter-spacing:-0.005em">Who are you?</h2>
<p style="margin:0 0 32px;font-family:'Crimson Text',Georgia,serif;font-size:19px;line-height:1.45;color:var(--text)">Pick the one closest to you and we will take you to the right place.</p>
<ul style="list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,250px),1fr));gap:24px">
<?php foreach ($audiences as $a): ?>
<li style="display:flex"><a class="card aud" href="<?= esc_url($a['href']) ?>" style="flex:1;display:flex;flex-direction:column;gap:10px;padding:22px 24px 12px;background:#FFFFFF;border-top:3px solid var(--gold);text-decoration:none;color:var(--text)"><span class="card-title" style="font-size:22px;line-height:1.25;color:var(--navy)"><?= $e($a['title']) ?></span><span style="font-family:'Crimson Text',Georgia,serif;font-size:19px;line-height:1.45"><?= $e($a['text']) ?></span><span class="aud-go" style="margin-top:auto;display:inline-flex;align-items:center;min-height:44px;font-size:15px;font-weight:600;color:var(--link)"><?= $e($a['go']) ?> &#8250;</span></a></li>
<?php endforeach; ?>
</ul>
<h2 id="field-h" class="h2" style="margin:56px 0 16px;font-weight:300;font-size:32px;line-height:1.1;color:var(--navy);letter-spacing:-0.005em">Browse by field</h2>
<ul style="list-style:none;margin:0;padding:0;display:flex;flex-wrap:wrap;gap:10px 10px" aria-labelledby="field-h">
<?php foreach ($fields as $name): ?>
<li><a class="chip" href="<?= esc_url(bur_url('people', $q('dept', $name))) ?>"><?= $e($name) ?> <span class="chip-n"><?= $tally[$name] ?><span class="sr"> researchers</span></span></a></li>
<?php endforeach; ?>
<li><a class="chip chip-all" href="<?= esc_url(bur_url('people')) ?>">All departments</a></li>
</ul>
</div></section>
<script type="application/json" id="people-data"><?= wp_json_encode($people, $flags) ?></script>
<script type="application/json" id="bur-routes"><?= wp_json_encode($routes, $flags) ?></script>
<?php get_footer(); ?>
