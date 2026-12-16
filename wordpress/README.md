# Content in WordPress (test)

A trial of keeping the site's content in WordPress instead of the files in `content/`. BU's websites already run on WordPress, so Communications staff could then update profiles, facilities, equipment and page text through WordPress's admin screens, and the site would rebuild from there.

BU's sites (www, news and people.brandonu.ca) run **WordPress 7.2**, going by the version their pages and RSS feeds report (checked Dec 16, 2026). That is the version the install below was tested on.

Nothing here is connected to BU's WordPress yet. Everything has been tried on a test WordPress, with results below.

## What is here

| File | What it does |
| --- | --- |
| `research-site.php` | A small WordPress plugin. It adds five types to the admin menu: Research records, Facilities, Equipment, Projects and Page text. Each has a form with one box per column of the matching file in `content/`. The site reads them from WordPress's REST API. |
| `import.mjs` | Copies everything in `content/` into WordPress, then reads each entry back and compares it with the file. Safe to run again: it updates entries, never duplicates or deletes them. |
| `content-loader.php` | Part of the plugin: **Tools → Load research content**, one button that copies `content/` into WordPress, as `import.mjs` does, with the same privacy check. Safe to press again. |
| `build-zips.sh` | Makes the files a person uploads in WordPress, in `dist/` (not committed): the plugin zip (with a copy of `content/`), the theme zip (without the photos, so it fits a 2 MB upload limit) and the photos. |
| `install-guide/` | The step-by-step install guide, with a screenshot of every click: `index.html`. |
| `setup-test.sh` | Builds a throwaway WordPress on one machine, for trying all this. Not for BU's servers. |
| `checks/` | Parity check against the Astro site (`checks/parity.sh <test WordPress folder>`), and the accessibility and phone sweep (`checks/sweep.js`). |
| `bu-research-theme/` | The site's pages as a WordPress theme, so WordPress shows them itself, with no build step. Started Dec 15, 2026: both profiles (Dr. Majumder, Nick Brown) and the People directory so far. See its [README](bu-research-theme/README.md). |

The site reads from WordPress when the build is given its address: `WP_URL=https://… npm run build` in `site/`. Without `WP_URL` it reads `content/` as before. The same strict schemas check the content either way, and the privacy check scans WordPress instead of the files (serial numbers, asset tags, private fields, and dollar amounts outside the `rate_` fields).

## Install by clicks

```bash
wordpress/build-zips.sh
```

Then follow `install-guide/index.html`: upload the plugin, upload the theme, drag the photos into Media, press Load content. Tested Dec 15, 2026 on a new, empty WordPress 7.2 with a 2 MB upload limit: all 44 pages matched the Astro site in text and links. A new site's plain addresses (`?p=123`) are switched to "Post name" when the theme is turned on; a site with dated addresses works as it is.

## Try it

```bash
wordpress/setup-test.sh ~/wp-test
```

It prints the admin address and the three settings `import.mjs` needs. Then, from the project folder:

```bash
WP_URL=http://127.0.0.1:8080 WP_USER=admin WP_APP_PASSWORD='…' node wordpress/import.mjs
```

```bash
cd site && WP_URL=http://127.0.0.1:8080 npm run build
```

## What the test showed (Dec 11, 2026, WordPress 7.2)

- All 115 entries imported (48 records, 38 facilities, 12 equipment items, 9 projects, 8 page texts), and every field read back the same as its file.
- The site built from WordPress is byte-for-byte the same as the site built from `content/`, on all 13 pages.
- An edit made in WordPress appeared on the profile and in the People directory after a rebuild.
- In the admin, changing a field in the form and pressing Update saved it.
- Drafts are not public through the API, so they never reach the site.

## Before this goes onto BU's WordPress

- **Which site, and who sets it up.** BU runs several WordPress sites (`www`, `news`, `people`). Installing a plugin needs an administrator: IT, or someone they name.
- **A staging copy first.** Run the import there and check it before the real site.
- **Edit screens for people.** The forms use the column names (`short_description`, `rate_internal`). The page text type is one large YAML box. Both work, but for everyday editors they should get plain labels, and the page text should become proper fields (lists of publications and news, for example), probably with a fields plugin such as ACF that BU may already use.
- **Photos.** They still come from `site/public/img/`. Moving them to WordPress's Media Library is a later step.
- **Rebuilding.** Something has to run the build when content changes: a hook on save, or a scheduled build.
- **After the switch,** WordPress becomes the only place to edit. Retire the files in `content/` so there are never two copies.
