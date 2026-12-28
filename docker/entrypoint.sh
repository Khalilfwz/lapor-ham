#!/bin/sh
set -eu

# 1. Default & fail-closed validation for PORT (1024-65535, no leading zeros)
PORT="${PORT:-10000}"

case "$PORT" in
    ''|*[!0-9]*|0*)
        echo "[entrypoint] ERROR: PORT must be an integer between 1024 and 65535 (got: '${PORT}')." >&2
        exit 1
        ;;
esac

if [ "$PORT" -lt 1024 ] || [ "$PORT" -gt 65535 ]; then
    echo "[entrypoint] ERROR: PORT must be between 1024 and 65535 (got: '${PORT}')." >&2
    exit 1
fi

export PORT

# 2. Fail-closed validation for APP_KEY (never auto-generate in production)
trimmed_app_key="$(printf '%s' "${APP_KEY:-}" | tr -d '[:space:]')"
if [ -z "$trimmed_app_key" ]; then
    echo "[entrypoint] ERROR: APP_KEY is required and must not be empty." >&2
    exit 1
fi

# 3. Ensure writable runtime directories exist
mkdir -p \
    /tmp/nginx_client_temp \
    /tmp/nginx_proxy_temp \
    /tmp/nginx_fastcgi_temp \
    /tmp/nginx_uwsgi_temp \
    /tmp/nginx_scgi_temp \
    /var/www/html/storage/app/private/evidence \
    /var/www/html/storage/app/public \
    /var/www/html/storage/framework/cache/data \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs \
    /var/www/html/bootstrap/cache

# 4. Render & verify Nginx config from template
envsubst '${PORT}' < /etc/nginx/nginx.conf.template > /tmp/nginx.conf
nginx -e /dev/stderr -t -c /tmp/nginx.conf

# 5. Build Laravel runtime caches from live environment variables (no migrate/seed)
cd /var/www/html
php artisan config:clear --no-interaction
php artisan config:cache --no-interaction
php artisan route:cache --no-interaction
php artisan view:cache --no-interaction

# 6. Start PHP-FPM & Nginx with POSIX-compatible watchdog (no Supervisor)
SHUTTING_DOWN=0
FPM_PID=""
NGINX_PID=""
SLEEP_PID=""

stop_children() {
    if [ "$SHUTTING_DOWN" -eq 1 ]; then
        return
    fi
    SHUTTING_DOWN=1

    if [ -n "$SLEEP_PID" ] && kill -0 "$SLEEP_PID" 2>/dev/null; then
        kill -TERM "$SLEEP_PID" 2>/dev/null || true
    fi
    if [ -n "$NGINX_PID" ] && kill -0 "$NGINX_PID" 2>/dev/null; then
        kill -TERM "$NGINX_PID" 2>/dev/null || true
    fi
    if [ -n "$FPM_PID" ] && kill -0 "$FPM_PID" 2>/dev/null; then
        kill -TERM "$FPM_PID" 2>/dev/null || true
    fi

    if [ -n "$NGINX_PID" ]; then
        wait "$NGINX_PID" 2>/dev/null || true
    fi
    if [ -n "$FPM_PID" ]; then
        wait "$FPM_PID" 2>/dev/null || true
    fi
}

on_signal() {
    stop_children
    exit 0
}

trap 'on_signal' TERM INT

php-fpm -F -y /usr/local/etc/php-fpm.conf &
FPM_PID=$!

nginx -e /dev/stderr -c /tmp/nginx.conf -g 'daemon off;' &
NGINX_PID=$!

while :; do
    if ! kill -0 "$FPM_PID" 2>/dev/null; then
        FPM_EXIT=0
        wait "$FPM_PID" 2>/dev/null || FPM_EXIT=$?
        echo "[entrypoint] ERROR: php-fpm exited unexpectedly (code: ${FPM_EXIT})." >&2
        stop_children
        if [ "$FPM_EXIT" -eq 0 ]; then
            exit 1
        fi
        exit "$FPM_EXIT"
    fi

    if ! kill -0 "$NGINX_PID" 2>/dev/null; then
        NGINX_EXIT=0
        wait "$NGINX_PID" 2>/dev/null || NGINX_EXIT=$?
        echo "[entrypoint] ERROR: nginx exited unexpectedly (code: ${NGINX_EXIT})." >&2
        stop_children
        if [ "$NGINX_EXIT" -eq 0 ]; then
            exit 1
        fi
        exit "$NGINX_EXIT"
    fi

    sleep 1 &
    SLEEP_PID=$!
    wait "$SLEEP_PID" 2>/dev/null || true
done