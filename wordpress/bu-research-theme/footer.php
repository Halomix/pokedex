<?php
/** Page shell bottom: footer and the "not wired up yet" notice. As SiteFooter.astro and Base.astro. */
defined('ABSPATH') || exit;
?>
</main>
<footer class="on-navy" style="background: var(--navy); color: #C9D3DF">
<div class="wrap" style="max-width: 1200px; margin: 0 auto; padding: 32px 32px 0; display: flex; flex-wrap: wrap-reverse; gap: 24px 48px; align-items: flex-end">
<img src="<?= esc_url(bur_asset('img/chevron.png')) ?>" alt="" aria-hidden="true" style="display: block; width: 212px; height: auto; flex: 0 0 auto">
<div style="flex: 1 1 400px; padding-bottom: 48px; display: flex; flex-wrap: wrap; gap: 16px 48px; align-items: center; justify-content: space-between; font-family: Figtree, Calibri, sans-serif; font-size: 15px">
<div style="display: flex; flex-direction: column; gap: 14px"><img src="<?= esc_url(bur_asset('img/research-white.webp')) ?>" alt="Brandon University Research" style="display: block; height: 40px; width: auto; align-self: flex-start"><p style="margin: 0; letter-spacing: 0.075em; text-transform: uppercase; color: #FFFFFF">Brandon, Manitoba</p></div>
<p style="margin: 0">Questions about this site? <a href="#" style="color: var(--gold-light)">Contact BU Communications</a></p>
</div>
</div>
</footer>
</div>
<div id="toast" role="status" aria-live="polite"></div>
<script>
{
  // Links and buttons that aren't wired up yet say so, as in the prototype.
  const toast = document.getElementById('toast');
  let timer;
  const say = msg => {
    toast.textContent = msg; toast.classList.add('on');
    clearTimeout(timer); timer = setTimeout(() => toast.classList.remove('on'), 2600);
  };
  document.addEventListener('click', e => {
    const el = e.target.closest('a, button');
    if (el?.tagName === 'A' && el.getAttribute('href') === '#') { e.preventDefault(); say("That page isn't part of this prototype yet."); }
    else if (el?.tagName === 'BUTTON' && !el.closest('form, [data-live]')) say("That control isn't wired up in this prototype.");
  });
  document.addEventListener('submit', e => {
    if (e.target.closest('[data-live], [data-go]')) return;
    e.preventDefault(); say("Search and filters aren't wired up in this prototype.");
  });
}
</script>
<?php wp_footer(); ?>
</body>
</html>
