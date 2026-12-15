<?php
/**
 * BU Research theme: shows the content the "BU Research site content" plugin keeps (research records,
 * facilities, equipment, projects, page text) as the research site's pages.
 *
 * Pages live at the same addresses as in the Astro prototype (bur_routes() below). A page is shown when
 * its template exists in templates/ and its "Page text" entry is published.
 */

defined('ABSPATH') || exit;

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/inc/bu-people.php';
require __DIR__ . '/inc/people.php';

use Symfony\Component\Yaml\Yaml;

/** Where every page lives, as in site/src/lib/routes.ts. Links use a route name, never a path. */
function bur_routes(): array {
	return [
		'home' => '', 'people' => 'people/',
		'nick-brown' => 'people/nick-brown/', 'mousumi-majumder' => 'people/mousumi-majumder/',
		'equipment' => 'equipment/', 'facilities' => 'facilities/',
		'micro-analytical-facility' => 'facilities/micro-analytical-facility/',
		'breast-cancer-lab' => 'facilities/breast-cancer-lab/',
		'chemistry-labs' => 'facilities/chemistry-labs/',
		'knowledge-mobilization-suite' => 'facilities/knowledge-mobilization-suite/',
		'services' => 'services/', 'projects' => 'projects/',
		'what-were-you-wearing' => 'projects/what-were-you-wearing/', 'partner' => 'partner/',
	];
}

/** URL for a route name, plus an optional query or #anchor. */
function bur_url(string $route, string $rest = ''): string {
	$routes = bur_routes();
	if (!isset($routes[$route])) throw new RuntimeException("Unknown page \"$route\". Add it to bur_routes() in functions.php.");
	return home_url('/' . $routes[$route] . $rest);
}

/** URL for a file in the theme's assets/ folder. */
function bur_asset(string $path): string {
	return get_theme_file_uri('assets/' . ltrim($path, '/'));
}

/** The published "Page text" entry for a page, parsed from its YAML. Null when there is none. */
function bur_page_text(string $page): ?array {
	$post = get_page_by_path($page, OBJECT, 'bur_page');
	if (!$post || $post->post_status !== 'publish') return null;
	$data = Yaml::parse((string) get_post_meta($post->ID, 'page_yaml', true));
	if (($data['page'] ?? '') !== $page) throw new RuntimeException("Page text \"$page\" says page: " . ($data['page'] ?? '(none)'));
	return $data;
}

/**
 * One published research record (a row of records.csv), as column => value, with what the researcher set
 * on their BU People page merged in (inc/bu-people.php). Null when there is none.
 */
function bur_record(string $id): ?array {
	$post = get_page_by_path($id, OBJECT, 'bur_record');
	if (!$post || $post->post_status !== 'publish') return null;
	$row = ['id' => $id, 'name' => $post->post_title];
	foreach (get_post_meta($post->ID) as $k => $v) if ($k[0] !== '_') $row[$k] = (string) $v[0];
	return bur_with_bu_people($row);
}

/** One published project (a row of projects.csv), as column => value. Null when there is none. */
function bur_project(string $id): ?array {
	$post = get_page_by_path($id, OBJECT, 'bur_project');
	if (!$post || $post->post_status !== 'publish') return null;
	$row = ['id' => $id, 'title' => $post->post_title];
	foreach (get_post_meta($post->ID) as $k => $v) if ($k[0] !== '_') $row[$k] = (string) $v[0];
	return $row;
}

/**
 * The "Links" block on profile pages, from the link columns of a research record. As ProfileLinks.astro:
 * a link shows only when its cell is filled; no filled cells, no block.
 */
