<?php
/**
 * "Load research content": one button in WordPress (Tools → Load research content) that copies the site's
 * content into WordPress, so a new site needs no command line. It does what wordpress/import.mjs does:
 * one entry per spreadsheet row and per page text file, matched by id, so pressing it again updates entries
 * and never duplicates them. Entries in WordPress with no matching row are left alone. It also puts the
 * content photos from the active theme's assets/img/ into the Media Library, skipping ones already there.
 *
 * The content comes from the content/ folder next to this file (the plugin zip carries a copy), or from the
 * repository's content/ folder when the plugin is used from a checkout.
 */

defined('ABSPATH') || exit;

/** Where the content files are, or null when there are none. */
function bur_content_dir(): ?string {
	foreach ([__DIR__ . '/content', dirname(__DIR__) . '/content'] as $dir) if (is_file("$dir/records.csv")) return $dir;
	return null;
}

/** A CSV file as rows of cells. Same rules as site/scripts/csv.mjs: quotes, doubled quotes, line breaks inside quotes. */
function bur_parse_csv(string $text): array {
	$text = preg_replace('/^\xEF\xBB\xBF/', '', $text);
	$rows = []; $row = []; $f = ''; $q = false; $n = strlen($text);
	for ($i = 0; $i < $n; $i++) {
		$c = $text[$i];
		if ($q) {
			if ($c === '"') { if (($text[$i + 1] ?? '') === '"') { $f .= '"'; $i++; } else $q = false; } else $f .= $c;
		} elseif ($c === '"') $q = true;
		elseif ($c === ',') { $row[] = $f; $f = ''; }
		elseif ($c === "\n" || $c === "\r") { if ($c === "\r" && ($text[$i + 1] ?? '') === "\n") $i++; $row[] = $f; $f = ''; $rows[] = $row; $row = []; }
		else $f .= $c;
	}
	if ($f !== '' || $row) { $row[] = $f; $rows[] = $row; }
	return array_values(array_filter($rows, fn($r) => implode('', array_map('trim', $r)) !== ''));
}

/** Every entry to load, per type: id, row number, title and fields. As csvRows() and pageRows() in import.mjs. */
function bur_content_rows(string $dir): array {
	$out = [];
	foreach (bur_types() as $type => $t) {
		if ($type === 'bur_page') {
			$files = glob("$dir/pages/*.yaml") ?: [];
			sort($files);
			foreach ($files as $i => $file) {
				$yaml = (string) file_get_contents($file);
				$id = basename($file, '.yaml');
				preg_match('/^page:\s*(\S+)/m', $yaml, $m);
				if (($m[1] ?? '') !== $id) throw new RuntimeException("pages/$id.yaml: its page: line must be \"$id\"");
				$out[$type][] = ['id' => $id, 'row' => $i + 1, 'title' => $id, 'fields' => ['page_yaml' => $yaml]];
			}
			continue;
		}
		$rows = bur_parse_csv((string) file_get_contents("$dir/{$t['file']}"));
		$cols = array_map('trim', array_shift($rows) ?? []);
		$n = 0;
		foreach ($rows as $r) {
			$cells = [];
			foreach ($cols as $i => $c) $cells[$c] = trim($r[$i] ?? '');
			if ($cells['id'] === '') continue;
			$fields = [];
			foreach ($t['fields'] as $field) $fields[$field] = $cells[$field] ?? '';
			$out[$type][] = ['id' => $cells['id'], 'row' => ++$n, 'title' => $cells[$t['title']] ?? '', 'fields' => $fields];
		}
	}
	return $out;
}

