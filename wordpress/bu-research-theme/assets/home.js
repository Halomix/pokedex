// The home page search. Copied from the <script> in site/src/pages/index.astro (types removed);
// page addresses come from the routes the template prints (#bur-routes), as pageUrl() in routes.ts.
import { BUPeople } from 'bur-people';
const ROUTES = JSON.parse(document.getElementById('bur-routes').textContent);
const pageUrl = (route, rest = '') => {
  if (!(route in ROUTES)) throw new Error(`Unknown page "${route}"`);
  return ROUTES[route] + rest;
};
// Old prototype links (…/pokedex/#nick-brown) were shared before the site moved to real pages: send them on.
const old = location.hash.slice(1).split('?');
if (old[0]) { try { location.replace(pageUrl(old[0], old[1] ? '?' + old[1] : '')); } catch {} }
// The home search finds researchers: a name or topic that matches people opens People with the search filled in.
// Anything else goes to Equipment, as in the prototype.
const form = document.querySelector('form[data-go]');
form.addEventListener('submit', e => {
  e.preventDefault();
  const q = (form.querySelector('input').value || '').trim();
  location.href = q && BUPeople.count(q) ? pageUrl('people', '?q=' + encodeURIComponent(q)) : pageUrl('equipment');
});
