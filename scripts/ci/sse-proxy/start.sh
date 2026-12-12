#!/usr/bin/env bash
# Starts the app behind Nginx + PHP-FPM using the production server block,
# for tests/e2e/sse-proxy.spec.js. Writes $SSE_WORK/env.sh for the test.
#
#   SSE_WORK=/tmp/sse-proxy SSE_PORT=8443 scripts/ci/sse-proxy/start.sh
#
# Needs: php + php-fpm (8.2+, pdo_sqlite), nginx with http_v2 + ssl, openssl.
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../../.." && pwd)"
WORK="${SSE_WORK:-/tmp/sse-proxy}"
PORT="${SSE_PORT:-8443}"
PHP_FPM="${PHP_FPM_BIN:-$(command -v php-fpm || command -v php-fpm8.3 || command -v php-fpm8.2 || command -v php-fpm8.4 || true)}"
NGINX="${NGINX_BIN:-$(command -v nginx || true)}"
[ -x "$PHP_FPM" ] || { echo "php-fpm not found (set PHP_FPM_BIN)" >&2; exit 1; }
[ -x "$NGINX" ] || { echo "nginx not found (set NGINX_BIN)" >&2; exit 1; }

"$ROOT/scripts/ci/sse-proxy/stop.sh" >/dev/null 2>&1 || true
rm -rf "$WORK"
mkdir -p "$WORK"/tmp/{body,fastcgi,proxy,uwsgi,scgi} "$WORK/sessions"

# Self-signed certificate for 127.0.0.1 (the test trusts it explicitly).
openssl req -x509 -newkey rsa:2048 -nodes -days 2 -subj "/CN=127.0.0.1" \
  -addext "subjectAltName=IP:127.0.0.1,DNS:localhost" \
  -keyout "$WORK/key.pem" -out "$WORK/cert.pem" >/dev/null 2>&1

# Environment shared by PHP-FPM workers and the test helper. Real env vars win
# over .env, so the developer's .env is never touched.
APP_KEY="base64:$(openssl rand -base64 32)"
cat > "$WORK/env.sh" <<ENV
export SSE_APP_ROOT='$ROOT'
export SSE_PROXY_URL='https://127.0.0.1:$PORT'
export SSE_WORK='$WORK'
export APP_ENV='sse-proxy-test'
export APP_DEBUG='false'
export APP_KEY='$APP_KEY'
export APP_URL='https://127.0.0.1:$PORT'
export DB_CONNECTION='sqlite'
export DB_DATABASE='$WORK/database.sqlite'
export DB_URL=''
export SESSION_DRIVER='file'
export SESSION_SECURE_COOKIE='true'
export CACHE_DRIVER='file'
export CACHE_STORE='file'
export QUEUE_CONNECTION='sync'
export BROADCAST_DRIVER='log'
export BROADCAST_CONNECTION='log'
export LOG_CHANNEL='single'
export TELESCOPE_ENABLED='false'
export CLIENT_EVENTS_STREAM_SECONDS='${CLIENT_EVENTS_STREAM_SECONDS:-4}'
export CLIENT_EVENTS_CHECK_INTERVAL_MS='200'
export CLIENT_EVENTS_HEARTBEAT_SECONDS='2'
export CLIENT_EVENTS_RETRY_MS='300'
ENV
# shellcheck disable=SC1091
. "$WORK/env.sh"
touch "$DB_DATABASE"

mkdir -p "$ROOT/storage/framework/sessions"
( cd "$ROOT" && php artisan config:clear -q && php artisan migrate --force -q )

# PHP-FPM pool: same app, env passed explicitly (clear_env would drop it).
FPM_ENV=""
while IFS= read -r line; do
  name="${line#export }"; name="${name%%=*}"
  # php-fpm rejects empty values; an unset variable means the same to Laravel.
  if [ -n "${!name}" ]; then FPM_ENV+="env[$name] = \"${!name}\""$'\n'; fi
done < <(grep '^export ' "$WORK/env.sh")

cat > "$WORK/php-fpm.conf" <<FPM
[global]
pid = $WORK/php-fpm.pid
error_log = $WORK/php-fpm.log
daemonize = yes

[sse]
listen = $WORK/php-fpm.sock
listen.mode = 0666
pm = static
pm.max_children = 6
request_terminate_timeout = 60
catch_workers_output = yes
clear_env = yes
$FPM_ENV
FPM
FPM_FLAGS=(-y "$WORK/php-fpm.conf")
[ "$(id -u)" = "0" ] && FPM_FLAGS+=(-R)
"$PHP_FPM" "${FPM_FLAGS[@]}"

# Nginx from the production server block.
# fastcgi_params / mime.types ship with nginx: /etc/nginx on Ubuntu, <prefix>/conf elsewhere.
NGINX_CONF_DIR="$(dirname "$("$NGINX" -V 2>&1 | sed -n 's/.*--conf-path=\([^ ]*\).*/\1/p')")"
for f in fastcgi_params mime.types; do
  for dir in "$NGINX_CONF_DIR" /etc/nginx "$(dirname "$(readlink -f "$NGINX")")/../conf"; do
    if [ -f "$dir/$f" ]; then cp "$dir/$f" "$WORK/$f"; break; fi
  done
  [ -f "$WORK/$f" ] || { echo "cannot find nginx $f" >&2; exit 1; }
done
php "$ROOT/scripts/ci/sse-proxy/render-nginx-conf.php" \
  "$ROOT/deploy/nginx/insurance-project.conf" "$WORK/nginx.conf" "$PORT" "$ROOT/public" \
  "$WORK/php-fpm.sock" "$WORK/cert.pem" "$WORK/key.pem" "$WORK" "$WORK/mime.types"
[ "$(id -u)" = "0" ] && sed -i '1a user root;' "$WORK/nginx.conf"
"$NGINX" -t -e "$WORK/nginx-error.log" -p "$WORK" -c "$WORK/nginx.conf"
"$NGINX" -e "$WORK/nginx-error.log" -p "$WORK" -c "$WORK/nginx.conf"

for _ in $(seq 1 50); do
  code="$(curl -sk -o /dev/null -w '%{http_code}' "https://127.0.0.1:$PORT/robots.txt" || true)"
  [ "$code" != "000" ] && break
  sleep 0.2
done
echo "SSE proxy ready on https://127.0.0.1:$PORT (status of /robots.txt: $code)"
