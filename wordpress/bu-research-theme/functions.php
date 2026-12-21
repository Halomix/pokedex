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
require __DIR__ . '/inc/inquiry.php';

use Symfony\Component\Yaml\Yaml;

/** Where every page lives, as in site/src/lib/routes.ts. Links use a route name, never a path. */
function bur_routes(): array {
	return [
		'home' => '', 'people' => 'people/',
		'nick-brown' => 'people/nick-brown/', 'mousumi-majumder' => 'people/mousumi-majumder/',
		'equipment' => 'equipment/', 'facilities' => 'facilities/',
		'services' => 'services/', 'projects' => 'projects/',
		'what-were-you-wearing' => 'projects/what-were-you-wearing/', 'partner' => 'partner/',
	] + array_combine(bur_lab_profiles(), array_map(fn($l) => "facilities/$l/", bur_lab_profiles()));
}

/** The facility pages that share templates/lab.php, as LAB_PROFILES in site/src/lib/page-schemas.ts. */
function bur_lab_profiles(): array {
	return ['laboratory-for-applied-research-in-resource-geology', 'cassone-lab', 'environmental-science-laboratories',
		'gulliver-astronomical-observatory', 'ribosome-assembly-lab', 'lorne-watson-recital-hall',
		'micro-analytical-facility', 'breast-cancer-lab', 'knowledge-mobilization-suite',
		'nursing-skills-and-simulation-lab', 'chemistry-labs'];
}

