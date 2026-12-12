#!/usr/bin/env bash
# Stops the Nginx + PHP-FPM started by start.sh.
WORK="${SSE_WORK:-/tmp/sse-proxy}"
for pidfile in "$WORK/nginx.pid" "$WORK/php-fpm.pid"; do
  if [ -f "$pidfile" ]; then
    kill "$(cat "$pidfile")" 2>/dev/null || true
  fi
done
sleep 0.5
exit 0
