<?php
/**
 * The Partner with BU page. Ported from site/src/pages/partner/index.astro.
 * The words come from its "Page text" entry (content/pages/partner.yaml); the form's behaviour and error
 * messages are in assets/partner-form.js (copied from site/src/scripts/partner-form.js). Layout only.
 */
defined('ABSPATH') || exit;

$t = get_query_var('bur_text');
$f = $t['form'];
// Once Settings > General has an address, the form sends (inc/inquiry.php); until then it is the prototype.
$live = bur_inquiry_to() !== '';
$sent = $live && isset($_GET['sent']);
$failed = $live && isset($_GET['not_sent']);
$done = $live ? $f['live'] : $f;
$e = fn($s) => esc_html((string) $s);
$a = fn($s) => esc_attr((string) $s);
$to = fn($x) => str_starts_with($x, '#') ? esc_attr($x) : esc_url(bur_url($x));
$ext = '<svg class="pt-ext" width="12" height="12" viewBox="0 0 12 12" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 2h6v6M10 2 3 9"/></svg>';
$out = fn($l) => '<a href="' . esc_url($l['url']) . '" target="_blank" rel="noopener noreferrer">' . esc_html($l['label']) . '<span class="sr"> (' . esc_html($l['site']) . ' website, opens in a new tab)</span>' . $ext . '</a>';
$nav = $t['funding']['navigator'];

