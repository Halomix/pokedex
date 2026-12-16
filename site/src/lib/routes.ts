// One place that knows where every page lives. Links use a route name ("nick-brown"), never a path,
// so moving a page means changing one line here.
export const ROUTES = {
  home: '',
  people: 'people/',
  'nick-brown': 'people/nick-brown/',
  'mousumi-majumder': 'people/mousumi-majumder/',
  equipment: 'equipment/',
  facilities: 'facilities/',
  'micro-analytical-facility': 'facilities/micro-analytical-facility/',
  'breast-cancer-lab': 'facilities/breast-cancer-lab/',
  'knowledge-mobilization-suite': 'facilities/knowledge-mobilization-suite/',
  // Draft lab profiles (content/pages/<id>.yaml, layout src/pages/facilities/[lab].astro).
  'laboratory-for-applied-research-in-resource-geology': 'facilities/laboratory-for-applied-research-in-resource-geology/',
  'cassone-lab': 'facilities/cassone-lab/',
  'environmental-science-laboratories': 'facilities/environmental-science-laboratories/',
  'gulliver-astronomical-observatory': 'facilities/gulliver-astronomical-observatory/',
  'ribosome-assembly-lab': 'facilities/ribosome-assembly-lab/',
  'lorne-watson-recital-hall': 'facilities/lorne-watson-recital-hall/',
  'nursing-skills-and-simulation-lab': 'facilities/nursing-skills-and-simulation-lab/',
  'chemistry-labs': 'facilities/chemistry-labs/',
  services: 'services/',
  projects: 'projects/',
  'what-were-you-wearing': 'projects/what-were-you-wearing/',
  partner: 'partner/',
} as const;
export type Route = keyof typeof ROUTES;

const base = () => import.meta.env.BASE_URL.replace(/\/?$/, '/');

/** URL for a route name, plus an optional query or #anchor: pageUrl('people', '?avail=Collaboration'). */
export function pageUrl(route: string, rest = ''): string {
  if (!(route in ROUTES)) throw new Error(`Unknown page "${route}". Add it to ROUTES in src/lib/routes.ts.`);
  return base() + ROUTES[route as Route] + rest;
}

/** Route name from a records.csv page_url, which may be an old prototype link (…/#nick-brown) or a path (…/people/nick-brown/). */
export function routeOf(pageUrlValue: string): Route | '' {
  const hash = (pageUrlValue.match(/#([\w-]+)$/) || [])[1];
  if (hash && hash in ROUTES) return hash as Route;
  const path = pageUrlValue.replace(/^https?:\/\/[^/]+/, '').replace(base(), '').replace(/^\//, '');
  const hit = Object.entries(ROUTES).find(([, p]) => p && p === path);
  return hit ? (hit[0] as Route) : '';
}

/** URL for a file in public/, e.g. asset('img/nick.jpg'). */
export function asset(path: string): string {
  return base() + path.replace(/^\//, '');
}
