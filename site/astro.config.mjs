// @ts-check
import { defineConfig } from 'astro/config';

// Served at https://halomix.github.io/pokedex/ for now. If the site moves to its own domain,
// change `site` and set `base` to '/'. Every link goes through src/lib/routes.ts, so nothing else changes.
export default defineConfig({
  site: 'https://halomix.github.io',
  base: '/pokedex',
  trailingSlash: 'always',
});
