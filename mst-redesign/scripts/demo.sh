#!/bin/bash
# Local demo control. Binds to 127.0.0.1:8080 only. Usage: scripts/demo.sh start|rebuild|stop|verify|reset
set -e; cd "$(dirname "$0")/.."
wp() { docker compose run --rm -T wpcli wp --path=/var/www/html "$@"; }
install() {
  scripts/sync_theme_assets.sh
  docker compose up -d db wordpress
  until docker compose exec -T db healthcheck.sh --connect --innodb_initialized >/dev/null 2>&1; do sleep 2; done
  until curl -s -o /dev/null http://127.0.0.1:8080/wp-login.php; do sleep 2; done
  if ! wp core is-installed 2>/dev/null; then
    wp core install --url=http://localhost:8080 --title="Marie Stopes Ethiopia" --admin_user=demo-admin --admin_password=demo-admin-local-only --admin_email=demo@example.invalid --skip-email
  fi
  wp theme is-installed kadence || wp theme install /import/kadence.zip   # official free zip from downloads.wordpress.org (the themes API answers 434 in this environment)
  wp theme activate mst-child
  wp plugin delete akismet hello 2>/dev/null || true
  wp eval-file /import/import.php
  wp rewrite flush --hard
}
case "$1" in
  start)   docker compose up -d db wordpress; echo "Demo: http://localhost:8080" ;;
  rebuild) python3 -I scripts/prepare_import.py; install; echo "Demo: http://localhost:8080" ;;
  install) install; echo "Demo: http://localhost:8080" ;;
  stop)    docker compose stop ;;
  reset)   docker compose down -v ;;
  verify)  python3 -I scripts/verify_paths.py ;;
  *) echo "usage: $0 start|rebuild|install|stop|reset|verify"; exit 1 ;;
esac
