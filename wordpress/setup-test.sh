#!/usr/bin/env bash
# A throwaway WordPress on this machine, for trying the research site against WordPress.
# Not for BU's servers: it uses a test admin, a test database password and PHP's built-in web server.
#
#   wordpress/setup-test.sh <folder>      install (once), then start it at http://127.0.0.1:8080
#
# Needs PHP 8 with mysqli, MariaDB or MySQL, git and curl. Prints an application password for the import.
set -euo pipefail
DIR="${1:?usage: setup-test.sh <folder>}"
HERE="$(cd "$(dirname "$0")" && pwd)"
PORT="${PORT:-8080}"
WPVER="${WPVER:-7.2}"
mkdir -p "$DIR" && cd "$DIR"

[ -f wp-cli.phar ] || curl -sSL -o wp-cli.phar https://github.com/wp-cli/wp-cli/releases/download/v2.12.0/wp-cli-2.12.0.phar
wp() { php "$DIR/wp-cli.phar" --allow-root --path="$DIR/wp" "$@"; }
[ -d wp ] || git clone -q --depth 1 --branch "$WPVER" https://github.com/WordPress/WordPress wp

if ! mysqladmin ping >/dev/null 2>&1; then
  mkdir -p /run/mysqld && chown mysql:mysql /run/mysqld
  (setsid mysqld_safe >"$DIR/mysql.log" 2>&1 </dev/null &)
  for _ in $(seq 30); do mysqladmin ping >/dev/null 2>&1 && break; sleep 1; done
fi
mysql -e "CREATE DATABASE IF NOT EXISTS wp_research; CREATE USER IF NOT EXISTS 'wp'@'localhost' IDENTIFIED BY 'wp-local-test'; GRANT ALL ON wp_research.* TO 'wp'@'localhost';"

if [ ! -f wp/wp-config.php ]; then
  wp config create --dbname=wp_research --dbuser=wp --dbpass=wp-local-test --dbhost=localhost --skip-check
  # "local" lets application passwords work over plain http on this machine.
  wp config set WP_ENVIRONMENT_TYPE local
  # A test site needs no updates or news from wordpress.org (and a locked-down network can't reach it).
  wp config set WP_HTTP_BLOCK_EXTERNAL true --raw
  # ...except BU People, which the theme reads (bu-research-theme/inc/bu-people.php).
  wp config set WP_ACCESSIBLE_HOSTS people.brandonu.ca
  wp config set AUTOMATIC_UPDATER_DISABLED true --raw
fi
if ! wp core is-installed 2>/dev/null; then
  wp core install --url="http://127.0.0.1:$PORT" --title="BU Research (test)" --admin_user=admin \
    --admin_password=admin-local-test --admin_email=admin@example.com --skip-email
  # WP-CLI can record the address with the folder name on the end; the server serves the folder at /.
  wp option update siteurl "http://127.0.0.1:$PORT" && wp option update home "http://127.0.0.1:$PORT"
  wp rewrite structure '/%postname%/'
fi
mkdir -p wp/wp-content/mu-plugins
cp "$HERE/research-site.php" wp/wp-content/mu-plugins/

if ! curl -s -m 5 -o /dev/null "http://127.0.0.1:$PORT/"; then
  # setsid and no inherited input/output, so this script can finish while the server keeps running.
  (cd "$DIR" && setsid nohup php wp-cli.phar --allow-root --path="$DIR/wp" server --host=127.0.0.1 --port="$PORT" \
    >"$DIR/server.log" 2>&1 </dev/null &)
  for _ in $(seq 20); do curl -s -m 5 -o /dev/null "http://127.0.0.1:$PORT/" && break; sleep 1; done
fi
wp user application-password delete admin --all >/dev/null 2>&1 || true
PASS=$(wp user application-password create admin research-import --porcelain)
echo "WordPress is at http://127.0.0.1:$PORT/wp-admin/ (user admin, password admin-local-test)"
echo "For the import:  WP_URL=http://127.0.0.1:$PORT WP_USER=admin WP_APP_PASSWORD='$PASS'"