function bur_profile_links(array $r, ?string $style = null): string {
	$items = '';
	foreach ([['website', 'Website'], ['orcid', 'ORCID'], ['google_scholar', 'Google Scholar'], ['linkedin', 'LinkedIn'],
		['x', 'X'], ['youtube', 'YouTube'], ['instagram', 'Instagram'], ['researchgate', 'ResearchGate']] as [$k, $label]) {
		if (empty($r[$k])) continue;
		$aria = ($k === 'website' ? "Website of {$r['name']}" : "{$r['name']} on $label") . ' (opens in a new tab)';
		$items .= '<li style="border-bottom: 1px solid #E3E3E3"><a class="plink" href="' . esc_url($r[$k]) . '" target="_blank" rel="noopener" aria-label="'
			. esc_attr($aria) . '"><span>' . esc_html($label) . '</span><svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M8 7h9v9"></path></svg></a></li>';
	}
	if ($items === '') return '';
	return '<section aria-labelledby="links"' . ($style ? ' style="' . esc_attr($style) . '"' : '') . '>'
		. "\n" . '<h2 id="links" style="margin: 0 0 4px; font-family: Figtree, Calibri, sans-serif; font-weight: 400; font-size: 22px; color: #003057">Links</h2>'
		. "\n" . '<ul class="plist">' . "\n" . $items . "\n</ul>\n</section>";
}

/** Text with light formatting: *italic* and **bold**. Everything else is escaped. */
function bur_inline(?string $s): string {
	$s = esc_html((string) $s);
	$s = preg_replace('/\*\*(.+?)\*\*/', '<b>$1</b>', $s);
	return preg_replace('/\*(.+?)\*/', '<i>$1</i>', $s);
}

/** Screen-reader label for a link that opens a new tab. */
function bur_new_tab(string $label): string {
	return $label . ' (opens in a new tab)';
}

/** The tick used on "available for" chips. */
function bur_tick(int $size, string $color): string {
	return '<svg aria-hidden="true" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="' . esc_attr($color)
		. '" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"></path></svg>';
}

// /people/ is the directory. A profile, /people/<page>/, shows templates/<page>.php with that page's text.
add_action('init', function () {
	add_rewrite_rule('^people/?$', 'index.php?bur_view=people', 'top');
	add_rewrite_rule('^people/([a-z0-9-]+)/?$', 'index.php?bur_profile=$matches[1]', 'top');
});
add_filter('query_vars', fn($vars) => [...$vars, 'bur_profile', 'bur_view']);
add_action('after_switch_theme', 'flush_rewrite_rules');

add_filter('template_include', function ($template) {
	if (get_query_var('bur_view') === 'people') {
		status_header(200);
		return __DIR__ . '/templates/people.php';
	}
	$page = get_query_var('bur_profile');
	if (!$page) return $template;
	$file = __DIR__ . "/templates/$page.php";
	$text = preg_match('/^[a-z0-9-]+$/', $page) && is_file($file) ? bur_page_text($page) : null;
	if (!$text) {
		global $wp_query;
		$wp_query->set_404();
		status_header(404);
		return get_404_template() ?: __DIR__ . '/index.php';
	}
	status_header(200);
	set_query_var('bur_text', $text);
	return $file;
});

add_action('wp_enqueue_scripts', function () {
	wp_enqueue_style('bur-fonts', 'https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600;700&family=Crimson+Text:ital,wght@0,400;0,600;0,700;1,400;1,700&display=swap', [], null);
	wp_enqueue_style('bur-base', get_stylesheet_uri(), [], wp_get_theme()->get('Version'));
	$v = wp_get_theme()->get('Version');
	// Each profile has its own styles: assets/<page>.css.
	if ($page = get_query_var('bur_profile')) wp_enqueue_style('bur-profile', bur_asset("$page.css"), ['bur-base'], $v);
	if (get_query_var('bur_view') === 'people') {
		wp_enqueue_style('bur-people', bur_asset('people.css'), ['bur-base'], $v);
		wp_enqueue_script_module('bur-people', bur_asset('people-directory.js'), [], $v);
	}
	// The site has its own look: WordPress's block styles are not used.
	foreach (['wp-block-library', 'global-styles', 'classic-theme-styles'] as $h) wp_dequeue_style($h);
}, 20);

// The prototype is not for search engines yet.
add_filter('wp_robots', fn($robots) => ['noindex' => true, 'nofollow' => true]);
add_theme_support('title-tag');
add_filter('document_title_parts', function ($parts) {
	// A template sets its page's title with set_query_var('bur_title', …) before get_header().
	if ($title = get_query_var('bur_title')) $parts = ['title' => $title];
	$parts['site'] = 'Research';
	unset($parts['tagline']);
	return $parts;
});
add_filter('document_title_separator', fn() => '|');
