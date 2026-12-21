<?php
/** Fallback for any address the research site doesn't have a page for yet. */
defined('ABSPATH') || exit;
get_header();
?>
<section class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 64px 32px 96px">
<h1 class="h1" style="margin: 0 0 16px; font-family: Figtree, Calibri, sans-serif; font-weight: 300; font-size: 48px; line-height: 1.05; color: var(--navy)">Page not built yet</h1>
<p style="margin: 0; font-size: 19px; line-height: 1.5; max-width: 640px">This part of the research site hasn't been moved into WordPress yet. <a href="<?= esc_url(bur_url('mousumi-majumder')) ?>">See Dr. Majumder's profile</a>.</p>
</section>
<?php get_footer();
