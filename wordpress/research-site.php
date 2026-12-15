<?php
/**
 * Plugin Name: BU Research site content
 * Description: Content types for the BU Research discovery site: research records, facilities, equipment, services,
 *              projects and page text. Each matches a file in the site repo's content/ folder, field for field.
 *              Public information only: no serial numbers, asset tags, costs or private inventory fields.
 * Version:     0.1.0
 *
 * Install as a must-use plugin: copy this file to wp-content/mu-plugins/.
 * The site reads published entries from the REST API (/wp-json/wp/v2/<type>), in the `research` field.
 */

defined('ABSPATH') || exit;

/**
 * One entry per content type: its admin labels, which spreadsheet column is the entry's title, and its
 * other fields. `long` fields get a bigger box. The entry's slug is the row's `id`; its Order is the row number.
 */
function bur_types(): array {
	return [
		'bur_record' => [
			'label' => 'Research records', 'singular' => 'Research record', 'icon' => 'dashicons-id',
			'file' => 'records.csv', 'title' => 'name',
			'fields' => ['type', 'role_or_location', 'department', 'short_description', 'intro', 'email', 'website',
				'instagram', 'linkedin', 'x', 'youtube', 'orcid', 'photo', 'page_url', 'research_interests',
				'research_area', 'keywords', 'available_for', 'fields', 'google_scholar', 'researchgate',
				'media_formats', 'access_who', 'rate_internal', 'rate_academic', 'rate_industry', 'booking'],
			'long' => ['short_description', 'intro', 'research_interests', 'access_who', 'booking'],
		],
		'bur_facility' => [
			'label' => 'Facilities', 'singular' => 'Facility', 'icon' => 'dashicons-building',
			'file' => 'facilities.csv', 'title' => 'name',
			'fields' => ['kind', 'department', 'summary', 'page', 'photo', 'photo_alt', 'photo_note', 'wide',
				'group', 'column', 'short_name', 'website'],
			'long' => ['summary', 'photo_alt'],
		],
		'bur_equipment' => [
			'label' => 'Equipment', 'singular' => 'Equipment item', 'icon' => 'dashicons-admin-tools',
			'file' => 'equipment.csv', 'title' => 'name',
			'fields' => ['summary', 'make_model', 'facility', 'building', 'unit', 'access'],
			'long' => ['summary'],
		],
		'bur_service' => [
			'label' => 'Services', 'singular' => 'Service', 'icon' => 'dashicons-clipboard',
			'file' => 'services.csv', 'title' => 'name',
			'fields' => ['facility', 'contact', 'kind', 'summary', 'steps', 'equipment', 'who', 'rate_text', 'source', 'confirmed', 'quote_url'],
			'long' => ['summary', 'steps', 'rate_text'],
		],
		'bur_project' => [
			'label' => 'Projects', 'singular' => 'Project', 'icon' => 'dashicons-portfolio',
			'file' => 'projects.csv', 'title' => 'title',
			'fields' => ['department', 'summary', 'people', 'page', 'sample'],
			'long' => ['summary'],
		],
		'bur_page' => [
			'label' => 'Page text', 'singular' => 'Page text', 'icon' => 'dashicons-media-text',
			'file' => 'pages/*.yaml', 'title' => 'page',
			'fields' => ['page_yaml'],
			'long' => ['page_yaml'],
		],
	];
}

/** Plain text only: tags are removed, line breaks kept. */
function bur_clean($value): string {
	return wp_strip_all_tags((string) $value, false);
}

