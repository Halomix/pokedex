#!/usr/bin/env bash
# Builds the two files a person uploads in WordPress (see docs in wordpress/README.md, "Install by clicks"):
#   dist/bu-research-content.zip  plugin: research-site.php, the "Load content" button, and a copy of content/
#   dist/bu-research-theme.zip    theme, without the content photos, so it fits WordPress's usual 2 MB upload limit
#   dist/bu-research-photos/      the content photos, dragged into Media → Add New Media File (each well under 2 MB)
# Only content/*.csv and content/pages/*.yaml go in: the public site content. Nothing from data/.
set -euo pipefail
here=$(cd "$(dirname "$0")" && pwd)
out="$here/dist"; tmp=$(mktemp -d); trap 'rm -rf "$tmp"' EXIT
rm -rf "$out"; mkdir -p "$out" "$tmp/bu-research-content/content/pages"
cp "$here/research-site.php" "$here/content-loader.php" "$tmp/bu-research-content/"
cp "$here"/../content/*.csv "$tmp/bu-research-content/content/"
cp "$here"/../content/pages/*.yaml "$tmp/bu-research-content/content/pages/"
(cd "$tmp" && zip -qr "$out/bu-research-content.zip" bu-research-content)
(cd "$here" && zip -qr "$out/bu-research-theme.zip" bu-research-theme -x 'bu-research-theme/README.md' 'bu-research-theme/assets/img/*.jpg')
mkdir "$out/bu-research-photos" && cp "$here"/bu-research-theme/assets/img/*.jpg "$out/bu-research-photos/"
(cd "$out" && zip -qr bu-research-photos.zip bu-research-photos)
ls -lh "$out"