set_query_var('bur_title', $t['title']);
set_query_var('bur_description', $t['lead']);
get_header(null, ['current' => 'Partner with BU', 'braid' => false]);
?>
<section class="on-navy pt" style="background:#003057;color:#FFFFFF">
<div class="wrap hero-pad" style="max-width:1200px;margin:0 auto;padding:64px 32px 72px;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,420px),1fr));gap:40px 64px;align-items:end">
<div style="display:flex;flex-direction:column;gap:22px">
<h1 class="h1" style="margin:0;font-family:Figtree,Calibri,sans-serif;font-weight:300;font-size:60px;line-height:1.05;letter-spacing:-0.005em"><?= $e($t['title']) ?></h1>
<p class="lead" style="margin:0;font-size:24px;line-height:1.4;max-width:40ch;color:#E4E9EF"><?= $e($t['lead']) ?></p>
<div style="display:flex;flex-wrap:wrap;gap:8px 28px;align-items:center"><a class="pt-btn" href="#describe"><?= $e($t['buttons']['primary']) ?></a><a class="pt-inline" href="#how" style="color:#FFFFFF;text-underline-offset:4px"><?= $e($t['buttons']['secondary']) ?></a></div>
</div>
<nav aria-labelledby="pt-jump-h"><h2 class="pt-jump-h" id="pt-jump-h">On this page</h2>
<ul class="pt-jump"><li><a href="#help">What BU can help with</a></li><li><a href="#how">How it works</a></li><li><a href="#describe">Describe your challenge</a></li><li><a href="#funding">Funding that can help</a></li></ul></nav>
</div></section>
<div class="bu-braid" aria-hidden="true"></div>
<div class="wrap pt" style="max-width:1200px;margin:0 auto;padding:72px 32px 72px">
<h2 id="help" class="h2 pt-h2">What BU can help with</h2>
<p class="pt-lead"><?= bur_inline($t['help']['intro']) ?></p>
<ul class="pt-help">
<?php foreach ($t['help']['list'] as $h): ?><li><h3><?= $e($h['title']) ?></h3><p><?= bur_inline($h['text']) ?></p><div class="pt-links"><?php foreach ($h['links'] as $l): ?><a href="<?= $to($l['to']) ?>"><?= $e($l['label']) ?></a><?php endforeach; ?></div></li><?php endforeach; ?>
</ul>
</div>
<section id="how-sec" class="on-gold" aria-labelledby="how" style="background:#EAAA00;color:#003057">
<div class="wrap pt" style="max-width:1200px;margin:0 auto;padding:64px 32px">
<h2 id="how" class="h2 pt-h2" style="margin-bottom:36px">How it works</h2>
<ol class="pt-steps">
<?php foreach ($t['steps'] as $i => $st): ?><li><span class="n" aria-hidden="true"><?= $i + 1 ?></span><h3><?= $e($st['title']) ?></h3><p><?= bur_inline($st['text']) ?></p></li><?php endforeach; ?>
</ol></div></section>
<section class="wrap pt" aria-labelledby="describe" style="max-width:1200px;margin:0 auto;padding:72px 32px" data-live="1">
<div class="pt-form-wrap">
<div class="pt-side">
<h2 id="describe" class="h2 pt-h2" style="margin:0" tabindex="-1">Describe your challenge</h2>
<p style="margin:0;font-size:20px;line-height:1.5"><?= bur_inline($t['describe']['intro']) ?></p>
<div class="tbc"><b><?= $e($t['describe']['talk_first']) ?></b><?= $e($t['describe']['contact']) ?></div>
</div>
<div class="pt-formcol">
<div id="pt-summary" class="pt-summary" tabindex="-1"<?= $failed ? '' : ' hidden' ?>><h3><?= $e($f['error_title']) ?></h3><ul id="pt-summary-l"><?php if ($failed): ?><li><?= $e($f['live']['failed']) ?></li><?php endif; ?></ul></div>
<form id="pt-form" class="pt-form" novalidate aria-labelledby="describe"<?php if ($live): ?> method="post" action="<?= esc_url(admin_url('admin-post.php')) ?>" data-send data-done-title="<?= $a($f['live']['done_title']) ?>" data-failed="<?= $a($f['live']['failed']) ?>"<?php endif; ?><?= $sent ? ' hidden' : '' ?>>
<?php if ($live): ?><input type="hidden" name="action" value="bur_inquiry"><div class="pt-hp" aria-hidden="true"><label for="f-website">Website</label><input id="f-website" name="website" type="text" tabindex="-1" autocomplete="off"></div><?php endif; ?>
<p class="pt-hint" style="font-size:16px"><?= $e($f['required_note']) ?></p>
<div class="pt-field" data-for="f-name"><label for="f-name"><?= $e($f['name']) ?> <span class="pt-req">(required)</span></label><input id="f-name" name="name" type="text" autocomplete="name" aria-describedby="e-f-name" aria-required="true"><p class="pt-err" id="e-f-name" hidden></p></div>
<div class="pt-field" data-for="f-org"><label for="f-org"><?= $e($f['org']) ?> <span class="pt-req">(optional)</span></label><input id="f-org" name="org" type="text" autocomplete="organization"><p class="pt-err" id="e-f-org" hidden></p></div>
<div class="pt-field" data-for="f-email"><label for="f-email"><?= $e($f['email']) ?> <span class="pt-req">(required)</span></label><input id="f-email" name="email" type="email" autocomplete="email" aria-describedby="e-f-email" aria-required="true"><p class="pt-err" id="e-f-email" hidden></p></div>
<div class="pt-field" data-for="f-what"><label for="f-what"><?= $e($f['what']) ?> <span class="pt-req">(required)</span></label><p class="pt-hint" id="h-f-what"><?= $e($f['what_hint']) ?></p><textarea id="f-what" name="what" rows="6" aria-describedby="h-f-what e-f-what" aria-required="true"></textarea><p class="pt-err" id="e-f-what" hidden></p></div>
<fieldset class="pt-field pt-fs"><legend><?= $e($f['help']) ?> <span class="pt-req">(optional, choose any)</span></legend>
<div class="pt-checks"><?php foreach ($f['help_options'] as $o): ?><label class="pt-check"><input type="checkbox" name="help[]" value="<?= $a($o['value']) ?>"><?= $e($o['label']) ?></label><?php endforeach; ?></div></fieldset>
<div class="pt-field" data-for="f-when"><label for="f-when"><?= $e($f['when']) ?> <span class="pt-req">(optional)</span></label><select id="f-when" name="when"><option value=""><?= $e($f['when_placeholder']) ?></option><?php foreach ($f['when_options'] as $o): ?><option><?= $e($o) ?></option><?php endforeach; ?></select><p class="pt-err" id="e-f-when" hidden></p></div>
<div class="pt-actions"><button type="submit" class="pt-btn pt-btn-navy"><?= $e($f['submit']) ?></button><p class="pt-note-proto"><?= $e($live ? $f['live']['note'] : $f['prototype_note']) ?></p></div>
</form>
<div id="pt-done" class="pt-done" tabindex="-1"<?= $sent ? '' : ' hidden' ?>>
<h3 id="pt-done-h" tabindex="-1"><?= $e($done['done_title']) ?></h3>
<p><?= bur_inline($done['done_text']) ?></p>
<div class="pt-actions"><button type="button" class="pt-btn pt-btn-line" id="pt-edit"><?= $e($f['edit']) ?></button><button type="button" class="pt-btn pt-btn-line" id="pt-reset"><?= $e($f['reset']) ?></button></div>
</div>
</div>
</div></section>
<section id="funding-sec" style="background:#F5F5F5">
<div class="wrap pt" style="max-width:1200px;margin:0 auto;padding:64px 32px 72px">
<h2 id="funding" class="h2 pt-h2" tabindex="-1">Funding that can help</h2>
<p class="pt-lead" style="margin-bottom:28px"><?= bur_inline($t['funding']['intro']) ?></p>
<ul class="pt-fund">
<?php foreach ($t['funding']['list'] as $x): ?><li><h3><?= $e($x['title']) ?></h3><p><?= bur_inline($x['text']) ?></p><?= $out($x['link']) ?></li><?php endforeach; ?>
</ul>
<p class="pt-cfi"><b style="font-family:Figtree,Calibri,sans-serif;font-weight:500;color:#003057"><?= $e($nav['title']) ?></b> <?= bur_inline($nav['text']) ?> <?= $out($nav['link']) ?></p>
</div></section>
<section class="wrap pt" aria-labelledby="note" style="max-width:1200px;margin:0 auto;padding:56px 32px 64px">
<div class="pt-awaiting"><h2 id="note"><?= $e($t['awaiting']['title']) ?></h2>
<ul><?php foreach ($t['awaiting']['items'] as $x): ?><li><?= bur_inline($x) ?></li><?php endforeach; ?></ul>
<p><?= $e($t['awaiting']['note']) ?></p></div></section>
<?php get_footer(); ?>
