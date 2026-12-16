#!/usr/bin/env bash
# Compares the WordPress theme with the Astro site: same text, same links, same pixels (desktop and phone),
# then the same titles, descriptions and preview tags on every page.
#
#   wordpress/setup-test.sh <folder> &    start the test WordPress first (http://127.0.0.1:8080), then:
#   wordpress/checks/parity.sh <folder>   the same folder
#
# Needs Playwright with Chromium, PHP and Python with Pillow. Run `npm install` in this folder once (axe-core).
set -e
WP="${1:?usage: parity.sh <test WordPress folder>}"; WP="$(cd "$WP" && pwd)"
HERE="$(cd "$(dirname "$0")" && pwd)"; ROOT="$(cd "$HERE/../.." && pwd)"; OUT="$(mktemp -d)"
cd "$ROOT/site" && npm run build 2>&1 | grep -iE "error|built pages|Sitemap"
pkill -f "astro preview --port 4321" || true; (npx astro preview --port 4321 >/dev/null 2>&1 &); sleep 4
cd "$ROOT" && P=$(php "$WP/wp-cli.phar" --allow-root --path="$WP/wp" user application-password create admin "p$RANDOM" --porcelain 2>/dev/null | tail -1)
WP_URL=http://127.0.0.1:8080 WP_USER=admin WP_APP_PASSWORD="$P" node wordpress/import.mjs 2>&1 | tail -1
node "$HERE/compare.js" "$OUT" 2>&1 | grep -v "text same links same" || true
python3 -I - "$OUT" <<'PY'
import glob, os, sys
from PIL import Image, ImageChops
os.chdir(sys.argv[1]); bad = 0
for a in sorted(glob.glob('*-a.png')):
    A, W = Image.open(a).convert('RGB'), Image.open(a[:-5] + 'w.png').convert('RGB')
    if A.size != W.size or ImageChops.difference(A, W).getbbox(): bad += 1; print('DIFF', a)
print('screenshots compared', len(glob.glob('*-a.png')), 'differences', bad, '(in ' + sys.argv[1] + ')')
PY
node "$HERE/meta.js"
