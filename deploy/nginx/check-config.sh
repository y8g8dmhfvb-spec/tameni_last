#!/usr/bin/env bash
# Syntax-check the site configs in deploy/nginx/ with a real `nginx -t`, without root and
# without touching /etc/nginx. Used by CI (job "nginx-config") and runnable locally:
#   bash deploy/nginx/check-config.sh            # uses `nginx` from PATH
#   NGINX_BIN=/path/to/nginx bash deploy/nginx/check-config.sh
# Run as root (sudo): `nginx -t` binds the listen ports 80/443 while testing.
#
# Site files are http-context includes that reference the production Let's Encrypt
# certificate and log files under /var/www. For the check only, certificate paths are
# pointed at a throwaway self-signed pair and access/error log files at a temp dir;
# every other directive is tested exactly as committed.
set -euo pipefail

NGINX_BIN="${NGINX_BIN:-nginx}"
SRC_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
command -v "$NGINX_BIN" >/dev/null || { echo "❌ nginx binary not found: $NGINX_BIN"; exit 2; }

# mime.types / fastcgi_params ship next to the binary's default nginx.conf.
# Override with NGINX_CONF_DIR; otherwise use --conf-path, then <prefix>/conf, then /etc/nginx.
V="$("$NGINX_BIN" -V 2>&1)"
CONF_PATH="$(echo "$V" | tr ' ' '\n' | sed -n 's/^--conf-path=//p')"
PREFIX="$(echo "$V" | tr ' ' '\n' | sed -n 's/^--prefix=//p')"
if [ -n "${NGINX_CONF_DIR:-}" ]; then CONF_DIR="$NGINX_CONF_DIR"
elif [ -n "$CONF_PATH" ]; then CONF_DIR="$(dirname "$CONF_PATH")"
elif [ -n "$PREFIX" ] && [ -f "$PREFIX/conf/mime.types" ]; then CONF_DIR="$PREFIX/conf"
else CONF_DIR=/etc/nginx; fi
for f in mime.types fastcgi_params; do
  [ -f "$CONF_DIR/$f" ] || { echo "❌ $f not found in $CONF_DIR"; exit 2; }
done

WORK="$(mktemp -d)"; trap 'rm -rf "$WORK"' EXIT
mkdir -p "$WORK/logs" "$WORK/tmp"
cp "$CONF_DIR/mime.types" "$CONF_DIR/fastcgi_params" "$WORK/"
openssl req -x509 -nodes -newkey rsa:2048 -days 1 -subj "/CN=nginx-ci-check" \
  -keyout "$WORK/privkey.pem" -out "$WORK/fullchain.pem" >/dev/null 2>&1

USER_LINE=""
if [ "$(id -u)" = "0" ]; then USER_LINE="user root root;"; fi

shopt -s nullglob
files=("$SRC_DIR"/*.conf)
[ ${#files[@]} -gt 0 ] || { echo "❌ no .conf files in $SRC_DIR"; exit 2; }

status=0
for site in "${files[@]}"; do
  name="$(basename "$site")"
  sed -E "s#ssl_certificate +/etc/letsencrypt/[^;]*/fullchain\.pem#ssl_certificate $WORK/fullchain.pem#; \
          s#ssl_certificate_key +/etc/letsencrypt/[^;]*/privkey\.pem#ssl_certificate_key $WORK/privkey.pem#; \
          s#((access|error)_log +)/[^ ;]*/([^/ ;]+)#\1$WORK/logs/\3#" \
      "$site" > "$WORK/site.conf"
  cat > "$WORK/nginx.conf" <<CONF
$USER_LINE
pid $WORK/nginx.pid;
error_log $WORK/logs/error.log;
events { worker_connections 1024; }
http {
    include $WORK/mime.types;
    access_log $WORK/logs/access.log;
    client_body_temp_path $WORK/tmp/body;
    proxy_temp_path $WORK/tmp/proxy;
    fastcgi_temp_path $WORK/tmp/fastcgi;
    uwsgi_temp_path $WORK/tmp/uwsgi;
    scgi_temp_path $WORK/tmp/scgi;
    include $WORK/site.conf;
}
CONF
  echo "── nginx -t: deploy/nginx/$name"
  if out="$("$NGINX_BIN" -t -q -p "$WORK" -e "$WORK/logs/error.log" -c "$WORK/nginx.conf" 2>&1)"; then
    [ -n "$out" ] && echo "$out" | sed "s#$WORK/site.conf#deploy/nginx/$name#g"
    echo "   ✅ syntax OK"
  else
    echo "$out" | sed "s#$WORK/site.conf#deploy/nginx/$name#g"
    echo "   ❌ nginx -t failed for deploy/nginx/$name"
    status=1
  fi
done
exit $status
