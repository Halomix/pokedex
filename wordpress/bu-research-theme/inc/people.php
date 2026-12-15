<?php
/**
 * The People directory's data: every researcher record, with BU People merged in, turned into what the
 * directory script needs. As site/src/lib/people.ts (directoryEntry) and withBuPeople() in bu-people.ts.
 */

defined('ABSPATH') || exit;

/** Every published research record, in spreadsheet order, as column => value (no BU People yet). */
function bur_records_raw(): array {
	$rows = [];
	foreach (get_posts(['post_type' => 'bur_record', 'post_status' => 'publish', 'numberposts' => -1,
		'orderby' => 'menu_order ID', 'order' => 'ASC']) as $post) {
		$row = ['id' => $post->post_name, 'row' => (int) $post->menu_order, 'name' => $post->post_title];
		foreach (get_post_meta($post->ID) as $k => $v) if ($k[0] !== '_') $row[$k] = (string) $v[0];
		$rows[] = $row;
	}
	return $rows;
}

/** All records with BU People merged in, plus researchers who are on BU's list but have no record yet. */
function bur_records(): array {
	$people = bur_bu_people();
	$seen = [];
	$out = [];
	foreach (bur_records_raw() as $r) {
		if (($r['type'] ?? '') === 'researcher' && preg_match('#people\.brandonu\.ca/([a-z0-9]+)#i', $r['website'] ?? '', $m)
			&& isset($people[strtolower($m[1])])) $seen[strtolower($m[1])] = true;
		$out[] = bur_with_bu_people($r);
	}
	$ids = array_column($out, 'id');
	$n = count($out);
	foreach ($people as $user => $p) {
		if (isset($seen[$user])) continue;
		$user = (string) $user;
		$out[] = bur_with_bu_people(['id' => in_array($user, $ids, true) ? "bu-$user" : $user, 'row' => ++$n,
			'type' => 'researcher', 'name' => $p['name'], 'department' => $p['departments'][0] ?? '',
			'fields' => implode(';', $p['departments']), 'website' => "https://people.brandonu.ca/$user/"]);
	}
	return $out;
}

/** "Dr. Matteo Di Muro" -> ['first' => 'Matteo', 'last' => 'Di Muro']. Middle initials are dropped. */
function bur_split_name(string $name): array {
	$parts = preg_split('/\s+/', trim(preg_replace('/^(dr|prof|professor)\.?\s+/i', '', $name)));
	$particles = ['di', 'de', 'da', 'del', 'della', 'du', 'van', 'von', 'der', 'la', 'le', 'st.'];
	$i = count($parts) - 1;
	while ($i > 1 && in_array(strtolower($parts[$i - 1]), $particles, true)) $i--;
	$last = implode(' ', array_slice($parts, $i));
	return ['first' => $parts[0], 'last' => $last !== '' ? $last : $parts[0]];
}

/** Route name from a record's page_url: an old prototype link (…/#nick-brown) or a path (…/people/nick-brown/). */
function bur_route_of(string $url): string {
	$routes = bur_routes();
	if (preg_match('/#([\w-]+)$/', $url, $m) && isset($routes[$m[1]])) return $m[1];
	$path = ltrim(preg_replace(['#^https?://[^/]+#', '#^/pokedex/#'], '', $url), '/');
	foreach ($routes as $name => $p) if ($p !== '' && $p === $path) return $name;
	return '';
}

/** One researcher, as the directory script needs them. */
function bur_directory_entry(array $r): array {
	$list = fn($s) => array_values(array_filter(array_map('trim', explode(';', (string) $s)), 'strlen'));
	['first' => $first, 'last' => $last] = bur_split_name($r['name']);
	$route = bur_route_of($r['page_url'] ?? '');
	// "Other" is BU's catch-all, not a department, so it isn't shown or offered as a filter.
	$fields = array_values(array_filter($list($r['fields'] ?? ''), fn($f) => $f !== 'Other'));
	$dept = $r['department'] ?? '';
	$interests = $r['research_interests'] ?? '';
	return [
		'id' => $r['id'], 'name' => $r['name'], 'role' => $r['role_or_location'] ?? '',
		'units' => $fields ?: ($dept !== '' && $dept !== 'Other' ? [$dept] : []),
		'area' => $r['research_area'] ?? '', 'kw' => $list($r['keywords'] ?? ''),
		'bio' => $interests !== '' ? $interests : ($r['short_description'] ?? ''),
		'bioLabel' => $interests !== '' ? 'research interests' : 'bio',
		'avail' => $list($r['available_for'] ?? ''),
		'email' => $r['email'] ?? '', 'site' => $r['website'] ?? '', 'orcid' => $r['orcid'] ?? '',
		'photo' => !empty($r['photo']) ? bur_asset('img/' . $r['photo']) : '',
		'profile' => $route ? bur_url($route) : '',
		'sort' => mb_strtolower("$last $first"),
		'initials' => mb_strtoupper(mb_substr($first, 0, 1) . mb_substr($last, 0, 1)),
	];
}

/** Every researcher in the directory, sorted by last name. */
function bur_directory(): array {
	$people = array_map('bur_directory_entry', array_filter(bur_records(), fn($r) => ($r['type'] ?? '') === 'researcher'));
	$coll = class_exists('Collator') ? new Collator('root') : null;
	usort($people, fn($a, $b) => $coll ? $coll->compare($a['sort'], $b['sort']) : strcmp($a['sort'], $b['sort']));
	return $people;
}
