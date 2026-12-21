<?php
/**
 * Page shell top: head, prototype note, top bar. As site/src/layouts/Base.astro and SiteHeader.astro.
 * $args: current (menu item to underline), braid (gold braid under the header; default true).
 */
defined('ABSPATH') || exit;
$current = $args['current'] ?? '';
$braid = $args['braid'] ?? true;
$nav = [['People', 'people'], ['Equipment', 'equipment'], ['Facilities', 'facilities'], ['Services', 'services'],
	['Projects', 'projects'], ['Partner with BU', 'partner']];
$on = 'color: var(--navy); text-decoration: none; font-weight: 600; box-shadow: inset 0 -3px 0 var(--gold)';
$off = 'color: var(--text); text-decoration: none';
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<?php wp_head(); ?>
</head>
<body>
<?php wp_body_open(); ?>
<div role="region" aria-label="Prototype note">
<a class="skip" href="#main-content">Skip to main content</a>
<div class="note">Prototype: pages built from interview notes and BU sources. Links that go nowhere yet say so. <a href="<?= esc_url(bur_url('home')) ?>">Start page</a></div>
</div>
<div style="font-family: 'Crimson Text', Georgia, serif; color: var(--text); background: #FFFFFF; min-height: 100vh">
<header style="background: #FFFFFF">
<div class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 14px 32px; display: flex; flex-wrap: wrap; gap: 4px 24px; align-items: center; justify-content: space-between; font-family: Figtree, Calibri, sans-serif">
<div style="display: flex; align-items: center; gap: 16px">
<a href="<?= esc_url(bur_url('home')) ?>" style="display: block; line-height: 0"><img src="<?= esc_url(bur_asset('img/logo-navy.png')) ?>" alt="Brandon University" style="display: block; height: 44px; width: auto"></a>
<span aria-hidden="true" style="width: 1px; height: 32px; background: #D0D0D0"></span>
<a href="<?= esc_url(bur_url('home')) ?>" style="font-size: 15px; font-weight: 500; letter-spacing: 0.075em; text-transform: uppercase; color: var(--navy); text-decoration: none">Research</a>
</div>
<nav class="main-nav" aria-label="Main" style="display: flex; flex-wrap: wrap; gap: 0 28px; font-size: 17px">
<?php foreach ($nav as [$label, $route]): $is = $current === $label; ?>
<a class="nav-link" href="<?= esc_url(bur_url($route)) ?>"<?= $is ? ' aria-current="page"' : '' ?> style="<?= $is ? $on : $off ?>"><?= esc_html($label) ?></a>
<?php endforeach; ?>
</nav>
</div>
</header>
<main id="main-content" tabindex="-1">
<?php if ($braid): ?><div class="bu-braid" aria-hidden="true"></div><?php endif; ?>
