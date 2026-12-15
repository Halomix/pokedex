# BU Research theme

The research site rebuilt as a WordPress theme, so WordPress shows the pages itself: no separate build program, no nightly refresh. An edit in WordPress shows on the page straight away.

It shows the content kept by the plugin in `../research-site.php`, so both are installed together:

| Part | Goes in | Does |
| --- | --- | --- |
| `research-site.php` | `wp-content/mu-plugins/` | The editing screens: research records, facilities, equipment, services, projects, page text. |
| this folder | `wp-content/themes/bu-research/` | The pages people see. |

## What's built so far

| Page | Address | Template | Status |
| --- | --- | --- | --- |
| Dr. Majumder's profile | `/people/mousumi-majumder/` | `templates/mousumi-majumder.php` | Done. Pixel-identical to the Astro page on desktop and phone (checked Dec 15, 2026). |
| Nick Brown's profile | `/people/nick-brown/` | `templates/nick-brown.php` | Done. Pixel-identical, same text and links as the Astro page (checked Dec 15, 2026). |
| People directory | `/people/` | `templates/people.php`, `inc/people.php` | Done. Same 148 people in the same order as the Astro build, pixel-identical on desktop and phone, same search and filter results (checked Dec 15, 2026). The list, search and filters are drawn by `assets/people-directory.js`, copied unchanged from the site. |
| Lab pages (4 own layouts) | `/facilities/breast-cancer-lab/`, `micro-analytical-facility/`, `chemistry-labs/`, `knowledge-mobilization-suite/` | `templates/<page>.php` | Done. Same text and links, pixel-identical on desktop and phone (checked Dec 15, 2026). "Access and costs" is `bur_access_costs()` in `functions.php`. |
| Draft lab profiles (6) | `/facilities/<lab>/` for the labs in `bur_lab_profiles()` | `templates/lab.php` (shared) | Done. Same checks as above, all 6. |
| Facilities list | `/facilities/` | `templates/facilities.php` | Done. Same text and links, pixel-identical on desktop and phone (checked Dec 15, 2026). Lists every published facility entry in file order. |
| Equipment list | `/equipment/` | `templates/equipment.php` | Done. Same text and links, pixel-identical on desktop and phone (checked Dec 15, 2026). Lists every published equipment entry in file order. The filters, building counts and "of 376" are fixed text, as on the Astro page, until the full inventory is imported. Search, filters, sort and "Show more" don't work yet (same as Astro). |
| Services list | `/services/` | `templates/services.php` | Done. Same text and links, pixel-identical on desktop and phone; search, kind menu and field buttons give the same counts (checked Dec 15, 2026). The filtering is `assets/services-directory.js`, the Astro page's script with types removed. |
| Service pages (24) | `/services/<id>/` | `templates/service.php` (shared) | Done. All 24 checked the same way. A service shows while its entry is published; otherwise 404. |
| Projects list | `/projects/` | `templates/projects.php` | Done. Same text and links, pixel-identical on desktop and phone (checked Dec 15, 2026). Lists every published project entry in file order, sample cards included (as on the Astro page). Search, department menu and "Show more" don't work yet (same as Astro). |
| What Were You Wearing? | `/projects/what-were-you-wearing/` | `templates/what-were-you-wearing.php` | Done. Same checks as above. |
| Partner with BU | `/partner/` | `templates/partner.php` | Done. Same text and links, pixel-identical on desktop and phone; the "Describe your challenge" form gives the same errors and confirmation (checked Dec 15, 2026). The form is `assets/partner-form.js`, copied unchanged. Like the Astro page it sends nothing yet. |
| Home page | `/` | `templates/home.php` | Done. Same text and links, pixel-identical on desktop and phone; the search box and old prototype links (`/#nick-brown`) go to the same places (checked Dec 15, 2026). Counts come from the research records each time. The search is `assets/home.js`, the Astro page's script with types removed. |

Every page of the Astro site is now built. `index.php` ("Page not built yet") only shows for addresses WordPress itself makes, such as a blog post.

`/people/` is the directory; `/facilities/`, `/equipment/`, `/services/` and `/projects/` are lists; `/services/<id>/` is one service. A page at `/people/<page>/`, `/facilities/<page>/` or `/projects/<page>/` is shown when its template exists (`templates/<page>.php`, or `templates/lab.php` for a draft lab) and its **Page text** entry is published. Drafts and missing entries give a 404.

## How it fits together

- `functions.php`: page addresses (`bur_routes()`, the same as `site/src/lib/routes.ts`), reading a page's text, a research record, a project, a facility and its services, every entry of one kind (`bur_entries()`), the labs' Access and costs block, the profiles' Links block, and the `*italic*` / `**bold**` formatting. Each template sets its page title with `set_query_var('bur_title', …)`.
- `inc/bu-people.php`: what researchers set on their BU People page (people.brandonu.ca): research area, keywords, interests, availability, ORCID, email and "hide my contact info". Merged into their record with the same rules as the Astro build, and kept for 6 hours. If BU's site doesn't answer, the last copy is used. Checked against the Astro build's fetch: identical for all 44 researchers.
- `header.php`, `footer.php`: the top bar, footer and prototype note, as `site/src/layouts/Base.astro`.
- `style.css`: the theme header, then `site/src/styles/base.css`. Each profile has its own styles in `assets/<page>.css` (the draft labs share `assets/lab.css`), copied from its Astro page; the directory's are in `assets/people.css`.
- `vendor/`: a YAML reader (symfony/yaml), because page text is kept as YAML. Checked: it reads every file in `content/pages/` exactly as the Astro build does.

## Try it

```bash
wordpress/setup-test.sh ~/wp-test
```

Then import the content (the script prints the settings), link the theme in and switch to it:

```bash
ln -s "$PWD/wordpress/bu-research-theme" ~/wp-test/wp/wp-content/themes/bu-research
```

```bash
php ~/wp-test/wp-cli.phar --allow-root --path=$HOME/wp-test/wp theme activate bu-research
```

Open http://127.0.0.1:8080/people/mousumi-majumder/.

## Before it goes on BU's server

- **Photos** are in `assets/img/` for now. They belong in WordPress's Media Library, so Comms can change them without touching the theme.
- **Outbound access**: the server must be allowed to reach people.brandonu.ca, or researchers' BU People changes won't show.
- **Search engines**: the theme tells them not to index the site (prototype). Remove the `wp_robots` filter in `functions.php` at launch.
- The Astro site's privacy check (no serial numbers, asset tags or costs) runs at build time. In WordPress it still has to be added on save.
