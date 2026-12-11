// One place that knows where every page lives.
// While pages are being moved over from the prototype, a page that isn't built here yet links to the
// live prototype instead. Add a page's route to PORTED once its Astro page exists.
const PORTED: Record<string, string> = {
  home: '',
  people: 'people/',
  'nick-brown': 'people/nick-brown/',
  'mousumi-majumder': 'people/mousumi-majumder/',
};
const PROTOTYPE = 'https://halomix.github.io/pokedex/#';

/** URL for a prototype route name such as "people" or "nick-brown". */
export function pageUrl(route: string): string {
  const base = import.meta.env.BASE_URL.replace(/\/?$/, '/');
  return route in PORTED ? base + PORTED[route] : PROTOTYPE + route;
}

/** URL for a file in public/, e.g. asset('img/nick.jpg'). */
export function asset(path: string): string {
  return import.meta.env.BASE_URL.replace(/\/?$/, '/') + path.replace(/^\//, '');
}