/** The kinds of space a facility page can be, as SPACE_TYPES in site/src/lib/page-schemas.ts. */
function bur_space_types(): array {
	return [
		'research-lab' => ['label' => 'Research lab', 'services' => 'Services'],
		'core-facility' => ['label' => 'Core facility', 'services' => 'Services'],
		'teaching-lab' => ['label' => 'Teaching lab', 'services' => 'Training and bookings'],
		'simulation-suite' => ['label' => 'Simulation suite', 'services' => 'Training and bookings'],
		'studio' => ['label' => 'Studio', 'services' => 'Bookings'],
		'performance-space' => ['label' => 'Performance space', 'services' => 'Bookings'],
		'observatory' => ['label' => 'Observatory', 'services' => 'Visits and projects'],
		'collection' => ['label' => 'Collection', 'services' => 'Visits'],
		'field-station' => ['label' => 'Field station', 'services' => 'Services'],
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

/**
 * URL for a content photo, by its file name as the content gives it (e.g. "nick.jpg"): the Media Library
 * file with that name, so Comms can add or swap photos there; else the copy in the theme's assets/img/.
 */
function bur_photo(string $file): string {
	static $library = null;
	if ($library === null) {
		$library = [];
		foreach (get_posts(['post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => -1, 'post_mime_type' => 'image', 'orderby' => 'ID', 'order' => 'ASC']) as $att) {
			$url = wp_get_attachment_url($att->ID);
			// The name as uploaded, also when WordPress kept a "-scaled" copy of a very large photo.
			$names = [basename((string) get_post_meta($att->ID, '_wp_attached_file', true)), (string) (wp_get_attachment_metadata($att->ID)['original_image'] ?? '')];
			foreach (array_filter($names) as $n) $library[$n] ??= $url;
		}
	}
	return $library[$file] ?? bur_asset('img/' . $file);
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

/** A published entry of the plugin as column => value ($title_key holds its title). Null when there is none. */
function bur_entry(string $type, string $id, string $title_key = 'name'): ?array {
	$post = get_page_by_path($id, OBJECT, $type);
	if (!$post || $post->post_status !== 'publish') return null;
	$row = ['id' => $id, $title_key => $post->post_title];
	foreach (get_post_meta($post->ID) as $k => $v) if ($k[0] !== '_') $row[$k] = (string) $v[0];
	return $row;
}

/** One published project (a row of projects.csv). Null when there is none. */
function bur_project(string $id): ?array {
	return bur_entry('bur_project', $id, 'title');
}

/** One published facility (a row of facilities.csv). Null when there is none. */
function bur_facility(string $id): ?array {
	return bur_entry('bur_facility', $id);
}

/** All published entries of one kind (e.g. bur_facility: the facilities.csv rows), in file order. $title_key as in bur_entry(). */
function bur_entries(string $type, string $title_key = 'name'): array {
	$posts = get_posts(['post_type' => $type, 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => ['menu_order' => 'ASC', 'ID' => 'ASC']]);
	return array_map(fn($p) => bur_entry($type, $p->post_name, $title_key), $posts);
}

/** The published services (services.csv rows) of one facility, in file order. */
function bur_services_for(string $facility): array {
	$posts = get_posts(['post_type' => 'bur_service', 'post_status' => 'publish', 'numberposts' => -1,
		'meta_key' => 'facility', 'meta_value' => $facility, 'orderby' => ['menu_order' => 'ASC', 'ID' => 'ASC']]);
	return array_map(fn($p) => bur_entry('bur_service', $p->post_name), $posts);
}

/** Labels for a service's kind, as KINDS in site/src/lib/services.ts. */
const BUR_SERVICE_KINDS = ['Paid service' => 'Hire the lab', 'Collaboration' => 'Research partnership', 'Booking' => 'Book the space'];
/** What each kind means, as KINDS[kind].text in site/src/lib/services.ts. */
const BUR_SERVICE_KIND_TEXT = ['Paid service' => 'The lab does the work for you, for a fee.', 'Collaboration' => 'A project you work on together with the lab.',
	'Booking' => 'Reserve the space or equipment, with or without help.'];

/** The field of work a service belongs to, from its lab's department (FIELDS in site/src/lib/services.ts). */
function bur_field_of(string $department): string {
	return ['Geology' => 'Earth and minerals', 'Biology' => 'Life sciences', 'Chemistry' => 'Life sciences', 'Environmental Science' => 'Environment',
		'Physics & Astronomy' => 'Space', 'School of Music' => 'Arts and media', 'Research & Graduate Studies' => 'Arts and media'][$department] ?? 'Other';
}

/** A ";"-separated cell as a list. */
function bur_list(string $s): array {
	return array_values(array_filter(array_map('trim', explode(';', $s)), 'strlen'));
}

/** The "Access and costs" block of Tier 1 facility pages. A port of components/AccessCosts.astro. */
function bur_access_costs(string $record, string $email): string {
	$r = bur_record($record);
	if (!$r) throw new RuntimeException("Access and costs: no published research record \"$record\".");
	$rates = [['BU researchers', $r['rate_internal'] ?? ''], ['Other universities', $r['rate_academic'] ?? ''], ['Industry and community', $r['rate_industry'] ?? '']];
	$any_rate = (bool) array_filter(array_column($rates, 1), 'strlen');
	$filled = $any_rate || !empty($r['access_who']) || !empty($r['booking']);
	$ask = esc_url("mailto:$email");
	$label = 'margin: 0 0 6px; font-family: Figtree, Calibri, sans-serif; font-size: 15px; font-weight: 600; letter-spacing: 0.075em; text-transform: uppercase; color: var(--link)';
	$body = 'margin: 0; font-size: 19px; line-height: 1.5';
	ob_start(); ?>
<section id="costs" class="band wrap" aria-labelledby="costs-h" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px; box-sizing: border-box">
<div style="border-top: 1px solid var(--grey-2); padding-top: 48px">
<h2 id="costs-h" class="h2" style="margin: 0 0 20px; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 32px; line-height: 1.1; color: var(--navy); letter-spacing: -0.005em">Access and costs</h2>
<?php if (!$filled): ?>
<p style="margin: 0; font-size: 22px; line-height: 1.5; max-width: 640px">Costs and booking are being confirmed with the lab. <a href="<?= $ask ?>" style="font-family: Figtree, Calibri, sans-serif; font-size: 19px; font-weight: 500; display: inline-flex; align-items: center; min-height: 44px">Ask about access</a>.</p>
<?php else: ?>
<div class="ac" style="display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 3fr); gap: 32px 64px; align-items: start">
<div style="display: flex; flex-direction: column; gap: 16px; max-width: 420px">
<?php if (!empty($r['access_who'])): ?><div><h3 style="<?= $label ?>">Who can use it</h3><p style="<?= $body ?>"><?= esc_html($r['access_who']) ?></p></div><?php endif; ?>
<?php if (!empty($r['booking'])): ?><div><h3 style="<?= $label ?>">How to book</h3><p style="<?= $body ?>"><?= esc_html($r['booking']) ?></p></div><?php endif; ?>
<p style="margin: 8px 0 0"><a href="<?= $ask ?>" style="font-family: Figtree, Calibri, sans-serif; font-size: 17px; display: inline-flex; align-items: center; min-height: 44px">Ask about access</a></p>
</div>
<?php if ($any_rate): ?>
<div>
<h3 style="<?= $label ?>">Rates</h3>
<table class="ac-rates" style="width: 100%; border-collapse: collapse; font-family: Figtree, Calibri, sans-serif">
<thead><tr><?php foreach ($rates as [$who]): ?><th scope="col" style="text-align: left; padding: 14px 16px; background: var(--grey-0); border-bottom: 3px solid var(--gold); font-size: 15px; font-weight: 500; color: var(--navy)"><?= esc_html($who) ?></th><?php endforeach; ?></tr></thead>
<tbody><tr><?php foreach ($rates as [$who, $v]): ?><td data-who="<?= esc_attr($who) ?>" style="padding: 18px 16px; border-bottom: 1px solid var(--grey-2); font-size: 19px; line-height: 1.35; color: var(--navy); vertical-align: top"><?= esc_html($v ?: 'Ask') ?></td><?php endforeach; ?></tr></tbody>
</table>
</div>
<?php endif; ?>
</div>
<?php endif; ?>
</div>
</section>
<?php return ob_get_clean();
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
		$items .= '<li style="border-bottom: 1px solid var(--rule)"><a class="plink" href="' . esc_url($r[$k]) . '" target="_blank" rel="noopener" aria-label="'
			. esc_attr($aria) . '"><span>' . esc_html($label) . '</span><svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M8 7h9v9"></path></svg></a></li>';
	}
	if ($items === '') return '';
	return '<section aria-labelledby="links"' . ($style ? ' style="' . esc_attr($style) . '"' : '') . '>'
		. "\n" . '<h2 id="links" style="margin: 0 0 4px; font-family: Figtree, Calibri, sans-serif; font-weight: 400; font-size: 22px; color: var(--navy)">Links</h2>'
		. "\n" . '<ul class="plist">' . "\n" . $items . "\n</ul>\n</section>";
}

/** Text with light formatting: *italic* and **bold**. Everything else is escaped. */
function bur_inline(?string $s): string {
	$s = esc_html((string) $s);
	$s = preg_replace('/\*\*(.+?)\*\*/', '<b>$1</b>', $s);
	return preg_replace('/\*(.+?)\*/', '<i>$1</i>', $s);
}

/** Encodes text for a URL as JavaScript's encodeURIComponent does (keeps ! ' ( ) * as they are). */
function bur_encode_uri_component(string $s): string {
	return strtr(rawurlencode($s), ['%21' => '!', '%27' => "'", '%28' => '(', '%29' => ')', '%2A' => '*']);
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

// /people/ is the directory; /facilities/, /equipment/, /services/ and /projects/ are lists; /services/<id>/ is one service. A profile, /people/<page>/, /facilities/<page>/ or /projects/<page>/, shows templates/<page>.php
// (the draft labs share templates/lab.php) with that page's text.
add_action('init', function () {
	add_rewrite_rule('^(people|facilities|equipment|services|projects)/?$', 'index.php?bur_view=$matches[1]', 'top');
	add_rewrite_rule('^services/([a-z0-9-]+)/?$', 'index.php?bur_service=$matches[1]', 'top');
	add_rewrite_rule('^(people|facilities|projects)/([a-z0-9-]+)/?$', 'index.php?bur_section=$matches[1]&bur_profile=$matches[2]', 'top');
	add_rewrite_rule('^partner/?$', 'index.php?bur_section=&bur_profile=partner', 'top');
});
add_filter('query_vars', fn($vars) => [...$vars, 'bur_profile', 'bur_section', 'bur_view', 'bur_service']);

/** The template name for a profile page: its own, "lab" for a draft lab, or null when it is not built. */
function bur_profile_template(string $page): ?string {
	if (!preg_match('/^[a-z0-9-]+$/', $page) || (bur_routes()[$page] ?? '') !== ltrim(get_query_var('bur_section') . "/$page/", '/')) return null;
	if (is_file(__DIR__ . "/templates/$page.php")) return $page;
	return in_array($page, bur_lab_profiles(), true) ? 'lab' : null;
}
// The pages need "pretty" addresses (/people/…). A new site starts with plain ones (?p=123), so switch to
// "Post name" then; old ?p= links keep working. A site that already has pretty addresses is left as it is.
add_action('after_switch_theme', function () {
	if (get_option('permalink_structure') === '') update_option('permalink_structure', '/%postname%/');
	flush_rewrite_rules();
});

/** True on the site's front page (/), which shows templates/home.php. */
function bur_is_home(): bool {
	return is_front_page() && !is_paged() && !get_query_var('bur_view') && !get_query_var('bur_profile') && !get_query_var('bur_service');
}

add_filter('template_include', function ($template) {
	if (bur_is_home()) return __DIR__ . '/templates/home.php';
	if (in_array($view = get_query_var('bur_view'), ['people', 'facilities', 'equipment', 'services', 'projects'], true)) {
		status_header(200);
		return __DIR__ . "/templates/$view.php";
	}
	// /services/<id>/: one service's page, while its entry is published.
	if ($id = get_query_var('bur_service')) {
		$s = preg_match('/^[a-z0-9-]+$/', $id) ? bur_entry('bur_service', $id) : null;
		if ($s) {
			status_header(200);
			set_query_var('bur_item', $s);
			return __DIR__ . '/templates/service.php';
		}
		global $wp_query;
		$wp_query->set_404();
		status_header(404);
		return get_404_template() ?: __DIR__ . '/index.php';
	}
	$page = get_query_var('bur_profile');
	if (!$page) return $template;
	$name = bur_profile_template($page);
	$file = __DIR__ . "/templates/$name.php";
	$text = $name ? bur_page_text($page) : null;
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
	// Each profile template has its own styles: assets/<template>.css.
	if (($page = get_query_var('bur_profile')) && ($name = bur_profile_template($page))) wp_enqueue_style('bur-profile', bur_asset("$name.css"), ['bur-base'], $v);
	if (in_array($view = get_query_var('bur_view'), ['facilities', 'equipment', 'services'], true)) wp_enqueue_style("bur-$view", bur_asset("$view.css"), ['bur-base'], $v);
	if (get_query_var('bur_view') === 'services') wp_enqueue_script_module('bur-services', bur_asset('services-directory.js'), [], $v);
	if (get_query_var('bur_view') === 'equipment') wp_enqueue_script_module('bur-equipment', bur_asset('equipment.js'), [], $v);
	if (get_query_var('bur_service')) wp_enqueue_style('bur-service', bur_asset('service.css'), ['bur-base'], $v);
	if (bur_is_home()) {
		wp_enqueue_style('bur-home', bur_asset('home.css'), ['bur-base'], $v);
		// home.js imports the people search as "bur-people"; WordPress maps that name to the file.
		wp_register_script_module('bur-people', bur_asset('people-directory.js'), [], $v);
		wp_enqueue_script_module('bur-home', bur_asset('home.js'), ['bur-people'], $v);
	}
	if (get_query_var('bur_profile') === 'partner') wp_enqueue_script_module('bur-partner', bur_asset('partner-form.js'), [], $v);
	if (get_query_var('bur_view') === 'people') {
		wp_enqueue_style('bur-people', bur_asset('people.css'), ['bur-base'], $v);
		wp_enqueue_script_module('bur-people', bur_asset('people-directory.js'), [], $v);
	}
	// The site has its own look: WordPress's block styles are not used.
	foreach (['wp-block-library', 'global-styles', 'classic-theme-styles'] as $h) wp_dequeue_style($h);
}, 20);

const BUR_SITE = 'Brandon University Research';

/** Link previews and search snippet, as in site/src/layouts/Base.astro. Templates set bur_description and bur_image. */
add_action('wp_head', function () {
	$title = get_query_var('bur_title');
	$desc = str_replace('*', '', get_query_var('bur_description') ?: 'Find the people, equipment and spaces behind research at BU, and get in touch with them directly.');
	$url = home_url(user_trailingslashit($GLOBALS['wp']->request ?? ''));
	$image = ($file = get_query_var('bur_image')) ? bur_photo($file) : bur_asset('img/share.jpg');
	$meta = ['og:type' => 'website', 'og:site_name' => BUR_SITE, 'og:title' => !$title || $title === 'Home' ? BUR_SITE : $title,
		'og:description' => $desc, 'og:url' => $url, 'og:image' => $image];
	echo '<meta name="description" content="' . esc_attr($desc) . "\">\n";
	echo '<link rel="canonical" href="' . esc_url($url) . "\">\n";
	foreach ($meta as $k => $v) echo '<meta property="' . $k . '" content="' . esc_attr($v) . "\">\n";
	echo "<meta name=\"twitter:card\" content=\"summary_large_image\">\n";
}, 1);
remove_action('wp_head', 'rel_canonical');

// The sitemap (wp-sitemap.xml) lists the site's pages, as site/scripts/sitemap.mjs does for Astro. WordPress's own
// lists (posts, categories, users) are left out: they aren't the site, and the users list would show login names.
add_filter('wp_sitemaps_add_provider', fn($provider, $name) => $name === 'research' ? $provider : false, 10, 2);
add_action('init', function () {
	wp_register_sitemap_provider('research', new class extends WP_Sitemaps_Provider {
		public function __construct() { $this->name = 'research'; $this->object_type = 'research'; }
		public function get_max_num_pages($subtype = '') { return 1; }
		public function get_url_list($page, $subtype = '') {
			$urls = array_map(fn($r) => bur_url($r), array_keys(bur_routes()));
			foreach (bur_entries('bur_service') as $s) $urls[] = bur_url('services', $s['id'] . '/');
			sort($urls);
			return array_map(fn($u) => ['loc' => $u], $urls);
		}
	});
});

// The prototype is not for search engines yet.
add_filter('wp_robots', fn($robots) => ['noindex' => true, 'nofollow' => true]);
add_theme_support('title-tag');
add_filter('document_title_parts', function ($parts) {
	// A template sets its page's title with set_query_var('bur_title', …) before get_header().
	if ($title = get_query_var('bur_title')) $parts = ['title' => $title];
	if ($title === 'Home') return ['title' => BUR_SITE];
	$parts['site'] = BUR_SITE;
	unset($parts['tagline']);
	return $parts;
});
add_filter('document_title_separator', fn() => '|');