/** Loads everything. Returns readable lines for the result screen; problems start with "Not loaded". */
function bur_load_content(): array {
	$dir = bur_content_dir();
	if (!$dir) return ['Not loaded: the content files are missing. Upload the plugin zip again.'];
	if (function_exists('set_time_limit')) set_time_limit(300);
	$report = [];
	foreach (bur_content_rows($dir) as $type => $rows) {
		$added = $updated = 0;
		foreach ($rows as $r) {
			$values = ['title' => $r['title']] + $r['fields'];
			if ($problems = bur_privacy_problems($type, $values)) {
				$report[] = "Not loaded: {$r['id']} (" . implode('; ', $problems) . ')';
				continue;
			}
			$old = get_posts(['post_type' => $type, 'name' => $r['id'], 'post_status' => 'any', 'numberposts' => 1]);
			// wp_insert_post() expects slashed input, as from a form.
			$id = wp_insert_post(wp_slash(['ID' => $old ? $old[0]->ID : 0, 'post_type' => $type, 'post_title' => $r['title'], 'post_name' => $r['id'],
				'post_status' => 'publish', 'menu_order' => $r['row']]), true);
			if (is_wp_error($id)) { $report[] = "Not loaded: {$r['id']} (" . $id->get_error_message() . ')'; continue; }
			if (get_post_field('post_name', $id) !== $r['id']) $report[] = "Not loaded correctly: {$r['id']} was saved as \"" . get_post_field('post_name', $id) . '"';
			foreach ($r['fields'] as $k => $v) update_post_meta($id, $k, wp_slash(bur_clean($v)));
			$old ? $updated++ : $added++;
		}
		$report[] = bur_types()[$type]['label'] . ": $added added, $updated updated";
	}
	$report[] = bur_load_photos();
	return $report;
}

/** Puts the active theme's content photos (assets/img/*.jpg), when it has them (a theme copied from the repository), into the
 * Media Library, unless one with that name is there. */
function bur_load_photos(): string {
	$files = glob(get_stylesheet_directory() . '/assets/img/*.jpg') ?: [];
	// The theme zip carries no photos (it has to fit WordPress's upload limit): they go in by Media → Add New Media File.
	if (!$files) return 'Photos: add them in Media → Add New Media File, from the photos folder.';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$have = [];
	foreach (get_posts(['post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => -1, 'fields' => 'ids']) as $a)
		$have[basename((string) get_post_meta($a, '_wp_attached_file', true))] = true;
	$added = 0; $failed = [];
	foreach ($files as $file) {
		$name = basename($file);
		if (isset($have[$name])) continue;
		$tmp = wp_tempnam($name);
		copy($file, $tmp);
		$id = media_handle_sideload(['name' => $name, 'tmp_name' => $tmp], 0);
		if (is_wp_error($id)) { @unlink($tmp); $failed[] = $name; } else $added++;
	}
	return "Photos: $added added to the Media Library, " . (count($files) - $added - count($failed)) . ' already there'
		. ($failed ? '. Not loaded: ' . implode(', ', $failed) : '');
}

// Tools → Load research content.
add_action('admin_menu', function () {
	add_management_page('Load research content', 'Load research content', 'manage_options', 'bur-load-content', function () {
		$report = null;
		if (isset($_POST['bur_load']) && check_admin_referer('bur_load_content')) $report = bur_load_content();
		echo '<div class="wrap"><h1>Load research content</h1>';
		if ($report) {
			$bad = array_filter($report, fn($l) => str_starts_with($l, 'Not loaded'));
			echo '<div class="notice ' . ($bad ? 'notice-warning' : 'notice-success') . '"><p><strong>' . ($bad ? 'Done, with problems. The lines starting "Not loaded" need fixing.' : 'Done. Everything loaded.') . '</strong></p><ul style="list-style: disc; padding-left: 20px">';
			foreach ($report as $line) echo '<li>' . esc_html($line) . '</li>';
			echo '</ul><p><a href="' . esc_url(home_url('/')) . '">Open the site</a></p></div>';
		}
		$dir = bur_content_dir();
		echo '<p>Copies the research site\'s content into WordPress: researchers, facilities, equipment, services, projects and page text, and the photos when the theme has them.</p>';
		echo '<p>Safe to press again: entries that are already here are updated, never duplicated. Nothing is deleted.</p>';
		if (!$dir) echo '<p><strong>The content files are missing.</strong> Upload the plugin zip again.</p>';
		echo '<form method="post">';
		wp_nonce_field('bur_load_content');
		echo '<p><button type="submit" name="bur_load" value="1" class="button button-primary button-hero"' . ($dir ? '' : ' disabled') . '>Load content</button></p>';
		echo '<p class="description">Takes about a minute. Keep this page open until it says Done.</p></form></div>';
	});
});

// Until there's content, point the way on the Dashboard.
add_action('admin_notices', function () {
	if (!current_user_can('manage_options') || (get_current_screen()->id ?? '') === 'tools_page_bur-load-content') return;
	if (wp_count_posts('bur_record')->publish > 0) return;
	echo '<div class="notice notice-info"><p><strong>BU Research:</strong> no research content yet. <a href="' . esc_url(admin_url('tools.php?page=bur-load-content')) . '">Load the content</a>.</p></div>';
});
