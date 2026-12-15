<?php
/**
 * What researchers wrote on their BU People pages (people.brandonu.ca), merged into their research records.
 * The same rules as site/scripts/bu-people.mjs (fetch) and site/src/lib/bu-people.ts (merge):
 * researchers keep their research area, keywords, research interests, "available for", ORCID, email and
 * "hide my contact info" switch up to date on BU's site, and this site follows.
 *
 * The answer is kept for 6 hours. If BU's site doesn't answer, the copy from last time is used.
 */

defined('ABSPATH') || exit;

const BUR_PEOPLE_API = 'https://people.brandonu.ca/wp-json/brandonu/ppl/ri/v2/research_interests';

/** BU's bio is HTML. Paragraphs are joined with a space, lines and list items with "; ". */
function bur_plain_text(?string $html): string {
	$t = preg_replace('#(<br\s*/?>|</(p|li|h[1-6]|div|ul|ol|blockquote)>)[ \t]*(\r?\n)?#i', "\n", (string) $html);
	$t = html_entity_decode(wp_strip_all_tags($t, false), ENT_QUOTES | ENT_HTML5, 'UTF-8');
	$t = str_replace(["\u{00A0}", "\r"], [' ', ''], $t);
	$pars = [];
	foreach (preg_split('/\n\s*\n/', $t) as $par) {
		$lines = array_filter(array_map(fn($l) => trim(preg_replace('/\s+/', ' ', $l)), explode("\n", $par)), 'strlen');
		if ($lines) $pars[] = implode('; ', $lines);
	}
	return implode(' ', $pars);
}

/** One researcher from BU's answer, reduced to the fields the site shows. */
function bur_bu_person(array $site, array $d): array {
	$yes = fn($v) => $v === true || $v === 'yes' || $v === 'on';
	$n = $d['researcher_name'][0] ?? $site['researcher_name'] ?? [];
	$email = '';
	foreach ($d['contact_info'] ?? [] as $c) if (($c['contact_item_type'] ?? '') === 'email' && !empty($c['contact_item_data'])) { $email = $c['contact_item_data']; break; }
	$depts = [];
	foreach ($d['faculty_department'] ?? [] as $x) {
		$parts = explode(':', preg_replace('/\s*\(\d+\)$/', '', (string) $x));
		if ($v = trim(end($parts))) $depts[$v] = true;
	}
	$id = substr(strtoupper(preg_replace('/[^0-9X]/i', '', (string) ($d['orcid'] ?? ''))), -16);
	$hide = $yes($d['suppress_contact_info'] ?? null);
	$name = trim(implode(' ', array_filter([preg_match('/^dr\.?$/i', $n['prefix'] ?? '') ? 'Dr.' : '', $n['first_name'] ?? '', $n['last_name'] ?? ''])));
	return [
		'name' => $name ?: trim((string) ($site['name'] ?? '')),
		'departments' => array_keys($depts),
		'research_area' => trim((string) ($d['research_area'] ?? '')),
		'keywords' => array_values(array_filter(array_map(fn($k) => trim((string) $k), $d['keywords'] ?? []), 'strlen')),
		'research_interests' => bur_plain_text($d['longform'] ?? ''),
		'available_for' => array_values(array_filter([$yes($d['media_available'] ?? null) ? 'Media enquiries' : '', $yes($d['collaboration_available'] ?? null) ? 'Collaboration' : ''])),
		'orcid' => strlen($id) === 16 ? 'https://orcid.org/' . implode('-', str_split($id, 4)) : '',
		'hide_contact' => $hide,
		'email' => $hide ? '' : strtolower($email),
	];
}

/** Everyone on BU's People site, by username: ['majumderm' => [...], ...]. */
function bur_bu_people(): array {
	$people = get_transient('bur_bu_people');
	if (is_array($people)) return $people;
	$res = wp_remote_get(BUR_PEOPLE_API, ['timeout' => 30]);
	$data = is_wp_error($res) || wp_remote_retrieve_response_code($res) !== 200 ? null : json_decode(wp_remote_retrieve_body($res), true);
	if (empty($data['by_researcher'])) {
		// BU's site didn't answer: use the copy from last time, and try again in 10 minutes.
		$people = get_option('bur_bu_people_saved', []);
		set_transient('bur_bu_people', $people, 10 * MINUTE_IN_SECONDS);
		return $people;
	}
	$people = [];
	foreach ($data['by_researcher'] as $e) {
		$user = str_replace('/', '', (string) ($e['site']['path'] ?? ''));
		if ($user && !empty($e['research_interest_data'])) $people[$user] = bur_bu_person($e['site'], $e['research_interest_data']);
	}
	ksort($people);
	update_option('bur_bu_people_saved', $people, false);
	set_transient('bur_bu_people', $people, 6 * HOUR_IN_SECONDS);
	return $people;
}

/** A research record with BU's values copied over the spreadsheet's, where BU has one. As update() in bu-people.ts. */
function bur_with_bu_people(array $row): array {
	if (($row['type'] ?? '') !== 'researcher' || !preg_match('#people\.brandonu\.ca/([a-z0-9]+)#i', $row['website'] ?? '', $m)) return $row;
	$p = bur_bu_people()[strtolower($m[1])] ?? null;
	if (!$p) return $row;
	foreach (['research_area' => $p['research_area'], 'keywords' => implode(';', $p['keywords']),
		'research_interests' => $p['research_interests'], 'orcid' => $p['orcid']] as $k => $v) if ($v !== '') $row[$k] = $v;
	$row['available_for'] = implode(';', $p['available_for']);
	if ($p['hide_contact']) $row['email'] = '';
	elseif ($p['email'] !== '') $row['email'] = $p['email'];
	return $row;
}
