<?php
/**
 * The Partner page form, sent for real (PLAN.md §7, inquiry form option 2). WordPress emails each message to
 * the address in Settings > General > "Partner inquiries go to". Until that is filled in, the form stays the
 * prototype and sends nothing. Nothing is stored: no post, no option, no log. Spam: a honeypot field that
 * people never see; a message with it filled in is dropped and still answered "sent".
 * No outside form service (privacy decision for BU first).
 */
defined('ABSPATH') || exit;

/** Where partner inquiries go, or '' while the form is a prototype. */
function bur_inquiry_to(): string {
	return is_email((string) get_option('bur_inquiry_to', '')) ?: '';
}

add_action('admin_init', function () {
	register_setting('general', 'bur_inquiry_to', ['type' => 'string', 'sanitize_callback' => fn($v) => is_email(trim((string) $v)) ?: '']);
	add_settings_field('bur_inquiry_to', 'Partner inquiries go to', function () {
		printf('<input type="email" id="bur_inquiry_to" name="bur_inquiry_to" value="%s" class="regular-text"><p class="description">%s</p>',
			esc_attr(get_option('bur_inquiry_to', '')),
			'The "Describe your challenge" form on the Partner page emails messages here. Leave empty to keep it a prototype that sends nothing.');
	}, 'general');
});

/**
 * Check and send one message. Returns '' when sent (or dropped as spam), otherwise an error code:
 * 'off' (no address set), 'invalid' (a required field is missing or wrong) or 'mail' (wp_mail failed).
 */
function bur_inquiry_send(array $in): string {
	$to = bur_inquiry_to();
	if (!$to) return 'off';
	if (trim((string) ($in['website'] ?? '')) !== '') return '';  // honeypot: a bot filled the hidden field
	$field = fn($k, $max) => mb_substr(trim(sanitize_text_field(wp_unslash((string) ($in[$k] ?? '')))), 0, $max);
	$name = $field('name', 200);
	$org = $field('org', 200);
	$email = is_email($field('email', 200)) ?: '';
	$what = mb_substr(trim(str_replace("\r", '', sanitize_textarea_field(wp_unslash((string) ($in['what'] ?? ''))))), 0, 5000);
	$when = $field('when', 100);
	$help = array_map(fn($h) => sanitize_key((string) $h), (array) ($in['help'] ?? []));
	if ($name === '' || $email === '' || $what === '') return 'invalid';

	$subject = 'Partner inquiry: ' . ($org !== '' ? $org : $name);
	$body = implode("\n", [
		'A message from the "Describe your challenge" form on the Partner with BU page.', '',
		"Name: $name",
		'Organization: ' . ($org ?: '-'),
		"Email: $email",
		'Help wanted: ' . ($help ? implode(', ', $help) : '-'),
		'When: ' . ($when ?: '-'), '',
		'What they are trying to solve:', $what, '',
		'Reply to this email to answer them. The website keeps no copy of this message.',
	]);
	// Reply goes to the sender. The name has no line breaks (sanitize_text_field), so it cannot add headers.
	$headers = ['Reply-To: ' . str_replace(['"', '<', '>'], '', $name) . " <$email>"];
	return wp_mail($to, $subject, $body, $headers) ? '' : 'mail';
}

/** The form posts here. With JavaScript it gets JSON; without, it is sent back to the page with the result. */
$bur_inquiry = function () {
	$error = bur_inquiry_send($_POST);
	if (!empty($_POST['js'])) wp_send_json(['ok' => $error === '', 'error' => $error], $error === '' ? 200 : 400);
	wp_safe_redirect(bur_url('partner', ($error === '' ? '?sent=1' : "?not_sent=$error") . '#describe'), 303);
	exit;
};
add_action('admin_post_nopriv_bur_inquiry', $bur_inquiry);
add_action('admin_post_bur_inquiry', $bur_inquiry);