add_action('init', function () {
	foreach (bur_types() as $type => $t) {
		register_post_type($type, [
			'labels'       => ['name' => $t['label'], 'singular_name' => $t['singular'], 'add_new_item' => 'Add ' . strtolower($t['singular']),
				'edit_item' => 'Edit ' . strtolower($t['singular']), 'item_updated' => $t['singular'] . ' updated.',
				'item_published' => $t['singular'] . ' published.', 'search_items' => 'Search ' . strtolower($t['label'])],
			'public'       => false,      // no WordPress page of its own: the research site shows it
			'show_ui'      => true,
			'show_in_rest' => true,
			'menu_icon'    => $t['icon'],
			// custom-fields: needed for the REST API to accept the fields below. Its raw box is hidden (see add_meta_boxes).
			'supports'     => ['title', 'page-attributes', 'revisions', 'custom-fields'],
			'menu_position'=> 25,
		]);
		foreach ($t['fields'] as $field) {
			register_post_meta($type, $field, [
				'type' => 'string', 'single' => true, 'default' => '', 'show_in_rest' => true,
				'sanitize_callback' => 'bur_clean',
				'auth_callback' => fn() => current_user_can('edit_posts'),
			]);
		}
		// What the research site reads: the row as it is in the spreadsheet, unformatted.
		register_rest_field($type, 'research', [
			'get_callback' => function ($post) use ($t) {
				$row = ['id' => get_post_field('post_name', $post['id']), 'row' => (int) get_post_field('menu_order', $post['id']),
					$t['title'] => get_post_field('post_title', $post['id'], 'raw')];
				foreach ($t['fields'] as $field) $row[$field] = (string) get_post_meta($post['id'], $field, true);
				return $row;
			},
			'schema' => ['type' => 'object', 'context' => ['view', 'edit'], 'readonly' => true],
		]);
	}
});

// A plain form for these types, not the block editor.
add_filter('use_block_editor_for_post_type', fn($use, $type) => isset(bur_types()[$type]) ? false : $use, 10, 2);

add_action('add_meta_boxes', function ($type) {
	$types = bur_types();
	if (!isset($types[$type])) return;
	remove_meta_box('postcustom', $type, 'normal');
	add_meta_box('bur_fields', 'Details', function ($post) use ($types, $type) {
		$t = $types[$type];
		wp_nonce_field('bur_save', 'bur_nonce');
		echo '<p>The title is the <code>' . esc_html($t['title']) . '</code> column of <code>' . esc_html($t['file'])
			. '</code>, and the slug its <code>id</code>. Public information only: no serial numbers, asset tags or costs.</p>';
		echo '<table class="form-table" role="presentation">';
		foreach ($t['fields'] as $field) {
			$value = (string) get_post_meta($post->ID, $field, true);
			$id = 'bur_' . $field;
			echo '<tr><th scope="row"><label for="' . esc_attr($id) . '">' . esc_html($field) . '</label></th><td>';
			if (in_array($field, $t['long'], true)) {
				$rows = $field === 'page_yaml' ? 30 : 4;
				$mono = $field === 'page_yaml' ? ' style="font-family: monospace"' : '';
				echo '<textarea class="large-text" rows="' . $rows . '" id="' . esc_attr($id) . '" name="' . esc_attr($id) . '"' . $mono . '>' . esc_textarea($value) . '</textarea>';
			} else {
				echo '<input type="text" class="regular-text" id="' . esc_attr($id) . '" name="' . esc_attr($id) . '" value="' . esc_attr($value) . '">';
			}
			echo '</td></tr>';
		}
		echo '</table>';
	}, $type, 'normal', 'high');
});

add_action('save_post', function ($post_id, $post) {
	$types = bur_types();
	if (!isset($types[$post->post_type]) || wp_is_post_revision($post_id)) return;
	if (!isset($_POST['bur_nonce']) || !wp_verify_nonce(sanitize_key($_POST['bur_nonce']), 'bur_save')) return;
	if (!current_user_can('edit_post', $post_id)) return;
	foreach ($types[$post->post_type]['fields'] as $field) {
		if (isset($_POST['bur_' . $field])) update_post_meta($post_id, $field, bur_clean(wp_unslash($_POST['bur_' . $field])));
	}
}, 10, 2);
